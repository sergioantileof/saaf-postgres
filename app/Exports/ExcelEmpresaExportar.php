<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ExcelEmpresaExportar implements FromArray, WithTitle, ShouldAutoSize, WithCustomStartCell
{
    protected $detalle;
    protected $titulo;
    protected $filaInicio;
    protected $columnaInicio;

    public function __construct(array $detalle, $titulo = "", $filaInicio = 1, $columnaInicio = 'A')
    {
        $this->detalle = $detalle;
        $this->titulo = $titulo;
        $this->filaInicio = (int)$filaInicio;
        $this->columnaInicio = (string)strtoupper($columnaInicio);
    }

    public function array(): array
    {
        return $this->detalle;
    }

    public function title(): string
    {
        return $this->titulo;
    }

    public function startCell(): string
    {
        return $this->columnaInicio . $this->filaInicio;
    }    
}