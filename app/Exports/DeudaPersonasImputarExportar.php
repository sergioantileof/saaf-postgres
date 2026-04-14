<?php

namespace App\Exports;

use App\Models\Deuda;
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

class DeudaPersonasImputarExportar implements FromCollection, WithHeadings, WithCustomStartCell, Responsable, WithMapping, WithColumnFormatting, WithColumnWidths, WithDrawings, WithStyles
{

    use Exportable;

    private $filters;
    //private $fileName = 'Deuda.xlsx';
    private $writeType = Excel::XLSX;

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
            'Id',
            'Código',
            'Rut',
            'Dv',
            'Razón Social',
            'Póliza',
            'Rut Persona',
            'Dv Persona',
            'Persona',
            'Total Cobrado',
            'Total Pagado',
            'Estado',
            'Período',
            'Nómina',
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
            $datos->agrupador_1. ' ',
            $datos->rut,
            $datos->dv,
            ucwords($datos->razon_social),
            $datos->poliza,
            $datos->rut_2,
            $datos->dv_2,
            ucwords($datos->nombres.' '.$datos->apellidos_1.' '.$datos->apellidos_2),
            $datos->total,
            $datos->abono,
            ucwords($datos->estado->titulo),
            $datos->periodo,
            ucwords($datos->nomina->titulo),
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
            'A' => 10,
            'B' => 15,
            'C' => 10,
            'D' => 5,
            'E' => 35,
            'F' => 10,
            'G' => 14,
            'H' => 14,
            'I' => 35,
            'J' => 15,
            'K' => 15,
            'L' => 12,
            'M' => 12,
            'N' => 40
        ];
    }

    public function drawings()
    {
        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
        $drawing->setName('Detalle Nómina');
        $drawing->setDescription('Detalle Nómina');
        //$drawing->setPath(public_path('img/logo/icons8-coins-64.png'));
        //$drawing->setHeight(90);
        //$drawing->setCoordinates('A1');

        return $drawing;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Deudas');
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A1:N'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([
        ]); 
    }
}
