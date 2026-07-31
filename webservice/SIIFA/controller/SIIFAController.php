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
            $data = $this->model->getToken();
            $facturas = $this->model->getFacturas($token);

            $resultadoSeguimiento = null;
            if(!empty($facturas) && is_array($facturas) && isset($facturas[0]->id)) {
                $facturasSeleccionadas = $facturas[0]->id;
                $datosTracking = [
                    'estado' => 'EN_REVISION',
                    'comentario' => 'Seguimiento creado automáticamente.',
                    'fecha' => date('Y-m-d\TH:i:s\Z')
                ];
            }
            $this->view->render($facturas, $resultadoSeguimiento);
        } catch (Exception $e) {
            $this->view->renderError($e->getMessage());
        }
    }
}
