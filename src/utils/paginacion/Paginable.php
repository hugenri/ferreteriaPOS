<?php
namespace src\utils\paginacion;

use src\utils\paginacion\PaginationData;
use src\core\BaseModel;

class Paginable extends BaseModel
{
    /**
     * Ejecuta una consulta con paginación
     */
    public function executeQueryWithPagination($sql, $params = [], $registrosPorPagina = 10, $paginaActual = 1)
    {
        // 1. Contar total de registros
        $countSql = "SELECT COUNT(*) as total FROM (" . $sql . ") as count_query";
        $totalResult = $this->executeQuery($countSql, $params, 'fetch');
        $totalRegistros = $totalResult['total'] ?? 0;

        // 2. Crear paginador
        $paginator = new PaginationData($totalRegistros, $registrosPorPagina, $paginaActual);

        // 3. Agregar LIMIT y OFFSET a la consulta
        $sql .= " LIMIT " . $paginator->getLimit() . " OFFSET " . $paginator->getOffset();

        // 4. Ejecutar consulta con paginación
        $data = $this->executeQuery($sql, $params, 'fetchAll');

        // 5. Retornar datos con información de paginación
        return [
            'data' => $data,
            'pagination' => $paginator->getPaginationData()
        ];
    }
}