<?php

namespace App\Livewire\Cartola;

use App\Helpers\Fechas;
use App\Models\Cartola;
use App\Models\Credito;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CartolaResumenCtacteTable extends Component
{
    use WithPagination;

    public $registrosPaginas = 20;
    public $creditosElegidos = [];

    public $fecha;
    public $fechaFiltro;
    public $cta_cte;

    public function mount()
    {

    }

    public function verDetalleCreditos($fecha, $cta_cte)
    {
        $this->fecha = $fecha;
        $this->cta_cte = $cta_cte;
        
        $this->creditosElegidos = Credito::leftJoin("estados", "creditos.estado_id", "=", "estados.id")
                                        ->select("creditos.*", "estados.titulo")    
                                        ->where("creditos.fecha", "=", $fecha)
                                        ->where("creditos.cta_cte", "=", $cta_cte)
                                        ->get();

        $this->dispatch('abrirModalDetalle');

    }
    public function render()
    {

        $this->fechaFiltro = (empty($this->fechaFiltro)) ? Fechas::getDiaBancario() : $this->fechaFiltro;
        $creditos = Cartola::select(
                                    "cartolas.*", 
                                    DB::Raw("
                                    (SELECT 
                                        COUNT(creditos.id) 
                                    FROM creditos 
                                    WHERE creditos.cartola_id = cartolas.id 
                                    AND creditos.fecha = '".$this->fechaFiltro."' 
                                    AND creditos.cargo_abono = 'A' ) as cantidad"
                                    ),
                                    DB::Raw("
                                    (SELECT 
                                        SUM(creditos.monto) 
                                    FROM creditos 
                                    WHERE creditos.cartola_id = cartolas.id 
                                    AND creditos.fecha = '".$this->fechaFiltro."' 
                                    AND creditos.cargo_abono = 'A'  ) as total"
                                    ))
                                    ->get();

        return view('livewire.cartola.cartola-resumen-ctacte-table')->with('creditos', $creditos);
    }
}
