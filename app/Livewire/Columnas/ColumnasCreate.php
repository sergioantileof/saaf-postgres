<?php

namespace App\Livewire\Columnas;

use App\Models\Columna;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ColumnasCreate extends Component
{

    public $columnas;
    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $modulo;
    public $indice;
    public $titulo;
    public $nombre;
    public $posicion;
    public $nulo;
    public $tipo_dato;
    public $largo;
    public $matriz;
    public $formato;
    public $origen;
    public $valor_fijo;
    public $ancho;

    protected $rules = [
        'modulo' => 'required',
        'indice' => 'required',
        'titulo' => 'required',
        'nombre' => 'required',
        'posicion' => 'required',
        'nulo' => 'required',
        'tipo_dato' => 'required',
     ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->resetValidation();
    }

    public function create()
    {
        $this->validate($this->rules);
        
        Columna::create([
                'modulo' => trim($this->modulo),
                'indice' => trim($this->indice),
                'titulo' => trim($this->titulo),
                'nombre' => trim($this->nombre),
                'posicion' => trim($this->posicion),
                'nulo' => trim($this->nulo),
                'tipo_dato' => trim($this->tipo_dato),
                'largo' => trim($this->largo),
                'matriz' => trim($this->matriz),
        ]);

        $this->reset([
            'id',
            'modulo',
            'indice',
            'titulo',
            'nombre',
            'posicion',
            'nulo',
            'tipo_dato',
            'largo',
            'matriz',
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Columna se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.columnas.columnas-create');
    }
}
