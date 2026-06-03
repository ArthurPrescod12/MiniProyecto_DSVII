<?php
class Problema6Model {

    private static array $areas = [
        'Ginecología'   => 0.40,
        'Traumatología' => 0.35,
        'Pediatría'     => 0.25,
    ];

    public static function calcularPresupuesto(float $total): array {
        $resultado = [];
        foreach (self::$areas as $area => $porcentaje) {
            $resultado[] = [
                'area'       => $area,
                'porcentaje' => $porcentaje * 100,
                'monto'      => $total * $porcentaje,
            ];
        }
        return $resultado;
    }

    public static function obtenerAreas(): array {
        return self::$areas;
    }
}
