<?php

namespace App\Imports;

use App\Models\Debito;
use App\Models\Deuda;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\ToCollection;

class DeudasImputacionMasivaImportar implements ToCollection, WithStartRow, WithValidation
{

    public int $procesados = 0;
    public int $actualizados = 0;
    public int|null $debitoId;

    public function __construct($debitoId)
    {
        $this->debitoId = $debitoId;
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) 
        {

            $Id = $row[0];
            $Codigo = $row[1];
            $Rut = $row[2];
            $Dv = $row[3];
            $RazonSocial = $row[4];
            $Poliza = $row[5];
            $RutPersona = $row[6];
            $DvPersona = $row[7];
            $Persona = $row[8];
            $TotalCobrado = $row[9];
            $TotalPagado = $row[10];
            $Estado = $row[11];
            $Periodo = $row[12];
            $Nomina = $row[13];

            $deuda = Deuda::where("id", "=", $Id)->whereIn("estado_id", [1,4])->first();

            if(!empty($deuda))
            {
                $deuda->update(['estado_id' => 7, 'abono' => $TotalPagado, 'updated_at' => NOW()]);
                $this->actualizados++;
            }

            $this->procesados++;

            if($this->procesados === $this->actualizados)
            {
                $this->actualizaDebito($this->debitoId);
            }
        }
    }

    public function actualizaDebito($debitoId)
    {

        Debito::where("id", "=", $debitoId)->update(['procesado' => 1, 'updated_at' => NOW()]);

    }
    public function rules(): array
    {
        return [
            '0' => ['required', 'integer'],
            '10' => ['required', 'integer'],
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
