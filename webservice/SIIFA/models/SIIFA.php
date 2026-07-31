<?php

class SIIFA {
    private $config;

    public function __construct($config = []) {
        $this->config = [
            'api_auth_url'  => 'https://siifa.sispropreprod.gov.co/siifaseg/api/Auth/login',
            'api_fact_url'  => 'https://siifa.sispropreprod.gov.co/siifafac',
            'userName'      => 'CC1113537603',
            'password'      => 'Temporal#26'
        ];
    }

    public function getToken() {
        $tiempoActual = time();

        if (isset($_SESSION['api_token']) && isset($_SESSION['token_expires']) && $_SESSION['token_expires'] > ($tiempoActual + 10)) {
            return $_SESSION['api_token'];
        }

        $payload = json_encode([
            'userName' => $this->config['userName'],
            'password' => $this->config['password']
        ]);

        $response = $this->ejecutarCurl('POST', $this->config['api_auth_url'], $payload);

        if (is_object($response)) {
            $token = $response->token ?? $response->access_token ?? null;
        } else {
            $token = null;
        }

        if ($token) {
            $_SESSION['api_token'] = $token;
            $expiresIn = isset($response->expires_in) ? (int)$response->expires_in : 3600;
            $_SESSION['token_expires'] = $tiempoActual + $expiresIn;
            return $_SESSION['api_token'];
        }

        throw new Exception("Error al autenticar con la API de Seguridad. Revisa las credenciales.");
    }

    public function getFacturas($token, $filtros = []) {        
        $queryParams = array_merge([
            'NumeroPagina' => 1,
            'RegistrosPorPagina' => 10
        ], $filtros);

        $queryString = http_build_query($queryParams);
        $url = $this->config['api_fact_url'] . '/api/Factura?' . $queryString;
        
        return $this->ejecutarCurl('GET', $url, null, $token);
    }

    public function crearSeguimiento($token, $facturaId, $datosSeguimiento) {
        $url = $this->config['api_fact_url'] . '/api/SeguimientoFacturaGlosa';
        $datosSeguimiento['idFactura'] = (int) $facturaId;
        $payload = json_encode($datosSeguimiento);        
        return $this->ejecutarCurl('POST', $url, $payload, $token);
    }

    private function ejecutarCurl($method, $url, $data = null, $token = null) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];
        
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            }
        }

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            error_log("Error HTTP: $httpCode - Respuesta: $response");
        }

        return json_decode($response);
    }
}