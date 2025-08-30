<?php

namespace App\Livewire\Empresa;

use App\Models\Empresa;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;


class EmpresaTable extends DataTableComponent
{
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
          TextFilter::make('Razon Social')
                ->config([
                    'placeholder' => 'Buscar Razon Social',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('empresas.razon_social', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Persona')
                ->config([
                    'placeholder' => 'Buscar Contacto',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('empresas.persona', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Rut')
            ->config([
                'placeholder' => 'Buscar Rut',
                'maxlength' => '25',
            ])->filter(function(Builder $builder, string $value) {
                $builder->where('empresas.rut', 'like', '%'.$value.'%');
            }),                
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable(),
            Column::make("Razon Social", "razon_social")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Rut", "rut")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Dv", "dv")->sortable()->collapseOnTablet(),
            Column::make("Persona", "persona")->collapseOnTablet(),
            Column::make("Email", "email")->sortable()->searchable()->collapseOnTablet(),
            Column::make("Teléfono", "telefono")->sortable()->searchable()->collapseOnTablet(),
            Column::make("Acciones", "id")->format(function ($value) {
                return view('web.empresas.btn-empresa')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        return Empresa::query();
    }
}
