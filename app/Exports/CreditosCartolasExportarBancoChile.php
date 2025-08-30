<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use \Maatwebsite\Excel\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CreditosCartolasExportarBancoChile implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    private $filters;
    private $fileName = 'DetalleCreditosCartolas.xlsx';
    private $writeType = Excel::XLSX;
    public $creditos;
    public $titulo;

    public function __construct($creditos, $titulo)
    {
        $this->creditos = $creditos;
        $this->titulo = $titulo;
    }

    public function collection()
    {
        return $this->creditos;
    }

    //Agrega cabeceras

    public function headings(): array
    {

        return [
            [$this->titulo],
            [
            'Fecha',
            'Detalle Movimiento',
            'Cheque o Cargo',
            'Deposito o Abono',
            'Saldo',
            'Docto. Nro.',
            'Trn',
            'Caja',
            'Sucursal'
            ]
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            date("d-m-Y", strtotime($datos->fecha)),
            $datos->descripcion_movimiento,
            ($datos->cargo_abono == 'C') ? abs($datos->monto) : "0",
            ($datos->cargo_abono == 'A') ? abs($datos->monto) : "0",
            $datos->saldo,
            $datos->documento,
            "0",
            "0",
            strtoupper($datos->sucursal)
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => 'dd-mm-yyyy'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 55,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 12,
            'G' => 10,
            'H' => 10,
            'I' => 15
        ];
    }
/*
    public function drawings()
    {
        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
        //$drawing->setName('Recaudación Smart');
        //$drawing->setDescription('Recaudación Smart');
        //$drawing->setPath(public_path('img/logo/icons8-coins-64.png'));
        //$drawing->setHeight(90);
        //$drawing->setCoordinates('A1');

        return $drawing;
    }
*/
    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Detalle');
        //$sheet->mergeCells('A5:F5');
        //$sheet->setCellValue('I5', '=5+4');

        $sheet->getStyle('A2:I1')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A2:I'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }

}
