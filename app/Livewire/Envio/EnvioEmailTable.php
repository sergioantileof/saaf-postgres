<?php

namespace App\Livewire\Envio;

use App\Exports\EnvioEmailExportar;
use App\Models\EnvioEmail;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EnvioEmailTable extends DataTableComponent
{

    public $empresa_id;
    public $cobro_id;

        protected $listeners = [
            'actualizaCartolaTable' => 'mount'
        ];

        public function exportarExcel()
        {

            if( $this->getSelected() )
            {

                $envioEmail = EnvioEmail::whereIn('id', $this->getSelected())->get();
                $this->clearSelected();
                return  Excel::download(new EnvioEmailExportar($envioEmail), 'DetalleEnvioEmail_'.date("YmdHi").'.xlsx');
            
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
            $this->setbulkActions(['exportarExcel' => 'Exportar']);
            $this->setPerPage(50);
        }
    
        public function filters(): array
        {
            $Select1D = array('' => 'Todos');
            $Selects1 = EnvioEmail::select(DB::Raw("DISTINCT evento as dato"))->get();
            $Select2D = array('' => 'Todos');
            $Selects2 = EnvioEmail::select(DB::Raw("DISTINCT evento_2 as dato"))->get();
            $Select3D = array('' => 'Todos');
            $Selects3 = EnvioEmail::select(DB::Raw("DISTINCT periodo as dato"))->get();

            foreach($Selects1 as $Select1)
            {
                $Select1D[$Select1->dato] = ucwords($Select1->dato);
            }
            foreach($Selects2 as $Select2)
            {
                $Select2D[$Select2->dato] = ucwords($Select2->dato);
            }
            foreach($Selects3 as $Select3)
            {
                $Select3D[$Select3->dato] = ucwords($Select3->dato);
            }

            return [
                SelectFilter::make('Evento Envío')
                ->options($Select1D)
                ->filter(function(Builder $builder, string $value) {
                    if( !empty($value) )
                    $builder->where('envio_emails.evento', '=', $value);
                }),
                SelectFilter::make('Evento Lectura')
                ->options($Select2D)
                ->filter(function(Builder $builder, string $value) {
                    if( !empty($value) )
                    $builder->where('envio_emails.evento_2', '=', $value);
                }),
                SelectFilter::make('Período')
                ->options($Select3D)
                ->filter(function(Builder $builder, string $value) {
                    if( !empty($value) )
                    $builder->where('envio_emails.periodo', '=', $value);
                }),
                TextFilter::make('Rut')
                    ->config([
                        'placeholder' => 'Buscar Rut',
                        'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('envio_emails.rut', 'like', '%'.$value.'%');
                    }),
                TextFilter::make('Email')
                ->config([
                    'placeholder' => 'Buscar Email',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('envio_emails.email', 'like', '%'.$value.'%');
                }),
                TextFilter::make('Asunto')
                ->config([
                    'placeholder' => 'Buscar Asunto',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('envio_emails.asunto', 'like', '%'.$value.'%');
                }),                    
            ];
        }
    
        public function columns(): array
        {
            return [
                Column::make("Id", "id")->sortable(),
                Column::make("Categoría", "categoria")->format(fn($value) => ucwords($value)),
                Column::make("Período", "periodo")->searchable()->format(fn($value) => ucwords($value)),
                Column::make("Email", "email"),
                Column::make("Asunto", "asunto")->searchable(),
                Column::make("Rut", "rut")->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Envio", "evento")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Envio Fecha", "evento_fecha")->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Lectura", "evento_2")->sortable()->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
                Column::make("Lectura Fecha", "evento_2_fecha")->searchable()->collapseOnTablet()->format(fn($value) => ucwords($value)),
            ];
        }
    
        function builder(): Builder
        {
            return EnvioEmail::query()->where("envio_emails.cobro_id", $this->cobro_id)->where("envio_emails.empresa_id", $this->empresa_id)->orderBy("envio_emails.created_at", "DESC");
        
        }
}
