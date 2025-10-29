<?php

namespace App\Livewire\Producto\Admin;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MisProductos extends Component
{
    public $user;
    public $empresa;
    public $suscripcionMedioPago;
    public $productoPlan;
    public $medioPago;
    public $productosPlanesDetalles;
    public $productosPlanesDetallesConfigurables;

    public function mount()
    {
        $this->user = Auth::user();
        $this->empresa = $this->user->empresa;
        $this->suscripcionMedioPago = $this->user->empresa->suscripcionMedioPago;
        $this->productoPlan = $this->user->empresa->productoPlan;
        $this->medioPago = $this->user->empresa->medioPago;
        $this->productosPlanesDetalles = (empty($this->suscripcionMedioPago->productosPlanesDetalles)) ? [] : $this->suscripcionMedioPago->productosPlanesDetalles;
        $this->productosPlanesDetallesConfigurables = (empty($this->suscripcionMedioPago->productosPlanesDetallesConfigurables)) ? [] : $this->suscripcionMedioPago->productosPlanesDetallesConfigurables;
    }

    public function render()
    {
        return view('livewire.producto.admin.mis-productos');
    }
}
