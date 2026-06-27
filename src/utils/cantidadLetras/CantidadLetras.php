<?php
namespace src\utils\cantidadLetras;

class CantidadLetras
{
    private static $unidades = [
        '',
        'UN',
        'DOS',
        'TRES',
        'CUATRO',
        'CINCO',
        'SEIS',
        'SIETE',
        'OCHO',
        'NUEVE',
        'DIEZ',
        'ONCE',
        'DOCE',
        'TRECE',
        'CATORCE',
        'QUINCE',
        'DIECISÉIS',
        'DIECISIETE',
        'DIECIOCHO',
        'DIECINUEVE',
        'VEINTE'
    ];

    private static $decenas = [
        'VEINTI',
        'TREINTA',
        'CUARENTA',
        'CINCUENTA',
        'SESENTA',
        'SETENTA',
        'OCHENTA',
        'NOVENTA',
        'CIEN'
    ];

    private static $centenas = [
        'CIENTO',
        'DOSCIENTOS',
        'TRESCIENTOS',
        'CUATROCIENTOS',
        'QUINIENTOS',
        'SEISCIENTOS',
        'SETECIENTOS',
        'OCHOCIENTOS',
        'NOVECIENTOS'
    ];

    /**
     * Convierte una cantidad numérica a su representación en letras.
     *
     * @param float $number El número a convertir.
     * @param string $moneda La moneda en la que se expresará la cantidad (por ejemplo, "PESOS").
     * @param string $centimos La unidad para la parte decimal (por ejemplo, "CENTAVOS").
     * @return string La cantidad convertida a texto.
     */
    public static function convertirA_Letras($number, $moneda = 'PESOS', $centimos = 'CENTAVOS')
    {
        // Si el número tiene comas, se eliminan
        if (is_string($number)) {
            $number = str_replace(',', '', $number);
        }

        // Si el número no es numérico, lanza una excepción
        if (!is_numeric($number)) {
            throw new \InvalidArgumentException('El valor proporcionado no es un número válido.');
        }

        $resultado = '';
        $decimales = '';

        // Manejo de números negativos
        if ($number < 0) {
            $resultado = 'MENOS ';
            $number = abs($number);
        }

        // Separar la parte entera y decimal
        $number_str = number_format($number, 2, '.', '');
        $parts = explode('.', $number_str);
        $entero = $parts[0];
        $decimal = $parts[1];

        // Convertir la parte entera
        if (intval($entero) > 0) {
            $resultado .= self::convertirEntero($entero) . " $moneda";
        } else {
            $resultado .= "CERO $moneda";
        }

        // Convertir la parte decimal
        if (intval($decimal) > 0) {
            $decimales = self::convertirEntero($decimal) . " $centimos";
            $resultado .= " CON $decimales";
        }

        return $resultado;
    }

    /**
     * Convierte un número entero a su representación en letras.
     *
     * @param int $number El número entero a convertir.
     * @return string El número convertido a letras.
     */
    private static function convertirEntero($number)
    {
        $output = '';

        // Si el número es 0, devolver "CERO"
        if ($number == 0) {
            return 'CERO';
        }

        // Si el número es menor que 20
        if ($number < 20) {
            return self::$unidades[$number];
        }

        // Si el número es menor que 100
        if ($number < 100) {
            $output = self::$decenas[intval($number / 10) - 2];
            if ($number % 10 > 0) {
                $output .= ' Y ' . self::$unidades[$number % 10];
            }
            return $output;
        }

        // Si el número es menor que 1000
        if ($number < 1000) {
            $output = self::$centenas[intval($number / 100) - 1];
            if ($number % 100 > 0) {
                $output .= ' ' . self::convertirEntero($number % 100);
            }
            return $output;
        }

        // Si el número es menor que 1 millón
        if ($number < 1000000) {
            $millar = intval($number / 1000);
            if ($millar == 1) {
                $output = 'MIL'; // Evita "UN MIL"
            } else {
                $output = self::convertirEntero($millar) . ' MIL';
            }
            if ($number % 1000 > 0) {
                $output .= ' ' . self::convertirEntero($number % 1000);
            }
            return $output;
        }

        // Si el número es menor que 1 billón
        if ($number < 1000000000) {
            $output = self::convertirEntero(intval($number / 1000000)) . ' MILLÓN';
            if ($number % 1000000 > 0) {
                $output .= ' ' . self::convertirEntero($number % 1000000);
            }
            return $output;
        }

        return $output;
    }
}
