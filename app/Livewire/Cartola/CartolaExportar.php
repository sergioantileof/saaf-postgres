<?php

namespace App\Livewire\Cartola;

use App\Exports\CreditosCartolasExportar;
use App\Models\Cartola;
use App\Models\Credito;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CartolaExportar extends Component
{
    public $cta_cte = '';
    public $cargo_abono = 'A';
    public $clasificacion = '';
    public $fecha = '';

    public $cuentas;
    public $clasificaciones;

    public function mount()
    {
        $this->cuentas = Cartola::all();
        $this->clasificaciones = Credito::select("creditos.clasificacion")->distinct("creditos.clasificacion")->orderBy("creditos.clasificacion", "ASC")->get();
    }

    public function exportar()
    {
        $creditos = Credito::where("creditos.fecha", "=", $this->fecha)
                                    ->where("creditos.cargo_abono", "=", $this->cargo_abono)
                                    ->when(!empty($this->cta_cte), fn ($query) => 
                                        $query->where("creditos.cta_cte", "=", $this->cta_cte)
                                    )
                                    ->get();

        return Excel::download(new CreditosCartolasExportar($creditos), 'Detalle_Creditos_Cartolas.xlsx');
    }

    public function render()
    {
        return view('livewire.cartola.cartola-exportar');
    }
}
