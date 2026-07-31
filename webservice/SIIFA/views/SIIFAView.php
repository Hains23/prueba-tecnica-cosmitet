<?php

class SIIFAView {
    public function render($facturas, $resultadoSeguimiento, $error = null) {
        $html = '<!DOCTYPE html>';
        $html .= '<html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>PRUEBA - API</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
                .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                h1, h2 { color: #333; }
                .error { color: red; background: #fee; padding: 10px; border-radius: 4px; }
                .success { color: green; background: #efe; padding: 10px; border-radius: 4px; }
                pre { background: #eee; padding: 10px; border-radius: 4px; overflow-x: auto; }
            </style>
        </head>';

        $html .= '
        <body>
            <div class="container">
                <h1>Panel de facturas (SIIFA)</h1>';
                
                if($error) {
                    $html .= '<div class="error">
                        <strong>Error:</strong> ' . htmlspecialchars($error) . '
                    </div>';
                } else {
                    $html .= '<h2>Estado del seguimiento automatico</h2>';
                    if ($resultadoSeguimiento) {
                        $html .= '<div class="success">
                            <p>Seguimiento creado para la factura</p>
                            <pre>' . print_r($resultadoSeguimiento, true) . '</pre>
                        </div>';
                    } else {
                        $html .= '<div class="error">
                            <p>No se pudo crear el seguimiento, es posible que no existan facturas</p>
                        </div>';
                    }
                    
                    $html .= '<hr>
                    <h2>Listado de facturas obtenidas</h2>';
                    
                    if (!empty($facturas)) {
                        $html .= '<pre>' . print_r($facturas, true) . '</pre>';
                    } else {
                        $html .= '<p>No se encontraron facturas</p>';
                    }
                }
                
        $html .= '</div>
        </body>
        </html>';
        
        echo $html;
    }
}