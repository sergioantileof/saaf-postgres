<?php

namespace App\Livewire\Contacto;

use App\Models\Contacto;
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

class ContactoActualizaTable extends DataTableComponent
{
   
    public $empresa_id;

    protected $listeners = [
        'actualizaContactoTable' => 'mount'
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
            TextFilter::make('Código')
            ->config([
                'placeholder' => 'Buscar Código',
                'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('contactos.codigo', 'like', '%'.$value.'%');
            }),  
            TextFilter::make('Nombre')
                ->config([
                    'placeholder' => 'Buscar Nombre',
                    'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('contactos.nombre', 'like', '%'.$value.'%');
            }),
            TextFilter::make('Valor')
            ->config([
                'placeholder' => 'Buscar Valor',
                'maxlength' => '25',
                    ])->filter(function(Builder $builder, string $value) {
                        $builder->where('contactos.valor', 'like', '%'.$value.'%');
            }),    
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable(),
            Column::make("Código", "codigo")->sortable()->searchable()->excludeFromColumnSelect(),
            Column::make("Nombre", "nombre")->searchable()->excludeFromColumnSelect(),
            Column::make("Valor", "valor")->searchable()->excludeFromColumnSelect(),
            Column::make("Destino", "destino")->searchable()->excludeFromColumnSelect()->format(fn($value) => ucfirst($value)),        
            Column::make("Cliente Rut", "cliente.rut")->searchable()->excludeFromColumnSelect()->format(fn($value) => ucfirst($value)),
            Column::make("Cliente", "cliente.nombres")->searchable()->excludeFromColumnSelect()->format(fn($value) => ucfirst($value)),
            Column::make("Tipo", "tipo")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucfirst($value)),
            Column::make("Estado", "estado.titulo")->sortable()->searchable()->excludeFromColumnSelect()->format(fn($value) => ucfirst($value)),
            Column::make("Acciones", "id")->format(function ($value) {
                return view('web.contactos.btn-contacto')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        $user = Auth::user();
        return Contacto::query()->where('contactos.empresa_id', '=', $this->empresa_id);
    }
}
