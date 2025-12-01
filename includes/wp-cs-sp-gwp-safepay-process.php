<?php

namespace CustomSafepayToGiveWP;

use Give\Donations\Models\Donation;
use Give\Donations\Models\DonationNote;
use Give\Donations\ValueObjects\DonationStatus;
use Give\Framework\Exceptions\Primitives\Exception;
use Give\Framework\Http\Response\Types\RedirectResponse;
use Give\Framework\PaymentGateways\Commands\PaymentRefunded;
use Give\Framework\PaymentGateways\Commands\RedirectOffsite;
use Give\Framework\PaymentGateways\PaymentGateway;

class wp_cs_sp_gwp_safepay_process extends PaymentGateway {
    public $secureRouteMethod = [];

    public static function id(): string
    {
        return 'wp_cs_sp_gwp_safepay';
    }

    public function getId(): string
    {
        return self::id();
    }

    public function getName(): string
    {
        return __('SafePay Gateway for GiveWp', 'give-safepay');
    }
    public function getPaymentMethodLabel(): string
    {
        return __('SafePay Gateway for GiveWp', 'give-safepay');
    }


    public function enqueueScript(int $formId)
    {
        wp_enqueue_script('wp-cs-sp-gwp-process', plugin_dir_url(__FILE__) . 'js/wp-cs-sp-gwp-process.js', ['react', 'wp-element'], '1.0.0', true);
    }

    public function getLegacyFormFieldMarkup(int $formId, array $args): string
    {
        
        return "<div class='example-offsite-help-text'>
                    <p>You will be taken away to Example to complete the donation!</p>
                </div>";
    }

    public function formSettings(int $formId): array
    {
        return [
            'message' => __('You will be taken away to Example to complete the donation!', 'give-safepay'),
        ];
    }


    public function createPayment(Donation $donation, $gatewayData){
        $gatewayUrl = "";
        return new RedirectOffsite($gatewayUrl);
    }

}


add_action(
    'givewp_register_payment_gateway',
    function ($paymentGatewayRegister) {
        $paymentGatewayRegister->registerGateway(wp_cs_sp_gwp_safepay_process::class);
    }
);
