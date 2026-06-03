<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema5model.php';

$errores   = [];
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edades = [];

    for ($i = 1; $i <= 5; $i++) {
        $val = Utilidades::sanitizarTexto(Utilidades::nvl($_POST["edad{$i}"], ''));

        if (!Utilidades::validarEnteroPositivo($val) || (int)$val > 120) {
            $errores[] = "La edad {$i} no es válida (debe ser entre 1 y 120).";
        } else {
            $edades[] = (int)$val;
        }
    }

    if (empty($errores)) {
        $resultado = Problema5Model::procesarEdades($edades);
    }
}

require_once __DIR__ . '/../views/problema5view.php';
