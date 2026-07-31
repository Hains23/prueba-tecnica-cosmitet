<?php

session_start();

require_once __DIR__ . '/models/SIIFA.php';
require_once __DIR__ . '/controllers/SIIFAController.php';
require_once __DIR__ . '/views/SIIFAView.php';

$controller = new SIIFAController();
$controller->index();