<?php

namespace src\utils\validation;

class Validacion_datos_entrada_producto
{
    /**
     * Obtiene las validaciones para los datos de entrada.
     *
     * @param string $nombre
     * @param string $descripcion
     * @param int $codigo
     * @param int $idSubcategoria
     * @return array
     */
    public static function getValidaciones($nombre, $descripcion, $codigo, $idSubcategoria, $unidadMedida, $id = null)
    {
        $validations = [

            'longitud' => [
                'data' => $nombre,
                'type' => 'length',
                'variable' => 'nombre',
                'message' => 'La longitud debe ser entre 10 y 50 caracteres en',
                'options' => ['min' => 10, 'max' => 50]
            ],
            'longitudDescripcion' => [
                'data' => $descripcion,
                'type' => 'length',
                'variable' => 'descripcion',
                'message' => 'La longitud debe ser entre 10 y 150 caracteres en',
                'options' => ['min' => 10, 'max' => 150]
            ],

            'subcategoria' => [
                'data' => $idSubcategoria,
                'type' => 'number',
                'variable' => 'subcategoria',
                'message' => 'Ingrese un numero entero en'
            ],
            'codigo' => [
                'data' => $codigo,
                'type' => 'number',
                'variable' => 'codigo',
                'message' => 'Ingrese un codigo valido en'
            ],
            'unidad_medida' => [
                'data' => $unidadMedida,
                'type' => 'number',
                'variable' => 'unidad medida',
                'message' => 'Ingrese un dato en'
            ],
            'numeroEntero' => !empty($id) ? [
                'data' => $id,
                'type' => 'number',
                'variable' => 'id_producto',
                'message' => 'Ingrese un número entero en'
            ] : null,
        ];

        // Filtrar validaciones nulas
        return array_filter($validations);
    }
}
