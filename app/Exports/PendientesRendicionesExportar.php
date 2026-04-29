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

class PendientesRendicionesExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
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
            "Id", 
            "Rut",
            "Transacción Código",
            "Transacción Código 2",
            "Fecha Pago",
            "Fecha Validada",
            "Código Autorización",
            "Total"
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            $datos->id,
            $datos->rut,
            $datos->transaccion_codigo,
            $datos->transaccion_codigo_2,
            $datos->pago_fecha,
            $datos->fecha_validada,
            $datos->codigo_autorizacion,
            $datos->monto,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => 'dd-mm-yyyy',
            'F' => 'dd-mm-yyyy',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 15,
            'C' => 50,
            'D' => 20,
            'E' => 15,
            'F' => 20,
            'G' => 20,
            'H' => 15
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $colFinal = "H";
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
