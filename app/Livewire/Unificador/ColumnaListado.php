<?php

namespace App\Livewire\Unificador;

use App\Models\Columna;
use App\Models\ColumnaNomina;
use App\Models\UnificadoresColumna;
use App\Models\UnificadoresArchivo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ColumnaListado extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idArch;
    public $unificadorArchivo;
    public $unificadoresColumnas;
    public $columnas;
    public $columnasNominas;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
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

    protected $listeners = [
        'actualizaColumnaListadoTable' => 'mount'
    ];
    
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
        $this->unificadorArchivo = UnificadoresArchivo::find($this->idArch);
        $this->unificadoresColumnas = UnificadoresColumna::where("unificador_archivos_id", "=", $this->idArch)->get();
        $user = Auth::user();
        $this->user_id = $user->id;
        $this->columnas = Columna::where("modulo", "=", "unificadores_datos")->get();
        $this->columnasNominas = ColumnaNomina::where("cobro_id", "=", 2)->where("tipo", "=", "entrada")->get();        
    }

    public function formActualizar($id)
    {
        $this->resetValidation();

        $unificadorColumna = UnificadoresColumna::find($id);

        $this->id = $id;
        $this->titulo = $unificadorColumna->titulo;
        $this->columna_id = $unificadorColumna->columna_id;
        $this->columna_nomina_id = $unificadorColumna->columna_nomina_id;
        $this->tipo_dato = $unificadorColumna->tipo_dato;
        $this->indice = $unificadorColumna->indice;
        $this->formateo_entrada = $unificadorColumna->formateo_entrada;
        $this->formateo_salida = $unificadorColumna->formateo_salida;
        $this->inicio = $unificadorColumna->inicio;
        $this->ancho = $unificadorColumna->ancho;
        $this->campo_modelo = $unificadorColumna->campo_modelo;

        $this->dispatch('modal', id:'formModificarModal', estado:'show');

    }

    public function procesoActualizar()
    {

        $this->validate($this->rules);

        UnificadoresColumna::where("id", "=", $this->id)
            ->update([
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
                'updated_at' => NOW()
            ]);

        $this->reset(['id', 'columna_id', 'columna_nomina_id','titulo', 'tipo_dato', 'indice', 'formateo_entrada', 'formateo_salida', 'inicio', 'ancho', 'campo_modelo']);
        $this->dispatch('modal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'El Archivo fue actualizado correctamente.');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.unificador.columna-listado');
    }
}
