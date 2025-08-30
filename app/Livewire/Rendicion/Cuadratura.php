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
    public $fechaFiltro = '';
    
    #[Url(as: 'documento', except: '')]
    public $documentoFiltro = '';

    public $user;
    public $auxiliares;
    public $periodos;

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
                                DB::Raw("IF(rendicion_cierres.tipo = 'cargo', SUM(rendicion_cierres.total)*-1, SUM(rendicion_cierres.total)) as total")
                            )
                            ->where("rendicion_cierres.estado_id", "=", 1)
                            ->where("rendicion_cierres.periodo", "=", $this->fechaFiltro)
                            ->when(!empty($this->documentoFiltro), fn($query) => 
                                $query->where("rendicion_cierres.documento", "=", $this->documentoFiltro)
                            )
                            ->groupBy("rendicion_cierres.tipo")
                            ->orderBy("rendicion_cierres.tipo", "asc")
                            ->get();

            $saldoClienteResumenDiaActual = SaldoClienteResumen::where("periodo", "=", $this->fechaFiltro)->first();
            $saldoClienteResumenDiaAnterior = SaldoClienteResumen::where("periodo", "=", $diaAnterior)->first();

            $disponible_total_pesosActual = (empty($saldoClienteResumenDiaActual)) ? 0 : $saldoClienteResumenDiaActual->disponible_total_pesos;
            $disponible_total_pesosAnterior = (empty($saldoClienteResumenDiaAnterior)) ? 0 : $saldoClienteResumenDiaAnterior->disponible_total_pesos;

        }else
        {

            $cuadraturas = [];
            $cuadraturasTotales = [];
            $saldoClienteResumen = [];
            $disponible_total_pesosActual = NULL;
            $disponible_total_pesosAnterior = NULL;
        }

        return view('livewire.rendicion.cuadratura', compact('cuadraturas', 'cuadraturasTotales', 'disponible_total_pesosActual', 'disponible_total_pesosAnterior'));
    }
}
