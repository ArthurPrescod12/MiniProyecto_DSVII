<?php
class Utilidades {

    public static function validarNumero(mixed $valor): bool {
        return filter_var($valor, FILTER_VALIDATE_FLOAT) !== false;
    }

    public static function validarEnteroPositivo(mixed $valor): bool {
        return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }


    public static function validarRango(mixed $valor, int $min, int $max): bool {
        return filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $min, 'max_range' => $max]
        ]) !== false;
    }


    public static function validarFecha(string $fecha): bool {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha);
    }


    public static function validarEnLista(mixed $valor, array $listaPermitida): bool {
        return in_array($valor, $listaPermitida, true);
    }


    public static function sanitizarTexto(string $texto): string {
        return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
    }


    public static function sanitizarNumero(mixed $valor): float {
        return (float) filter_var($valor, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }


    public static function nvl(mixed &$var, mixed $default = ''): mixed {
        return isset($var) ? $var : $default;
    }


    public static function raizCuadrada(float $numero): float {
        return sqrt($numero);
    }


    public static function potencia(float $base, int $exponente): float {
        return pow($base, $exponente);
    }


    public static function redondear(float $numero, int $decimales = 2): float {
        return round($numero, $decimales);
    }


    public static function enlaceMenu(string $url = '../index.php', string $etiqueta = '← Volver al Menú'): string {
        $urlSegura = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        return "<a href=\"{$urlSegura}\" class=\"btn-menu\">{$etiqueta}</a>";
    }
}