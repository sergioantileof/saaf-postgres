<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use \Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DebitosExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    private $filters;
    private $fileName = 'DetalleComparacion.xlsx';
    private $writeType = Excel::XLSX;
    public $debitos;

    public function __construct($debitos)
    {
        $this->debitos = $debitos;
    }

    public function collection(): Collection
    {
        return $this->debitos;

    }

    //Agrega cabeceras

    public function headings(): array
    {
        return [
            'Período',
            'Vencimiento',
            'Contrato',
            'Rut',
            'Razón Social',
            'Folio',
            'Total',
            'Tipo Documento',
            'Categoría',
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            $datos->periodo,
            $datos->vencimiento,
            $datos->contrato,
            $datos->rut,
            ucwords($datos->razon_social),
            $datos->folio_documento,
            $datos->total,
            ucwords($datos->tipo_documento),
            ucwords($datos->categoria),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'S' => 'dd-mm-yyyy'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 15,
            'C' => 15,
            'D' => 15,
            'E' => 50,
            'F' => 20,
            'G' => 15,
            'H' => 20,
            'I' => 20,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Detalle');
        //$sheet->mergeCells('A5:F5');
        //$sheet->setCellValue('I5', '=5+4');

        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A1:I'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }
}
