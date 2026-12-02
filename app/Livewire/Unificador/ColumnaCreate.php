<?php

namespace App\Livewire\Unificador;

use App\Models\Columna;
use App\Models\ColumnaNomina;
use App\Models\UnificadoresArchivo;
use App\Models\UnificadoresColumna;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ColumnaCreate extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idCliente;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idArch;
    public $unificadorArchivo;
    public $columnas;
    public $columnasNominas;

    public $columna_id;
    public $columna_nomina_id;
    public $titulo;
    public $tipo_dato;
    public $indice;
    public $formateo_entrada;
    public $formateo_salida;
    public $inicio;
    public $ancho;
    public $campo_modelo;
    public $user_id;

    protected $rules = [
        'columna_id' => ['required'],
        'columna_nomina_id' => ['nullable'],
        'titulo' => ['required', 'max:50'],
        'tipo_dato' => ['required'],
        'indice' => ['required'],
        'formateo_entrada' => ['required'],
        'formateo_salida' => ['required'],
        'inicio' => ['required'],
        'ancho' => ['required'],
        'campo_modelo' => ['required'],
    ];

    public function mount()
    {

        $user = Auth::user();
        $this->user_id = $user->id;
        $this->columnas = Columna::where("modulo", "=", "unificadores_datos")->get();
        $this->columnasNominas = ColumnaNomina::where("cobro_id", "=", 2)->where("tipo", "=", "entrada")->get();
        $this->unificadorArchivo = UnificadoresArchivo::find($this->idArch);
        $this->idCliente = $this->unificadorArchivo->unificador_clientes_id;
    }

    public function create()
    {

        $this->validate($this->rules);

        UnificadoresColumna::create([
            'columna_id' => $this->columna_id,
            'columna_nomina_id' => $this->columna_nomina_id,
            'titulo' => $this->titulo,
            'tipo_dato' => $this->tipo_dato,
            'indice' => $this->indice,
            'formateo_entrada' => $this->formateo_entrada,
            'formateo_salida' => $this->formateo_salida,
            'inicio' => $this->inicio,
            'ancho' => $this->ancho,
            'campo_modelo' => $this->campo_modelo,
            'unificador_archivos_id' => $this->idArch,
            'user_id' => $this->user_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset(['columna_id', 'columna_nomina_id','titulo', 'tipo_dato', 'indice', 'formateo_entrada', 'formateo_salida', 'inicio', 'ancho', 'campo_modelo']);
        $this->dispatch('actualizaColumnaListadoTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Campo se agregó correctamente', icono:'sucess');
    }

    public function render()
    {
        return view('livewire.unificador.columna-create');
    }
}
