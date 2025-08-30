<?php

namespace App\Livewire\Role;

use Spatie\Permission\Models\Permission;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Spatie\Permission\Models\Role;

class PermisoTable extends DataTableComponent
{

    public $rol_id;
    public $roles;

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function bulkActions(): array
    {
        return [
            'asignarRol' => 'Asignar Rol',
        ];
    }

    public function mount()
    {
        $this->roles = Role::all();
    }

    public function asignarRol()
    {
        $contar = 0;
        $permisos_ids = $this->getSelected();
        $role = Role::find($this->rol_id);

        foreach($permisos_ids as $permiso_id)
        {
            $permiso = Permission::find($permiso_id);
            $existe = $role->hasPermissionTo($permiso->name);
            if(!$existe)
            {
                $role->givePermissionTo($permiso->name);
                $contar++;
            }
        }

        if($contar > 0)
        {
            $this->dispatch('alerta', titulo:'La asignación de '.$contar.' registro(s) se realizó con éxito');
        }else{
            $this->dispatch('alerta', titulo:'No se realizó ninguna asignación');
        }
        $this->clearSelected();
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
            
            'toolbar-right-start' => [
                                    'livewire.role.role-lista', [
                                        'roles' => $this->roles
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

    public function columns(): array
    {
        return [
            Column::make("Id", "id"),
            Column::make("Nombre", "name")->searchable(),
            Column::make("Módulo", "modulo")->searchable()->format(fn($value) => ucwords($value)),
            Column::make("Descripción", "descripcion")->searchable()->format(fn($value) => ($value)),
            Column::make("Segmento", "guard_name")->format(fn($value) => ucwords($value)),
            //Column::make("Acciones", "id")->format(function ($value) {
            //    return view('web.roles.btn-roles')->with('value', $value);
            //}),
        ];
    }

    function builder(): Builder
    {
        return Permission::query();
    }
}
