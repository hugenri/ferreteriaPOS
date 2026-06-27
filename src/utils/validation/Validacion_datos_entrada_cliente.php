<?php

namespace src\utils\validation;

class Validacion_datos_entrada_cliente
{
  /**
   * Obtiene las validaciones para los datos de entrada.
   *
   * @param string $nombre
   * @param string $apellidoP
   * @param string $apellidoM
   * @param string $perfil
   * @param string $email
   * @param int|null $id
   * @return array
   */
  public static function getValidaciones(
    $nombre,
    $apellidoP,
    $apellidoM,
    $calle,
    $colonia,
    $numero,
    $cp,
    $municipio,
    $estado,
    $telefono,
    $email,
    $rfc,
    $id = null
  ) {
    $validations = [
      'letras' => [
        'data' => [
          'nombrre' => $nombre,
          'apellido paterno' => $apellidoP,
          'apellido materno' => $apellidoM,
          'ciudad' => $municipio,
          'estado' => $estado
        ],
        'type' => 'letters_data',
        'message' => 'Solo se permiten letras en'
      ],
      'longitud' => [
        'data' => [
          'nombrre' => $nombre,
          'apellido_paterno' => $apellidoP,
          'apellido_materno' => $apellidoM
        ],
        'type' => 'length_data',
        'message' => 'La longitud debe ser entre 3 y 17 caracteres en',
        'options' => ['min' => 3, 'max' => 17]
      ],
      'longitudEstado' => [
        'data' => ['ciudad' => $municipio, 'estado' => $estado, 'calle' => $calle, 'colonia' => $colonia],
        'type' => 'length_data',
        'variable' => 'nombre',
        'message' => 'La longitud debe ser entre 4 y 30 caracteres en',
        'options' => ['min' => 4, 'max' => 30]
      ],
      'numerosEnteros' => [
        'data' => ['cp' => $cp, 'numero' => $numero],
        'type' => 'numbers_data',
        'message' => 'Ingrese un numero entero en'
      ],
      'telefono' => [
        'data' => $telefono,
        'type' => 'phone_number',
        'message' => 'Ingrese un numero de telefono valido de 10 digitos'
      ],
      'email' => [
        'data' => $email,
        'type' => 'email',
        'message' => 'Ingrese un email válido'
      ],
      'rfc' => [
        'data' => $rfc,
        'type' => 'rfc',
        'message' => 'El RFC es inválido',
        'variable' => 'RFC'
      ],
      'numeroEntero' => !empty($id) ? [
        'data' => $id,
        'type' => 'number',
        'variable' => 'id_cliente',
        'message' => 'Ingrese un número entero en'
      ] : null,
    ];

    // Filtrar validaciones nulas
    return array_filter($validations);
  }
}
