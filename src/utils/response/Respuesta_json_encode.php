<?php

namespace src\utils\response;

class Respuesta_json_encode
{
    private function __construct()
    {
    }

    //funcion estática para enviar una respuesta de error
    public static function enviarRespuesta($bool, $mensaje)
    {
        $respuesta = array('exito' => $bool, 'mensaje' => $mensaje);
        header('Content-Type: application/json');
        echo json_encode($respuesta);
        die();
    }

    // funcion de instancia para enviar cualquier tipo de respuesta
    public function regresarRespuesta($response)
    {
        header('Content-Type: application/json');
        echo json_encode($response);
        die();
    }
}

