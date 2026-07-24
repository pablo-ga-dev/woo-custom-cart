<?php

namespace WCC\Client;

if (! defined('ABSPATH')) {
    exit;
}

class CartPopup
{
    public function init()
    {
        add_action('woocommerce_add_to_cart', array($this, 'mark_cart_should_open'));
        add_filter('wc_add_to_cart_message_html', array($this, 'suppress_native_add_to_cart_notice'), 10, 3);
        add_action('wp_ajax_woo_custom_cart_get', array($this, 'ajax_get_cart'));
        add_action('wp_ajax_nopriv_woo_custom_cart_get', array($this, 'ajax_get_cart'));
        add_action('wp_ajax_woo_custom_cart_update_qty', array($this, 'ajax_update_qty'));
        add_action('wp_ajax_nopriv_woo_custom_cart_update_qty', array($this, 'ajax_update_qty'));
        add_action('wp_ajax_woo_custom_cart_remove_item', array($this, 'ajax_remove_item'));
        add_action('wp_ajax_nopriv_woo_custom_cart_remove_item', array($this, 'ajax_remove_item'));
    }

    public function suppress_native_add_to_cart_notice($message, $products, $show_qty)
    {
        return '';
    }

    public function mark_cart_should_open()
    {
        if (! function_exists('WC') || ! WC()->session) {
            return;
        }

        WC()->session->set('wcc_open_cart_once', true);
    }

    public function ajax_get_cart()
    {
        check_ajax_referer('wcc_nonce', 'nonce');
        $html = $this->render_cart_html();
        $count = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        wp_send_json_success(array('html' => $html, 'count' => $count));
    }

    public function ajax_update_qty()
    {
        check_ajax_referer('wcc_nonce', 'nonce');
        if (! function_exists('WC')) {
            wp_send_json_error('WooCommerce no está activo');
        }

        $key = isset($_POST['key']) ? sanitize_text_field(wp_unslash($_POST['key'])) : '';
        $qty = isset($_POST['qty']) ? intval($_POST['qty']) : 0;

        if (! $key) {
            wp_send_json_error('Elemento inválido');
        }

        if ($qty <= 0) {
            WC()->cart->remove_cart_item($key);
        } else {
            WC()->cart->set_quantity($key, $qty, true);
        }

        $html = $this->render_cart_html();
        $count = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        wp_send_json_success(array('html' => $html, 'count' => $count));
    }

    public function ajax_remove_item()
    {
        check_ajax_referer('wcc_nonce', 'nonce');
        if (! function_exists('WC')) {
            wp_send_json_error('WooCommerce no está activo');
        }

        $key = isset($_POST['key']) ? sanitize_text_field(wp_unslash($_POST['key'])) : '';

        if (! $key) {
            wp_send_json_error('Elemento inválido');
        }

        WC()->cart->remove_cart_item($key);

        $html = $this->render_cart_html();
        $count = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        wp_send_json_success(array('html' => $html, 'count' => $count));
    }

