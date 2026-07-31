<?php

class SIIFAView {
    public function render($listaFacturas, $resultadoSeguimiento, $errorGlobal = null, $errorFormulario = null) {
        
        $opcionesFacturas = '<option value="">Seleccione una factura...</option>';
        if (!empty($listaFacturas) && is_array($listaFacturas)) {
            foreach ($listaFacturas as $factura) {
                $id = $factura->IdFactura ?? $factura->id ?? '';
                $numero = $factura->NumeroFactura ?? 'Sin número';
                $opcionesFacturas .= '<option value="' . $id . '">ID: ' . $id . ' - Factura #' . $numero . '</option>';
            }
        }

        $html = '<!DOCTYPE html>';
        $html .= '<html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>PRUEBA - API Manual</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
                .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                h1, h2 { color: #333; }
                .error { color: red; background: #fee; padding: 10px; border-radius: 4px; margin-bottom: 15px;}
                .success { color: green; background: #efe; padding: 10px; border-radius: 4px; margin-bottom: 15px;}
                pre { background: #eee; padding: 10px; border-radius: 4px; overflow-x: auto; }
                .form-group { margin-bottom: 15px; }
                label { display: block; font-weight: bold; margin-bottom: 5px; }
                input[type="text"], input[type="number"], select, textarea { 
                    width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; 
                }
                button { padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
                button:hover { background-color: #218838; }
            </style>
        </head>';

        $html .= '
        <body>
            <div class="container">
                <h1>Panel de Facturas y Glosas (SIIFA)</h1>';
                
                if($errorGlobal) {
                    $html .= '<div class="error">
                        <strong>Error Crítico:</strong> ' . htmlspecialchars($errorGlobal) . '
                    </div>';
                } else {
                    
                    if ($errorFormulario) {
                        $html .= '<div class="error"><p><strong>Error:</strong> ' . htmlspecialchars($errorFormulario) . '</p></div>';
                    }
                    
                    if ($resultadoSeguimiento) {
                        $html .= '<div class="success">
                            <p><strong>¡Seguimiento (Glosa) creado exitosamente!</strong></p>
                            <pre>' . print_r($resultadoSeguimiento, true) . '</pre>
                        </div>';
                    }
                    
                    $html .= '<h2>Crear Nuevo Seguimiento (Glosa)</h2>
                    <form method="POST" action="">
                        <input type="hidden" name="crear_seguimiento" value="1">
                        
                        <div class="form-group">
                            <label>Seleccionar Factura:</label>
                            <select name="idFactura" required>
                                ' . $opcionesFacturas . '
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tipo Código de Glosa:</label>
                            <input type="text" name="idSeguimientoTipoCodigoGlosa" value="GLOSA1" required>
                        </div>

                        <div class="form-group">
                            <label>Valor Glosa ($):</label>
                            <input type="number" step="0.01" name="valorGlosa" placeholder="Ej: 150000.50">
                        </div>

                        <div class="form-group">
                            <label>Código Interno (Opcional):</label>
                            <input type="text" name="codigoSeguimientoInterno" placeholder="Ej: GLOSA-2026-001">
                        </div>

                        <div class="form-group">
                            <label>Observación (Opcional):</label>
                            <textarea name="observacion" rows="3" placeholder="Motivo de la glosa..."></textarea>
                        </div>

                        <button type="submit">Crear Glosa Manualmente</button>
                    </form>
                    
                    <hr>
                    <h2>Datos Crudos - Facturas Disponibles</h2>';
                    
                    if (!empty($listaFacturas)) {
                        $html .= '<pre>' . print_r($listaFacturas, true) . '</pre>';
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