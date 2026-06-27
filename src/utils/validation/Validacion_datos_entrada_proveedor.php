<?php

namespace src\utils\validation;

class Validacion_datos_entrada_proveedor
{
  /**
   * Obtiene las validaciones para los datos de entrada.
   *
   * @param string $nombre
   * @param string $apellidoP
   * @param string $apellidoM
   * @param string $nombre_empresa
   * @param string $telefono
   * @param string $email
   * @param int|null $id
   * @return array
   */
  public static function getValidaciones($nombre, $apellidoP, $apellidoM, $nombre_empresa, $email, $telefono, $id = null)
  {
    $validations = [
      'letras' => [
        'data' => [
          'nombre' => $nombre,
          'apellido paterno' => $apellidoP,
          'apellido materno' => $apellidoM
        ],
        'type' => 'letters_data',
        'variable' => 'nombre',
        'message' => 'Solo se permiten letras en'
      ],
      'longitud' => [
        'data' => [
          'nombre' => $nombre,
          'apellido paterno' => $apellidoP,
          'apellido materno' => $apellidoM
        ],
        'type' => 'length_data',
        'variable' => 'nombre',
        'message' => 'La longitud debe ser entre 3 y 15 caracteres en',
        'options' => ['min' => 3, 'max' => 15]
      ],
      'longitudEmpresa' => [
        'data' => $nombre_empresa,
        'type' => 'length',
        'variable' => 'nombre empresa',
        'message' => 'La longitud debe ser entre 6 y 35 caracteres en',
        'options' => ['min' => 6, 'max' => 35]
      ],
      'telefono' => [
        'data' => $telefono,
        'type' => 'phone_number',
        'message' => 'Ingrese un numero de teléfono valido de 10 digitos'
      ],
      'email' => [
        'data' => $email,
        'type' => 'email',
        'message' => 'Ingrese un email valido'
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
