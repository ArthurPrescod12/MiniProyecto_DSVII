<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema8model.php';

$errores   = [];
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = Utilidades::sanitizarTexto(Utilidades::nvl($_POST['fecha'], ''));

    if (!Utilidades::validarFecha($fecha)) {
        $errores[] = 'Por favor ingresa una fecha válida.';
    } else {
        $estacion = Problema8Model::obtenerEstacion($fecha);
        $resultado = [
            'fecha'    => $fecha,
            'estacion' => $estacion,
            'imagen'   => Problema8Model::obtenerImagen($estacion),
        ];
    }
}

require_once __DIR__ . '/../views/problema8view.php';
