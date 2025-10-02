<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class CobroTable extends DataTableComponent
{
   
    public $empresa_id;

    protected $listeners = [
        'actualizaCobroTable' => 'mount'
    ];

    public function mount()
    {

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

    }

    public function bulkActions(): array
    {
        return [
            //'exportar' => 'Export',
        ];
    }


    public function filters(): array
    {

        $NominasMatriz = array('' => 'Todos');
        $nominas = Cobro::select("cobros.id", "cobros.titulo")->orderBy("cobros.id", "asc")->get();

        foreach($nominas as $nomina)
        {
            $NominasMatriz[$nomina->id] = $nomina->id . ' - ' . ucwords($nomina->titulo);
        }

        return [
            TextFilter::make('Título')
                ->config([
                    'placeholder' => 'Buscar Cobro',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('cobros.titulo', 'like', '%'.$value.'%');
            }),
            SelectFilter::make('Nómina')
                ->options($NominasMatriz)
                ->filter(function(Builder $builder, string $value) {
                    if( !empty($value) )
                    $builder->where('cobros.id', '=', $value);
            }),                
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable()->format(fn($value) => ucfirst($value)  ),
            Column::make("Título", "titulo")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value)),
            Column::make("Desde", "desde")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Hasta", "hasta")->sortable()->collapseOnTablet(),
            Column::make("Importar", "importar")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Formato", "importar_formato")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Categoría", "categoria")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Respuesta", "respuesta")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Reintento", "reintento")->sortable()->collapseOnTablet(),
            Column::make("Agrupa", "agrupa")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Acciones", "id")->format(function ($value, $row) {
                return view('web.cobros.btn-cobro', compact('value', 'row'));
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
        return Cobro::query()->with(['columnas_nominas'])->whereIn('id', $ids)->where('empresa_id', '=', $this->empresa_id);
    }
}
