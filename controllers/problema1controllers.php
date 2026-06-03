<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema1model.php';

$errores   = [];
$resultado = null;
$numeros   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($i = 1; $i <= 5; $i++) {
        $valor = Utilidades::nvl($_POST["num{$i}"], '');
        $valor = Utilidades::sanitizarTexto($valor);

        if (!Utilidades::validarNumero($valor)) {
            $errores[] = "El número {$i} no es válido.";
        } elseif ((float)$valor <= 0) {
            $errores[] = "El número {$i} debe ser positivo.";
        } else {
            $numeros[] = (float)$valor;
        }
    }

    if (empty($errores) && count($numeros) === 5) {
        $resultado = [
            'media'      => Utilidades::redondear(Problema1Model::calcularMedia($numeros)),
            'desviacion' => Utilidades::redondear(Problema1Model::calcularDesviacion($numeros)),
            'minimo'     => Problema1Model::calcularMinimo($numeros),
            'maximo'     => Problema1Model::calcularMaximo($numeros),
            'numeros'    => $numeros,
        ];
    }
}

require_once __DIR__ . '/../views/problema1view.php';
