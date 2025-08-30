<?php

namespace App\Livewire\Caja;

use App\Models\Caja;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
class CajaTable extends DataTableComponent
{
    public $user_id, $empresa_id;
    public $cajas;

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
            Column::make("Fecha Apertura", "fecha_apertura")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Fecha Cierre", "fecha_cierre")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Total", "total_caja")->sortable()->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Débitos", "total_debito")->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Créditos", "total_credito")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Diferencia", "total_diferencia")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Cantidad", "cantidad_comprobante")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            
            Column::make("Estado", "estado.titulo")->format(fn($value) => ucwords($value)),

            Column::make("Acciones", "id")->format(function ($value) {
                return view('web.cajas.btn-caja')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        return Caja::query()->where('user_id', $this->user_id);
    }

}
