<?php
namespace WCC\Admin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Admin {
    public function init() {
        add_action( 'admin_menu', array( $this, 'menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    public function menu() {
        add_options_page( 'Woo Custom Cart', 'Woo Custom Cart', 'manage_options', 'woo-custom-cart', array( $this, 'settings_page' ) );
    }

    public function register_settings() {
        register_setting( 'wcc_options_group', 'wcc_button_label' );
        register_setting( 'wcc_options_group', 'wcc_button_bg', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_button_text', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_popup_bg', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_popup_text', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_primary_color', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_primary_contrast', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_primary_button_bg', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_primary_button_text', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_secondary_button_bg', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_secondary_button_text', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_hover_bg', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_hover_text', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_badge_bg', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_badge_text', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
        register_setting( 'wcc_options_group', 'wcc_secondary_button_label', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'wcc_options_group', 'wcc_secondary_button_slug', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'wcc_options_group', 'wcc_empty_cart_image_id', array( 'sanitize_callback' => 'absint' ) );
        add_settings_section( 'wcc_main_section', 'Ajustes básicos', null, 'woo-custom-cart' );
        add_settings_field( 'wcc_button_label', 'Texto del botón', array( $this, 'field_button_text' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_button_bg', 'Color fondo botón flotante', array( $this, 'field_button_bg' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_button_text', 'Color icono botón flotante', array( $this, 'field_button_text_color' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_popup_bg', 'Color fondo popup', array( $this, 'field_popup_bg' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_popup_text', 'Color texto popup', array( $this, 'field_popup_text' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_primary_color', 'Color principal', array( $this, 'field_primary_color' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_primary_contrast', 'Color texto principal', array( $this, 'field_primary_contrast' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_primary_button_bg', 'Color botón principal', array( $this, 'field_primary_button_bg' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_primary_button_text', 'Color texto botón principal', array( $this, 'field_primary_button_text' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_secondary_button_bg', 'Color botón secundario', array( $this, 'field_secondary_button_bg' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_secondary_button_text', 'Color texto botón secundario', array( $this, 'field_secondary_button_text' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_hover_bg', 'Color hover botones', array( $this, 'field_hover_bg' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_hover_text', 'Color texto hover botones', array( $this, 'field_hover_text' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_badge_bg', 'Color fondo contador', array( $this, 'field_badge_bg' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_badge_text', 'Color texto contador', array( $this, 'field_badge_text' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_secondary_button_label', 'Texto botón secundario', array( $this, 'field_secondary_button_label' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_secondary_button_slug', 'Slug botón secundario', array( $this, 'field_secondary_button_slug' ), 'woo-custom-cart', 'wcc_main_section' );
        add_settings_field( 'wcc_empty_cart_image_id', 'Imagen carrito vacío', array( $this, 'field_empty_cart_image' ), 'woo-custom-cart', 'wcc_main_section' );
    }

    public function field_button_text() {
        $val = get_option( 'wcc_button_label', 'Finalizar el pedido' );
        echo '<input type="text" name="wcc_button_label" value="' . esc_attr( $val ) . '" class="regular-text"/>';
    }

    public function field_button_bg() {
        $val = get_option( 'wcc_button_bg', '#0ea081' );
        echo '<input type="color" name="wcc_button_bg" value="' . esc_attr( $val ) . '" />';
    }

    public function field_button_text_color() {
        $val = get_option( 'wcc_button_text', '#ffffff' );
        echo '<input type="color" name="wcc_button_text" value="' . esc_attr( $val ) . '" />';
    }

    public function field_popup_bg() {
        $val = get_option( 'wcc_popup_bg', '#ffffff' );
        echo '<input type="color" name="wcc_popup_bg" value="' . esc_attr( $val ) . '" />';
    }

    public function field_popup_text() {
        $val = get_option( 'wcc_popup_text', '#0f172a' );
        echo '<input type="color" name="wcc_popup_text" value="' . esc_attr( $val ) . '" />';
    }

    public function field_primary_color() {
        $val = get_option( 'wcc_primary_color', '#0ea081' );
        echo '<input type="color" name="wcc_primary_color" value="' . esc_attr( $val ) . '" />';
    }

    public function field_primary_contrast() {
        $val = get_option( 'wcc_primary_contrast', '#ffffff' );
        echo '<input type="color" name="wcc_primary_contrast" value="' . esc_attr( $val ) . '" />';
    }

    public function field_primary_button_bg() {
        $val = get_option( 'wcc_primary_button_bg', '' );
        echo '<input type="color" name="wcc_primary_button_bg" value="' . esc_attr( $val ? $val : '#0ea081' ) . '" />';
    }

    public function field_primary_button_text() {
        $val = get_option( 'wcc_primary_button_text', '' );
        echo '<input type="color" name="wcc_primary_button_text" value="' . esc_attr( $val ? $val : '#ffffff' ) . '" />';
    }

    public function field_secondary_button_bg() {
        $val = get_option( 'wcc_secondary_button_bg', '' );
        echo '<input type="color" name="wcc_secondary_button_bg" value="' . esc_attr( $val ? $val : '#ffffff' ) . '" />';
    }

    public function field_secondary_button_text() {
        $val = get_option( 'wcc_secondary_button_text', '' );
        echo '<input type="color" name="wcc_secondary_button_text" value="' . esc_attr( $val ? $val : '#0f172a' ) . '" />';
    }

    public function field_hover_bg() {
        $val = get_option( 'wcc_hover_bg', '' );
        echo '<input type="color" name="wcc_hover_bg" value="' . esc_attr( $val ? $val : '#0ea081' ) . '" />';
    }

    public function field_hover_text() {
        $val = get_option( 'wcc_hover_text', '' );
        echo '<input type="color" name="wcc_hover_text" value="' . esc_attr( $val ? $val : '#ffffff' ) . '" />';
    }

    public function field_badge_bg() {
        $val = get_option( 'wcc_badge_bg', '' );
        echo '<input type="color" name="wcc_badge_bg" value="' . esc_attr( $val ? $val : '#0ea081' ) . '" />';
    }

    public function field_badge_text() {
        $val = get_option( 'wcc_badge_text', '' );
        echo '<input type="color" name="wcc_badge_text" value="' . esc_attr( $val ? $val : '#ffffff' ) . '" />';
    }

    public function field_secondary_button_label() {
        $val = get_option( 'wcc_secondary_button_label', '' );
        echo '<input type="text" name="wcc_secondary_button_label" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="Ver carrito"/>';
    }

    public function field_secondary_button_slug() {
        $val = get_option( 'wcc_secondary_button_slug', '' );
        echo '<input type="text" name="wcc_secondary_button_slug" value="' . esc_attr( $val ) . '" class="regular-text" placeholder="carrito"/>';
    }

    public function field_empty_cart_image() {
        $image_id = absint( get_option( 'wcc_empty_cart_image_id', 0 ) );
        $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
        echo '<div class="wcc-media-field">';
        echo '<input type="hidden" id="wcc_empty_cart_image_id" name="wcc_empty_cart_image_id" value="' . esc_attr( $image_id ) . '" />';
        echo '<img id="wcc_empty_cart_image_preview" src="' . esc_url( $image_url ) . '" style="max-width:150px;display:' . ( $image_url ? 'block' : 'none' ) . ';margin-bottom:8px;" />';
        echo '<button type="button" class="button" id="wcc_empty_cart_image_select">Seleccionar imagen</button> ';
        echo '<button type="button" class="button" id="wcc_empty_cart_image_remove">Quitar</button>';
        echo '</div>';
    }

    public function enqueue_assets( $hook ) {
        if ( 'settings_page_woo-custom-cart' !== $hook ) {
            return;
        }

        wp_enqueue_media();
        $base_url = plugin_dir_url( WCC_PLUGIN_FILE );
        $ver = defined( 'WCC_VERSION' ) ? WCC_VERSION : '0.1.0';
        wp_enqueue_style( 'wcc-admin-preview', $base_url . 'assets/css/frontend.css', array(), $ver );
        $admin_css = <<<'CSS'
.wcc-admin-layout{display:flex;gap:24px;align-items:flex-start;}
.wcc-admin-main{flex:1;min-width:520px;}
.wcc-admin-preview-wrap{width:380px;position:sticky;top:32px;}
.wcc-admin-preview{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:16px;box-shadow:0 6px 16px rgba(15,23,42,.06);}
.wcc-admin-preview #wcc-popup{width:100% !important;max-width:100% !important;}
.wcc-admin-preview #wcc-floating-button{margin-bottom:12px;}
.wcc-admin-preview h3{margin:0 0 12px;font-size:14px;color:#0f172a;}
CSS;
        wp_add_inline_style( 'wcc-admin-preview', $admin_css );
                $script = <<<'JS'
jQuery(function($){
    var frame;
    $('#wcc_empty_cart_image_select').on('click', function(e){
        e.preventDefault();
        if(frame){ frame.open(); return; }
        frame = wp.media({ title: 'Seleccionar imagen', button: { text: 'Usar imagen' }, multiple: false });
        frame.on('select', function(){
            var attachment = frame.state().get('selection').first().toJSON();
            $('#wcc_empty_cart_image_id').val(attachment.id);
            $('#wcc_empty_cart_image_preview').attr('src', attachment.url).show();
        });
        frame.open();
    });
    $('#wcc_empty_cart_image_remove').on('click', function(e){
        e.preventDefault();
        $('#wcc_empty_cart_image_id').val('');
        $('#wcc_empty_cart_image_preview').hide().attr('src','');
    });

    var $preview = $('.wcc-admin-preview');
    if ($preview.length) {
        function setVar(name, value){
            if(value){
                $preview.css(name, value);
            }
        }
        function sync(){
            setVar('--wcc-primary', $('[name="wcc_primary_color"]').val());
            setVar('--wcc-primary-contrast', $('[name="wcc_primary_contrast"]').val());
            setVar('--wcc-primary-btn-bg', $('[name="wcc_primary_button_bg"]').val());
            setVar('--wcc-primary-btn-text', $('[name="wcc_primary_button_text"]').val());
            setVar('--wcc-secondary-btn-bg', $('[name="wcc_secondary_button_bg"]').val());
            setVar('--wcc-secondary-btn-text', $('[name="wcc_secondary_button_text"]').val());
            setVar('--wcc-hover-bg', $('[name="wcc_hover_bg"]').val());
            setVar('--wcc-hover-text', $('[name="wcc_hover_text"]').val());
            setVar('--wcc-badge-bg', $('[name="wcc_badge_bg"]').val());
            setVar('--wcc-badge-text', $('[name="wcc_badge_text"]').val());
        }
        $(document).on('input change', 'input[type="color"][name^="wcc_"]', sync);
        sync();
    }
});
JS;
                wp_add_inline_script( 'jquery', $script, 'after' );
    }

    public function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $primary_color = get_option( 'wcc_primary_color', '#0ea081' );
        $primary_contrast = get_option( 'wcc_primary_contrast', '#ffffff' );
        $primary_btn_bg = get_option( 'wcc_primary_button_bg', $primary_color );
        $primary_btn_text = get_option( 'wcc_primary_button_text', $primary_contrast );
        $secondary_btn_bg = get_option( 'wcc_secondary_button_bg', '#ffffff' );
        $secondary_btn_text = get_option( 'wcc_secondary_button_text', '#0f172a' );
        $hover_bg = get_option( 'wcc_hover_bg', $primary_color );
        $hover_text = get_option( 'wcc_hover_text', $primary_contrast );
        $badge_bg = get_option( 'wcc_badge_bg', $primary_color );
        $badge_text = get_option( 'wcc_badge_text', $primary_contrast );
        $preview_style = sprintf(
            '--wcc-primary:%1$s;--wcc-primary-contrast:%2$s;--wcc-primary-btn-bg:%3$s;--wcc-primary-btn-text:%4$s;--wcc-secondary-btn-bg:%5$s;--wcc-secondary-btn-text:%6$s;--wcc-hover-bg:%7$s;--wcc-hover-text:%8$s;--wcc-badge-bg:%9$s;--wcc-badge-text:%10$s;--wcc-popup-bg:#ffffff;--wcc-popup-color:#0f172a;',
            esc_attr( $primary_color ),
            esc_attr( $primary_contrast ),
            esc_attr( $primary_btn_bg ),
            esc_attr( $primary_btn_text ),
            esc_attr( $secondary_btn_bg ),
            esc_attr( $secondary_btn_text ),
            esc_attr( $hover_bg ),
            esc_attr( $hover_text ),
            esc_attr( $badge_bg ),
            esc_attr( $badge_text )
        );
        ?>
        <div class="wrap">
            <h1>Woo Custom Cart</h1>
            <div class="wcc-admin-layout">
                <div class="wcc-admin-main">
                    <form method="post" action="options.php">
                        <?php settings_fields( 'wcc_options_group' ); ?>
                        <?php do_settings_sections( 'woo-custom-cart' ); ?>
                        <?php submit_button(); ?>
                    </form>
                </div>
                <div class="wcc-admin-preview-wrap">
                    <h2>Vista previa</h2>
                    <div class="wcc-admin-preview" style="<?php echo $preview_style; ?>">
                        <div id="wcc-floating-button" class="wcc-floating" style="position:static;margin-bottom:16px;">
                            <button class="wcc-open-btn" type="button" aria-label="Preview">
                                <span class="wcc-count-badge">3</span>
                            </button>
                        </div>
                        <div id="wcc-popup" class="wcc-popup is-open" style="position:static;height:auto;width:360px;transform:none;opacity:1;">
                            <div class="wcc-cart">
                                <div class="wcc-cart-header">
                                    <p>Tu carrito <span class="wcc-count">2</span></p>
                                    <button class="wcc-close" type="button" aria-label="Cerrar">
                                        <svg class="wcc-close-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z" fill="currentColor"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="wcc-item-meta">
                                    <div class="wcc-qty" data-key="preview">
                                        <button type="button" class="wcc-qty-btn" data-action="decrease" aria-label="Disminuir">−</button>
                                        <input type="number" class="wcc-qty-input" min="0" value="1" />
                                        <button type="button" class="wcc-qty-btn" data-action="increase" aria-label="Aumentar">+</button>
                                    </div>
                                    <button type="button" class="wcc-remove-item" aria-label="Eliminar">
                                        <svg class="wcc-remove-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                            <path d="M18 6V18C18 19.1046 17.1046 20 16 20H8C6.89543 20 6 19.1046 6 18V6M4 6H20M15 6V5C15 3.89543 14.1046 3 13 3H11C9.89543 3 9 3.89543 9 5V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="wcc-cart-actions">
                                    <a class="wcc-btn wcc-btn-secondary" href="#">Secundario</a>
                                    <a class="wcc-btn wcc-btn-primary" href="#">Principal</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
