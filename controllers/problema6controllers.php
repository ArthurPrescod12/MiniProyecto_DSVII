<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema6model.php';

$errores   = [];
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $presupuesto = Utilidades::sanitizarTexto(Utilidades::nvl($_POST['presupuesto'], ''));

    if (!Utilidades::validarNumero($presupuesto) || (float)$presupuesto <= 0) {
        $errores[] = 'El presupuesto debe ser un número mayor a cero.';
    } else {
        $resultado = [
            'total'       => Utilidades::sanitizarNumero($presupuesto),
            'distribucion'=> Problema6Model::calcularPresupuesto((float)$presupuesto),
        ];
    }
}

require_once __DIR__ . '/../views/problema6view.php';
