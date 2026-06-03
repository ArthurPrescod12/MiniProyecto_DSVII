<?php
class Problema7Model {

    public static function calcularEstadisticas(array $notas): array {
        $n       = count($notas);
        $suma    = 0;
        $minimo  = PHP_INT_MAX;
        $maximo  = PHP_INT_MIN;

        foreach ($notas as $nota) {
            $suma += $nota;
            if ($nota < $minimo) $minimo = $nota;
            if ($nota > $maximo) $maximo = $nota;
        }

        $promedio = $suma / $n;
        
        $sumaDesv = 0;
        foreach ($notas as $nota) {
            $sumaDesv += pow($nota - $promedio, 2);
        }
        $desviacion = sqrt($sumaDesv / ($n - 1));

        return [
            'promedio'   => round($promedio,   2),
            'desviacion' => round($desviacion, 2),
            'minimo'     => $minimo,
            'maximo'     => $maximo,
            'cantidad'   => $n,
        ];
    }
}
