<?php
namespace src\utils\paginacion;

class PaginationData
{
    private $totalRegistros;
    private $registrosPorPagina;
    private $paginaActual;
    private $totalPaginas;
    private $offset;

    public function __construct($totalRegistros, $registrosPorPagina = 10, $paginaActual = 1)
    {
        $this->totalRegistros = (int) $totalRegistros;
        $this->registrosPorPagina = (int) $registrosPorPagina;
        $this->paginaActual = max(1, (int) $paginaActual);
        $this->totalPaginas = ceil($this->totalRegistros / $this->registrosPorPagina);
        $this->offset = ($this->paginaActual - 1) * $this->registrosPorPagina;
    }

    public function getOffset()
    {
        return $this->offset;
    }

    public function getLimit()
    {
        return $this->registrosPorPagina;
    }

    public function getTotalPaginas()
    {
        return $this->totalPaginas;
    }

    public function getPaginaActual()
    {
        return $this->paginaActual;
    }

    public function getTotalRegistros()
    {
        return $this->totalRegistros;
    }

    public function getRegistrosPorPagina()
    {
        return $this->registrosPorPagina;
    }

    public function hasPreviousPage()
    {
        return $this->paginaActual > 1;
    }

    public function hasNextPage()
    {
        return $this->paginaActual < $this->totalPaginas;
    }

    public function getPaginationData()
    {
        return [
            'pagina_actual' => $this->paginaActual,
            'total_paginas' => $this->totalPaginas,
            'total_registros' => $this->totalRegistros,
            'registros_por_pagina' => $this->registrosPorPagina,
            'tiene_anterior' => $this->hasPreviousPage(),
            'tiene_siguiente' => $this->hasNextPage(),
            'inicio' => $this->offset + 1,
            'fin' => min($this->offset + $this->registrosPorPagina, $this->totalRegistros)
        ];
    }
}
