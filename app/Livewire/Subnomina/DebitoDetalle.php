<?php

namespace App\Livewire\Subnomina;

use App\Models\ColumnaNomina;
use App\Models\Deuda;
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

class DebitoDetalle extends DataTableComponent
{
        public $cobro_id;
        public $subnomina_id;

        public $rut;
        public $contrato;
        public $periodo;
    
        protected $listeners = [
            'actualizaDeudaTable' => 'mount'
        ];
    
        public function mount()
        {
    
        }
    
        public function configure(): void
        {
            // Define el mensaje que muestra si la tabla no tiene resultados
            $this->setEmptyMessage('No existen registros para mostrar');
            $this->setTableWrapperAttributes(['class' => 'border border-gray-100 px-1 py-1']);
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
                TextFilter::make('Póliza')
                    ->config([
                        'placeholder' => 'Buscar póliza',
                        'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('deudas.poliza', 'like', '%'.$value.'%');
                    }),
                TextFilter::make('Contratante')
                ->config([
                    'placeholder' => 'Buscar contratante',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deudas.contratante', 'like', '%'.$value.'%');
                }),  
    
                TextFilter::make('Rut')
                ->config([
                    'placeholder' => 'Buscar Rut',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deudas.rut', '=', $value);
                }),  
                TextFilter::make('Rut 2')
                ->config([
                    'placeholder' => 'Buscar Rut 2',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deudas.rut_2', '=', $value);
                }),  
                TextFilter::make('Nombre')
                ->config([
                    'placeholder' => 'Buscar Nombre',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deudas.nombres', 'like', '%'.$value.'%');
                }),
                TextFilter::make('Apellido Paterno')
                ->config([
                    'placeholder' => 'Buscar Apell. Pat',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deudas.apellidos_1', 'like', '%'.$value.'%');
                }), 
                TextFilter::make('Apellido Materno')
                ->config([
                    'placeholder' => 'Buscar Apell. Mat',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('deudas.apellidos_2', 'like', '%'.$value.'%');
                }),    
            ];
        }
    
        public function columns(): array
        {
            $columnaNominas = ColumnaNomina::getColunaNominaGrilla($this->cobro_id);
    
            $matriz = array();
    
            //$matriz[] = Column::make("Id", "id")->sortable();
    
            foreach ($columnaNominas as $columnaNomina) {
                if($columnaNomina->nombre == 'total')
                {
                    $matriz[] = Column::make($columnaNomina->titulo, $columnaNomina->nombre)->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => number_format($value, 0, ',', '.'));
                }else{
                    $matriz[] = Column::make($columnaNomina->titulo, $columnaNomina->nombre)->sortable()->searchable()->excludeFromColumnSelect();
                }
    
            }
    
            $matriz[] = Column::make("Estado", "estado.titulo")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value));
    
            $matriz[] = Column::make("Acciones", "id")->format(function ($value) {
                        return view('web.deudas.btn-deuda')->with('value', $value);
                    });
    
            return $matriz;
    
        }
    
        function builder(): Builder
        {
            return Deuda::query()->where('cobro_id', '=', $this->cobro_id)
                                    ->where('rut', '=', $this->rut)
                                    ->where('poliza', '=', $this->contrato)
                                    ->where('periodo', '=', $this->periodo)
                                    ->where('subnomina_id', '=', $this->subnomina_id);
        }
    }
