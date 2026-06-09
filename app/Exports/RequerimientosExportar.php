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

class RequerimientosExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    //WithColumnFormatting, WithDrawings
    use Exportable;

    public object $datos;

    public function __construct(object $datos)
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
            'Usuario',
            'Asunto',
            'Fecha Recibido',
            'Hora Recibido',
            'categoría',
            'Subcategoría',
            'Estado',
            'Id Requerimiento',
            'Archivos PDF',
        ];
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($dato): array
    {
        return [
            ucwords($dato->name.' '.$dato->lastname),
            $dato->asunto,
            $dato->fecha,
            $dato->hora,
            ucwords($dato->categoria),
            ucwords($dato->subcategoria),
            ucwords($dato->estado),
            $dato->id,
            (!empty($dato->archivosPdfs->count())) ? $dato->archivosPdfs->count() : '0',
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
            'A' => 15,
            'B' => 25,
            'C' => 12,
            'D' => 12,
            'E' => 25,
            'F' => 25,
            'G' => 15,
            'H' => 20,
            'I' => 20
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
