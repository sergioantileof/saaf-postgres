<?php

namespace App\Imports;

use App\Models\Debito;
use App\Models\Deuda;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\ToCollection;

class DetalleDeudaAccionMasivaImportar implements ToCollection, WithStartRow, WithValidation
{

    public $procesados = 0;
    public $actualizados = 0;

    public function collection(Collection $rows): void
    {

        $estado_id = 7;

        foreach ($rows as $row) 
        {

            $poliza = $row[0];
            $rut = $row[1];
            $nombres = $row[2];
            $total = $row[3];
            $apagar = $row[4];
            $accion = $row[5];
            $periodo = $row[6];

            $datalleTotal = Deuda::select(DB::Raw("SUM(deudas.total) as total"))
                                ->where("deudas.rut_2", "=", $rut)
                                ->where("deudas.poliza", "=", $poliza)
                                ->where("deudas.periodo", "=", $periodo)
                                //->where("deudas.total", ">", 0)
                                ->where("estado_id", "=", 4)
                                ->first();

            $totalPrima = (int)$datalleTotal->total;
            $porcentajeRecaudado = $apagar / $totalPrima;

            $datalleNominas = Deuda::select("deudas.id", "deudas.poliza", "deudas.rut_2", "deudas.nombres", "deudas.total", "deudas.abono", "codigo_respuesta_1")
                                ->where("deudas.rut_2", "=", $rut)
                                ->where("deudas.poliza", "=", $poliza)
                                ->where("deudas.periodo", "=", $periodo)
                                //->where("deudas.total", ">=", 0)
                                ->where("estado_id", "=", 4)
                                ->get();
                                
            if(!empty($datalleNominas))
            {
                foreach($datalleNominas as $deuda)
                {
                    $abono = 0;
                    $totalCob = $deuda->total;
                    $abono = ($totalCob > 0) ? round($totalCob * $porcentajeRecaudado, 0) : 0;
                    Deuda::where("id", "=", $deuda->id)->where("estado_id", "=", 4)->update(['abono' => $abono, 'codigo_respuesta_1' => strtolower($accion), 'estado_id' => $estado_id, 'updated_at' => NOW()]);
                }
                    
                $this->actualizados++;
            }

            $this->procesados++;
        }
    }

    public function rules(): array
    {
        return [
            '0' => ['required', 'integer'],
            '1' => ['required', 'integer'],
            //'2' => ['required', 'integer'],            
            '3' => ['required', 'integer'],
            '4' => ['required', 'integer'],
            '5' => ['nullable', 'required_if:4,0', 'in:1,2,3,4,5,6,null'],
            '6' => ['required', 'string']
        ];
    }

    public function customValidationAttributes()
    {
        return ['0' => 'Póliza', '1' => 'Rut', '3' => 'Total', '4' => 'A Pagar', '5' => 'Código Acción', '6' => 'Periodo'];
    }

    public function startRow(): int
    {
        return 2;
    }

    public function getActualizados(): int
    {
        return $this->actualizados;
    }

    public function getProcesados(): int
    {
        return $this->procesados;
    }    

    
}
