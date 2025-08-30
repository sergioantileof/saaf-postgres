<?php

namespace App\Exports;

use App\Models\Deuda;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;

class ExcelEmpresaExportar implements FromArray, WithColumnWidths, WithTitle
{
    protected $detalle;
    protected $titulo;

    public function __construct(array $detalle, $titulo = "")
    {
        $this->detalle = $detalle;
        $this->titulo = $titulo;
    }

    public function array(): array
    {
        return $this->detalle;
    }
    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 5, 
            'C' => 40, 
            'D' => 15, 
            'E' => 10 
        ];
    }

    public function title(): string
    {
        return $this->titulo;
    }
}