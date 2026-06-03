<?php
class Problema8Model {
    public static function obtenerEstacion(string $fecha): string {
        $mes = (int) date('m', strtotime($fecha));
        $dia = (int) date('d', strtotime($fecha));

        $mmdd = $mes * 100 + $dia;

        switch (true) {
            case ($mmdd >= 1221 || $mmdd <= 320): return 'Verano';
            case ($mmdd >= 321  && $mmdd <= 621): return 'Otoño';
            case ($mmdd >= 622  && $mmdd <= 922): return 'Invierno';
            case ($mmdd >= 923  && $mmdd <= 1220): return 'Primavera';
            default: return 'Desconocida';
        }
    }

    public static function obtenerImagen(string $estacion): string {
        $BaseURL = '/MiniProyecto1/assets/img/';
        $imagenes = [
            'Verano'    => $BaseURL . 'verano.jpg',
            'Otoño'     => $BaseURL . 'otono.jpg',
            'Invierno'  => $BaseURL . 'invierno.jpg',
            'Primavera' => $BaseURL . 'primavera.jpg',
        ];
        return $imagenes[$estacion] ?? '';
    }
}
