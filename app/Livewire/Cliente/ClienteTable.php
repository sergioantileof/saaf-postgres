<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;
use Rappasoft\LaravelLivewireTables\Views\Columns\ButtonGroupColumn;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\NumberFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class ClienteTable extends DataTableComponent
{
    public $empresa_id;

    protected $listeners = [
        'actualizaClienteTable' => 'mount'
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
        return [
            TextFilter::make('Rut')
            ->config([
                'placeholder' => 'Buscar Rut',
                'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('clientes.rut', 'like', '%'.$value.'%');
            }),  
            TextFilter::make('Nombres')
                ->config([
                    'placeholder' => 'Buscar Nombre',
                    'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('clientes.nombres', 'like', '%'.$value.'%');
            }),
            TextFilter::make('Apellidos')
            ->config([
                'placeholder' => 'Buscar Apellidos',
                'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('clientes.apellidos', 'like', '%'.$value.'%');
            }),    
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable(),
            Column::make("Nombres", "nombres")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value)),
            Column::make("Apellidos", "apellidos")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value)),
            Column::make("Rut", "rut")->sortable()->searchable()->collapseOnTablet(),
            Column::make("Dv", "dv")->sortable()->collapseOnTablet(),
            Column::make("Tipo", "tipo_persona")->sortable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Acciones", "id")->format(function ($value) {
                $cli = Cliente::query()->where('id', '=', $value)->first();
                return view('web.clientes.btn-cliente')->with('value', $value)->with('emp_id', $cli->empresa_id);
            }),
        ];
    }

    function builder(): Builder
    {
        $user = Auth::user();
        return Cliente::query()->where('empresa_id', '=', $this->empresa_id);
    }
}