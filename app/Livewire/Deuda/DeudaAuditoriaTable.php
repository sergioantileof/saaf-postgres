<?php

namespace App\Livewire\Deuda;

use App\Exports\DeudaAuditoriaExportar;
use App\Models\DeudaAuditoria;
use App\Models\User;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Maatwebsite\Excel\Facades\Excel;

class DeudaAuditoriaTable extends DataTableComponent
{

    public $subnomina_id;
    public $user_id = 1;

        public function exportarSelected()
        {

            if( $this->getSelected() )
            {

                $deudas_auditorias = DeudaAuditoria::whereIn('id', $this->getSelected())->get();
                $this->clearSelected();
                return Excel::download(new DeudaAuditoriaExportar($deudas_auditorias), 'Detalle_Comparacion_'.$this->subnomina_id.'.xlsx');
            
            }else{
                
                //return Excel::download(new DeudaAuditoriaExportar($this->getRows()), 'Detalle_Comparacion_'.$this->subnomina_id.'.xlsx');
                $this->dispatch("error", ["titulo" => "No hay registros seleccionados"]);

            }

        }

        public function mount()
        {
    
        }
    
        public function configure(): void
        {
    
            $this->setEmptyMessage('No existen registros para mostrar');//Define el mensaje que muestra si la tabla no tiene resultados
            $this->setTableWrapperAttributes([
                'class' => 'border border-light',
              ]);
            $this->setPrimaryKey('id');
            $this->setSingleSortingDisabled();
            $this->setDefaultSort('id', 'asc');
            $this->setPageName('page');
            $this->setPaginationStatus(true);
            $this->setPerPageAccepted([25, 50, 100, 150, 200]);
            //$this->setPaginationMethod('simple');
            //$this->setPaginationMethod('cursor');
            $this->setPerPageFieldAttributes([
                'class' => 'border-red-500 focus:border-indigo-300 focus:ring-indigo-200 dark:bg-red-700 dark:text-white dark:border-red-600', // Add these classes to the dropdown
                'default-colors' => false, // Do not output the default colors
                'default-styles' => true, // Output the default styling
            ]);

            $this->setbulkActions(['exportarSelected' => 'Exportar']);
            $this->setPerPage(25);

            $this->setConfigurableAreas([
                /*
                'toolbar-left-start' => [
                                        'livewire.subnomina.paginacion2', [
                                            'subnomina_id' => $this->subnomina_id,
                                            'user' => User::where("id", $this->user_id)->first(),
                                            //'user' => resolve(User::class)->get($this->user_id),
                                        ],
                ],
                */
                //'before-tools' => 'livewire.subnomina.paginacion2',
                //'toolbar-left-start' => 'livewire.subnomina.paginacion2',
                //'toolbar-left-end' =>  'livewire.subnomina.paginacion2',
                //'toolbar-right-start' =>  'livewire.subnomina.paginacion2',
                //'toolbar-right-end' =>  'livewire.subnomina.paginacion2',
                //'before-toolbar' =>  'livewire.subnomina.paginacion2',
                //'after-toolbar' =>  'livewire.subnomina.paginacion2',
                //'before-pagination' => 'livewire.subnomina.paginacion2',
                //'after-pagination' => 'livewire.subnomina.paginacion2',
              ]);

        }
    
        public function filters(): array
        {
            $CategM = array('' => 'Todos');
            $Categs = DeudaAuditoria::select(DB::Raw("DISTINCT categoria"))->where("subnomina_id", $this->subnomina_id)->get();

            foreach($Categs as $Categ)
            {
                $CategM[$Categ->categoria] = ucwords($Categ->categoria);
            }

            $ClasifM = array('' => 'Todos');
            $Clasifs = DeudaAuditoria::select(DB::Raw("DISTINCT clasificacion"))->where("subnomina_id", $this->subnomina_id)->get();

            foreach($Clasifs as $Clasif)
            {
                $ClasifM[$Clasif->clasificacion] = ucwords($Clasif->clasificacion);
            }            

            return [
                SelectFilter::make('Categoría')
                ->options($CategM)
                ->filter(function(Builder $builder, string $value) {
                    if( !empty($value) )
                    $builder->where('deuda_auditorias.categoria', '=', $value);
                }),
                SelectFilter::make('Clasificación')
                ->options($ClasifM)
                ->filter(function(Builder $builder, string $value) {
                    if( !empty($value) )
                    $builder->where('deuda_auditorias.clasificacion', '=', $value);
                }),
                TextFilter::make('Nombre')
                    ->config([
                        'placeholder' => 'Buscar Nombre',
                        'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('deuda_auditorias.nombres', 'like', '%'.$value.'%');
                    }),
                TextFilter::make('Rut')
                ->config([
                    'placeholder' => 'Buscar Rut',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deuda_auditorias.rut', 'like', '%'.$value.'%');
                }), 
                TextFilter::make('Póliza')
                ->config([
                    'placeholder' => 'Buscar Póliza',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deuda_auditorias.poliza', 'like', '%'.$value.'%');
                }),    
            ];
        }
    
        public function columns(): array
        {
            return [
                Column::make("Id", "id")->sortable(),
                Column::make("Categoría", "categoria")->sortable()->searchable()->format(fn($value) => ucwords($value)),
                Column::make("Clasificación", "clasificacion")->sortable()->format(fn($value) => ucwords($value)),
                Column::make("Rut", "rut")->sortable()->searchable(),
                Column::make("Nombre", "nombres")->sortable()->searchable()->format(fn($value) => ucwords($value)),
                Column::make("Póliza", "poliza")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ($value)),
                Column::make("Período", "periodo")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => date('Y-m', strtotime($value))),
                Column::make("$ Anterior", "total_anterior")->sortable()->collapseOnTablet()->format(fn($value) => ($value)),
                Column::make("$ Actual", "total_actual")->sortable()->collapseOnTablet()->format(fn($value) => ($value)),
                Column::make("%", "porcentaje")->sortable()->collapseOnTablet()->format(fn($value) => ($value*100)),
            ];
        }
    
        function builder(): Builder
        {
        
            return DeudaAuditoria::query()->where("subnomina_id", $this->subnomina_id);
        
        }
}
