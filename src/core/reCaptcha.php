<?php

namespace src\core;

// Clase para manejar la validación de tokens reCAPTCHA.
class ReCaptcha
{

    // Método estático para verificar el token de reCAPTCHA.
    // Recibe el token generado en el cliente y la acción esperada.
    public static function verificarToken($token, $action)
    {
        // Obtiene la clave privada del entorno.
        $secretKey = $_ENV['RECAPTCHA_PRIVATE_KEY'];

        // Datos que serán enviados a la API de reCAPTCHA.
        $postData = array(
            'secret' => $secretKey, // Clave privada para autenticar la solicitud.
            'response' => $token    // Token generado en el cliente.
        );

        // Convierte los datos a un formato que pueda ser enviado por POST.
        $postFields = http_build_query($postData);

        // Inicializa una sesión cURL.
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify"); // URL de la API.
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); // Indica que se devolverá la respuesta como cadena.
        curl_setopt($curl, CURLOPT_POST, true);           // Especifica que se usará el método POST.
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postFields); // Datos que serán enviados en el cuerpo de la solicitud.

        // Ejecuta la solicitud y obtiene la respuesta.
        $response = curl_exec($curl);
        // Cierra la sesión cURL para liberar recursos.
        curl_close($curl);

        // Decodifica la respuesta JSON en un array asociativo.
        $responseArray = json_decode($response, true);

        // Valida que la respuesta sea exitosa, la acción coincida y la puntuación sea aceptable.
        if ($responseArray["success"] && $responseArray["action"] === $action && $responseArray["score"] >= 0.5) {
            return true; // Token válido.
        } else {
            return false; // Token inválido.
        }
    }
}


