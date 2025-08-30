<?php

namespace App\Livewire\RendicionRecaudadores;

use App\Models\Disco;
use App\Models\Recaudador;
use App\Models\RendicionRecaudador;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class RendicionRecaudadorTable extends DataTableComponent
{
   
    public $empresa_id;
    public $recaudadores;
    public $discos;
    
    public $id;
    public $recaudador_id;
    public $disco_id;
    public $titulo;
    public $archivo;
    public $validacion;
    public $formato;
    public $delimitador;
    public $fila_inicio;
    public $observacion;
    public $estado_id;
    public $user_id;
    public $key_agenda_proceso;

    public $disabled;

    protected $listeners = [
        'actualizaCobroTable' => 'mount'
    ];

    protected $rules = [
        'recaudador_id' => 'required',
        'disco_id' => 'required',
        'titulo' => 'required',
        'archivo' => 'required',
        'validacion' => 'required',
        'formato' => 'required',
        'delimitador' => 'required',
        'fila_inicio' => 'required',
        'estado_id' => 'required'
    ];

    public function mount()
    {
        $this->recaudadores = Recaudador::all();
        $this->discos = Disco::all();

    }

    public function configure(): void
    {

        // Define el mensaje que muestra si la tabla no tiene resultados
        $this->setEmptyMessage('No existen registros para mostrar');

        $this->setTableWrapperAttributes([
            'class' => 'border border-gray-100 px-1 py-1',
          ]);

        $this->setPrimaryKey('id');

        $this->setSingleSortingDisabled();

        $this->setDefaultSort('id', 'desc');

        $this->setPageName('page');

        $this->setPaginationStatus(true);

        $this->setPerPageAccepted([20, 40, 60, 100]);

        $this->setPerPage(20);

        //Deshabilitar la selección de columnas
        $this->setColumnSelectStatus(false);

        $this->setConfigurableAreas([
            'after-pagination' => [
                'livewire.rendicion-recaudadores.rendicion-recaudador-footer', [
                    'recaudadores' => $this->recaudadores,
                    'discos' => $this->discos,
                    'disabled' => $this->disabled
                ]
            ]
        ]);

    }

    public function formEditar($id)
    {
        $this->disabled = "";
        $Select = RendicionRecaudador::find($id);

        $this->id = $Select->id;
        $this->recaudador_id = $Select->recaudador_id;
        $this->disco_id = $Select->disco_id;
        $this->titulo = $Select->titulo;
        $this->archivo = $Select->archivo;
        $this->validacion = $Select->validacion;
        $this->formato = $Select->formato;
        $this->delimitador = $Select->delimitador;
        $this->fila_inicio = $Select->fila_inicio;
        $this->observacion = $Select->observacion;
        $this->estado_id = $Select->estado_id;
        $this->user_id = $Select->user_id;
        $this->key_agenda_proceso = $Select->key_agenda_proceso;

        $this->dispatch('abrirModal');
    }

    public function formVisualizar($id)
    {
        $this->disabled = "disabled";
        $Select = RendicionRecaudador::find($id);

        $this->id = $Select->id;
        $this->recaudador_id = $Select->recaudador_id;
        $this->disco_id = $Select->disco_id;
        $this->titulo = $Select->titulo;
        $this->archivo = $Select->archivo;
        $this->validacion = $Select->validacion;
        $this->formato = $Select->formato;
        $this->delimitador = $Select->delimitador;
        $this->fila_inicio = $Select->fila_inicio;
        $this->observacion = $Select->observacion;
        $this->estado_id = $Select->estado_id;
        $this->user_id = $Select->user_id;
        $this->key_agenda_proceso = $Select->key_agenda_proceso;

        $this->dispatch('abrirModalVisualizar');
    }

    public function actualizar()
    {

        $this->validate($this->rules);

        RendicionRecaudador::where("id", "=", $this->id)
        ->update([
            'recaudador_id' => $this->recaudador_id,
            'disco_id' => $this->disco_id,
            'titulo' => $this->titulo,
            'archivo' => ($this->archivo == '0') ? NULL : $this->archivo,
            'validacion' => $this->validacion,
            'formato' => $this->formato,
            'delimitador' => $this->delimitador,
            'fila_inicio' => $this->fila_inicio,
            'observacion' => $this->observacion,
            'key_agenda_proceso' => $this->key_agenda_proceso,
            'estado_id' => $this->estado_id,
            'created_at' => NOW()
        ]);
        
        $this->reset(['recaudador_id', 'disco_id', 'titulo', 'archivo', 'validacion', 'formato', 'delimitador', 'fila_inicio', 'observacion', 'key_agenda_proceso']);
        $this->dispatch('actualizaCobroTable');
        $this->dispatch('cerrarModal');
        $this->dispatch('alert', ['titulo' => 'La rendición para el recaudador se modifcó correctamente', 'icono' => 'success']);        
    }

    public function bulkActions(): array
    {
        return [
            //'exportar' => 'Export',
        ];
    }

    public function filters(): array
    {
        return [
            TextFilter::make('Título')
                ->config([
                    'placeholder' => 'Buscar',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('rendicion_recaudadores.titulo', 'like', '%'.$value.'%');
                }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable()->format(fn($value) => ucfirst($value)  ),
            Column::make("Recaudador", "recaudador.razon_social")->sortable()->searchable()->format(fn($value) => ucwords($value)),
            Column::make("Formato", "formato"),
            Column::make("Delimitador", "delimitador"),
            Column::make("Fila Inicio", "fila_inicio"),
            Column::make("Unión", "union"),
            Column::make("Rendición", "genera_rendicion"),
            Column::make("Título", "titulo")->sortable()->collapseOnTablet(),
            Column::make("Estado", "estado.titulo")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Acciones", "id")->format(function ($value, $row) {
                return view('web.rendicion-recaudadores.btn-rendicion-recaudador', compact('value', 'row'));
            }),
        ];
    }

    function builder(): Builder
    {
        $user = Auth::user();
        $ids = [];
        foreach($user->nominas as $nomina)
        {
            array_push($ids, $nomina->cobro_id);
        }
        return RendicionRecaudador::query();
    }
}
