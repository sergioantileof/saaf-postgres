<?php

namespace App\Livewire\Cartola;

use App\Models\Cartola;
use App\Models\CartolaUser;
use App\Models\User;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class CartolaTable extends DataTableComponent
{

    public $empresa_id;

        protected $listeners = [
            'actualizaCartolaTable' => 'mount'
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
            $this->setDefaultSort('id', 'asc');
            $this->setPageName('page');
            $this->setPaginationStatus(true);
            $this->setPerPageAccepted([50, 100, 150, 200]);
            //$this->setbulkActions(['exportarSelected' => 'Exportar']);
            $this->setPerPage(50);
        }
    
        public function filters(): array
        {
            return [
                TextFilter::make('Cta. Cte.')
                    ->config([
                        'placeholder' => 'Buscar Cta. Cte.',
                        'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('cartolas.cta_cte', 'like', '%'.$value.'%');
                    }),
            ];
        }
    
        public function columns(): array
        {
            return [
                Column::make("Id", "id")->sortable(),
                Column::make("Banco", "banco.abreviado")->sortable()->searchable()->format(fn($value) => ucwords($value)),
                Column::make("Cta Cte", "cta_cte")->sortable()->searchable()->format(fn($value) => ucwords($value)),
                Column::make("Abono/Cargo", "cargo_abono")->sortable()->format(fn($value) => ucwords($value)),
                Column::make("Frecuencia", "frecuencia")->sortable()->format(fn($value) => ucwords($value)),
                Column::make("Moneda", "moneda")->sortable()->searchable()->format(fn($value) => strtoupper($value)),
                Column::make("Ejecución", "ejecucion")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Formato", "formato")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Estado", "estado.titulo")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Acciones", "id")->format(function ($value) {
                    return view('web.cartolas.btn-cartola')->with('value', $value);
                }),
            ];
        }
    
        function builder(): Builder
        {
        
            return Cartola::query()->where("cartolas.empresa_id", $this->empresa_id);
        
        }
}
