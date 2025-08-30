<?php

namespace App\Livewire\Role;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class RoleTable extends DataTableComponent
{

    protected $listeners = [
        'actualizaTable' => 'mount'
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

    public function columns(): array
    {
        return [
            Column::make("Id", "id"),
            Column::make("Nombre", "name")->format(fn($value) => ucwords($value)),
            Column::make("Segmento", "guard_name")->format(fn($value) => ucwords($value)),
            Column::make("Acciones", "id")->format(function ($value) {
                return view('web.roles.btn-roles')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        return Role::query();
    }
}
