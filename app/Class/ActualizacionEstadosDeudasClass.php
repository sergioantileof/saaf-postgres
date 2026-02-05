<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Deuda;

class ActualizacionEstadosDeudasClass 
{

    public $IdAgenda;
    public $cobroId;
    public $subnominaId;
    public $categoriaAgenda;
    public $subCategoriaAgenda;

    public $camposMatriz = [];

    public function __construct($IdAgenda, $cobroId, $subnominaId, $categoriaAgenda)
    {
        $this->IdAgenda = $IdAgenda;
        $this->cobroId = $cobroId;
        $this->subnominaId = $subnominaId;
        $this->categoriaAgenda = $categoriaAgenda;
        $this->subCategoriaAgenda = "verificación estados";
    }

    public function generarConsumo($estadoFinal = 16)
    {

        $chunk = 2000;
        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Inicia proceso de evaluación.', $this->subCategoriaAgenda, $this->categoriaAgenda);

        $select = [
            "deudas.id", 
            "deudas.poliza",
            "deudas.estado", 
            "deudas.estado_id", 
            "deudas.fecha_1", 
            "deudas.fecha_emision", 
            "polizas.edad_ingreso", 
            "polizas.edad_permanencia", 
            "polizas.edad_permanencia_dias"
        ];

        $totalRegistros = Deuda::select($select)
            ->leftJoin("polizas", "polizas.codigo", "=", "deudas.poliza")
            ->where("deudas.cobro_id", "=", $this->cobroId)
            ->where("deudas.subnomina_id", "=", $this->subnominaId)
            ->count();

        if($totalRegistros > 0)
        {

            Deuda::select($select)
                ->leftJoin("polizas", "polizas.codigo", "=", "deudas.poliza")
                ->where("deudas.cobro_id", "=", $this->cobroId)
                ->where("deudas.subnomina_id", "=", $this->subnominaId)
                ->chunk($chunk, function($datos)
                {
                    foreach($datos as $q => $dato)
                    {
                        
                        $deudaId = $dato->id;
                        $fechaNacimiento = $dato->fecha_1;
                        $poliza = $dato->poliza;
                        $estado_id = $dato->estado_id;

                        $edadMinima = $dato->edad_minima;
                        $edadPermanencia = $dato->edad_permanencia;
                        $edadPermanenciaDias = $dato->edad_permanencia_dias;

                        $fechaNacimiento = \Carbon\Carbon::parse($fechaNacimiento);
                        $fechaHoy = \Carbon\Carbon::now();
                        $diferencia = $fechaHoy->diff($fechaNacimiento);
                        $anios = $diferencia->y;
                        $meses = $diferencia->m;
                        $dias = $diferencia->d;

                        $Dias = $diferencia->days;
                        $Anios = intval($Dias/365);
                        $DiasAnios = ($Anios * 365);
                        $DiasDiferencia = $Dias - $DiasAnios; 

                        $motivo = 'Años: ' . $anios . ' Meses: ' . $meses .' Días: ' . $dias;

                        if((intval($anios) > $edadPermanencia) || ((intval($Anios) == $edadPermanencia) && ($DiasDiferencia >= $edadPermanenciaDias)))
                        {
                            $estado_id = 30;
                            $estado = 'rechazado';
                            Deuda::where("id", "=", $deudaId)->update(['estado_id' => $estado_id, 'estado' => $estado, 'motivo' => $motivo]);
                        }else
                        {

                            $estado_id = 31;
                            $estado = 'aprobado';
                            Deuda::where("id", "=", $deudaId)->update(['estado_id' => $estado_id, 'estado' => $estado, 'motivo' => $motivo]);
                        
                        }

                    }

                    AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Filas procesadas ' . ($q+1), $this->subCategoriaAgenda, $this->categoriaAgenda);
                }
            );

            AgendaProceso::updateAgenda($this->IdAgenda, $estadoFinal, 'Finaliza proceso de evaluación de edad.', $this->subCategoriaAgenda, $this->categoriaAgenda);

        }else
        {

            AgendaProceso::updateAgenda($this->IdAgenda, $estadoFinal, 'Finaliza proceso, no existen datos para procesar.', $this->subCategoriaAgenda, $this->categoriaAgenda);

        }
            
        return true;
    }
}