    private function render_cart_html()
    {
        if (! function_exists('WC')) {
            return '<div class="wcc-cart"><div class="wcc-cart-header">WooCommerce no está activo</div></div>';
        }
        $items = WC()->cart->get_cart();
        ob_start();
?>
        <div class="wcc-cart">
            <div class="wcc-cart-header">
                <p class="wcc-cart-header-text">Tu carrito <span class="wcc-count"><?php echo count($items); ?></span></p>
                <button class="wcc-close" type="button" aria-label="Cerrar">
                    <svg class="wcc-close-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z" fill="currentColor" />
                    </svg>
                </button>
            </div>
            <?php if (empty($items)) : ?>
                <div class="wcc-empty">
                    <?php
                    $empty_image_id = absint(get_option('wcc_empty_cart_image_id', 0));
                    if ($empty_image_id) :
                        $empty_image_url = wp_get_attachment_image_url($empty_image_id, 'medium');
                    ?>
                        <img class="wcc-empty-image" src="<?php echo esc_url($empty_image_url); ?>" alt="" />
                    <?php endif; ?>
                    <p class="wcc-empty-text">No tienes nada en el carrito...</p>
                </div>
            <?php else : ?>
                <div class="wcc-cart-items">
                    <?php foreach ($items as $key => $item) : $product = wc_get_product($item['product_id']); ?>
                        <?php
                        $variation = null;
                        $product_permalink = '';
                        $display_name = $product ? $product->get_name() : '';
                        $variation_attributes = '';
                        $display_price = $product ? $product->get_price() : '';

                        if (! empty($item['variation_id'])) {
                            $variation = wc_get_product($item['variation_id']);
                            if ($variation && $variation->get_name()) {
                                $display_name = $variation->get_name();
                            }
                            if ($variation) {
                                $variation_attributes = wc_get_formatted_variation($variation, true, false, true);
                                if ('' !== $variation->get_price()) {
                                    $display_price = $variation->get_price();
                                }
                            }
                        }

                        $linked_product = $variation ? $variation : $product;
                        if ($linked_product && $linked_product->is_visible()) {
                            $product_permalink = $linked_product->get_permalink($item);
                        } elseif ($product && $product->is_visible()) {
                            $product_permalink = $product->get_permalink($item);
                        }

                        $product_permalink = apply_filters('woocommerce_cart_item_permalink', $product_permalink, $item, $key);

                        $thumb_id = $product ? $product->get_image_id() : 0;
                        $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'thumbnail') : '';
                        if (! $thumb_url && function_exists('wc_placeholder_img_src')) {
                            $thumb_url = wc_placeholder_img_src('thumbnail');
                        }
                        ?>
                        <div class="wcc-item">
                            <div class="wcc-thumb">
                                <?php if ($product_permalink) : ?>
                                    <a class="wcc-item-link" href="<?php echo esc_url($product_permalink); ?>">
                                        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($display_name); ?>" />
                                    </a>
                                <?php else : ?>
                                    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($display_name); ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="wcc-item-info">
                                <div class="wcc-item-title">
                                    <?php if ($product_permalink) : ?>
                                        <a class="wcc-item-link" href="<?php echo esc_url($product_permalink); ?>"><?php echo esc_html($display_name); ?></a>
                                    <?php else : ?>
                                        <?php echo esc_html($display_name); ?>
                                    <?php endif; ?>
                                </div>
                                <?php if ($variation_attributes) : ?>
                                    <div class="wcc-item-variation"><?php echo wp_kses_post($variation_attributes); ?></div>
                                <?php endif; ?>
                                <div class="wcc-item-price"><?php echo wp_kses_post(wc_price($display_price)); ?></div>
                                <div class="wcc-item-meta">
                                    <div class="wcc-qty" data-key="<?php echo esc_attr($key); ?>">
                                        <button type="button" class="wcc-qty-btn" data-action="decrease" aria-label="Disminuir">−</button>
                                        <input type="number" class="wcc-qty-input" min="0" value="<?php echo intval($item['quantity']); ?>" />
                                        <button type="button" class="wcc-qty-btn" data-action="increase" aria-label="Aumentar">+</button>
                                    </div>
                                    <button type="button" class="wcc-remove-item" aria-label="Eliminar" data-key="<?php echo esc_attr($key); ?>">
                                        <svg class="wcc-remove-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                            <path d="M18 6V18C18 19.1046 17.1046 20 16 20H8C6.89543 20 6 19.1046 6 18V6M4 6H20M15 6V5C15 3.89543 14.1046 3 13 3H11C9.89543 3 9 3.89543 9 5V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="wcc-cart-total">Total <span><?php echo WC()->cart->get_cart_total(); ?></span></div>
                <div class="wcc-cart-actions">
                    <?php
                    $secondary_label = get_option('wcc_secondary_button_label', '');
                    $secondary_slug = trim((string) get_option('wcc_secondary_button_slug', ''));
                    $secondary_slug = ltrim($secondary_slug, '/');
                    $secondary_url = $secondary_slug ? home_url('/' . $secondary_slug) : '';
                    if ($secondary_label && $secondary_url) :
                    ?>
                        <a class="wcc-btn wcc-btn-secondary" href="<?php echo esc_url($secondary_url); ?>"><?php echo esc_html($secondary_label); ?></a>
                    <?php endif; ?>
                    <a class="wcc-btn wcc-btn-primary" href="<?php echo esc_url(wc_get_checkout_url()); ?>">Finalizar el pedido</a>
                </div>
            <?php endif; ?>
        </div>
<?php
        return ob_get_clean();
    }
}
