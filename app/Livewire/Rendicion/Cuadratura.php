<?php

namespace App\Livewire\Rendicion;

use App\Models\Auxiliar;
use App\Models\RendicionCierre;
use App\Models\SaldoClienteResumen;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class Cuadratura extends Component
{

    #[Url(as: 'fecha', except: '')]
    public string $fechaFiltro = '';
    
    #[Url(as: 'documento', except: '')]
    public string $documentoFiltro = '';

    public object $user;
    public object $auxiliares;
    public object $periodos;

    public function mount()
    {
        $this->user = Auth::user();
        $this->auxiliares = Auxiliar::where("grupo", "=", "entrada")->where("titulo", "=", "facturas")->where("estado_id", "=", 1)->orderBy("valor_1", "asc")->get();
        $this->periodos = Subnomina::select("subnominas.periodo")->orderBy("subnominas.periodo", "desc")->get();

    }

    public function borrarFiltros()
    {
        $this->fechaFiltro = '';
        return $this->render();
    }

    public function updatedFechaFiltro($value)
    {
        $this->render();
    }

    public function generarResumen()
    {
        set_time_limit(900);
        ini_set('memory_limit', '1024M');

        $this->fechaFiltro = $this->fechaFiltro;
        $this->documentoFiltro = $this->documentoFiltro;
        $this->render();
    }

    public function render()
    {
        $diaAnterior = NULL;

        $this->periodos = Subnomina::select("subnominas.periodo")->orderBy("subnominas.periodo", "desc")->get();

        if(!empty($this->fechaFiltro) || !empty($this->documentoFiltro))
        {

            $diaSemanaNumero = date("w", strtotime($this->fechaFiltro));

            if($diaSemanaNumero == 1)
            {
                $diaAnterior = date("Y-m-d", strtotime($this->fechaFiltro . " -3 day"));
            }else{
                $diaAnterior = date("Y-m-d", strtotime($this->fechaFiltro . " -1 day"));
            }

            $cuadraturas = RendicionCierre::where("estado_id", "=", 1)
                            ->where("periodo", "=", $this->fechaFiltro)
                            ->when(!empty($this->documentoFiltro), fn($query) => 
                                $query->where("documento", "=", $this->documentoFiltro)
                            )     
                            ->get();

            $cuadraturasTotales = RendicionCierre::select(
                                "rendicion_cierres.tipo",
                                DB::Raw("SUM(rendicion_cierres.cantidad) as cantidad"),
                                DB::Raw("SUM(
                                            CASE 
                                                WHEN rendicion_cierres.tipo = 'debito' THEN rendicion_cierres.total*-1
                                                ELSE rendicion_cierres.total
                                            END
                                            ) AS total"))
                            ->where("rendicion_cierres.estado_id", "=", 1)
                            ->where("rendicion_cierres.periodo", "=", $this->fechaFiltro)
                            ->when(!empty($this->documentoFiltro), fn($query) => 
                                $query->where("rendicion_cierres.documento", "=", $this->documentoFiltro)
                            )
                            ->groupBy("rendicion_cierres.tipo")
                            ->orderBy("rendicion_cierres.tipo", "asc")
                            ->get();

            $saldoClienteResumenDiaAnterior = SaldoClienteResumen::where("periodo", "=", $diaAnterior)->first();
            $disponible_total_pesosAnterior = (empty($saldoClienteResumenDiaAnterior)) ? 0 : $saldoClienteResumenDiaAnterior->disponible_total_pesos;

        }else
        {

            $cuadraturas = [];
            $cuadraturasTotales = [];
            $disponible_total_pesosAnterior = NULL;
        }

        return view('livewire.rendicion.cuadratura', compact('cuadraturas', 'cuadraturasTotales', 'disponible_total_pesosAnterior'));
    }
}
