<?php

namespace WCC\Client;

if (! defined('ABSPATH')) {
    exit;
}

class Assets
{
    public function init()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'), 99);
    }

    public function enqueue_assets()
    {
        $ver = defined('WCC_VERSION') ? WCC_VERSION : '0.1.0';
        $base_url = plugin_dir_url(WCC_PLUGIN_FILE);

        wp_register_style('wcc-frontend', $base_url . 'assets/css/frontend.css', array(), $ver);
        wp_register_script('wcc-frontend', $base_url . 'assets/js/frontend.js', array('jquery'), $ver, true);

        wp_localize_script('wcc-frontend', 'wcc_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('wcc_nonce'),
            'open_on_load' => $this->consume_open_on_load_flag(),
        ));

        wp_enqueue_style('wcc-frontend');
        wp_enqueue_script('wcc-frontend');

        $button_bg = sanitize_hex_color(get_option('wcc_button_bg', ''));
        $button_text = sanitize_hex_color(get_option('wcc_button_text', ''));
        $popup_bg = sanitize_hex_color(get_option('wcc_popup_bg', ''));
        $popup_text = sanitize_hex_color(get_option('wcc_popup_text', ''));
        $primary_color = sanitize_hex_color(get_option('wcc_primary_color', ''));
        $primary_contrast = sanitize_hex_color(get_option('wcc_primary_contrast', ''));
        $primary_btn_bg = sanitize_hex_color(get_option('wcc_primary_button_bg', ''));
        $primary_btn_text = sanitize_hex_color(get_option('wcc_primary_button_text', ''));
        $secondary_btn_bg = sanitize_hex_color(get_option('wcc_secondary_button_bg', ''));
        $secondary_btn_text = sanitize_hex_color(get_option('wcc_secondary_button_text', ''));
        $hover_bg = sanitize_hex_color(get_option('wcc_hover_bg', ''));
        $hover_text = sanitize_hex_color(get_option('wcc_hover_text', ''));
        $badge_bg = sanitize_hex_color(get_option('wcc_badge_bg', ''));
        $badge_text = sanitize_hex_color(get_option('wcc_badge_text', ''));

        $button_bg = $button_bg ? $button_bg : '#ffffff';
        $button_text = $button_text ? $button_text : '#0f172a';
        $popup_bg = $popup_bg ? $popup_bg : '#ffffff';
        $popup_text = $popup_text ? $popup_text : '#0f172a';
        $primary_color = $primary_color ? $primary_color : '#0ea081';
        $primary_contrast = $primary_contrast ? $primary_contrast : '#ffffff';
        $primary_btn_bg = $primary_btn_bg ? $primary_btn_bg : $primary_color;
        $primary_btn_text = $primary_btn_text ? $primary_btn_text : $primary_contrast;
        $secondary_btn_bg = $secondary_btn_bg ? $secondary_btn_bg : '#ffffff';
        $secondary_btn_text = $secondary_btn_text ? $secondary_btn_text : '#0f172a';
        $hover_bg = $hover_bg ? $hover_bg : $primary_color;
        $hover_text = $hover_text ? $hover_text : $primary_contrast;
        $badge_bg = $badge_bg ? $badge_bg : $primary_color;
        $badge_text = $badge_text ? $badge_text : $primary_contrast;

        $css = ':root{'
            . '--wcc-button-bg:' . $button_bg . ';'
            . '--wcc-button-color:' . $button_text . ';'
            . '--wcc-popup-bg:' . $popup_bg . ';'
            . '--wcc-popup-color:' . $popup_text . ';'
            . '--wcc-primary:' . $primary_color . ';'
            . '--wcc-primary-contrast:' . $primary_contrast . ';'
            . '--wcc-primary-btn-bg:' . $primary_btn_bg . ';'
            . '--wcc-primary-btn-text:' . $primary_btn_text . ';'
            . '--wcc-secondary-btn-bg:' . $secondary_btn_bg . ';'
            . '--wcc-secondary-btn-text:' . $secondary_btn_text . ';'
            . '--wcc-hover-bg:' . $hover_bg . ';'
            . '--wcc-hover-text:' . $hover_text . ';'
            . '--wcc-badge-bg:' . $badge_bg . ';'
            . '--wcc-badge-text:' . $badge_text . ';'
            . '}'
            . '#wcc-floating-button .wcc-open-btn{background-color:' . $button_bg . ' !important;color:' . $button_text . ' !important;}'
            . '#wcc-popup.wcc-popup{background-color:' . $popup_bg . ' !important;color:' . $popup_text . ' !important;}';

        wp_add_inline_style('wcc-frontend', $css);
    }

    private function consume_open_on_load_flag()
    {
        if (! function_exists('WC') || ! WC()->session) {
            return 0;
        }

        $should_open = WC()->session->get('wcc_open_cart_once') ? 1 : 0;

        if ($should_open) {
            WC()->session->set('wcc_open_cart_once', false);
        }

        return $should_open;
    }
}
