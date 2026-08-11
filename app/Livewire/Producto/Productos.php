<?php

namespace App\Livewire\Producto;

use App\Models\ProductosPlan;
use Livewire\Component;

class Productos extends Component
{
    public object $productosPlanes;

    public function mount()
    {
        $this->productosPlanes = ProductosPlan::all();

    }
    
    public function render()
    {
        return view('livewire.producto.productos');
    }
}
