<?php

namespace App\Livewire\Cobro;

use Livewire\Component;
use App\Models\Cobro;
use App\Models\CobrosParametro;
use App\Models\Proceso;
use App\Models\ProcesoSeleccionado;
use App\Models\UserCobro;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CobroCreate extends Component
{
    public $open = false;

    public $titulo;
    public $desde;
    public $hasta;
    public $empresa_ide;
    public $importar; 
    public $importar_formato;
    public $importar_delimitador;

    public $disco_archivo;
    public $disco_ruta;
    public $disco_key;
    public $disco_clave;
    public $disco_nombre;
    public $disco_region;
    public $disco_url;

    public $categoria;
    public $respuesta; 
    public $respuesta_formato; 
    public $respuesta_delimitador; 
    public $agrupa;
    public $reintento; 
    public $agrupa_por;
    public $tipo_documento;
    public $recauda;
    public $panel;
    public $email_empresa = 0;
    public $email_cliente = 0;
    public $email_intermediario = 0;
    public $actualiza_cartera = 0;
    public $plazo_sla = 5;
    public $plazo_vencimiento = 0;
    public $imagenes;
    public $imagenes_ruta;

    public $user;

    protected $rules = [
        'titulo' => 'required',
        'desde' => 'required',
        'hasta' => 'required',
        'importar' => 'required',
        'importar_formato' => 'required',
        'importar_delimitador' => 'required',
        'categoria' => 'required|max:30',
        'respuesta' => 'required',
        'respuesta_formato' => 'required',
        'respuesta_delimitador' => 'required',
        'disco_archivo' => 'required_if:importar,s3',
        'disco_ruta' => 'required_if:importar,s3',
        'disco_key' => 'required_if:importar,s3',
        'disco_clave' => 'required_if:importar,s3',
        'disco_nombre' => 'required_if:importar,s3',
        'disco_region' => 'required_if:importar,s3',
        'disco_url' => 'required_if:importar,s3',
        'agrupa' => 'required',
        'agrupa_por' => 'required_if:agrupa,si',
        'reintento' => 'required',
        'empresa_ide' => 'required',
        'panel' => 'required',
        'email_empresa' => 'required',
        'email_cliente' => 'required',
        'email_intermediario' => 'required',
        'actualiza_cartera' => 'required',
        'plazo_sla' => 'required',
        'tipo_documento' => 'required',
        'recauda' => 'required',
        'imagenes' => 'required',
        'imagenes_ruta' => 'required_if:imagenes,1'
        ];

    public function render()
    {
        return view('livewire.cobro.cobro-create')->with('empresa_ide', $this->empresa_ide );
    }

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createCobro()
    {
        $this->validate($this->rules);

        $uuid = Str::uuid();

        $cobro = Cobro::create([
            'uuid' => $uuid,
            'titulo' => $this->titulo,
            'desde' => $this->desde,
            'hasta' => $this->hasta,
            'importar' => $this->importar,
            'importar_formato' => $this->importar_formato,
            'importar_delimitador' => $this->importar_delimitador,
            'categoria' => $this->categoria,
            'respuesta' => $this->respuesta, 
            'respuesta_formato' => $this->respuesta_formato, 
            'respuesta_delimitador' => $this->respuesta_delimitador,
            'disco_archivo' => $this->disco_archivo,
            'disco_ruta' => $this->disco_ruta,
            'disco_key' => $this->disco_key,
            'disco_clave' => $this->disco_clave,
            'disco_nombre' => $this->disco_nombre,
            'disco_region' => $this->disco_region,
            'disco_url' => $this->disco_url,
            'agrupa' => $this->agrupa,
            'reintento' => $this->reintento, 
            'agrupa_por' => $this->agrupa_por,
            'panel' => $this->panel,
            'email_empresa' => $this->email_empresa,
            'email_cliente' => $this->email_cliente,
            'email_intermediario' => $this->email_intermediario,
            'actualiza_cartera' => $this->actualiza_cartera,
            'plazo_sla' => $this->plazo_sla,
            'plazo_vencimiento' => $this->plazo_vencimiento,
            'tipo_documento' => $this->tipo_documento,
            'recauda' => $this->recauda,
            'imagenes' => $this->imagenes,
            'imagenes_ruta' => $this->imagenes_ruta,
            'empresa_id' => $this->empresa_ide,
            'estado_id' => 1
        ]);

        if(!empty($cobro))
        {

            CobrosParametro::create([
                'cobro_id' => $cobro->id,
                'aprobacion_importacion' => '0',
                'observacion_importacion' => NULL,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

            $procesos = Proceso::all();

            UserCobro::create([
                        'user_id' => $this->user->id, 
                        'cobro_id' => $cobro->id, 
                        'estado_id' => 1, 
                        'created_at' => NOW(), 
                        'updated_at' => NOW()
                    ]);
                
            foreach($procesos as $proceso)
            {
                $proceso_id = $proceso->id;
                $modulo = $proceso->modulo;
                $titulo = $proceso->titulo;
                $indice = $proceso->indice;
                $estado_id = 2;

                ProcesoSeleccionado::create([
                    'modulo' => $modulo,
                    'cobro_id' =>  $cobro->id,
                    'proceso_id' => $proceso_id,
                    'indice' => $indice,
                    'titulo' => $titulo,
                    'procesable_id' => $proceso_id,
                    'procesable_type' => 'App\\Model\\Procesos',
                    'estado_id' => $estado_id,
                    'created_at' => NOW(),
                    'update_at' => NOW()
                ]);
            }
        }

        $this->reset([
                        'open', 'titulo', 'desde', 'hasta', 'importar', 'importar_formato', 'importar_delimitador', 'categoria', 
                        'respuesta', 'respuesta_formato', 'respuesta_delimitador', 'agrupa', 'reintento', 'agrupa_por',
                        'panel', 'email_empresa', 'email_cliente', 'email_intermediario', 'actualiza_cartera', 'plazo_sla', 'tipo_documento', 'recauda',
                        'disco_archivo', 'disco_ruta', 'disco_key', 'disco_clave', 'disco_nombre', 'disco_region', 'disco_url',
                    ]);
        $this->dispatch('actualizaCobroTable');
        $this->dispatch('cerrar-modal', 'mensaje');
        $this->dispatch('alerta', titulo:'La nómina se agregó correctamente', icono:'success');
    }
}
