<?php
if (!defined('ABSPATH')) {
    exit;
}

$font_size = intval($atts['font_size']);
$allow_delete = $atts['allow_delete'] === 'yes';
$taxonomy = sanitize_text_field($atts['taxonomy']);
$max_height = intval($atts['max_height']);
?>

<?php
$scroll_style = $max_height > 0 ? "max-height: {$max_height}px; overflow-y: auto;" : '';
?>
<div class="tte-terms-editor<?php echo $max_height > 0 ? ' tte-has-scroll' : ''; ?>" 
     data-taxonomy="<?php echo esc_attr($taxonomy); ?>" 
     data-allow-delete="<?php echo $allow_delete ? 'yes' : 'no'; ?>"
     style="--tte-font-size: <?php echo esc_attr($font_size); ?>px; <?php echo esc_attr($scroll_style); ?>">
    
    <ul class="tte-terms-list">
        <?php foreach ($terms as $term) : ?>
            <li class="tte-term-item" data-term-id="<?php echo esc_attr($term->term_id); ?>">
                <div class="tte-term-content">
                    <span class="tte-term-name"><?php echo esc_html($term->name); ?></span>
                    
                    <div class="tte-term-actions">
                        <button type="button" class="tte-btn tte-btn-edit" title="<?php esc_attr_e('Editar', 'taxonomy-editor'); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                <path d="m15 5 4 4"/>
                            </svg>
                        </button>
                        
                        <?php if ($allow_delete) : ?>
                            <button type="button" class="tte-btn tte-btn-delete" title="<?php esc_attr_e('Excluir', 'taxonomy-editor'); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"/>
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                    <line x1="10" x2="10" y1="11" y2="17"/>
                                    <line x1="14" x2="14" y1="11" y2="17"/>
                                </svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="tte-term-edit-form" style="display: none;">
                    <input type="text" class="tte-term-input" value="<?php echo esc_attr($term->name); ?>">
                    <div class="tte-edit-actions">
                        <button type="button" class="tte-btn tte-btn-save" title="<?php esc_attr_e('Salvar', 'taxonomy-editor'); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </button>
                        <button type="button" class="tte-btn tte-btn-cancel" title="<?php esc_attr_e('Cancelar', 'taxonomy-editor'); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" x2="6" y1="6" y2="18"/>
                                <line x1="6" x2="18" y1="6" y2="18"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
