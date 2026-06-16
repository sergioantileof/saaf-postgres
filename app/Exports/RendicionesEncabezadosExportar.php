<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RendicionesEncabezadosExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    public object $datos;

    public function __construct(object $datos)
    {
        $this->datos = $datos;
    }

    public function collection()
    {
        return $this->datos;

    }

    //Agrega cabeceras
    public function headings(): array
    {
        return [
            "Archivo",
            "Proceso",
            "Categoría",
            "Fecha",
            "Total",
            "Cantidad",
            "Fecha Carga",
            "Estado",
            "Usuario",
            "Creada",
            "Actualizada",
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            $datos->archivo,
            ucwords($datos->proceso),
            ucwords($datos->categoria),
            $datos->fecha,
            $datos->total,
            $datos->cantidad,
            $datos->fecha_carga,
            ucwords($datos->estado->titulo),
            ucwords($datos->user->name. ' ' . $datos->user->lastname),
            $datos->created_at,
            $datos->updated_at,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => 'dd-mm-yyyy',
            'G' => 'dd-mm-yyyy',
            'J' => 'dd-mm-yyyy',
            'K' => 'dd-mm-yyyy',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 40,
            'B' => 17,
            'C' => 17,
            'D' => 12,
            'E' => 15,
            'F' => 15,
            'G' => 20,
            'H' => 15,
            'I' => 20,
            'J' => 20,
            'K' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $colFinal = "K";
        $sheet->setTitle('Detalle');

        $sheet->getStyle('A1:'.$colFinal.'1')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A1:'.$colFinal.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }
}
