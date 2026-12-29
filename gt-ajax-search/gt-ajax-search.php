<?php
/**
 * Plugin Name:       GT - Busca Instantânea AJAX
 * Description:       Barra de busca em tempo real estilo Ajax Search Pro com miniaturas, filtros de post types, suporte a WooCommerce e painel de personalização.
 * Version:           1.0.1
 * Author:            Gestor Técnico
 * License:           GPL v2 or later
 * Text Domain:       gt-ajax-search
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GT_Ajax_Search {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

        add_shortcode( 'gt_ajax_search', array( $this, 'render_search_shortcode' ) );

        add_action( 'wp_ajax_gt_live_search', array( $this, 'handle_ajax_search' ) );
        add_action( 'wp_ajax_nopriv_gt_live_search', array( $this, 'handle_ajax_search' ) );

        add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
    }

    public function add_admin_menu() {
        add_options_page(
            'GT - Busca AJAX',
            'GT - Busca AJAX',
            'manage_options',
            'gt-ajax-search',
            array( $this, 'settings_page_html' )
        );
    }

    public function register_settings() {
        register_setting( 'gt_ajax_search_group', 'gt_as_post_types', array( $this, 'sanitize_post_types' ) );
        register_setting( 'gt_ajax_search_group', 'gt_as_limit', 'absint' );
        register_setting( 'gt_ajax_search_group', 'gt_as_min_chars', 'absint' );
        register_setting( 'gt_ajax_search_group', 'gt_as_placeholder', 'sanitize_text_field' );
        register_setting( 'gt_ajax_search_group', 'gt_as_accent_color', 'sanitize_hex_color' );
        register_setting( 'gt_ajax_search_group', 'gt_as_show_thumb', 'absint' );
        register_setting( 'gt_ajax_search_group', 'gt_as_show_excerpt', 'absint' );
    }

    public function sanitize_post_types( $input ) {
        if ( ! is_array( $input ) ) {
            return array( 'post', 'page' );
        }
        return array_map( 'sanitize_key', $input );
    }

    public function enqueue_admin_assets( $hook ) {
        if ( 'settings_page_gt-ajax-search' !== $hook ) {
            return;
        }
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
    }

    public function settings_page_html() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $selected_types = get_option( 'gt_as_post_types', array( 'post', 'page', 'product' ) );
        $limit          = get_option( 'gt_as_limit', 6 );
        $min_chars      = get_option( 'gt_as_min_chars', 3 );
        $placeholder    = get_option( 'gt_as_placeholder', 'Digite o que você procura...' );
        $accent_color   = get_option( 'gt_as_accent_color', '#2271b1' );
        $show_thumb     = get_option( 'gt_as_show_thumb', 1 );
        $show_excerpt   = get_option( 'gt_as_show_excerpt', 1 );

        $available_types = get_post_types( array( 'public' => true ), 'objects' );
        unset( $available_types['attachment'] );
        ?>
        <div class="wrap">
        <h1>GT - Busca Instantânea AJAX <span style="font-size:13px;color:#64748b;font-weight:normal;">v1.0.1</span></h1>
        <p>Use o shortcode <code>[gt_ajax_search]</code> em qualquer página, widget, popup ou cabeçalho do Elementor para exibir a barra de busca.</p>

        <form method="post" action="options.php">
        <?php settings_fields( 'gt_ajax_search_group' ); ?>

        <table class="form-table" role="presentation">
        <tr>
        <th scope="row">Tipos de Conteúdo Pesquisáveis</th>
        <td>
        <?php foreach ( $available_types as $type ) : ?>
        <label style="display:block; margin-bottom: 6px;">
        <input type="checkbox" name="gt_as_post_types[]" value="<?php echo esc_attr( $type->name ); ?>" <?php checked( in_array( $type->name, (array) $selected_types, true ) ); ?> />
        <?php echo esc_html( $type->labels->singular_name ); ?> (<code><?php echo esc_html( $type->name ); ?></code>)
        </label>
        <?php endforeach; ?>
        </td>
        </tr>

        <tr>
        <th scope="row"><label for="gt_as_placeholder">Texto de Exemplo (Placeholder)</label></th>
        <td>
        <input type="text" id="gt_as_placeholder" name="gt_as_placeholder" value="<?php echo esc_attr( $placeholder ); ?>" class="regular-text" />
        </td>
        </tr>

        <tr>
        <th scope="row"><label for="gt_as_limit">Máximo de Resultados</label></th>
        <td>
        <input type="number" id="gt_as_limit" name="gt_as_limit" value="<?php echo esc_attr( $limit ); ?>" class="small-text" min="1" max="20" />
        </td>
        </tr>

        <tr>
        <th scope="row"><label for="gt_as_min_chars">Mínimo de Caracteres</label></th>
        <td>
        <input type="number" id="gt_as_min_chars" name="gt_as_min_chars" value="<?php echo esc_attr( $min_chars ); ?>" class="small-text" min="1" max="10" />
        <p class="description">Quantidade mínima de letras digitadas antes de disparar a consulta AJAX.</p>
        </td>
        </tr>

        <tr>
        <th scope="row"><label for="gt_as_accent_color">Cor de Destaque</label></th>
        <td>
        <input type="text" id="gt_as_accent_color" name="gt_as_accent_color" value="<?php echo esc_attr( $accent_color ); ?>" class="gt-as-color" data-default-color="#2271b1" />
        </td>
        </tr>

        <tr>
        <th scope="row">Exibição nos Resultados</th>
        <td>
        <label style="display:block; margin-bottom: 6px;">
        <input type="checkbox" name="gt_as_show_thumb" value="1" <?php checked( 1, $show_thumb ); ?> />
        Exibir imagem destacada (miniatura)
        </label>
        <label style="display:block;">
        <input type="checkbox" name="gt_as_show_excerpt" value="1" <?php checked( 1, $show_excerpt ); ?> />
        Exibir resumo do conteúdo
        </label>
        </td>
        </tr>
        </table>

        <?php submit_button( 'Salvar Configurações' ); ?>
        </form>
        </div>
        <script>
        jQuery(document).ready(function($){
            $('.gt-as-color').wpColorPicker();
        });
        </script>
        <?php
    }

    /**
     * Registra CSS e JS compatíveis com cache de página (LiteSpeed) e elementos dinâmicos (Elementor)
     */
    public function register_frontend_assets() {
        $accent_color = sanitize_hex_color( get_option( 'gt_as_accent_color', '#2271b1' ) ) ?: '#2271b1';
        $min_chars    = max( 1, absint( get_option( 'gt_as_min_chars', 3 ) ) );

        $css = "
        .gt-as-wrapper { position: relative; width: 100%; max-width: 600px; font-family: inherit; }
        .gt-as-input-box { position: relative; display: flex; align-items: center; background: #fff; border: 2px solid #dcdcdc; border-radius: 8px; transition: border-color .2s, box-shadow .2s; overflow: hidden; }
        .gt-as-input-box:focus-within { border-color: {$accent_color}; box-shadow: 0 4px 14px rgba(0,0,0,0.08); }
        .gt-as-icon { padding: 0 12px 0 16px; color: #777; display: flex; align-items: center; }
        .gt-as-input { width: 100%; border: none !important; outline: none !important; box-shadow: none !important; padding: 12px 10px 12px 0 !important; font-size: 15px; background: transparent !important; color: #222; }
        .gt-as-clear { background: none; border: none; color: #999; font-size: 18px; cursor: pointer; padding: 0 14px; display: none; line-height: 1; }
        .gt-as-clear:hover { color: #333; }
        .gt-as-spinner { width: 18px; height: 18px; border: 2px solid #e0e0e0; border-top-color: {$accent_color}; border-radius: 50%; animation: gtAsSpin .7s linear infinite; margin-right: 14px; display: none; flex-shrink: 0; }
        @keyframes gtAsSpin { to { transform: rotate(360deg); } }
        .gt-as-results { position: absolute; top: calc(100% + 6px); left: 0; right: 0; background: #fff; border: 1px solid #e2e2e2; border-radius: 8px; box-shadow: 0 12px 30px rgba(0,0,0,0.12); z-index: 99999; max-height: 440px; overflow-y: auto; display: none; }
        .gt-as-item { display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-bottom: 1px solid #f2f2f2; text-decoration: none !important; color: inherit; transition: background .15s; }
        .gt-as-item:last-child { border-bottom: none; }
        .gt-as-item:hover { background: #f8f9fa; }
        .gt-as-thumb { width: 52px; height: 52px; border-radius: 6px; object-fit: cover; flex-shrink: 0; background: #f0f0f0; }
        .gt-as-info { flex: 1; min-width: 0; }
        .gt-as-header { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 3px; }
        .gt-as-title { font-weight: 600; font-size: 14px; color: #1d2327; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .gt-as-title mark { background: rgba(255, 229, 100, 0.65); color: inherit; padding: 0 2px; border-radius: 2px; }
        .gt-as-badge { font-size: 10px; text-transform: uppercase; letter-spacing: .4px; padding: 2px 6px; border-radius: 4px; background: #eef2f6; color: #50575e; font-weight: 600; flex-shrink: 0; }
        .gt-as-excerpt { font-size: 12.5px; color: #646970; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .gt-as-price { font-size: 13px; font-weight: 700; color: {$accent_color}; margin-top: 3px; }
        .gt-as-empty, .gt-as-footer { padding: 14px; text-align: center; font-size: 13px; color: #666; }
        .gt-as-footer { background: #fafafa; border-top: 1px solid #eee; font-weight: 600; }
        .gt-as-footer a { color: {$accent_color}; text-decoration: none; }
        ";

        wp_register_style( 'gt-ajax-search-style', false );
        wp_add_inline_style( 'gt-ajax-search-style', $css );

        // Delegação global no document (imune a DOMContentLoaded tardio, Popups Elementor e Cache)
        $js = "
        (function() {
        if (window.gtAjaxSearchInit) return;
        window.gtAjaxSearchInit = true;

        const ajaxUrl = '" . esc_url( admin_url( 'admin-ajax.php' ) ) . "';
        const minChars = {$min_chars};
        const stateMap = new WeakMap();

        function getState(wrapper) {
        if (!stateMap.has(wrapper)) {
            stateMap.set(wrapper, { timer: null, controller: null });
    }
    return stateMap.get(wrapper);
    }

    document.addEventListener('input', function(e) {
    if (!e.target.classList || !e.target.classList.contains('gt-as-input')) return;

    const input = e.target;
        const wrapper = input.closest('.gt-as-wrapper');
        if (!wrapper) return;

        const resultsBox = wrapper.querySelector('.gt-as-results');
        const spinner = wrapper.querySelector('.gt-as-spinner');
        const clearBtn = wrapper.querySelector('.gt-as-clear');
        const state = getState(wrapper);
        const query = input.value.trim();

        if (clearBtn) clearBtn.style.display = query.length > 0 ? 'block' : 'none';
        clearTimeout(state.timer);

        if (query.length < minChars) {
            if (resultsBox) {
                resultsBox.style.display = 'none';
                resultsBox.innerHTML = '';
    }
    if (spinner) spinner.style.display = 'none';
    return;
    }

    state.timer = setTimeout(function() {
    if (state.controller) {
        state.controller.abort();
    }
    state.controller = new AbortController();
    if (spinner) spinner.style.display = 'block';

    const formData = new FormData();
        formData.append('action', 'gt_live_search');
        formData.append('term', query);

        fetch(ajaxUrl, {
        method: 'POST',
        body: formData,
        signal: state.controller.signal
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
    if (spinner) spinner.style.display = 'none';
    if (data && data.success && resultsBox) {
        resultsBox.innerHTML = data.data.html;
        resultsBox.style.display = 'block';
    }
    })
    .catch(function(err) {
    if (err.name !== 'AbortError' && spinner) {
        spinner.style.display = 'none';
    }
    });
    }, 300);
    });

    document.addEventListener('click', function(e) {
    const clearBtn = e.target.closest('.gt-as-clear');
    if (clearBtn) {
        const wrapper = clearBtn.closest('.gt-as-wrapper');
        if (!wrapper) return;
        const input = wrapper.querySelector('.gt-as-input');
        const resultsBox = wrapper.querySelector('.gt-as-results');
        if (input) {
            input.value = '';
            input.focus();
    }
    clearBtn.style.display = 'none';
    if (resultsBox) {
        resultsBox.style.display = 'none';
        resultsBox.innerHTML = '';
    }
    return;
    }

    document.querySelectorAll('.gt-as-wrapper').forEach(function(wrapper) {
    if (!wrapper.contains(e.target)) {
        const resultsBox = wrapper.querySelector('.gt-as-results');
        if (resultsBox) resultsBox.style.display = 'none';
    }
    });
    });

    document.addEventListener('focusin', function(e) {
    if (!e.target.classList || !e.target.classList.contains('gt-as-input')) return;
    const wrapper = e.target.closest('.gt-as-wrapper');
        if (!wrapper) return;
        const resultsBox = wrapper.querySelector('.gt-as-results');
        if (resultsBox && resultsBox.innerHTML.trim() !== '') {
            resultsBox.style.display = 'block';
    }
    });
    })();
    ";

    wp_register_script( 'gt-ajax-search-script', false, array(), '1.0.1', true );
    wp_add_inline_script( 'gt-ajax-search-script', $js );
    }

    public function render_search_shortcode( $atts ) {
        wp_enqueue_style( 'gt-ajax-search-style' );
        wp_enqueue_script( 'gt-ajax-search-script' );

        $atts = shortcode_atts( array(
            'placeholder' => get_option( 'gt_as_placeholder', 'Digite o que você procura...' ),
        ), $atts, 'gt_ajax_search' );

        ob_start();
        ?>
        <div class="gt-as-wrapper">
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="gt-as-input-box">
        <span class="gt-as-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </span>
        <input type="search" name="s" class="gt-as-input" placeholder="<?php echo esc_attr( $atts['placeholder'] ); ?>" autocomplete="off" />
        <button type="button" class="gt-as-clear" aria-label="Limpar busca">&times;</button>
        <span class="gt-as-spinner" aria-hidden="true"></span>
        </form>
        <div class="gt-as-results" role="listbox"></div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function handle_ajax_search() {
        $term = isset( $_POST['term'] ) ? sanitize_text_field( wp_unslash( $_POST['term'] ) ) : '';

        if ( mb_strlen( $term ) < 1 || mb_strlen( $term ) > 100 ) {
            wp_send_json_error();
        }

        $post_types   = get_option( 'gt_as_post_types', array( 'post', 'page', 'product' ) );
        $limit        = absint( get_option( 'gt_as_limit', 6 ) );
        $show_thumb   = absint( get_option( 'gt_as_show_thumb', 1 ) );
        $show_excerpt = absint( get_option( 'gt_as_show_excerpt', 1 ) );

        $query_args = array(
            'post_type'           => ! empty( $post_types ) ? $post_types : array( 'post', 'page' ),
                            'post_status'         => 'publish',
                            's'                   => $term,
                            'posts_per_page'      => $limit,
                            'ignore_sticky_posts' => true,
                            'no_found_rows'       => false,
        );

        $search_query = new WP_Query( $query_args );

        ob_start();

        if ( $search_query->have_posts() ) {
            while ( $search_query->have_posts() ) {
                $search_query->the_post();
                $post_id   = get_the_ID();
                $post_type = get_post_type();
                $type_obj  = get_post_type_object( $post_type );
                $badge     = $type_obj ? $type_obj->labels->singular_name : $post_type;

                $raw_title = get_the_title();
                $highlighted_title = preg_replace(
                    '/(' . preg_quote( $term, '/' ) . ')/iu',
                                                  '<mark>$1</mark>',
                                                  esc_html( $raw_title )
                );

                $price_html = '';
                if ( 'product' === $post_type && function_exists( 'wc_get_product' ) ) {
                    $product = wc_get_product( $post_id );
                    if ( $product ) {
                        $price_html = $product->get_price_html();
                    }
                }
                ?>
                <a href="<?php echo esc_url( get_permalink() ); ?>" class="gt-as-item">
                <?php if ( $show_thumb ) : ?>
                <?php if ( has_post_thumbnail() ) : ?>
                <img src="<?php echo esc_url( get_the_post_thumbnail_url( $post_id, 'thumbnail' ) ); ?>" alt="<?php echo esc_attr( $raw_title ); ?>" class="gt-as-thumb" loading="lazy" />
                <?php else : ?>
                <div class="gt-as-thumb" style="display:flex;align-items:center;justify-content:center;color:#aaa;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                </div>
                <?php endif; ?>
                <?php endif; ?>

                <div class="gt-as-info">
                <div class="gt-as-header">
                <span class="gt-as-title"><?php echo wp_kses( $highlighted_title, array( 'mark' => array() ) ); ?></span>
                <span class="gt-as-badge"><?php echo esc_html( $badge ); ?></span>
                </div>

                <?php if ( $show_excerpt ) : ?>
                <div class="gt-as-excerpt">
                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '...' ) ); ?>
                </div>
                <?php endif; ?>

                <?php if ( ! empty( $price_html ) ) : ?>
                <div class="gt-as-price"><?php echo wp_kses_post( $price_html ); ?></div>
                <?php endif; ?>
                </div>
                </a>
                <?php
            }

            if ( $search_query->found_posts > $limit ) {
                $all_results_url = add_query_arg( 's', rawurlencode( $term ), home_url( '/' ) );
                echo '<div class="gt-as-footer"><a href="' . esc_url( $all_results_url ) . '">Ver todos os ' . absint( $search_query->found_posts ) . ' resultados &rarr;</a></div>';
            }

            wp_reset_postdata();
        } else {
            echo '<div class="gt-as-empty">Nenhum resultado encontrado para <strong>"' . esc_html( $term ) . '"</strong>.</div>';
        }

        $html = ob_get_clean();

        wp_send_json_success( array( 'html' => $html ) );
    }
}

new GT_Ajax_Search();
