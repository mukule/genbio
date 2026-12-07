<?php

namespace App\Libraries;

class Pesapal
{
    private $token;
    private $consumer_key;
    private $consumer_secret;
    private $iframelink;
    private $base_url;
    private $ipnRegistrationUrl;
    private $notification_id;

    public function __construct()
    {
        // ✅ LOAD FROM ENV
        $this->consumer_key    = env('PESAPAL_CONSUMER_KEY');
        $this->consumer_secret = env('PESAPAL_CONSUMER_SECRET');

        // ✅ LOAD STORED IPN ID (IMPORTANT)
        $this->notification_id = env('PESAPAL_IPN_ID');

        // 🔥 ENV SWITCH
        if (env('CI_ENVIRONMENT') === 'production') {
            $this->base_url = 'https://pay.pesapal.com/v3/api/';
            $this->iframelink = 'https://pay.pesapal.com/v3/api/Transactions/SubmitOrderRequest';
            $this->ipnRegistrationUrl = "https://pay.pesapal.com/v3/api/URLSetup/RegisterIPN";
        } else {
            $this->base_url = 'https://cybqa.pesapal.com/pesapalv3/api/';
            $this->iframelink = 'https://cybqa.pesapal.com/pesapalv3/api/Transactions/SubmitOrderRequest';
            $this->ipnRegistrationUrl = "https://cybqa.pesapal.com/pesapalv3/api/URLSetup/RegisterIPN";
        }

        // ✅ GET TOKEN
        $this->token = $this->getAccessToken();
    }

    /**
     * 🔐 GET ACCESS TOKEN
     */
    private function getAccessToken()
    {
        $url = $this->base_url . 'Auth/RequestToken';

        $payload = [
            "consumer_key"     => $this->consumer_key,
            "consumer_secret"  => $this->consumer_secret
        ];

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ["Content-Type: application/json"]
        ]);

        if (env('CI_ENVIRONMENT') !== 'production') {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        }

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'Pesapal CURL Error: ' . $error);
            return null;
        }

        $result = json_decode($response, true);

        if (empty($result['token'])) {
            log_message('error', 'Pesapal Token Failed: ' . $response);
            return null;
        }

        return $result['token'];
    }

    /**
     * ✅ TOKEN ACCESSOR
     */
    public function getAccessTokenValue()
    {
        return $this->token;
    }

    /**
     * ✅ GET STORED IPN ID
     */
    public function getNotificationId()
    {
        return $this->notification_id;
    }

    /**
     * 🔥 REGISTER IPN (RUN ONCE ONLY)
     */
 
    public function registerIPN()
{
    log_message('info', '=== Pesapal IPN Registration START ===');

    $ipn_url = env('PESAPAL_IPN_URL');

    log_message('info', 'IPN URL from .env: ' . $ipn_url);

    if (!$ipn_url) {
        log_message('error', 'PESAPAL_IPN_URL missing in .env');
        return null;
    }

    if (!$this->token) {
        log_message('error', 'Cannot register IPN: Missing token');
        return null;
    }

    log_message('info', 'Using token: ' . substr($this->token, 0, 20) . '...');

    $headers = [
        "Accept: application/json",
        "Content-Type: application/json",
        "Authorization: Bearer " . $this->token
    ];

    $data = [
        "url" => $ipn_url,
        "ipn_notification_type" => "POST"
    ];

    log_message('info', 'IPN Request Payload: ' . json_encode($data));
    log_message('info', 'IPN Endpoint: ' . $this->ipnRegistrationUrl);

    $ch = curl_init($this->ipnRegistrationUrl);

    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($data),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30
    ]);

    if (env('CI_ENVIRONMENT') !== 'production') {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error    = curl_error($ch);

    curl_close($ch);

    log_message('info', 'IPN HTTP Status Code: ' . $httpCode);
    log_message('info', 'IPN Raw Response: ' . $response);

    if ($error) {
        log_message('error', 'IPN CURL Error: ' . $error);
        return null;
    }

    if ($httpCode !== 200) {
        log_message('error', 'IPN API returned non-200 status');
        return null;
    }

    $result = json_decode($response, true);

    log_message('info', 'IPN Decoded Response: ' . json_encode($result));

    if (empty($result['ipn_id'])) {
        log_message('error', 'IPN Registration Failed - Missing ipn_id');
        return null;
    }

    log_message('info', '✅ IPN Registered Successfully: ' . $result['ipn_id']);
    log_message('info', '=== Pesapal IPN Registration END ===');

    return $result['ipn_id'];
}

    /**
     * 💳 SUBMIT ORDER
     */
    public function submitOrderRequest($orderData)
    {
        if (!$this->token) {
            log_message('error', 'Missing Pesapal token');
            return null;
        }

        $headers = [
            "Accept: application/json",
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->token
        ];

        $ch = curl_init($this->iframelink);

        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($orderData),
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);

        curl_close($ch);

        if ($error) {
            log_message('error', 'Pesapal Order CURL Error: ' . $error);
            return null;
        }

        if ($httpCode !== 200) {
            log_message('error', 'Pesapal Order API Error: ' . $response);
            return null;
        }

        return $response;
    }
}