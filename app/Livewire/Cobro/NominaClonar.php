<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use App\Models\CobrosParametro;
use App\Models\Configuracion;
use App\Models\Proceso;
use App\Models\ProcesoSeleccionado;
use App\Models\UserCobro;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Locked;

class NominaClonar extends Component
{
    public $user;
    public $nomina;
    public $nominaId;

    public $columnas;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $userEmpresaId;
    public $nomina_id;

    public $titulo;
    public $disco_ruta;
    public $disco_archivo;

    protected $rules = [
        'titulo' => 'required',
        'disco_ruta' => 'required',
        'disco_archivo' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->userEmpresaId = $this->user->empresa_id;
        $this->nomina = Cobro::find($this->nominaId);
        $this->disco_archivo = $this->nomina->disco_archivo;
    }

    public function generarCopiado()
    {

        $this->validate($this->rules);

            $uuid = Str::uuid();
            $cobro = Cobro::create(
            [
                'uuid' => $uuid,
                'titulo' => $this->titulo,
                'desde' => $this->nomina->desde,
                'hasta' => $this->nomina->hasta,
                'importar' => $this->nomina->importar,
                'importar_formato' => $this->nomina->importar_formato,
                'importar_delimitador' => $this->nomina->importar_delimitador,
                'categoria' => $this->nomina->categoria,
                'respuesta' => $this->nomina->respuesta, 
                'respuesta_formato' => $this->nomina->respuesta_formato, 
                'respuesta_delimitador' => $this->nomina->respuesta_delimitador,
                'disco_archivo' => $this->disco_archivo,
                'disco_ruta' => $this->disco_ruta,
                'disco_key' => $this->nomina->disco_key,
                'disco_clave' => $this->nomina->disco_clave,
                'disco_nombre' => $this->nomina->disco_nombre,
                'disco_region' => $this->nomina->disco_region,
                'disco_url' => $this->nomina->disco_url,
                'agrupa' => $this->nomina->agrupa,
                'reintento' => $this->nomina->reintento, 
                'agrupa_por' => $this->nomina->agrupa_por,
                'panel' => $this->nomina->panel,
                'email_empresa' => $this->nomina->email_empresa,
                'email_cliente' => $this->nomina->email_cliente,
                'email_intermediario' => $this->nomina->email_intermediario,
                'actualiza_cartera' => $this->nomina->actualiza_cartera,
                'plazo_sla' => $this->nomina->plazo_sla,
                'plazo_vencimiento' => $this->nomina->plazo_vencimiento,
                'tipo_documento' => $this->nomina->tipo_documento,
                'recauda' => $this->nomina->recauda,
                'imagenes' => $this->nomina->imagenes,
                'imagenes_ruta' => $this->nomina->imagenes_ruta,
                'empresa_id' => $this->nomina->empresa_id,
                'estado_id' => $this->nomina->estado_id,
                'created_at' => NOW(),
                'updated_at' => NOW(), 
            ]);

            if(!empty($cobro))
            {
                $procesos = Proceso::all();

                CobrosParametro::create([
                    'cobro_id' => $cobro->id,
                    'aprobacion_importacion' => '0',
                    'observacion_importacion' => NULL,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);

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

                ProcesoSeleccionado::create([
                        'modulo' => $modulo,
                        'cobro_id' =>  $cobro->id,
                        'proceso_id' => $proceso_id,
                        'indice' => $indice,
                        'titulo' => $titulo,
                        'procesable_id' => $proceso_id,
                        'procesable_type' => 'App\\Model\\Procesos',
                        'estado_id' => 2,
                        'created_at' => NOW(),
                        'update_at' => NOW()
                    ]);
                }

                $configuraciones = Configuracion::where('cobro_id', $this->nominaId)->get();

                foreach($configuraciones as $configuracion)
                {   
                    Configuracion::create([
                            'grupo' => $configuracion->grupo,
                            'subgrupo' =>  $configuracion->subgrupo,
                            'tipo_dato' => $configuracion->tipo_dato,
                            'titulo' => $configuracion->titulo,
                            'atributo' => $configuracion->atributo,
                            'valor' => $configuracion->valor,
                            'proceso_id' => $configuracion->proceso_id,
                            'cobro_id' => $cobro->id,
                            'nomina_id' => NULL
                        ]);
                }


            }

            if(!empty($cobro))
            {
                $this->dispatch('alerta', titulo:'Se realizó con éxito el copiado de la nómina.', icono:'success');
            }else
            {
                $this->dispatch('alerta', titulo:'No se pudo clonar la nómina, favor inténtelo más tarde.', icono:'error');
            }
        $this->reset(['titulo', 'disco_ruta', 'disco_archivo']);
        $this->mount();
    }

    public function render()
    {
        return view('livewire.cobro.nomina-clonar');
    }
}
