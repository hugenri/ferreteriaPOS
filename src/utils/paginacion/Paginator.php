<?php
namespace src\utils\paginacion;

use src\core\BaseModel;
use src\core\Seguridad;

class Paginator extends BaseModel
{
    private $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function paginate($columns, $table, $idColumn, $joins = "", $whereExtra = [], $extraColumns = [])
    {
        //verificar entradas antes de cualquier procesamiento
        $seguridad = Seguridad::verificarEntradas();
        if (!$seguridad['safe']) {

            //Retornar respuesta, no continuar el flujo
            return [
                'totalRegistros' => 0,
                'totalFiltro' => 0,
                'resultado' => [],
                'paginacion' => '',
                'registrosPorPagina' => 5,
                'pagina' => 1,
                'totalPaginas' => 0,
                'inicioRegistro' => 0,
                'finRegistro' => 0
            ];
        }


        $params = [];
        $campo = $this->request->getPost('campo') ?? null;
        $orderCol = $this->request->getPost('orderCol') ?? 0;
        $pagina = $this->request->getPost('pagina') ?? 1;
        $limit = $this->request->getPost('registros') ?? 10;

        //Validar orderType
        $orderType = strtoupper($this->request->getPost('orderType') ?? 'ASC');
        $orderType = in_array($orderType, ['ASC', 'DESC']) ? $orderType : 'ASC';



        // Guardar la búsqueda anterior en la sesión
        $busquedaAnterior = $_SESSION['busqueda_anterior'] ?? null;

        // Comparar la búsqueda actual con la anterior
        if ($campo !== $busquedaAnterior) {
            // Si la búsqueda cambió, resetear la página a 1
            $pagina = 1;
            // Actualizar la búsqueda anterior en la sesión
            $_SESSION['busqueda_anterior'] = $campo;
        }

        // Construcción de la cláusula WHERE
        $where = '';
        if ($campo !== null) {
            $whereClauses = [];
            foreach ($columns as $index => $column) {
                $columnWithoutAlias = explode(' AS ', $column)[0]; // Remover alias si existe
                $paramName = ":campo{$index}";
                $whereClauses[] = "$columnWithoutAlias LIKE $paramName";
                $params[$paramName] = '%' . $campo . '%';
            }
            $where = "WHERE (" . implode(' OR ', $whereClauses) . ")";
        }


        if (is_array($whereExtra) && !empty($whereExtra)) {
            // Une las condiciones con 'AND' y las agrega al WHERE
            $where .= ($where ? " AND " : "WHERE ") . implode(" AND ", $whereExtra);
        }

        // Paginación
        $inicio = ($pagina - 1) * $limit;
        $sLimit = "LIMIT $inicio , $limit";

        // Ordenamiento
        $split_data = explode('.', $columns[intval($orderCol)]);

        // Asignar el valor correspondiente
        $order_colum = isset($split_data[1]) ? (string) $split_data[1] : (string) $split_data[0];

        // Construcción de ORDER BY
        $sOrder = "ORDER BY " . $order_colum . " " . $orderType;

        // Agregar columnas extras a la consulta
        $allColumns = array_merge($columns, $extraColumns);

        // Consulta principal
        $sql = "SELECT " . implode(", ", $allColumns) . "
                FROM $table
                $joins
                $where
                $sOrder
                $sLimit";

        $resultados = $this->executeQuery($sql, $params, 'fetchAll');

        // CORRECCIÓN: Validar que $resultados no sea null
        if ($resultados === null || $resultados === false) {
            $resultados = [];
        }

        // Total de registros filtrados
        $sqlFiltro = "SELECT COUNT($idColumn) as totalFiltro FROM $table $joins $where";
        $resFiltro = $this->executeQuery($sqlFiltro, $params, 'fetch');
        $totalFiltro = $resFiltro['totalFiltro'] ?? 0;

        // Total de registros sin filtros
        $sqlTotal = "SELECT COUNT($idColumn) as total FROM $table $joins";
        $resTotal = $this->executeQuery($sqlTotal, [], 'fetch');
        $totalRegistros = $resTotal['total'] ?? 0;

        list($inicioRegistro, $finRegistro, $totalPaginas) = $this->calcularRangoRegistros($pagina, $limit, $totalFiltro, $resultados);

        return [
            'totalRegistros' => $totalRegistros,
            'totalFiltro' => $totalFiltro,
            'resultado' => $resultados,
            'paginacion' => '',
            'registrosPorPagina' => $limit,
            'pagina' => $pagina,
            'totalPaginas' => $totalPaginas,
            'inicioRegistro' => $inicioRegistro,
            'finRegistro' => $finRegistro
        ];
    }

    private function calcularRangoRegistros($pagina, $limit, $totalFiltro, $resultados)
    {
        //Validar que $resultados sea un array
        if (!is_array($resultados)) {
            $resultados = [];
        }

        $inicioRegistro = ($pagina - 1) * $limit + 1;
        $finRegistro = $inicioRegistro + count($resultados) - 1;

        // Si esta en la última página y no es una página completa
        if ($pagina == ceil($totalFiltro / $limit) && $totalFiltro % $limit !== 0) {
            $finRegistro = $inicioRegistro + ($totalFiltro % $limit) - 1;
        }

        // Calcular total de páginas
        $totalPaginas = $totalFiltro > 0 ? ceil($totalFiltro / $limit) : 0;

        return [$inicioRegistro, $finRegistro, $totalPaginas];
    }
}