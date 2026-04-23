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

class UniversoMandatosExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    public $datos;

    public function __construct($datos)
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
            'Categoría',
            'Banco',
            'Convenio',
            'Identificador',
            'Cuenta',
            'Estado',
            'Acción',
            'Fecha Activación',
            'Estado Proceso',
            'Archivo Proceso',
            'Fecha Actualización',
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            ucwords($datos->categoria),
            $datos->banco_concentrador,
            $datos->convenio,
            $datos->identificador,
            $datos->cuenta,
            $datos->tipo_accion,
            $datos->estado,
            $datos->fecha_activacion,
            ucwords($datos->estado_proceso),
            $datos->novedades,
            $datos->updated_at,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'H' => 'dd-mm-yyyy',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 10,
            'C' => 15,
            'D' => 25,
            'E' => 30,
            'F' => 10,
            'G' => 10,
            'H' => 20,
            'I' => 20,
            'J' => 50,
            'K' => 20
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
