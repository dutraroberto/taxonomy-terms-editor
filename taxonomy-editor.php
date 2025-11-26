<?php
/**
 * Plugin Name: Taxonomy Terms Editor
 * Plugin URI: https://mundowp.com.br
 * Description: Permite editar termos de taxonomias diretamente no frontend através de shortcodes.
 * Version: 1.0.0
 * Author: Roberto Dutra
 * Author URI: https://mundowp.com.br
 * Text Domain: taxonomy-editor
 * Domain Path: /languages
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TTE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TTE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TTE_VERSION', '1.0.0');

class Taxonomy_Terms_Editor {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'frontend_scripts'));
        add_shortcode('taxonomy_editor', array($this, 'render_shortcode'));
        add_action('wp_ajax_tte_update_term', array($this, 'ajax_update_term'));
        add_action('wp_ajax_tte_delete_term', array($this, 'ajax_delete_term'));
        add_action('wp_ajax_tte_get_taxonomies', array($this, 'ajax_get_taxonomies'));
    }

    public function add_admin_menu() {
        add_submenu_page(
            'tools.php',
            __('Taxonomy Editor', 'taxonomy-editor'),
            __('Taxonomy Editor', 'taxonomy-editor'),
            'manage_options',
            'taxonomy-editor',
            array($this, 'admin_page')
        );
    }

    public function admin_scripts($hook) {
        if ($hook !== 'tools_page_taxonomy-editor') {
            return;
        }
        wp_enqueue_style('tte-admin-style', TTE_PLUGIN_URL . 'assets/css/admin.css', array(), TTE_VERSION);
        wp_enqueue_script('tte-admin-script', TTE_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), TTE_VERSION, true);
        wp_localize_script('tte-admin-script', 'tteAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('tte_admin_nonce')
        ));
    }

    public function frontend_scripts() {
        global $post;
        if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'taxonomy_editor')) {
            wp_enqueue_style('tte-frontend-style', TTE_PLUGIN_URL . 'assets/css/frontend.css', array(), TTE_VERSION);
            wp_enqueue_script('tte-frontend-script', TTE_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), TTE_VERSION, true);
            wp_localize_script('tte-frontend-script', 'tteFrontend', array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('tte_frontend_nonce'),
                'strings' => array(
                    'confirmDelete' => __('Tem certeza que deseja excluir este termo?', 'taxonomy-editor'),
                    'saving' => __('Salvando...', 'taxonomy-editor'),
                    'saved' => __('Salvo!', 'taxonomy-editor'),
                    'error' => __('Erro ao salvar', 'taxonomy-editor'),
                    'deleteError' => __('Erro ao excluir', 'taxonomy-editor')
                )
            ));
        }
    }

    public function admin_page() {
        $taxonomies = get_taxonomies(array('public' => true), 'objects');
        include TTE_PLUGIN_DIR . 'templates/admin-page.php';
    }

    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'taxonomy' => 'category',
            'font_size' => '16',
            'allow_delete' => 'no',
            'hide_empty' => 'no',
            'orderby' => 'name',
            'order' => 'ASC',
            'max_height' => '0'
        ), $atts, 'taxonomy_editor');

        if (!current_user_can('manage_categories')) {
            return '<p class="tte-no-permission">' . __('Você não tem permissão para editar termos.', 'taxonomy-editor') . '</p>';
        }

        $terms = get_terms(array(
            'taxonomy' => sanitize_text_field($atts['taxonomy']),
            'hide_empty' => $atts['hide_empty'] === 'yes',
            'orderby' => sanitize_text_field($atts['orderby']),
            'order' => sanitize_text_field($atts['order'])
        ));

        if (is_wp_error($terms) || empty($terms)) {
            return '<p class="tte-no-terms">' . __('Nenhum termo encontrado.', 'taxonomy-editor') . '</p>';
        }

        ob_start();
        include TTE_PLUGIN_DIR . 'templates/frontend-editor.php';
        return ob_get_clean();
    }

    public function ajax_update_term() {
        check_ajax_referer('tte_frontend_nonce', 'nonce');

        if (!current_user_can('manage_categories')) {
            wp_send_json_error(array('message' => __('Permissão negada.', 'taxonomy-editor')));
        }

        $term_id = intval($_POST['term_id']);
        $new_name = sanitize_text_field($_POST['new_name']);
        $taxonomy = sanitize_text_field($_POST['taxonomy']);

        if (empty($new_name)) {
            wp_send_json_error(array('message' => __('O nome do termo não pode estar vazio.', 'taxonomy-editor')));
        }

        $result = wp_update_term($term_id, $taxonomy, array('name' => $new_name));

        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        wp_send_json_success(array(
            'message' => __('Termo atualizado com sucesso!', 'taxonomy-editor'),
            'term_id' => $term_id,
            'new_name' => $new_name
        ));
    }

    public function ajax_delete_term() {
        check_ajax_referer('tte_frontend_nonce', 'nonce');

        if (!current_user_can('manage_categories')) {
            wp_send_json_error(array('message' => __('Permissão negada.', 'taxonomy-editor')));
        }

        $term_id = intval($_POST['term_id']);
        $taxonomy = sanitize_text_field($_POST['taxonomy']);

        $result = wp_delete_term($term_id, $taxonomy);

        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        if ($result === false) {
            wp_send_json_error(array('message' => __('Não foi possível excluir o termo.', 'taxonomy-editor')));
        }

        wp_send_json_success(array(
            'message' => __('Termo excluído com sucesso!', 'taxonomy-editor'),
            'term_id' => $term_id
        ));
    }

    public function ajax_get_taxonomies() {
        check_ajax_referer('tte_admin_nonce', 'nonce');

        $taxonomies = get_taxonomies(array('public' => true), 'objects');
        $data = array();

        foreach ($taxonomies as $tax) {
            $data[] = array(
                'name' => $tax->name,
                'label' => $tax->label
            );
        }

        wp_send_json_success($data);
    }
}

Taxonomy_Terms_Editor::get_instance();
