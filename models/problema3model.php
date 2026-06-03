<?php
class Problema3Model {
    public static function generarMultiplos(int $n): array {
        $multiplos  = [];
        $desbordamiento = false;

        for ($i = 1; $i <= $n; $i++) {
            $valor = 4 * $i;
            if ($valor > PHP_INT_MAX || $valor < 0) {
                $desbordamiento = true;
                break;
            }
            $multiplos[] = $valor;
        }

        return [
            'multiplos'      => $multiplos,
            'desbordamiento' => $desbordamiento,
        ];
    }
}
