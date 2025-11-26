<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap tte-admin-wrap">
    <h1><?php _e('Taxonomy Terms Editor - Gerador de Shortcode', 'taxonomy-editor'); ?></h1>
    
    <div class="tte-admin-container">
        <div class="tte-generator-panel">
            <h2><?php _e('Configurações do Shortcode', 'taxonomy-editor'); ?></h2>
            
            <table class="form-table tte-form-table">
                <tbody>
                    <tr>
                        <th scope="row">
                            <label for="tte-taxonomy"><?php _e('Taxonomia', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <select id="tte-taxonomy" class="regular-text">
                                <?php foreach ($taxonomies as $tax) : ?>
                                    <option value="<?php echo esc_attr($tax->name); ?>">
                                        <?php echo esc_html($tax->label); ?> (<?php echo esc_html($tax->name); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description"><?php _e('Selecione a taxonomia que deseja editar.', 'taxonomy-editor'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="tte-font-size"><?php _e('Tamanho da Fonte (px)', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <input type="number" id="tte-font-size" value="16" min="10" max="48" class="small-text">
                            <p class="description"><?php _e('Tamanho da fonte em pixels para os termos.', 'taxonomy-editor'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="tte-allow-delete"><?php _e('Permitir Exclusão', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <label class="tte-toggle">
                                <input type="checkbox" id="tte-allow-delete">
                                <span class="tte-toggle-slider"></span>
                            </label>
                            <p class="description"><?php _e('Permite que os usuários excluam termos.', 'taxonomy-editor'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="tte-hide-empty"><?php _e('Ocultar Termos Vazios', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <label class="tte-toggle">
                                <input type="checkbox" id="tte-hide-empty">
                                <span class="tte-toggle-slider"></span>
                            </label>
                            <p class="description"><?php _e('Oculta termos sem posts associados.', 'taxonomy-editor'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="tte-max-height"><?php _e('Altura Máxima (px)', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <input type="number" id="tte-max-height" value="0" min="0" max="2000" step="50" class="small-text">
                            <p class="description"><?php _e('Define uma altura máxima com scroll. Use 0 para sem limite.', 'taxonomy-editor'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="tte-orderby"><?php _e('Ordenar Por', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <select id="tte-orderby" class="regular-text">
                                <option value="name"><?php _e('Nome', 'taxonomy-editor'); ?></option>
                                <option value="id"><?php _e('ID', 'taxonomy-editor'); ?></option>
                                <option value="count"><?php _e('Contagem', 'taxonomy-editor'); ?></option>
                                <option value="slug"><?php _e('Slug', 'taxonomy-editor'); ?></option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="tte-order"><?php _e('Ordem', 'taxonomy-editor'); ?></label>
                        </th>
                        <td>
                            <select id="tte-order" class="regular-text">
                                <option value="ASC"><?php _e('Crescente (A-Z)', 'taxonomy-editor'); ?></option>
                                <option value="DESC"><?php _e('Decrescente (Z-A)', 'taxonomy-editor'); ?></option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <p class="submit">
                <button type="button" id="tte-generate-shortcode" class="button button-primary button-large">
                    <?php _e('Gerar Shortcode', 'taxonomy-editor'); ?>
                </button>
            </p>
        </div>
        
        <div class="tte-result-panel">
            <h2><?php _e('Shortcode Gerado', 'taxonomy-editor'); ?></h2>
            
            <div class="tte-shortcode-output">
                <code id="tte-shortcode-result">[taxonomy_editor taxonomy="category" font_size="16" allow_delete="no" hide_empty="no" orderby="name" order="ASC" max_height="0"]</code>
                <button type="button" id="tte-copy-shortcode" class="button" title="<?php _e('Copiar Shortcode', 'taxonomy-editor'); ?>">
                    <span class="dashicons dashicons-clipboard"></span>
                </button>
            </div>
            
            <p class="tte-copy-feedback" id="tte-copy-feedback"><?php _e('Shortcode copiado!', 'taxonomy-editor'); ?></p>
            
            <div class="tte-instructions">
                <h3><?php _e('Como Usar', 'taxonomy-editor'); ?></h3>
                <ol>
                    <li><?php _e('Configure as opções acima conforme sua necessidade.', 'taxonomy-editor'); ?></li>
                    <li><?php _e('Clique em "Gerar Shortcode".', 'taxonomy-editor'); ?></li>
                    <li><?php _e('Copie o shortcode gerado.', 'taxonomy-editor'); ?></li>
                    <li><?php _e('Cole o shortcode em qualquer página ou post.', 'taxonomy-editor'); ?></li>
                </ol>
                
                <h3><?php _e('Importante', 'taxonomy-editor'); ?></h3>
                <p><?php _e('Apenas usuários com permissão para gerenciar categorias poderão ver e editar os termos no frontend.', 'taxonomy-editor'); ?></p>
            </div>
        </div>
    </div>
    
    <div class="tte-docs-section">
        <h2><?php _e('Documentação dos Parâmetros', 'taxonomy-editor'); ?></h2>
        
        <table class="widefat tte-docs-table">
            <thead>
                <tr>
                    <th><?php _e('Parâmetro', 'taxonomy-editor'); ?></th>
                    <th><?php _e('Descrição', 'taxonomy-editor'); ?></th>
                    <th><?php _e('Valores', 'taxonomy-editor'); ?></th>
                    <th><?php _e('Padrão', 'taxonomy-editor'); ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>taxonomy</code></td>
                    <td><?php _e('Define qual taxonomia será exibida para edição. Pode ser qualquer taxonomia pública registrada no WordPress.', 'taxonomy-editor'); ?></td>
                    <td><code>category</code>, <code>post_tag</code>, <?php _e('ou qualquer taxonomia customizada', 'taxonomy-editor'); ?></td>
                    <td><code>category</code></td>
                </tr>
                <tr>
                    <td><code>font_size</code></td>
                    <td><?php _e('Tamanho da fonte dos termos em pixels. Afeta tanto a visualização quanto o campo de edição.', 'taxonomy-editor'); ?></td>
                    <td><code>10</code> - <code>48</code></td>
                    <td><code>16</code></td>
                </tr>
                <tr>
                    <td><code>allow_delete</code></td>
                    <td><?php _e('Habilita ou desabilita o botão de exclusão (lixeira) ao lado de cada termo.', 'taxonomy-editor'); ?></td>
                    <td><code>yes</code> | <code>no</code></td>
                    <td><code>no</code></td>
                </tr>
                <tr>
                    <td><code>hide_empty</code></td>
                    <td><?php _e('Quando ativado, oculta termos que não possuem nenhum post associado.', 'taxonomy-editor'); ?></td>
                    <td><code>yes</code> | <code>no</code></td>
                    <td><code>no</code></td>
                </tr>
                <tr>
                    <td><code>max_height</code></td>
                    <td><?php _e('Define uma altura máxima em pixels para o container. Quando ultrapassada, um scroll vertical é adicionado. Use 0 para desativar.', 'taxonomy-editor'); ?></td>
                    <td><code>0</code> - <code>2000</code></td>
                    <td><code>0</code></td>
                </tr>
                <tr>
                    <td><code>orderby</code></td>
                    <td><?php _e('Define o critério de ordenação dos termos na lista.', 'taxonomy-editor'); ?></td>
                    <td><code>name</code>, <code>id</code>, <code>count</code>, <code>slug</code></td>
                    <td><code>name</code></td>
                </tr>
                <tr>
                    <td><code>order</code></td>
                    <td><?php _e('Define a direção da ordenação.', 'taxonomy-editor'); ?></td>
                    <td><code>ASC</code> | <code>DESC</code></td>
                    <td><code>ASC</code></td>
                </tr>
            </tbody>
        </table>
        
        <div class="tte-example-box">
            <h3><?php _e('Exemplo de Uso', 'taxonomy-editor'); ?></h3>
            <code>[taxonomy_editor taxonomy="category" font_size="18" allow_delete="yes" hide_empty="no" max_height="400" orderby="name" order="ASC"]</code>
            <p class="description"><?php _e('Este exemplo exibe as categorias com fonte de 18px, permite exclusão, mostra todos os termos (inclusive vazios), limita a altura a 400px com scroll, ordenados por nome em ordem crescente.', 'taxonomy-editor'); ?></p>
        </div>
    </div>
</div>
