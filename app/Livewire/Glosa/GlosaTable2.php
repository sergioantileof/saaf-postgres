<?php

namespace App\Livewire\Glosa;

use App\Models\Caja;
use App\Models\ComprobanteDetalle;
use App\Models\GlosaHistorico;
use Livewire\Component;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Barryvdh\DomPDF\Facade\Pdf;

class GlosaTable2 extends DataTableComponent
{
    public $user_id, $empresa_id;

    protected $listeners = [
        'actualizaCajaTable' => 'mount'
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

    public function filters(): array
    {
        return [
            TextFilter::make('Glosa')
                ->config([
                    'placeholder' => 'Buscar Glosa',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('glosa_historicos.glosa', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Rut')
                ->config([
                    'placeholder' => 'Buscar Rut',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('glosa_historicos.rut', 'like', '%'.$value.'%');
                }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable(),
            Column::make("Glosa", "glosa")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Acción", "accion")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Rut", "rut")->sortable()->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Póliza", "poliza")->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Contrato", "contrato")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Acciones", "id")->format(function ($value) {
                return view('web.glosas.btn-glosa')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        return GlosaHistorico::query();
    }

}
