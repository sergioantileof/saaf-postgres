<?php

namespace App\Exports;

use App\Helpers\ExcelHelpers;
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

class DeudaReporteExportar implements FromCollection, WithCustomStartCell, Responsable, WithColumnWidths, WithStyles, WithHeadings, WithMapping, WithColumnFormatting
{

    use Exportable;

    // private $filters;
    // private $fileName = 'DetalleComparacion.xlsx';
    // private $writeType = Excel::XLSX;
    public object $DeudasAuditorias;

    public array $Titulos;
    public array $Campos;

    public function __construct(object $DeudasAuditorias, array $Titulos, array $Campos)
    {
        $this->DeudasAuditorias = $DeudasAuditorias;
        $this->Titulos = $Titulos;
        $this->Campos = $Campos;
    }

    public function collection()
    {
        return $this->DeudasAuditorias;
    }

    public function headings(): array
    {
        return $this->Titulos;
    }

    public function startCell(): string
    {
        return 'A1';
    }

    public function map($datos): array
    {
        $matriz = [];
        foreach($this->Campos as $campo)
        {
            $matriz[] =  $datos->$campo;
        }
        return $matriz;
    }

    public function columnFormats(): array
    {
        return [
            'S' => 'dd-mm-yyyy'
        ];
    }

    public function columnWidths(): array
    {

        $matrizColumnWidths = [];
        foreach($this->Titulos as $i => $titulo)
        {
            $letra = ExcelHelpers::columna($i);
            $matrizColumnWidths[$letra] = 20;
        }
        return $matrizColumnWidths;

    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setTitle('Detalle');

        $ultimmaLetra = ExcelHelpers::columna(count($this->Titulos)-1);

        $sheet->getStyle("A1:$ultimmaLetra"."1")->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => '11'],
            'alignment' => ['hotizontal' => 'center'],
            'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFA0A0A0']],
        ]);

        $sheet->getStyle("A1:".$ultimmaLetra.$sheet->getHighestRow())->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin']],
        ]);

        $sheet->getStyle('A1')->applyFromArray([]); 
    }
}
