<?php

namespace App\Livewire\Requerimientos;

use App\Models\RequerimientoCategoria;
use App\Models\RequerimientoSubcategoria;
use Livewire\Component;
use Livewire\Attributes\Locked;

class RequerimientoAdminListado extends Component
{
    public $categorias;
    public $subcategorias;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idSub;
    public $tituloMod;
    public $sla_tipoMod;
    public $sla_valorMod;
    public $botonMod;
    public $palabras_clavesMod;
    public $requerimiento_categoria_idMod;

    protected $rules = [
        'tituloMod' => 'required',
        'sla_tipoMod' => 'required',
        'sla_valorMod' => 'required',
        'botonMod' => 'required',
        'requerimiento_categoria_idMod' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function mount()
    {
        $this->categorias = RequerimientoCategoria::all();
        $this->subcategorias = RequerimientoSubcategoria::all();
    }

    public function abrirFormEditar($idSub)
    {
        $subcategoria = RequerimientoSubcategoria::find($idSub);

        $this->idSub = $idSub;
        $this->tituloMod = $subcategoria->titulo;
        $this->sla_tipoMod = $subcategoria->sla_tipo;
        $this->sla_valorMod = $subcategoria->sla_valor;
        $this->botonMod = $subcategoria->boton;
        $this->palabras_clavesMod = $subcategoria->palabras_claves;
        $this->requerimiento_categoria_idMod = $subcategoria->requerimiento_categoria_id;

        $this->dispatch('modal', id:'modificarSubcategoriaModal', estado:'show');

    }

    public function modificar()
    {
        $this->validate($this->rules);

        RequerimientoSubcategoria::where('id', '=', $this->idSub)->update([
            'titulo' => $this->tituloMod,
            'sla_tipo' => $this->sla_tipoMod,
            'sla_valor' => $this->sla_valorMod,
            'boton' => $this->botonMod,
            'palabras_claves' => $this->palabras_clavesMod,
            'requerimiento_categoria_id' => $this->requerimiento_categoria_idMod
        ]);

        $this->reset(['idSub', 'tituloMod', 'sla_tipoMod', 'sla_valorMod', 'botonMod', 'palabras_clavesMod', 'requerimiento_categoria_idMod']);
        $this->dispatch('modal', id:'modificarSubcategoriaModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'La Subcategoría fue modificada con éxito.');
        $this->dispatch('actualizaTable');
        $this->dispatch('actualizaSub');
    }

    public function render()
    {
        return view('livewire.requerimientos.requerimiento-admin-listado');
    }
}
