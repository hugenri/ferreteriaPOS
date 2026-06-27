<?php

namespace src\core;

/**

* Esta clase facilita la validación y procesamiento de datos de entrada, ayudando 
* a garantizar que los datos sean coherentes y seguros antes de su procesamiento 
*  en el controlador.

*/


class RequestValidator
{



    function __construct()
    {



    }

    //metodo para comprobar si hay datos enviados por POST
    function existPOST($params)
    { 

        foreach ($params as $param) {

            if (!isset($_POST[$param])) {

                return false;

            }
        }
        return true;
    }


      //metodo para comprobar si hay datos enviados por GET
    function existGET($params)
    {

        foreach ($params as $param) {

            if (!isset($_GET[$param])) {

                return false;

            }
        }
        return true;
    }


    //se accede al dato enviados a través del método GET

    function getGet($name)
    {

        return isset($_GET[$name]) ? $this->cleanseData($_GET[$name]) : null;
    }


    //se accede al dato enviados a través del método POST 
    function getPost($data_name)
    {

        return isset($_POST[$data_name]) ? $this->cleanseData($_POST[$data_name]) : null;

    }

    //Esta función se encarga de limpiar y purificar los datos enviados desde el cliente.
    function cleanseData($data)
    {

        if ($data !== null) {
            $data = trim($data);
            $data = stripslashes($data);  // Primero quita slashes
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8'); // Luego HTML escape
            return $data;
        } else {
            return null; // en caso de valor nulo 
        }

    }


}