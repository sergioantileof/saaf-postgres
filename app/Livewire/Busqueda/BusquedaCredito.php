<?php

namespace App\Livewire\Busqueda;

use App\Models\Credito;
use App\Models\ComprobanteEncabezado;
use App\Models\ComprobanteDetalle;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class BusquedaCredito extends Component
{
    use WithPagination;

    #[Url(as: 'r', except: NULL)]
    public ?int $rut = NULL;
    #[Url(as: 'f', except: '')]
    public ?string $fecha = '';
    #[Url(as: 'g', except: '')]
    public ?string $glosa = '';
    #[Url(as: 'm', except: NULL)]
    public ?string $monto = NULL;

    public int $registrosPaginas = 30;

    public object $comprobanteEncabezado;
    public object $comprobanteDetalles;

    public function filtrar()
    {
        if(empty($this->rut) && empty($this->poliza) && empty($this->monto) && empty($this->glosa))
        {
            $this->dispatch('alerta', titulo: 'Debes ingresar un rut, fecha, monto o la glosa.');
        }else{
            $this->resetPage();
            $this->render();
        }
    }

    public function borrarFiltro()
    {
        $this->reset(['rut', 'fecha', 'glosa', 'monto']);
        $this->render();
    }

    public function verDetalleComprobante(int $idComprobanteEncabezado)
    {

        $this->comprobanteEncabezado = ComprobanteEncabezado::with(['user'])->where("id", "=", $idComprobanteEncabezado)->first();
        $this->comprobanteDetalles = ComprobanteDetalle::with(['credito', 'debito'])->where("encabezado_id", "=", $idComprobanteEncabezado)->get();

        $this->dispatch('modal', id:'formModalDetalle', estado:'show');

    }

    public function render()
    {
        $creditos = Credito::with(['comprobanteDetalle'])
                    ->when(!empty($this->rut), fn ($query) => 
                        $query->where("creditos.rut", "=", $this->rut)
                    )
                    ->when(!empty($this->fecha), fn ($query) => 
                        $query->where("creditos.fecha", "=", $this->fecha)
                    )
                    ->when(!empty($this->glosa), fn ($query) => 
                        $query->where(DB::Raw("LOWER(creditos.descripcion_movimiento)"), "LIKE", "%".strtolower($this->glosa)."%")
                    )
                    ->when(!empty($this->monto), fn ($query) => 
                        $query->where("creditos.monto", "=", str_replace([".",","], ["",""], $this->monto))
                    )
                    ->when(empty($this->rut) && empty($this->poliza) && empty($this->monto) && empty($this->glosa), fn ($query) => 
                        $query->where("creditos.estado_id", "=", 0)
                    )
                    ->paginate($this->registrosPaginas);

        return view('livewire.busqueda.busqueda-credito', compact('creditos'));
    }
}
