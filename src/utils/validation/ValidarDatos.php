<?php

namespace src\utils\validation;

use src\core\Seguridad;
use src\utils\response\Respuesta_json_encode;

class ValidarDatos
{

    public static function validar($validations)
    {

        // Verificar entradas POST
        $verificar = Seguridad::verificarEntradas();
        if ($verificar['safe'] === false) {
            Respuesta_json_encode::enviarRespuesta(false, "Se detecto una violación a la seguridad");

            return;

        }

        foreach ($validations as $field => $validation) {
            $data = $validation['data'];
            $data_name = $validation['variable'] ?? $field; // Usa la clave del campo si no se proporciona 'variable'
            $type = $validation['type'];
            $message = $validation['message'];
            $options = $validation['options'] ?? [];

            switch ($type) {
                case 'letters':
                    $text = str_replace(" ", "", $data);
                    if (preg_match("/^[\p{L}\s]+$/u", $text) !== 1) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'letters_data':
                    foreach ($data as $key => $value) {
                        if (preg_match("/^[\p{L}\s]+$/u", $value) !== 1) {
                            $mensaje_respuesta = $message . ': ' . $key;
                            Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                        }
                    }
                    break;

                case 'number':
                    if (preg_match("/^[0-9]+$/", $data) !== 1) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'float':
                    if (preg_match("/^[0-9]+(?:\.[0-9]+)?$/", $data) !== 1) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'float_data':
                    foreach ($data as $key => $value) {
                        if (preg_match("/^[0-9]+(?:\.[0-9]+)?$/", $value) !== 1) {
                            $mensaje_respuesta = $message . ': ' . $key;
                            Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                        }
                    }
                    break;

                case 'numbers_data':
                    foreach ($data as $key => $value) {
                        if (preg_match("/^[0-9]+$/", $value) !== 1) {
                            $mensaje_respuesta = $message . ': ' . $key;
                            Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                        }
                    }
                    break;

                case 'length':
                    $minLength = $options['min'] ?? 0;
                    $maxLength = $options['max'] ?? PHP_INT_MAX;
                    $length = strlen($data);
                    if ($length < $minLength || $length > $maxLength) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'length_data':
                    $minLength = $options['min'] ?? 0;
                    $maxLength = $options['max'] ?? PHP_INT_MAX;
                    foreach ($data as $key => $value) {
                        $length = strlen($value);
                        if ($length < $minLength || $length > $maxLength) {
                            $mensaje_respuesta = $message . ': ' . $key;
                            Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                        }
                    }
                    break;

                case 'phone_number':
                    // Verificar si el número contiene solo dígitos
                    if (!preg_match('/^\d+$/', $data)) {
                        $mensaje_respuesta = $message . ': ' . $data . ' debe contener solo dígitos';
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                        return; // Salir de la función para evitar continuar con el procesamiento
                    }

                    // Verificar si el número tiene exactamente 10 dígitos
                    if (strlen($data) !== 10) {
                        $mensaje_respuesta = $message . ': ' . $data;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                        return; // Salir de la función para evitar continuar con el procesamiento
                    }

                    break;

                case 'email':
                    if (!filter_var($data, FILTER_VALIDATE_EMAIL)) {
                        $mensaje_respuesta = $message . ': ' . $data;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'format_password':
                    $min = $options['min'] ?? 8;
                    $max = $options['max'] ?? 16;
                    $validLength = strlen($data) >= $min && strlen($data) <= $max;
                    $hasLowerCase = preg_match('/[a-z]/', $data);
                    $hasUpperCase = preg_match('/[A-Z]/', $data);
                    $hasDigit = preg_match('/\d/', $data);
                    $hasSpecialChar = preg_match('/[^\w\s]/', $data);

                    if (!($validLength && $hasLowerCase && $hasUpperCase && $hasDigit && $hasSpecialChar)) {
                        $mensaje_respuesta = $message . ': ' . $data;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'compare_strings':
                    if ($data !== $options['compareTo']) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'date_mysql':
                    $dateObj = \DateTime::createFromFormat('Y-m-d', $data);
                    if (!$dateObj || $dateObj->format('Y-m-d') !== $data) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                case 'rfc':
                    $rfc = strtoupper(trim($data));

                    // Regex oficial aproximado para RFC (persona física y moral)
                    if (!preg_match('/^[A-ZÑ&]{3,4}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[1-2][0-9]|3[0-1])[A-Z0-9]{3}$/', $rfc)) {
                        $mensaje_respuesta = $message . ': ' . $data_name;
                        Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    }
                    break;

                default:
                    $mensaje_respuesta = 'Unknown validation type for field ' . $field;
                    Respuesta_json_encode::enviarRespuesta(false, $mensaje_respuesta);
                    break;
            }
        }

        return array('exito' => true);
    }



    public static function validarDatosNoVacios($datos)
    {
        foreach ($datos as $dato) {
            if (!isset($dato) || empty($dato)) {
                return false;
            }
        }
        return true;
    }


}

