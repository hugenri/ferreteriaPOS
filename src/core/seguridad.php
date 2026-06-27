<?php

namespace src\core;

class Seguridad
{
    // Función para detectar posibles inyecciones SQL
    public static function detectarInyeccionSQL($dato)
    {
        $patrones = [
            // Bypass booleano
            '/\bor\s+\'?\d+\'?\s*=\s*\'?\d+\'?/i',
            '/\band\s+\'?\d+\'?\s*=\s*\'?\d+\'?/i',

            // Union select
            '/\bunion\s+select\b/i',

            // Sentencias completas con dos cláusulas
            '/\b(select|update|delete|drop)\b.*\b(from|where|into|table)\b/is',

            //patrones: UPDATE ... SET, INSERT ... VALUES, etc.
            '/\bupdate\s+\w+\s+set\b/is',      // UPDATE tabla SET ...
            '/\binsert\s+into\s+\w+\s+values\b/is', // INSERT INTO tabla VALUES ...
            '/\bdelete\s+from\s+\w+/is'        // DELETE FROM tabla
        ];

        foreach ($patrones as $patron) {
            if (preg_match($patron, $dato)) {
                return true;
            }
        }
        return false;

    }

    // Función para detectar código JavaScript
    public static function detectarXSS($dato)
    {
        //quita espacios extra, convierte a minúsculas para facilitar coincidencias
        $normalizada = preg_replace('/\s+/', ' ', strtolower($dato));

        // Patrones comunes de XSS
        $patrones = [
            '/<script/i',
            '/<svg.*?on\w+\s*=/i',
            '/<img.*?on\w+\s*=/i',
            '/<iframe/i',
            '/javascript\s*:/i',
            '/vbscript\s*:/i',
            '/on(load|error|click|mouseover|submit)\s*=/i',
            '/<\w+\s+.*?(on\w+\s*=|javascript:)/i'
        ];

        foreach ($patrones as $patron) {
            if (preg_match($patron, $normalizada)) {
                return true;
            }
        }
        return false;
    }

    // Función para verificar las entradas
    public static function verificarEntradas()
    {

        // Verificar  POST
        foreach ($_POST as $key => $value) {

            // Asegurar que todo se evalúe como texto
            $value = (string) $value;
            if (self::detectarInyeccionSQL($value)) {
                // Mensaje al usuario si se detecta una posible inyección SQL
                $respuesta = ['safe' => false, 'mensaje' => "Error: sql"];

                return $respuesta;
            }
            if (self::detectarXSS($value)) {
                // Mensaje al usuario si se detecta código JavaScript
                $respuesta = ['safe' => false, 'mensaje' => "Error: javascript"];

                return $respuesta;
            }
        }

        return ['safe' => true];

    }
}

