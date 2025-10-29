<?php

namespace App\Livewire\Producto;

use App\Models\ProductosPlan;
use App\Models\ProductosPlanesDetalle;
use Livewire\Component;

class Detalle extends Component
{
    public $productoPlan;
    public $productosPlanesDetalles;
    public $slug;
    public $planId;

    public function mount()
    {
        $this->productoPlan = ProductosPlan::where("slug", "=", $this->slug)->first();
        $this->planId = $this->productoPlan->id;
        $this->productosPlanesDetalles = ProductosPlanesDetalle::with(['productoDetalle'])->where("producto_plan_id", "=", $this->planId)->get();
    }

    public function render()
    {
        return view('livewire.producto.detalle');
    }
}
