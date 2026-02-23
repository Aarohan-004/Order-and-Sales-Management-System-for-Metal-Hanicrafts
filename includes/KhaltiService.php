<?php
// includes/KhaltiService.php

class KhaltiService {
    private $secret_key;
    private $base_url;
    private $log_file;

    public function __construct($secret_key, $base_url) {
        $this->secret_key = trim($secret_key); // Ensure no whitespace
        $this->base_url = rtrim($base_url, '/') . '/'; // Ensure trailing slash
        $this->log_file = BASE_PATH . '/logs/khalti.log';
        if (!is_dir(BASE_PATH . '/logs')) {
            mkdir(BASE_PATH . '/logs', 0777, true);
        }
    }

    private function log($message, $data = null) {
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[$timestamp] $message";
        if ($data) {
            $log_entry .= ": " . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        }
        file_put_contents($this->log_file, $log_entry . PHP_EOL . "-------------------" . PHP_EOL, FILE_APPEND);
    }

    public function initiate($order_number, $amount_paisa, $customer_name, $customer_email, $customer_phone, $return_url, $website_url) {
        $data = [
            "return_url" => $return_url,
            "website_url" => $website_url,
            "amount" => (int)$amount_paisa, // CAST TO INT
            "purchase_order_id" => (string)$order_number,
            "purchase_order_name" => "Order " . $order_number,
            "customer_info" => [
                "name" => $customer_name,
                "email" => $customer_email,
                "phone" => (string)$customer_phone
            ]
        ];

        $this->log("Initiating Payment Request", [
            'endpoint' => $this->base_url . 'epayment/initiate/',
            'payload' => $data,
            'auth_header' => 'Key ' . substr($this->secret_key, 0, 8) . '...' // Masked
        ]);

        $response = $this->callApi('epayment/initiate/', $data);
        return $response;
    }

    public function verify($pidx) {
        $data = ['pidx' => trim($pidx)];

        $this->log("Verifying Transaction", [
            'endpoint' => $this->base_url . 'epayment/lookup/',
            'payload' => $data
        ]);

        $response = $this->callApi('epayment/lookup/', $data);
        return $response;
    }

    private function callApi($endpoint, $data) {
        $curl = curl_init();
        $json_payload = json_encode($data);
        
        $headers = array(
            'Authorization: Key ' . $this->secret_key,
            'Content-Type: application/json',
            'User-Agent: NepalDhalout/1.0'
        );

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $json_payload,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => false // Added for local XAMPP environments
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($err) {
            $this->log("CURL ERROR", ['error' => $err, 'code' => $http_code]);
            return ['error' => true, 'message' => $err];
        }

        $this->log("API RESPONSE (HTTP $http_code)", $response);

        $decoded = json_decode($response, true);
        if ($http_code !== 200) {
            return array_merge(['error' => true, 'status_code' => $http_code], $decoded ?: ['message' => $response]);
        }

        return $decoded;
    }
}
