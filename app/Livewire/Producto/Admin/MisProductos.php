<?php

namespace App\Livewire\Producto\Admin;

use App\Models\SuscripcionesMediosPago;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MisProductos extends Component
{
    public object $user;
    public object $empresa;
    public ?object $suscripcionMedioPago;
    public ?object $productoPlan;
    public object $medioPago;
    public ?object $productosPlanesDetalles;
    public ?object $productosPlanesDetallesConfigurables;

    public function mount()
    {
        $this->user = Auth::user();
        $this->empresa = $this->user->empresa;
        $this->suscripcionMedioPago = SuscripcionesMediosPago::where("user_id", "=", $this->user->id)->where("estado_id", "=", 1)->first();
        
        $this->productoPlan = $this->user->empresa->productoPlan;
        $this->medioPago = $this->user->empresa->medioPago;
        $this->productosPlanesDetalles = (empty($this->suscripcionMedioPago->productosPlanesDetalles)) ? collect([]) : $this->suscripcionMedioPago->productosPlanesDetalles;
        $this->productosPlanesDetallesConfigurables = (empty($this->suscripcionMedioPago->productosPlanesDetallesConfigurables)) ? collect([]) : $this->suscripcionMedioPago->productosPlanesDetallesConfigurables;
    }

    public function render()
    {
        return view('livewire.producto.admin.mis-productos');
    }
}
