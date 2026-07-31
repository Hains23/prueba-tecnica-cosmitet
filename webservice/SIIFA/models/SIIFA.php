<?php

class SIIFA {
    private $config;

    public function __construct($config) {
        $this->config = [
            'api_auth_url'  => 'https://siifa.sispropreprod.gov.co/siifaseg/Bl',
            'api_fact_url'  => 'https://siifa.sispropreprod.gov.co/siifafac/',
            'client_id'     => '',
            'client_secret' => ''
        ];
    }

    public function getToken() {
        $tiempoActual = time();

        if(isset($_SESSION['token']) && isset($_SESSION['token_expiration'])) {
            return $_SESSION['api_token'];
        }

        $payload = json_encode([
            'client_id' => $this->config['client_id'],
            'client_secret' => $this->config['client_secret']
        ]);

        $response = $this->ejecutarCurl('POST', $this->config['api_auth_url'], $payload);

        if (isset($response->access_token)) {
            $_SESSION['api_token'] = $response->access_token;
            $expiresIn = isset($response->expires_in) ? (int)$response->expires_in : 3600;
            $_SESSION['token_expires'] = $tiempoActual + $expiresIn;
            
            return $_SESSION['api_token'];
        }

        throw new Exception("No se pudo obtener token de acceso");
    }


    public function getFacturas($token) {
        $url = $this->config['api_fact_url'] . '/facturas';
        $payload = json_encode(['token' => $token]);
        return $this->ejecutarCurl('POST', $url, $payload);
    }

    private function ejecutarCurl($method, $url, $data = null, $payload = null) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $headers = ['Content-Type: application/json'];

        if($token) {
            $headers[] = 'Autorizacion: Bearer ' . $token;
        }

        if($method == 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            }
        }

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if($httpCode < 200 || $httpCode >= 300) {
            error_log("Error en la solicitud: " . curl_error($ch));
        }

        return json_decode($response);
    }
}