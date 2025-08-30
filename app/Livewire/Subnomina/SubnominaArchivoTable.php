<?php

namespace App\Livewire\Subnomina;

use App\Exports\DeudaAuditoriaExportar;
use App\Models\DeudaAuditoria;
use App\Models\Documento;
use App\Models\User;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Maatwebsite\Excel\Facades\Excel;

class SubnominaArchivoTable extends DataTableComponent
{

    public $empresa_id;
    public $user_id = 1;
    /*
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
    */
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

            //$this->setbulkActions(['exportarSelected' => 'Exportar']);
            $this->setPerPage(25);
        }
    
        public function filters(): array
        {
            /*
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
            */
            return [
                /*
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
                */
                TextFilter::make('Título')
                    ->config([
                        'placeholder' => 'Buscar Título',
                        'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('documentos.titulo', 'like', '%'.$value.'%');
                    }),
                TextFilter::make('Rut')
                ->config([
                    'placeholder' => 'Buscar Rut',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('documentos.rut', 'like', '%'.$value.'%');
                }), 
                TextFilter::make('Póliza')
                ->config([
                    'placeholder' => 'Buscar Póliza',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('documentos.parametro1', 'like', '%'.$value.'%');
                }),    
            ];
        }
    
        public function columns(): array
        {
            return [
                Column::make("Id", "id")->sortable(),
                Column::make("Rut", "rut")->sortable()->searchable()->collapseOnTablet(),
                Column::make("Título", "titulo")->sortable()->searchable(),
                Column::make("Parámetro 1", "parametro1")->sortable()->searchable(),
                Column::make("Parámetro 2", "parametro2")->sortable()->searchable(),
                Column::make("Parámetro 3", "parametro3")->sortable()->searchable(),
                Column::make("Registros", "cantidad")->sortable()->collapseOnTablet(),
                Column::make("Fecha", "created_at")->sortable()->collapseOnTablet()->format(fn($value) => date('d-m-Y', strtotime($value))),
                Column::make("Acciones", "id")->format(function ($value) {
                    return view('web.subnominas.btn-archivo')->with('value', $value);
                }),
            ];
        }
    
        function builder(): Builder
        {
        
            return Documento::query()->where("documentos.empresa_id", $this->empresa_id)->orderBy("documentos.id", "desc");
        
        }
}