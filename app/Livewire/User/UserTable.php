<?php

namespace App\Livewire\User;

use App\Models\User;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class UserTable extends DataTableComponent
{

    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function mount(){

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

    //public function customView():string
    //{
        //return 'web.users.footer-table';
    //}

    public function filters(): array
    {
        return [
            TextFilter::make('Nombre')
                ->config([
                    'placeholder' => 'Buscar Nombre',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('users.name', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Apellidos')
                ->config([
                    'placeholder' => 'Buscar Apellidos',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('users.lastname', 'like', '%'.$value.'%');
                }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable(),
            Column::make("Nombre", "name")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value)),
            Column::make("Apellido", "lastname")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value)),
            Column::make("Email", "email")->sortable()->searchable()->collapseOnTablet(),
            Column::make("Celular", "celular")->searchable()->collapseOnTablet(),
            Column::make("Empresa", "empresas.razon_social")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Tipo Persona", "tipo_persona.titulo")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Cargo", "cargo.titulo")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            Column::make("Btn", "id")->format(function ($value) {
                return view('web.users.btn-user')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        return User::query();
    }

}
