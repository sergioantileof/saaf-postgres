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
use \Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CreditosExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    private $filters;
    private $writeType = Excel::XLSX;
    public $datos;
    public $rangoPrimeraFila = 'A1:P1';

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
            'Rut',
            'Banco',
            'Cuenta',
            'Fecha',
            'Monto',
            'Glosa',
            'Documento',
            'Susursal',
            'Susursal 1',
            'Clasificación',
            'SLA',
            'SLA Estado',
            'Estado',
            'Usuario',
            'Fecha Rendición',
            'Nro Depósito',
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            $datos->rut,
            ucwords($datos->abreviado),
            $datos->cta_cte,
            $datos->fecha,
            $datos->monto,
            $datos->descripcion_movimiento,
            $datos->documento,
            ucwords($datos->sucursal),
            ucwords($datos->sucursal_1),
            ucwords($datos->clasificacion),
            $datos->sla,
            ucwords($datos->sla_estado),
            ucwords($datos->titulo),
            ucwords($datos->user->name.' '.$datos->user->lastname),
            $datos->fecha_rendicion,
            $datos->nro_deposito,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'I' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 18,
            'C' => 20,
            'D' => 12,
            'E' => 12,
            'F' => 30,
            'G' => 15,
            'H' => 25,
            'I' => 20,
            'J' => 25,
            'K' => 10,
            'L' => 12,
            'M' => 17,
            'N' => 20,
            'O' => 12,
            'P' => 25,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Detalle');

        $sheet->getStyle($this->rangoPrimeraFila)->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A1:P'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }
}
