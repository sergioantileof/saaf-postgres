<?php

namespace App\Livewire\Rendicion;

use App\Models\Rendicion;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Busqueda extends Component
{
    use WithPagination;

    #[Url(as: 'ru', except: '')]
    public $rutFiltro = '';
    
    #[Url(as: 'nd', except: '')]
    public $nroDepositoFiltro = '';

    #[Url(as: 'fe', except: '')]
    public $fechaCreditoFiltro = '';

    #[Url(as: 'mo', except: '')]
    public $montoCreditoFiltro = '';

    #[Url(as: 'dc', except: '')]
    public $documentoCreditoFiltro = '';


    public $user;

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function borrarFiltros()
    {
        $this->rutFiltro = '';
        $this->nroDepositoFiltro = '';
        $this->fechaCreditoFiltro = '';
        $this->montoCreditoFiltro = '';
        $this->documentoCreditoFiltro = '';

        return $this->render();
    }

    public function render()
    {

        $rendiciones = Rendicion::leftJoin("creditos", "creditos.id", "=", "rendiciones.credito_id")
                                ->leftJoin("comprobante_encabezados", "comprobante_encabezados.id", "=", "rendiciones.encabezado_id")
                                ->leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                ->leftJoin("users", "users.id", "=", "comprobante_encabezados.user_id")
                                ->with('user')
                                ->select(
                                    "rendiciones.cta_cte",
                                    "rendiciones.fecha_cartola",
                                    "rendiciones.fecha_rendicion",
                                    "rendiciones.nro_deposito",
                                    "rendiciones.monto",
                                    "rendiciones.sucursal as sucursal_rendicion",
                                    "rendiciones.codigo_recaudador",
                                    "rendiciones.rut",
                                    "rendiciones.fecha_conciliacion",
                                    "rendiciones.user_id",
                                    "creditos.id",
                                    "creditos.rut as rut_cartola",
                                    "creditos.fecha",
                                    "creditos.cta_cte",
                                    "creditos.descripcion_movimiento",
                                    "creditos.documento",
                                    "creditos.monto as monto_cartola",
                                    "creditos.sucursal as sucursal",
                                    "creditos.sucursal_1 as sucursal_1",
                                    "estados.titulo",
                                    "users.name",
                                    "users.lastname",
                                    "comprobante_encabezados.id as id_comprobante",
                                    "comprobante_encabezados.nombre_pagador",
                                    "comprobante_encabezados.rut_pagador",
                                    "comprobante_encabezados.dv_pagador",
                                    "comprobante_encabezados.medio_pago",
                                    "comprobante_encabezados.created_at",
                                )
                                ->whereNotNull("creditos.id")
                                ->when(!empty($this->rutFiltro), fn($query) => 
                                    $query->where("rendiciones.rut", "=", $this->rutFiltro)->orWhere("creditos.rut", "=", $this->rutFiltro)
                                )
                                ->when(!empty($this->nroDepositoFiltro), fn($query) => 
                                    $query->where("rendiciones.nro_deposito", "LIKE", "%".$this->nroDepositoFiltro."%")
                                )
                                ->when(!empty($this->montoFiltro), fn($query) => 
                                    $query->where("rendiciones.monto", "=", $this->montoFiltro)
                                )
                                ->when(empty($this->rutFiltro) && empty($this->nroDepositoFiltro) && empty($this->montoFiltro) && empty($this->fechaCreditoFiltro) && empty($this->montoCreditoFiltro) && empty($this->documentoCreditoFiltro), fn($query) => 
                                    $query->where("rendiciones.id", "=", "0")
                                )
                                ->when(!empty($this->fechaCreditoFiltro) && !empty($this->montoCreditoFiltro), fn($query) => 
                                    $query->where("creditos.fecha", "=", $this->fechaCreditoFiltro)->where("creditos.monto", "=", $this->montoCreditoFiltro)
                                )
                                ->when(!empty($this->documentoCreditoFiltro), fn($query) => 
                                    $query->where("creditos.documento", "=", $this->documentoCreditoFiltro)
                                )
                                //->latest()
                                //->toSql();
                                ->paginate(15);

        return view('livewire.rendicion.busqueda')->with('rendiciones', $rendiciones);
    }
}
