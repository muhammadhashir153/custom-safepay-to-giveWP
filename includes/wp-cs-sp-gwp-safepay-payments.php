<?php
require_once 'vendor/autoload.php';
class wp_cs_sp_gwp_safepay_payments{
    protected static function getPublicKey(){
        return give_get_option('safepay_public_key');
    }

    protected static function getSecretKey() {
        return give_get_option('safepay_secret_key');
    }

    protected static function getEnvironment(){
        return give_get_option('safepay_environment', 'sandbox');
    }



    public static function sendPayment($data){
        

        $safepay = new \Safepay\SafepayClient([
            'api_key' => self::getSecretKey(),
            'api_base' => 'https://sandbox.api.getsafepay.com',
            'environment' => self::getEnvironment(),
        ]);

        try{
            $session = $safepay->order->setup([
                "merchant_api_key" => self::getSecretKey(),
                "mode" => "payment"
            ], $data);

            $checkoutUrl = \Safepay\Checkout::constructURL([
                "environment" => self::getEnvironment(),
                "tracker" => $session->tracker->token,
            ]);

            return $checkoutUrl;
            
        }catch(Exception $e){
            http_response_code(400);
            exit();
        }
    }
}