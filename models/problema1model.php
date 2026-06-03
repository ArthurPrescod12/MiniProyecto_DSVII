<?php
class Problema1Model {

    public static function calcularMedia(array $numeros): float {
        $suma = array_sum($numeros);
        $cantidad = count($numeros);
        return $suma / $cantidad;
    }

    public static function calcularMinimo(array $numeros): float {
        return min($numeros); 
    }

    public static function calcularMaximo(array $numeros): float {
        return max($numeros);
    }

    public static function calcularDesviacion(array $numeros): float {
        $media = self::calcularMedia($numeros);
        $sumaDesviaciones = 0;

        foreach ($numeros as $numero) {
            $sumaDesviaciones += pow($numero - $media, 2);
        }

        return sqrt($sumaDesviaciones / (count($numeros) - 1)); 
    }
}