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

class DeudaAuditoriaExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    private $filters;
    private $fileName = 'DetalleComparacion.xlsx';
    private $writeType = Excel::XLSX;
    public $DeudasAuditorias;

    public function __construct($DeudasAuditorias)
    {
        $this->DeudasAuditorias = $DeudasAuditorias;
    }

    public function collection()
    {
        return $this->DeudasAuditorias;
        //return DeudaAuditoria::where('id', '<=', 10)->get();
    }

    //Agrega cabeceras

    public function headings(): array
    {
        return [
            'Categoría',
            'Clasificación',
            'Rut',
            'Nombre',
            'Póliza',
            'Período',
            '$ Anterior',
            'Actual',
            '%',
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
            ucwords($datos->clasificacion),
            $datos->rut,
            ucwords($datos->nombres),
            $datos->poliza,
            $datos->periodo,
            $datos->total_anterior,
            $datos->total_actual,
            $datos->porcentaje,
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
            'D' => 50,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 15,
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
        $sheet->setTitle('Detalle Comparación');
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
