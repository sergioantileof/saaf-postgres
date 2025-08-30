<?php

namespace App\Livewire\Bitacora;

use Livewire\Component;
use App\Models\Bitacora;
use App\Models\BitacoraProceso;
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

class BitacoraProcesoTable extends DataTableComponent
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
            $this->setColumnSelectStatus(false);

            $this->setConfigurableAreas([
                'before-toolbar' => [
                                        'livewire.bitacora.bitacora-table-btn'
                                    ]

                ]);
    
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
            ];
        }
    
        public function columns(): array
        {
            return [
                Column::make("Id", "id")->sortable(),
                Column::make("Categoría", "categoria")->sortable()->format(fn($value) => ucwords($value)),
                Column::make("Glosa", "glosa")->sortable()->searchable()->excludeFromColumnSelect(),
                Column::make("Parametro", "parametro3")->sortable()->searchable()->excludeFromColumnSelect(),
                Column::make("Fecha", "created_at")->sortable()->collapseOnTablet()->format(fn($value) => date('d-m-Y H:i', strtotime($value))),
            ];
        }
    
        function builder(): Builder
        {
        
            $user = Auth::user();
            
            return BitacoraProceso::orderBy("bitacora_procesos.id", "DESC");
        
        }
}
