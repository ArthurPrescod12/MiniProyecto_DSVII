<?php
class Problema2Model {
    public static function calcularSuma(int $limite): int {
        $suma = 0;
        for ($i = 1; $i <= $limite; $i++) {
            $suma += $i;
        }
        return $suma;
    }
}
