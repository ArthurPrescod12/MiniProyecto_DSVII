<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema9model.php';

$errores   = [];
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $base = Utilidades::sanitizarTexto(Utilidades::nvl($_POST['base'], ''));

    if (!Utilidades::validarRango($base, 1, 9)) {
        $errores[] = 'El número base debe ser un entero entre 1 y 9.';
    } else {
        $resultado = [
            'base'      => (int)$base,
            'potencias' => Problema9Model::generarPotencias((int)$base),
        ];
    }
}

require_once __DIR__ . '/../views/problema9view.php';
