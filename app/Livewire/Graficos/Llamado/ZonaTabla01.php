<?php

namespace App\Livewire\Graficos\Llamado;

use App\Models\AlodeskLlamada;
use App\Models\Bitacora;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ZonaTabla01 extends Component
{

    public int $cobro_id;
    public int $subnominaId;
    public string $periodoActual;

    public string $periodoBitacoraInicio;
    public string $periodoBitacoraFin;

    public array $matrizEstadosMotivos;
    public object $bitacoraAccionesClasificacion;
    public object $cantidadLLamadas;

    public function mount(int $cobro_id, string $periodoActual, string $periodoBitacoraInicio, string $periodoBitacoraFin, int $subnominaId)
    {
        $this->cobro_id = $cobro_id;
        $this->subnominaId = $subnominaId;
        $this->periodoActual = $periodoActual;
        $this->periodoBitacoraInicio = $periodoBitacoraInicio;
        $this->periodoBitacoraFin = $periodoBitacoraFin;
    }

    public function boot()
    {
        $estadosHistoricos = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("deudas.motivo AS motivo"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $this->cobro_id)
                                ->where("deudas.periodo", "=", $this->periodoActual)
                                ->groupBy("deudas.estado")
                                ->groupBy("deudas.motivo")
                                ->orderBy("deudas.estado", "asc")
                                ->orderBy("deudas.motivo", "asc")
                                ->get();

        $this->matrizEstadosMotivos = [];
                                
        foreach($estadosHistoricos as $i => $estadoHist)
        {
            $estado = strtoupper($estadoHist->estado);
            $motivo = strtoupper($estadoHist->motivo);
            $cantidad = strtoupper($estadoHist->cantidad);
            
            $this->matrizEstadosMotivos[$estado][$i]["motivos"] = $motivo;
            $this->matrizEstadosMotivos[$estado][$i]["cantidad"] = $cantidad;
        }

        $this->bitacoraAccionesClasificacion = Bitacora::select(
                                        DB::Raw("bitacoras.clasificacion as estado"),
                                        DB::Raw("COUNT(bitacoras.id) AS cantidad"),
                                )
                                ->where("bitacoras.cobro_id", "=", $this->cobro_id)
                                ->whereBetween("bitacoras.created_at", [$this->periodoBitacoraInicio, $this->periodoBitacoraFin])
                                ->whereNotIn("bitacoras.clasificacion", ['proceso', 'masivo'])
                                ->groupBy("bitacoras.clasificacion")
                                ->orderBy("bitacoras.clasificacion", "ASC")
                                ->get();

        $contarLlamadasPorNumero = AlodeskLlamada::query()
                                ->select("alodesk_llamadas.callerId", DB::raw("COUNT(alodesk_llamadas.id) AS total_llamados"))
                                ->where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)
                                ->where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->groupBy("alodesk_llamadas.callerId");

        $this->cantidadLLamadas = DB::query()
                                ->select("subconsulta.total_llamados", DB::raw("COUNT(*) AS cantidad_numeros"))
                                ->fromSub($contarLlamadasPorNumero, "subconsulta")
                                ->groupBy("total_llamados")
                                ->orderBy("total_llamados", "asc")
                                ->get();

    }

    public function render()
    {
        return view('livewire.graficos.llamado.zona-tabla01');
    }
}
