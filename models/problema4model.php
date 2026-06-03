<?php
class Problema4Model {
    public static function calcularSumas(): array {
        $sumaPares   = 0;
        $sumaImpares = 0;

        for ($i = 1; $i <= 200; $i++) {
            if ($i % 2 === 0) {
                $sumaPares += $i;
            } else {
                $sumaImpares += $i;
            }
        }

        return [
            'sumaPares'   => $sumaPares,
            'sumaImpares' => $sumaImpares,
        ];
    }
}
