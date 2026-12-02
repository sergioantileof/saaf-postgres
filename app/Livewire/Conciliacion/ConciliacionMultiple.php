<?php

namespace App\Livewire\Conciliacion;

use App\Http\Controllers\ConciliacionController;
use App\Models\Caja;
use App\Models\Cartola;
use App\Models\Cobro;
use App\Models\Credito;
use App\Models\Debito;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ConciliacionMultiple extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $credito_id;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $caja_id;
    public $nomina;
    public $cartola;

    public $debitoTotal;
    public $creditoTotal;
    public $creditoSaldo;

    public $rutBuscar;
    public $polizaBuscar;
    public $razonSocialBuscar;
    public $folioDocumentoBuscar;
    public $montoBuscar;

    public $debitoId = [];
    public $session = [];
    public $debitosBusqueda = [];

    public $distribucionDebito = [];

    public function generarConciliacion()
    {
       ConciliacionController::storeConciliacionIndividual($this->debitoId, [$this->credito_id], $this->caja_id, $this->distribucionDebito);
       Session::forget('debitos');
       $this->debitoTotal = 0;
       $this->creditoTotal = 0;
       $this->creditoSaldo = 0;
       
       redirect()->route('conciliacion');

    }

    public function modificaMonto($debito_id, $monto)
    {
        $this->distribucionDebito[$debito_id] = $monto;
    }

    public function buscarDebitos()
    {
        if( empty($this->rutBuscar) && empty($this->razonSocialBuscar) && empty($this->polizaBuscar) && empty($this->folioDocumentoBuscar) && empty($this->montoBuscar))
        {
            $this->dispatch('alerta', titulo:'Debes ingresar un Rut, Razón Social, Contrato o Folio Documento');

        }else{
            $this->debitosBusqueda = Debito::where("debitos.total", ">", 0)->where("debitos.estado_id", "=", 1)
                    ->when(!empty($this->rutBuscar), function($query){
                        $query->where("debitos.rut", "=", $this->rutBuscar);
                    })
                    ->when(!empty($this->razonSocialBuscar), function($query){
                        $query->where("debitos.razon_social", "like", "%".$this->razonSocialBuscar."%");
                    })
                    ->when(!empty($this->polizaBuscar), function($query){
                        $query->where("debitos.contrato", "=", $this->polizaBuscar);
                    })
                    ->when(!empty($this->folioDocumentoBuscar), function($query){
                        $query->where("debitos.folio_documento", "like", "%".$this->folioDocumentoBuscar."%");
                    })
                    ->when(!empty($this->montoBuscar), function($query){
                        $query->where("debitos.total", "=", $this->montoBuscar);
                    })
                    ->get();

            foreach($this->debitosBusqueda as $debito)
            {
                $this->distribucionDebito[$debito->id] = $debito->total;
            }

            if(!empty($this->debitosBusqueda))
            {
                $this->reset(['rutBuscar', 'razonSocialBuscar', 'polizaBuscar', 'folioDocumentoBuscar', 'montoBuscar']);            
            }
        }
    }

    public function eliminarDebitos()
    {
        Session::forget('debitos');
    }

    public function agregarDebito($debito_id)
    {
        $debito = Debito::find($debito_id);

        Session::push('debitos', [
                            'debito_id' => $debito->id, 
                            'debito_rut' => $debito->rut, 
                            'debito_nombre' => $debito->razon_social,
                            'debito_contrato' => $debito->poliza,
                            'debito_periodo' => $debito->periodo,
                            'debito_total' => $this->distribucionDebito[$debito->id]
                        ]);

        $this->debitosBusqueda = NULL;
        foreach(Session::get('debitos') as $debitoSession)
        {
            $this->debitoTotal += $debitoSession['debito_total'];
            array_push($this->debitoId, $debitoSession['debito_id']);
        }
        $this->creditoSaldo = $this->creditoTotal - $this->debitoTotal;
    }

    public function render()
    {
        $user = Auth::user();
        $caja = Caja::where("cajas.user_id", "=", $user->id)->where("cajas.estado_id", "=", 8)->first();
        
        if($caja)
        {
            $this->caja_id = $caja->id;
        }

        if( !empty(Session::get('debitos')) )
        {
            foreach(Session::get('debitos') as $debitoSession)
            {
                array_push($this->debitoId, $debitoSession['debito_id']);
            }
            $totalDeuda = Debito::select(DB::Raw("SUM(debitos.total) as total"))->whereIn("debitos.id", $this->debitoId)->first();
            $this->debitoTotal = $totalDeuda->total;
        }
            
        $credito = Credito::where("creditos.id", "=", $this->credito_id)->whereIn("creditos.estado_id", [4,6])->first();
        if($credito)
        {
            $this->cartola = Cartola::find($credito->cartola_id);
            $this->creditoTotal = $credito->monto;
            $this->nomina = Cobro::find($this->cartola->cobro_id);

        }
        $this->creditoSaldo = $this->creditoTotal - $this->debitoTotal;

        return view('livewire.conciliacion.conciliacion-multiple')->with('credito', $credito);
    }
}
