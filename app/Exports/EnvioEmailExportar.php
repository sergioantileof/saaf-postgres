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

class EnvioEmailExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    private $filters;
    private $fileName = 'DetalleEnvioEmail.xlsx';
    private $writeType = Excel::XLSX;
    public $EnvioEmail;

    public function __construct($EnvioEmail)
    {
        $this->EnvioEmail = $EnvioEmail;
    }

    public function collection()
    {
        return $this->EnvioEmail;
    }

    //Agrega cabeceras

    public function headings(): array
    {
        return [
            'Categoría',
            'Período',
            'Rut',
            'Email',
            'Asunto',
            'Evento Entrega',
            'Fecha Entrega',
            'Evento Lectura',
            'Fecha Lectura',
            'Tipo Envío',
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
            $datos->periodo,
            $datos->rut,
            $datos->email,
            $datos->asunto,
            ucwords($datos->evento),
            $datos->evento_fecha,
            ucwords($datos->evento_2),
            $datos->evento_2_fecha,
            ucwords($datos->tipo_envio),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => 'dd-mm-yyyy'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 12,
            'C' => 12,
            'D' => 45,
            'E' => 45,
            'F' => 20,
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 12,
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

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A1:J'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }
}
