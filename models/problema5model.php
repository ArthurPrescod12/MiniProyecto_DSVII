<?php
class Problema5Model {
    public static function clasificarEdad(int $edad): string {
        switch (true) {
            case ($edad >= 0  && $edad <= 12): return 'Niño';
            case ($edad >= 13 && $edad <= 17): return 'Adolescente';
            case ($edad >= 18 && $edad <= 64): return 'Adulto';
            case ($edad >= 65):                return 'Adulto Mayor';
            default:                           return 'Edad inválida';
        }
    }

    public static function procesarEdades(array $edades): array {
        $clasificaciones = [];
        $conteo = ['Niño' => 0, 'Adolescente' => 0, 'Adulto' => 0, 'Adulto Mayor' => 0];

        foreach ($edades as $edad) {
            $categoria = self::clasificarEdad((int)$edad);
            $clasificaciones[] = ['edad' => $edad, 'categoria' => $categoria];
            if (isset($conteo[$categoria])) {
                $conteo[$categoria]++;
            }
        }

        return [
            'clasificaciones' => $clasificaciones,
            'conteo'          => $conteo,
        ];
    }
}
