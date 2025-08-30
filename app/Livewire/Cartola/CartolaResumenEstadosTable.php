<?php

namespace App\Livewire\Cartola;

use App\Models\Credito;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CartolaResumenEstadosTable extends Component
{
    use WithPagination;

    public $registrosPaginas = 20;
    public $creditosElegidos = [];

    public $fecha;
    public $cargo_abono;
    public $estado_id;
    public $titulo;

    public function mount()
    {

    }

    public function verDetalleCreditos($fecha, $cargo_abono, $estado_id, $titulo)
    {
        $this->fecha = $fecha;
        $this->cargo_abono = $cargo_abono;
        $this->estado_id = $estado_id;
        $this->titulo = $titulo;
        
        $this->creditosElegidos = Credito::leftJoin("estados", "creditos.estado_id", "=", "estados.id")
                                        ->select("creditos.*", "estados.titulo")    
                                        ->where("creditos.fecha", "=", $fecha)
                                        ->where("creditos.cargo_abono", "=", $cargo_abono)
                                        ->where("creditos.estado_id", "=", $estado_id)
                                        ->get();

        $this->dispatch('abrirModalDetalle');

    }
    public function render()
    {
        $creditos = Credito::leftJoin("estados", "creditos.estado_id", "=", "estados.id")
                            ->select(
                                DB::Raw("creditos.fecha AS fecha"),
                                DB::Raw("creditos.cargo_abono AS cargo_abono"),
                                DB::Raw("creditos.estado_id AS estado_id"),
                                DB::Raw("estados.titulo AS titulo"),
                                DB::Raw("COUNT(creditos.id) AS cantidad"),
                                DB::Raw("SUM(creditos.monto) AS total")
                            )
                            ->groupBy(["creditos.fecha", "creditos.cargo_abono", "creditos.estado_id", "estados.titulo"])
                            ->orderBy("creditos.fecha", "DESC")
                            ->paginate($this->registrosPaginas);

        return view('livewire.cartola.cartola-resumen-estados-table')->with('creditos', $creditos);
    }
}
