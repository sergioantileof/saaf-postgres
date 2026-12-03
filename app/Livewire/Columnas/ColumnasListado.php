<?php

namespace App\Livewire\Columnas;

use App\Models\Columna;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class ColumnasListado extends Component
{
    use VerificaPermisos;


    #[Url(as: 'm', except: '')]
    public $moduloFiltro = '';
    #[Url(as: 't', except: '')]
    public $tituloFiltro = '';
    #[Url(as: 'n', except: '')]
    public $nombreFiltro = '';
    #[Url(as: 'd', except: '')]
    public $tipo_datoFiltro = '';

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

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->columnas = Columna::when(!empty($this->moduloFiltro), fn ($query) => 
                        $query->where("columnas.modulo", "=", $this->moduloFiltro)
                    )
                    ->when(!empty($this->tituloFiltro), fn ($query) => 
                        $query->where("columnas.titulo", "LIKE", '%'.$this->tituloFiltro.'%')
                    )
                    ->when(!empty($this->nombreFiltro), fn ($query) => 
                        $query->where("columnas.nombre", "LIKE", '%'.$this->nombreFiltro.'%')
                    )
                    ->when(!empty($this->tipo_datoFiltro), fn ($query) => 
                        $query->where("columnas.tipo_dato", "=", $this->tipo_datoFiltro)
                    )
                    ->get();  

    }
    public function updated()
    {
        $this->mount();        
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.columnas.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $columnaSele = Columna::find($ide);

        $this->id = $columnaSele->id;
        $this->modulo = $columnaSele->modulo;
        $this->indice = $columnaSele->indice;
        $this->titulo = $columnaSele->titulo;
        $this->nombre = $columnaSele->nombre;
        $this->posicion = $columnaSele->posicion;
        $this->nulo = $columnaSele->nulo;
        $this->tipo_dato = $columnaSele->tipo_dato;
        $this->largo = $columnaSele->largo;
        $this->matriz = $columnaSele->matriz;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.columnas.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        Columna::where("id", "=", $this->id)
            ->update([
                'modulo' => trim($this->modulo),
                'indice' => trim($this->indice),
                'titulo' => trim($this->titulo),
                'nombre' => trim($this->nombre),
                'posicion' => trim($this->posicion),
                'nulo' => trim($this->nulo),
                'tipo_dato' => trim($this->tipo_dato),
                'largo' => trim($this->largo),
                'matriz' => trim($this->matriz)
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
            'matriz'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Columna se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.columnas.columnas-listado');
    }
}
