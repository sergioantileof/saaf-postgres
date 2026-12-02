<?php

namespace App\Livewire\Producto;

use App\Models\ProductosPlan;
use App\Models\ProductosPlanesDetalle;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Detalle extends Component
{
    public object $productoPlan;
    public object $productosPlanesDetalles;
    public string $slug;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $planId;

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
