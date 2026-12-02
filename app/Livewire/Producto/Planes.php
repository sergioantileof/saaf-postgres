<?php

namespace App\Livewire\Producto;

use App\Models\ProductosDetalle;
use App\Models\ProductosPlan;
use Livewire\Component;

class Planes extends Component
{
    public object $productosDetalles;
    public ?array $planesIds = [];
    public ?array $planesTitulos = [];
    public ?array $planesPrecios = [];
    public ?array $planesSlugs = [];
    public int $colspan;

    public function mount()
    {
        
        $select  = "id"; 
        $select .= ", titulo";

        $planes = ProductosPlan::all();

        foreach($planes as $plan)
        {
            $id = (int) $plan->id; // se concatena en el SQL: forzar entero
            $this->planesIds[] = $id;            
            $this->planesTitulos[] = $plan->titulo;
            $this->planesPrecios[] = $plan->precio;
            $this->planesSlugs[] = $plan->slug;
            $select .= ", (SELECT productos_planes_detalles.valor FROM productos_planes_detalles WHERE productos_planes_detalles.producto_detalle_id = productos_detalles.id AND productos_planes_detalles.producto_plan_id = $id) AS plan$id";
        }

        $this->colspan = $planes->count()+1;

        $this->productosDetalles = ProductosDetalle::selectRaw($select)->get();

    }

    public function render()
    {
        return view('livewire.producto.planes');
    }
}
