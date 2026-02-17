<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Credito;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;

use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class ConciliacionTable extends DataTableComponent
{

    public $empresa_id;

        protected $listeners = [
            'aclararMasivo' => 'aclarar'

        ];

        public function mount()
        {
    
        }

        public function aclararMasivo()
        {
            //dd($this->getSelected());

            $this->dispatch('abrirModal', titulo: 'El usuario se agregó correctamente', icono: 'success');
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
    
            $this->setPerPageAccepted([20, 50, 100, 150, 200]);
    
            $this->setbulkActions(['aclararMasivo' => 'Aclarar Masivo']);

            $this->setPerPage(20);
    
            $this->setConfigurableAreas([
            
            'before-toolbar' => [
                                    'web.conciliaciones.boton-conciliacion', [
                                        'empresa_id' => $this->empresa_id
                                    ]
                                ],
            'after-pagination' => [
                                    'web.conciliaciones.footer-table', [
                                        'empresa_id' => $this->empresa_id
                                    ]
                                ],
            //'before-tools' => 'web.conciliaciones.btn-conciliacion',
            //'toolbar-left-start' => 'web.conciliaciones.btn-conciliacion',
            //'toolbar-left-end' =>  'web.conciliaciones.btn-conciliacion',
            //'toolbar-right-start' =>  'web.conciliaciones.btn-conciliacion',
            //'toolbar-right-end' =>  'web.conciliaciones.btn-conciliacion',
            //'before-toolbar' =>  'web.conciliaciones.btn-conciliacion',
            //'after-toolbar' =>  'web.conciliaciones.btn-conciliacion',
            //'before-pagination' => 'web.conciliaciones.btn-conciliacion',
            //'after-pagination' => 'web.conciliaciones.btn-conciliacion',
            ]);
    
        }
    
        public function filters(): array
        {
            return [
                TextFilter::make('Glosa')
                    ->config([
                        'placeholder' => 'Buscar Glosa',
                        'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('creditos.descripcion_movimiento', 'like', '%'.$value.'%');
                    }),
            ];
        }
    
        public function columns(): array
        {
            return [
                //Column::make("Id", "id")->sortable(),
                Column::make("Rut", "rut")->sortable()->searchable(),
                Column::make("Cta Cte", "cta_cte")->sortable()->searchable()->format(fn($value) => ucwords($value)),
                //Column::make("Sucursal 1", "sucursal_1")->sortable()->format(fn($value) => ucwords($value)),
                Column::make("Fecha", "fecha")->sortable()->format(fn($value) => ucwords($value)),
                Column::make("Monto", "monto")->sortable()->searchable()->format(fn($value) => strtoupper($value)),
                Column::make("Glosa", "descripcion_movimiento")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                //Column::make("sucursal", "sucursal")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Glosa", "descripcion_movimiento")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                //Column::make("Estado", "estados.titulo")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                //Column::make("Acciones", "id")->format(function ($value) {
                //    return view('web.conciliaciones.btn-conciliacion')->with('value', $value);
                //}),
            ];
        }
    
        function builder(): Builder
        {
            return Credito::query()->join("estados", "estados.id", "creditos.estado_id")->select("creditos.*", "estados.titulo")->where("creditos.empresa_id", $this->empresa_id);
        
        }
}
