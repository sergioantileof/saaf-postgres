<?php

namespace App\Imports;

use App\Models\Debito;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\ToCollection;

class DebitoAccionMasivaImportar implements ToCollection, WithStartRow, WithValidation
{

    public $procesados = 0;
    public $actualizados = 0;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) 
        {

            $id = $row[0];
            // $contrato = $row[1];
            // $rut = $row[2];
            // $periodo = $row[3];
            // $vencimiento = $row[4];
            // $razonSocial = $row[5];
            // $total = $row[6];
            $estado = $row[7];
            $observacion = $row[8];

            $debito = Debito::where("id", "=", $id)->where("estado", "=", "pendiente")->first();

            if(!empty($debito))
            {
                $debito->update(['estado' => strtolower($estado), 'observacion' => $observacion, 'updated_at' => NOW()]);
                $this->actualizados++;
            }
            $this->procesados++;
        }
    }

    public function rules(): array
    {
        return [
            '0' => ['required', 'integer'],
            '7' => ['required', 'string', 'in:aprobado,rechazado,Aprobado,Rechazado'],
            '8' => ['required', 'string'],
        ];
    }

    public function customValidationAttributes()
    {
        return ['0' => 'Código', '7' => 'Estado', '8' => 'Observación'];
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
