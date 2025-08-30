<?php

namespace App\Livewire\Cartola;

use App\Models\Credito;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CartolaResumenTipoTable extends Component
{
    use WithPagination;

    public $registrosPaginas = 20;
    public $creditosElegidos = [];

    public $fecha;
    public $cargo_abono;
    public $clasificacion;

    public function mount()
    {

    }

    public function verDetalleCreditos($fecha, $cargo_abono, $clasificacion)
    {
        $this->fecha = $fecha;
        $this->cargo_abono = $cargo_abono;
        $this->clasificacion = $clasificacion;
        
        $this->creditosElegidos = Credito::leftJoin("estados", "creditos.estado_id", "=", "estados.id")
                                        ->select("creditos.*", "estados.titulo")    
                                        ->where("creditos.fecha", "=", $fecha)
                                        ->where("creditos.cargo_abono", "=", $cargo_abono)
                                        ->where("creditos.clasificacion", "=", $clasificacion)
                                        ->get();

        $this->dispatch('abrirModalDetalle');

    }
    public function render()
    {
        $creditos = Credito::select(
                                DB::Raw("creditos.fecha AS fecha"),
                                DB::Raw("creditos.cargo_abono AS cargo_abono"),
                                DB::Raw("creditos.clasificacion AS clasificacion"),
                                DB::Raw("COUNT(creditos.id) AS cantidad"),
                                DB::Raw("SUM(creditos.monto) AS total")
                            )
                            ->groupBy(["creditos.fecha", "creditos.cargo_abono", "creditos.clasificacion"])
                            ->orderBy("creditos.fecha", "DESC")
                            ->paginate($this->registrosPaginas);

        return view('livewire.cartola.cartola-resumen-tipo-table')->with('creditos', $creditos);
    }
}
