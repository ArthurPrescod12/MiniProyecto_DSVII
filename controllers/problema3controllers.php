<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema3model.php';

$errores   = [];
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = Utilidades::sanitizarTexto(Utilidades::nvl($_POST['n'], ''));

    if (!Utilidades::validarEnteroPositivo($n)) {
        $errores[] = 'Por favor ingresa un número entero positivo.';
    } else {
        $resultado = Problema3Model::generarMultiplos((int)$n);
    }
}

require_once __DIR__ . '/../views/problema3view.php';
