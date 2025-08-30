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

class DeudaExportar implements FromCollection, WithHeadings, WithCustomStartCell, Responsable, WithMapping, WithColumnFormatting, WithColumnWidths, WithDrawings, WithStyles
{

    use Exportable;

    private $filters;
    //private $fileName = 'Deuda.xlsx';
    private $writeType = Excel::XLSX;


    public function __construct()
    {
        //
    }

    public function collection()
    {
        return Deuda::where('id', '<=', 10)->get();
    }

    //Agrega cabeceras
    public function headings(): array
    {
        return [
            'Id',
            'Póliza',
            'Rut Cobranza',
            'Dv Cobranza',
            'A Favor De',
            'Periodo',
            'Folio Documento',
            'Fecha Emision',
            'Monto Excento',
            'Monto Afecto',
            'Monto Iva',
            'Monto Total',
            'Monto Abono',
            'Tipo Cobro',
            'Tipo Cobranza',
            'Ejecutiva',
            'Tramo',
            'Holding',
            'Created_at',
        ];
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function map($deudas): array
    {
        return [
            $deudas->id,
            $deudas->poliza,
            $deudas->rut_cobranza,
            $deudas->dv_cobranza,
            $deudas->afavorde,
            $deudas->periodo,
            $deudas->folio_documento,
            $deudas->fecha_emision,
            $deudas->monto_excento,
            $deudas->monto_afecto,
            $deudas->monto_iva,
            $deudas->monto_total,
            $deudas->monto_abono,
            $deudas->tipo_cobro,
            $deudas->tipo_cobranza,
            $deudas->ejecutiva,
            $deudas->tramo,
            $deudas->holding,
            Date::dateTimeToExcel($deudas->created_at),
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
            'B' => 10,
            'C' => 10,
            'D' => 10,
            'E' => 10,
            'F' => 10,
            'G' => 10,
            'H' => 10,
            'I' => 10,
            'J' => 10,
            'K' => 10,
            'L' => 10,
            'M' => 10,
            'N' => 10,
            'O' => 10,
            'P' => 10,
            'Q' => 10,
            'R' => 10,
            'S' => 10,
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
        $sheet->mergeCells('A5:F5');
        $sheet->setCellValue('I5', '=5+4');

        $sheet->getStyle('A6:S6')->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle('A6:S'.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A6')->applyFromArray([
        ]); 
    }
}
