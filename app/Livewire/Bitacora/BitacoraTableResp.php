<?php

namespace App\Livewire\Bitacora;

use App\Models\Bitacora;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class BitacoraTableResp extends DataTableComponent
{
    public $empresa_id;

    protected $listeners = [
        'actualizaClienteTable' => 'mount'
    ];

    public function mount()
    {
        $this->setFilter('fecha', date('Y-m-d H:i:s'));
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
        //$this->setColumnSelectStatus(false);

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
            TextFilter::make('Categoría')
                ->config([
                    'placeholder' => 'Buscar Categoría',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('bitacoras.categoria', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Glosa')
                ->config([
                    'placeholder' => 'Buscar Glosa',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('bitacoras.glosa', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Rut')
            ->config([
                'placeholder' => 'Buscar Rut',
                'maxlength' => '25',
            ])->filter(function(Builder $builder, string $value) {
                $builder->where('bitacoras.rut', 'like', '%'.$value.'%');
            }),    
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Categoría", "categoria")->sortable()->format(fn($value) => ucwords($value)),
            Column::make("Glosa", "glosa")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Rut", "rut")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Fecha", "fecha")->sortable()->collapseOnTablet()->format(fn($value) => date('d-m-Y H:i', strtotime($value))),
        ];
    }

    function builder(): Builder
    {
        return Bitacora::query()->orderBy("bitacoras.id", "DESC");
    }
}
