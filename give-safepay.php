<?php
/**
 * Plugin Name:       SafePay Gateway for GiveWp
 * Description:       Adds Safepay payment gateway to GiveWP.
 * Version:           1.0
 * Author:            Your Name
 * Text Domain:       give-safepay
 */
if (!defined('ABSPATH'))
    exit;

define('GIVE_SAFEPAY_DIR', plugin_dir_path(__FILE__));





add_action('plugins_loaded', function () {
    require_once GIVE_SAFEPAY_DIR . 'includes/wp-cs-sp-gwp-settings.php';
    require_once GIVE_SAFEPAY_DIR . 'includes/wp-cs-sp-gwp-safepay-process.php';
    add_filter('give_is_gateway_supported', function ($is_supported, $gateway_id, $form_id) {
        if ($gateway_id === 'wp_cs_sp_gwp_safepay') {
            return true;
        }
        return $is_supported;
    }, 10, 3);
});


