<?php
require_once __DIR__ . '/../utilities/Utilidades.php';
require_once __DIR__ . '/../models/problema7model.php';

$errores   = [];
$resultado = null;
$notas     = [];
$cantidad  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cantidad = Utilidades::sanitizarTexto(Utilidades::nvl($_POST['cantidad'], ''));

    if (!Utilidades::validarEnteroPositivo($cantidad) || (int)$cantidad < 2) {
        $errores[] = 'La cantidad de notas debe ser un número entero mayor o igual a 2.';
    } else {
        $cantidad = (int)$cantidad;
        $hayNotas = isset($_POST['nota1']);

        if ($hayNotas) {
            for ($i = 1; $i <= $cantidad; $i++) {
                $nota = Utilidades::sanitizarTexto(Utilidades::nvl($_POST["nota{$i}"], ''));
                if (!Utilidades::validarNumero($nota) || (float)$nota < 0 || (float)$nota > 100) {
                    $errores[] = "La nota {$i} debe ser un número entre 0 y 100.";
                } else {
                    $notas[] = (float)$nota;
                }
            }

            if (empty($errores)) {
                $resultado = Problema7Model::calcularEstadisticas($notas);
            }
        }
    }
}

require_once __DIR__ . '/../views/problema7view.php';
