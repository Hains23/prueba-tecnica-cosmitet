<?php

class SIIFAController {
    private $model;
    private $view;

    public function __construct() {
        $this->model = new SIIFA();
        $this->view = new SIIFAView();
    }

    public function index() {
        try {    
            $token = $this->model->getToken();
        
            $respuestaFacturas = $this->model->getFacturas($token);
            $listaFacturas = $respuestaFacturas->resultado ?? [];
            
            $resultadoSeguimiento = null;
            $errorFormulario = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_seguimiento'])) {
                $facturaId = $_POST['idFactura'] ?? null;
                
                if ($facturaId) {
                    $datosTracking = [
                        'idSeguimientoTipoCodigoGlosa' => $_POST['idSeguimientoTipoCodigoGlosa'] ?? 'GLOSA1',
                        'fechaFormulacion' => date('Y-m-d\TH:i:s\Z'),
                        'valorGlosa' => isset($_POST['valorGlosa']) ? (float)$_POST['valorGlosa'] : 0,
                        'observacion' => $_POST['observacion'] ?? '',
                        'codigoSeguimientoInterno' => $_POST['codigoSeguimientoInterno'] ?? ''
                    ];

                    $resultadoSeguimiento = $this->model->crearSeguimiento($token, $facturaId, $datosTracking);
                
                    if (isset($resultadoSeguimiento->status) && $resultadoSeguimiento->status >= 400) {
                        $errorFormulario = "Error de la API: " . json_encode($resultadoSeguimiento);
                        $resultadoSeguimiento = null;
                    }
                } else {
                    $errorFormulario = "Debe seleccionar una factura.";
                }
            }

            $this->view->render($listaFacturas, $resultadoSeguimiento, null, $errorFormulario);

        } catch (Exception $e) {
            $this->view->render([], null, $e->getMessage());
        }
    }
}