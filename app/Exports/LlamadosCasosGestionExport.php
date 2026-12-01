<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class LlamadosCasosGestionExport implements FromCollection, WithColumnWidths, WithMapping, WithHeadings
{
    use Exportable;

    public object $datos;

    public function __construct(object $datos)
    {
        $this->datos = $datos;
    }

    public function collection(): Collection
    {
        return $this->datos;
    }

    public function headings(): array
    {

    
        return [
            'Cliente',
            'Póliza',
            'Rut',
            'Total',
            'Fecha Vencimiento',
            'Medio de Pago',
            'Estado',
            'Motivo',
            'Nómina',
            'Subnómina',
        ];
    }

    public function map($datos): array
    {
        return [
            ucwords($datos->razon_social),
            $datos->poliza,
            $datos->rut."-".strtoupper($datos->dv),
            $datos->total,
            $datos->fecha_cargo,
            ucwords($datos->agrupador_1),
            ucwords($datos->estado),
            ucwords($datos->motivo),
            ucwords($datos->nomina->titulo),
            ucwords($datos->subnomina->periodo . ' ' . $datos->nomina->archivo),
        ];
    }


    public function columnWidths(): array
    {

        return [
            'A' => 40,
            'B' => 12,
            'C' => 12,
            'D' => 10,
            'E' => 12,
            'F' => 20,
            'G' => 20,
            'H' => 25,
            'I' => 40,
            'J' => 45,
        ];
    }

}
