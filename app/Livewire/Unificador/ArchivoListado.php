<?php

namespace App\Livewire\Unificador;

use App\Models\Disco;
use App\Models\UnificadoresCliente;
use App\Models\UnificadoresArchivo;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ArchivoListado extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idCli;
    public $unificadorCliente;
    public $unificadoresArchivos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $nombre;
    public $validacion;
    public $formato;
    public $delimitador;
    public $disco_id;
    public $user_id;

    public $discos;

    protected $listeners = [
        'actualizaArchivoListadoTable' => 'mount'
    ];
    
    protected $rules = [
        'titulo' => ['required', 'max:50'],
        'nombre' => ['required', 'max:120'],
        'validacion' => ['required'],
        'formato' => ['required'],
        'delimitador' => ['required'],
        'disco_id' => ['required'],
    ];

    public function mount()
    {
        $this->unificadorCliente = UnificadoresCliente::find($this->idCli);
        $this->unificadoresArchivos = UnificadoresArchivo::where("unificador_clientes_id", "=", $this->idCli)->get();
        $this->discos = Disco::where("estado_id", "=", 1)->get();
    }

    public function formActualizar($id)
    {
        $this->resetValidation();
        
        $unificadorArchivo = UnificadoresArchivo::find($id);

        $this->id = $id;
        $this->titulo = $unificadorArchivo->titulo;
        $this->nombre = $unificadorArchivo->nombre;
        $this->validacion = $unificadorArchivo->validacion;
        $this->formato = $unificadorArchivo->formato;
        $this->delimitador = $unificadorArchivo->delimitador;
        $this->disco_id = $unificadorArchivo->disco_id;

        $this->dispatch('modal', id:'formModificarModal', estado:'show');

    }

    public function procesoActualizar()
    {

        $this->validate($this->rules);

        UnificadoresArchivo::where("id", "=", $this->id)
            ->update([
                'titulo' => $this->titulo,
                'nombre' => $this->nombre,
                'validacion' => $this->validacion,
                'formato' => $this->formato,
                'delimitador' => $this->delimitador,
                'disco_id' => $this->disco_id,
                'updated_at' => NOW()
            ]);

        $this->reset(['id', 'titulo', 'nombre', 'validacion', 'formato', 'delimitador']);
        $this->dispatch('modal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'El Archivo fue actualizado correctamente.');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.unificador.archivo-listado');
    }
}
