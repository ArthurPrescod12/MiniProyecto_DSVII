<?php
class Problema9Model {
    public static function generarPotencias(int $base): array {
        $potencias = [];
        for ($exp = 1; $exp <= 15; $exp++) {
            $potencias[] = [
                'exponente'  => $exp,
                'resultado'  => Utilidades::potencia($base, $exp),
                'expresion'  => "{$base}^{$exp}",
            ];
        }
        return $potencias;
    }
}
