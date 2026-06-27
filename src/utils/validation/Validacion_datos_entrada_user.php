<?php

namespace src\utils\validation;

class Validacion_datos_entrada_user {
    /**
     * Obtiene las validaciones para los datos de entrada.
     *
     * @param string $nombre
     * @param string $apellidoP
     * @param string $apellidoM
     * @param string $perfil
     * @param string $password
     * @param string $email
     * @param int|null $id
     * @return array
     */
    public static function getValidaciones($nombre, $apellidoP, $apellidoM, $perfil, $email, $password = null, $id = null) {
        $validations = [
            'letras' => [
                'data' => ['nombre' => $nombre, 'apellidoP' => $apellidoP, 'apellidoM' => $apellidoM, 'perfil' => $perfil],
                'type' => 'letters_data',
                'message' => 'Solo se permiten letras en'
            ],
            // Validación de contraseña solo si no está vacía
            'password' => !empty($password) ? [
                'data' => $password,
                'type' => 'format_password',
                'message' => 'La contraseña no cumple con los requisitos',
                'options' => ['min' => 8, 'max' => 16]
            ] : null,
            'longitudes' => [
                'data' => ['nombre' => $nombre, 'apellidoP' => $apellidoP, 'apellidoM' => $apellidoM],
                'type' => 'length_data',
                'message' => 'La longitud debe ser entre 3 y 20 caracteres en',
                'options' => ['min' => 3, 'max' => 20]
            ],
            'longitud_perfil' => [
                'data' => $perfil,
                'type' => 'length',
                'variable' => 'perfil',
                'message' => 'La longitud debe ser entre 4 y 13 caracteres en',
                'options' => ['min' => 4, 'max' => 13]
            ],
            'email' => [
                'data' => $email,
                'type' => 'email',
                'message' => 'Ingrese un email válido'
            ],
            'numeroEntero' => !empty($id) ? [ 
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_proveedor',
                'message' => 'Ingrese un número entero en'
            ] : null,
        ];

        // Filtrar validaciones nulas
        return array_filter($validations);
    }
}
