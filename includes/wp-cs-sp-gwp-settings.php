<?php
namespace CustomSafepayToGiveWP;

if (!defined('ABSPATH'))
    exit;

class wp_cs_sp_gwp_settings
{
    public static function add_section($sections)
    {
        $sections['safepay'] = __('Safepay', 'give-safepay');
        return $sections;
    }

    public static function add_settings($settings)
    {
        $current = give_get_current_setting_section();
        if ('safepay' !== $current)
            return $settings;

        return [
            ['name' => __('Safepay Settings', 'give-safepay'), 'type' => 'title'],
            ['name' => 'Public Key', 'id' => 'safepay_public_key', 'type' => 'text'],
            ['name' => 'Secret Key', 'id' => 'safepay_secret_key', 'type' => 'password'],
            [
                'name' => 'Environment',
                'id' => 'safepay_environment',
                'type' => 'select',
                'options' => ['sandbox' => 'Sandbox', 'live' => 'Live'],
                'default' => 'sandbox'
            ],
            ['type' => 'sectionend'],
        ];
    }
}


 add_filter('give_get_sections_gateways', ['CustomSafepayToGiveWP\wp_cs_sp_gwp_settings', 'add_section']);
 add_filter('give_get_settings_gateways', ['CustomSafepayToGiveWP\wp_cs_sp_gwp_settings', 'add_settings']);