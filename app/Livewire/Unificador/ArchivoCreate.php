<?php

namespace App\Livewire\Unificador;

use App\Models\Disco;
use App\Models\UnificadoresArchivo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ArchivoCreate extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idCli;
    public $titulo;
    public $nombre;
    public $validacion;
    public $formato;
    public $delimitador;
    public $user_id;
    public $disco_id;

    public $discos;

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
        $user = Auth::user();
        $this->user_id = $user->id;
        $this->discos = Disco::where("estado_id", "=", 1)->get();
    }

    public function create()
    {

        $this->validate($this->rules);

        UnificadoresArchivo::create([
            'titulo' => $this->titulo,
            'nombre' => $this->nombre,
            'validacion' => $this->validacion,
            'formato' => $this->formato,
            'delimitador' => $this->delimitador,
            'unificador_clientes_id' => $this->idCli,
            'disco_id' => $this->disco_id,
            'user_id' => $this->user_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset(['titulo', 'nombre', 'validacion', 'formato', 'delimitador', 'disco_id']);
        $this->dispatch('actualizaArchivoListadoTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Archivo se agregó correctamente', icono:'sucess');
    }

    public function render()
    {
        return view('livewire.unificador.archivo-create');
    }
}
