<?php

namespace App\Exports;

use App\Models\Deuda;
use App\Models\DeudaAuditoria;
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

class CreditosCartolasExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    private $filters;
    private $fileName = 'DetalleCreditosCartolas.xlsx';
    private $writeType = Excel::XLSX;
    public $creditos;

    public function __construct($creditos)
    {
        $this->creditos = $creditos;
    }

    public function collection()
    {
        return $this->creditos;
    }

    //Agrega cabeceras

    public function headings(): array
    {
        return [
            'Cuenta',
            'Glosa',
            'Fecha',
            'Monto',
            'Sucursal',
            'Número Documento',
            'Cargo/Abono',
            'Clasificación',
            'Rut',
            'Estado',
            'Usuario',
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        return [
            $datos->cta_cte,
            $datos->descripcion_movimiento,
            $datos->fecha,
            $datos->monto,
            ucwords($datos->sucursal),
            $datos->documento,
            $datos->cargo_abono,
            ucwords($datos->clasificacion),
            $datos->rut.'-'.strtoupper($datos->dv),
            ucwords($datos->estado->titulo),
            ucwords($datos->user->name.' '.$datos->user->lastname),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => 'dd-mm-yyyy'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 55,
            'C' => 12,
            'D' => 12,
            'E' => 20,
            'F' => 20,
            'G' => 12,
            'H' => 45,
            'I' => 18,
            'J' => 15,
            'K' => 20,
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

        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A1:K'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }
}
