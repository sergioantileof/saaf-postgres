<?php

namespace App\Livewire\Subnomina;

use App\Exports\DebitosExportar;
use App\Models\Debito;
use App\Exports\DeudaAuditoriaExportar;
use App\Models\EnvioEmail;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Maatwebsite\Excel\Facades\Excel;


class DebitoListado extends DataTableComponent
{
    public $subnomina_id;
    public $enviosEmails;

    public function exportarSelected()
    {
        if( $this->getSelected() )
        {
            $debitos = Debito::whereIn('id', $this->getSelected())->get();
            $this->clearSelected();
            return Excel::download(new DebitosExportar($debitos), 'DetalleDebitos_'.$this->subnomina_id.'.xlsx');
        }else{
            $this->dispatch("error", ["titulo" => "No hay registros seleccionados"]);
        }
    }

    public function verEnviosEmails($rut, $contrato)
    {
            $this->enviosEmails = EnvioEmail::where("envio_emails.rut", $rut)->where("envio_emails.parametro4", $contrato)->orderBy("envio_emails.periodo", "DESC")->get();
            $this->dispatch('abrir-modal', modal:'detalleEmail');
        
    }

    public function mount()
    {

    }

    public function configure(): void
    {

        $this->setEmptyMessage('No existen registros para mostrar');//Define el mensaje que muestra si la tabla no tiene resultados
        $this->setTableWrapperAttributes(['class' => 'border border-light']);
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
            
            'toolbar-left-start' => [
                                    'livewire.subnomina.envios-emails-modal', [
                                        'enviosEmails' => $this->enviosEmails
                                    ],
            ],
            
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

        return [
            TextFilter::make('Contrato')
                ->config([
                    'placeholder' => 'Buscar Contrato',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('debitos.contrato', '=', $value);
                }),
            TextFilter::make('Rut')
            ->config([
                'placeholder' => 'Buscar Rut',
                'maxlength' => '25',
            ])->filter(function(Builder $builder, string $value) {
                $builder->where('debitos.rut', 'like', '%'.$value.'%');
            }), 
            TextFilter::make('Razón Social')
            ->config([
                'placeholder' => 'Buscar Razón Social',
                'maxlength' => '25',
            ])->filter(function(Builder $builder, string $value) {
                $builder->where('debitos.razon_social', 'like', '%'.$value.'%');
            }),    
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Período", "periodo"),
            Column::make("Vencimiento", "vencimiento"),
            Column::make("Contrato", "contrato")->searchable(),
            Column::make("Rut", "rut")->searchable(),
            Column::make("Razón Social", "razon_social")->searchable()->format(fn($value) => ucwords($value)),
            Column::make("Folio", "folio_documento")->collapseOnTablet()->format(fn($value) => ($value)),
            Column::make("Total", "total")->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            //Column::make("Envíos", "emailsEnviados")->collapseOnTablet()->format(fn($value) => number_format($value, 0, ',', '.')),
            Column::make("Estado", "estado.titulo")->searchable()->format(fn($value) => ucwords($value)),
            Column::make("Acciones", "id")->format(function ($value, $row) {
                return view('web.subnominas.btn-debitos')->with('value', $value)->with('row', $row);
            }),
        ];
    }

    function builder(): Builder
    {
    
        return Debito::where("debitos.subnomina_id", $this->subnomina_id);
        /*
        return Debito::select(
            "debitos.id",
            "debitos.periodo",
            "debitos.vencimiento",
            "debitos.contrato",
            "debitos.rut",
            "debitos.razon_social",
            "debitos.folio_documento",
            "debitos.total", 
            DB::Raw("
                    (SELECT COUNT(envio_emails.id) 
                    FROM envio_emails 
                    WHERE envio_emails.rut = debitos.rut 
                    AND envio_emails.periodo = debitos.periodo 
                    AND envio_emails.parametro4 = debitos.contrato) as envios")
            )
            ->where("debitos.subnomina_id", $this->subnomina_id);
            */
    }
}
