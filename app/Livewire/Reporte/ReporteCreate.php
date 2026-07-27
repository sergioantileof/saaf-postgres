<?php

namespace App\Livewire\Reporte;

use App\Models\Cobro;
use App\Models\Reporte;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReporteCreate extends Component
{
    public $nominas;

    public $modulo;
    public $titulo;
    public $tabla;
    public $campos;
    public $parametro1;
    public $operador1;
    public $tipo_dato1;
    public $parametro2;
    public $operador2;
    public $tipo_dato2;
    public $parametro3;
    public $operador3;
    public $tipo_dato3;
    public $parametro4;
    public $operador4;
    public $tipo_dato4;
    public $parametro5;
    public $operador5;
    public $tipo_dato5;
    public $sql;
    public $variables;
    public $user_id;
    public $cobro_id;
    public $empresa_id;
    public $estado_id;
    public $created_at;
    public $updated_at;

    public $modulos = [
                        [
                            'key' => 'apps',
                            'titulo' => 'Apps'
                        ],
                        [
                            'key' => 'usuarios',
                            'titulo' => 'Usuarios'
                        ],
                        [
                            'key' => 'nóminas',
                            'titulo' => 'Nóminas'
                        ],
                        [
                            'key' => 'notificaciones',
                            'titulo' => 'Notificaciones'
                        ],
                        [
                            'key' => 'clientes',
                            'titulo' => 'Clientes'
                        ],
                        [
                            'key' => 'contactos',
                            'titulo' => 'Contactos'
                        ],
                        [
                            'key' => 'bitacora',
                            'titulo' => 'Bitacora'
                        ],
                        [
                            'key' => 'creditos',
                            'titulo' => 'Créditos'
                        ],
                        [
                            'key' => 'cajas',
                            'titulo' => 'Cajas'
                        ],
                        [
                            'key' => 'glosas',
                            'titulo' =>  'Glosas'
                        ]
                    ];

    protected $rules = [
                    'modulo' => 'required',
                    'titulo' => 'required',
                    'tabla' => 'required',
                    //'parametro1' => 'required',
                    'operador1' => 'required_with_all:parametro1',
                    'tipo_dato1' => 'required_with_all:parametro1,operador1',
                    //'parametro2' => 'required',
                    'operador2' => 'required_with_all:parametro2',
                    'tipo_dato2' => 'required_with_all:parametro2,operador2',
                    //'parametro3' => 'required',
                    'operador3' => 'required_with_all:parametro3',
                    'tipo_dato3' => 'required_with_all:parametro3,operador3',
                    //'parametro4' => 'required',
                    'operador4' => 'required_with_all:parametro4',
                    'tipo_dato4' => 'required_with_all:parametro4,operador4',
                    //'parametro5' => 'required',
                    'operador5' => 'required_with_all:parametro5',
                    'tipo_dato5' => 'required_with_all:parametro5,operador5',
                    'sql' => 'required',
                    'campos' => 'required_if:sql,""',
                    'cobro_id' => 'required',
                ];

    public function mount()
    {
        $this->nominas = Cobro::all();
        $user = Auth::user();
        $this->user_id = $user->id;
        $this->empresa_id = $user->empresa_id;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createReporte()
    {

        $this->validate($this->rules);

        Reporte::create([
            'modulo' => $this->modulo,
            'titulo' => $this->titulo,
            'tabla' => $this->tabla,
            'campos' => $this->campos,
            'parametro1' => $this->parametro1,
            'operador1' => $this->operador1,
            'tipo_dato1' => $this->tipo_dato1,
            'parametro2' => $this->parametro2,
            'operador2' => $this->operador2,
            'tipo_dato2' => $this->tipo_dato2,
            'parametro3' => $this->parametro3,
            'operador3' => $this->operador3,
            'tipo_dato3' => $this->tipo_dato3,
            'parametro4' => $this->parametro4,
            'operador4' => $this->operador4,
            'tipo_dato4' => $this->tipo_dato4,
            'parametro5' => $this->parametro5,
            'operador5' => $this->operador5,
            'tipo_dato5' => $this->tipo_dato5,
            'sql' => $this->sql,
            'variables' => $this->variables,
            'cobro_id' => $this->cobro_id,
            'user_id' => $this->user_id,
            'empresa_id' => $this->empresa_id,
            'estado_id' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->reset([
                'modulo',
                'titulo',
                'tabla',
                'campos',
                'parametro1',
                'operador1',
                'tipo_dato1',
                'parametro2',
                'operador2',
                'tipo_dato2',
                'parametro3',
                'operador3',
                'tipo_dato3',
                'parametro4',
                'operador4',
                'tipo_dato4',
                'parametro5',
                'operador5',
                'tipo_dato5',
                'sql',
                'variables',
                'cobro_id',
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-Modal', modal: "abrirFormCreateReporteModal");
        $this->dispatch('alerta', titulo: 'El reporte se agregó correctamente.');
    }

    public function render()
    {
        return view('livewire.reporte.reporte-create');
    }
}
