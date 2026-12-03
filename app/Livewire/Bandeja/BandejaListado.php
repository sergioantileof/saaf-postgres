<?php

namespace App\Livewire\Bandeja;

use App\Models\Cobro;
use App\Models\ConfiguracionesBandeja;
use App\Models\EmailBandeja;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class BandejaListado extends Component
{
    use VerificaPermisos;

    public $bandejas;
    public $nominas;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $servidor;
    public $puerto;
    public $encriptacion;
    public $protocolo;
    public $bandeja;
    public $usuario;
    public $password;
    public $smtp;
    public $visible;
    public $sla_tipo;
    public $sla_valor;
    public $cobro_id;
    public $estado_id;
    public $tipo;

    public $label_parametro_1;
    public $label_parametro_2;
    public $label_parametro_3;
    public $label_parametro_4;
    public $label_parametro_5;
    public $label_parametro_6;
    public $label_parametro_7;
    public $label_parametro_8;

    public $valida_parametro_1;
    public $valida_parametro_2;
    public $valida_parametro_3;
    public $valida_parametro_4;
    public $valida_parametro_5;
    public $valida_parametro_6;
    public $valida_parametro_7;
    public $valida_parametro_8;

    public $disabled;

    public object|null $confiBandejas;
    public int|null $bandejaId;

    public $grupo;
    public $subgrupo;
    public $tipo_dato;
    public $tituloConfig;
    public $atributo;
    public $valor;
    public $valor_posible;
    public $nominaId;

    public $valores = [];

    protected $rulesCreate = [
        'grupo' => ['required', 'max:100'],
        'subgrupo' => ['required', 'max:30'],
        'titulo' => ['required', 'max:60'],
        'tipo_dato' => ['required', 'in:text,number,array,date,boolean,textArray,keyArray'],
        'tituloConfig' => ['required', 'max:100'],
        'valor' => ['required', 'max:255'],
        'valor_posible' => ['nullable', 'max:255']
    ];    

    protected $rules = [
            'titulo' => 'required',
            'servidor' => 'required',
            'puerto' => 'required',
            'encriptacion' => 'required',
            'protocolo' => 'required',
            'bandeja' => 'required',
            'usuario' => 'required',
            'visible' => 'required',
            'sla_tipo' => 'required',
            'sla_valor' => 'required',
            'tipo' => 'required',
            'cobro_id' => 'required',
            'estado_id' => 'required'
    ];
    
    protected $rules2 = [
        'password' => 'required',
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function mount()
    {
        $this->resetValidation();
        $this->bandejas = EmailBandeja::orderBy('id', 'asc')->get();
        $this->nominas = Cobro::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.bandeja.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $emailBandejaSelect = EmailBandeja::find($ide);

        $this->id = $emailBandejaSelect->id;
        $this->titulo = $emailBandejaSelect->titulo;
        $this->servidor = $emailBandejaSelect->servidor;
        $this->puerto = $emailBandejaSelect->puerto;
        $this->encriptacion = $emailBandejaSelect->encriptacion;
        $this->protocolo = $emailBandejaSelect->protocolo;
        $this->bandeja = $emailBandejaSelect->bandeja;
        $this->usuario = $emailBandejaSelect->usuario;
        $this->smtp = $emailBandejaSelect->smtp;
        $this->visible = $emailBandejaSelect->visible;
        $this->sla_tipo = $emailBandejaSelect->sla_tipo;
        $this->sla_valor = $emailBandejaSelect->sla_valor;
        $this->cobro_id = $emailBandejaSelect->cobro_id;
        $this->estado_id = $emailBandejaSelect->estado_id;
        $this->tipo = $emailBandejaSelect->tipo;
        $this->label_parametro_1 = $emailBandejaSelect->parametro_1;
        $this->label_parametro_2 = $emailBandejaSelect->parametro_2;
        $this->label_parametro_3 = $emailBandejaSelect->parametro_3;
        $this->label_parametro_4 = $emailBandejaSelect->parametro_4;
        $this->label_parametro_5 = $emailBandejaSelect->parametro_5;
        $this->label_parametro_6 = $emailBandejaSelect->parametro_6;
        $this->label_parametro_7 = $emailBandejaSelect->parametro_7;
        $this->label_parametro_8 = $emailBandejaSelect->parametro_8;       

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $emailBandejaSelect = EmailBandeja::find($ide);

        $this->id = $emailBandejaSelect->id;
        $this->titulo = $emailBandejaSelect->titulo;
        $this->servidor = $emailBandejaSelect->servidor;
        $this->puerto = $emailBandejaSelect->puerto;
        $this->encriptacion = $emailBandejaSelect->encriptacion;
        $this->protocolo = $emailBandejaSelect->protocolo;
        $this->bandeja = $emailBandejaSelect->bandeja;
        $this->usuario = $emailBandejaSelect->usuario;
        $this->smtp = $emailBandejaSelect->smtp;
        $this->visible = $emailBandejaSelect->visible;
        $this->sla_tipo = $emailBandejaSelect->sla_tipo;
        $this->sla_valor = $emailBandejaSelect->sla_valor;
        $this->cobro_id = $emailBandejaSelect->cobro_id;
        $this->estado_id = $emailBandejaSelect->estado_id;
        $this->tipo = $emailBandejaSelect->tipo;
        $this->label_parametro_1 = $emailBandejaSelect->parametro_1;
        $this->label_parametro_2 = $emailBandejaSelect->parametro_2;
        $this->label_parametro_3 = $emailBandejaSelect->parametro_3;
        $this->label_parametro_4 = $emailBandejaSelect->parametro_4;
        $this->label_parametro_5 = $emailBandejaSelect->parametro_5;
        $this->label_parametro_6 = $emailBandejaSelect->parametro_6;
        $this->label_parametro_7 = $emailBandejaSelect->parametro_7;
        $this->label_parametro_8 = $emailBandejaSelect->parametro_8;     

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.bandeja.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        $parametro_1 = NULL;
        $parametro_2 = NULL;
        $parametro_3 = NULL;
        $parametro_4 = NULL;
        $parametro_5 = NULL;
        $parametro_6 = NULL;
        $parametro_7 = NULL;
        $parametro_8 = NULL;

        if(!empty($this->label_parametro_1))
        {
            $val1 = ($this->valida_parametro_1) ? 'si' : 'no';
            $parametro_1 = $this->label_parametro_1 . ':' . $val1;
        }

        if(!empty($this->label_parametro_2))
        {
            $val2 = ($this->valida_parametro_2) ? 'si' : 'no';
            $parametro_2 = $this->label_parametro_2 . ':' . $val2;
        }

        if(!empty($this->label_parametro_3))
        {
            $val3 = ($this->valida_parametro_3) ? 'si' : 'no';
            $parametro_3 = $this->label_parametro_3 . ':' . $val3;
        }

        if(!empty($this->label_parametro_4))
        {
            $val4 = ($this->valida_parametro_4) ? 'si' : 'no';
            $parametro_4 = $this->label_parametro_4 . ':' . $val4;
        }

        if(!empty($this->label_parametro_5))
        {
            $val5 = ($this->valida_parametro_5) ? 'si' : 'no';
            $parametro_5 = $this->label_parametro_5 . ':' . $val5;
        }

        if(!empty($this->label_parametro_6))
        {
            $val6 = ($this->valida_parametro_6) ? 'si' : 'no';
            $parametro_6 = $this->label_parametro_6 . ':' . $val6;
        }

        if(!empty($this->label_parametro_7))
        {
            $val7 = ($this->valida_parametro_7) ? 'si' : 'no';
            $parametro_7 = $this->label_parametro_7 . ':' . $val7;
        }

        if(!empty($this->label_parametro_8))
        {
            $val8 = ($this->valida_parametro_8) ? 'si' : 'no';
            $parametro_8 = $this->label_parametro_8 . ':' . $val8;
        }

        EmailBandeja::where("id", "=", $this->id)
        ->update([
            'titulo' => $this->titulo,
            'servidor' => $this->servidor,
            'puerto' => $this->puerto,
            'encriptacion' => ($this->encriptacion !== "none") ? $this->encriptacion : NULL,
            'protocolo' => $this->protocolo,
            'bandeja' => $this->bandeja,
            'usuario' => $this->usuario,
            'smtp' => $this->smtp,
            'visible' => $this->visible,
            'sla_tipo' => $this->sla_tipo,
            'sla_valor' => $this->sla_valor,
            'tipo' => $this->tipo,
            'cobro_id' => $this->cobro_id,
            'estado_id' => $this->estado_id,
            'label_parametro_1' => $parametro_1,
            'label_parametro_2' => $parametro_2,
            'label_parametro_3' => $parametro_3,
            'label_parametro_4' => $parametro_4,
            'label_parametro_5' => $parametro_5,
            'label_parametro_6' => $parametro_6,
            'label_parametro_7' => $parametro_7,
            'label_parametro_8' => $parametro_8
        ]);

        $this->reset([
            'id',
            'titulo',
            'servidor',
            'puerto',
            'encriptacion',
            'protocolo',
            'bandeja',
            'usuario',
            'smtp',
            'visible',
            'sla_tipo',
            'sla_valor',
            'tipo',
            'cobro_id',
            'estado_id',
            'label_parametro_1',
            'label_parametro_2',
            'label_parametro_3',
            'label_parametro_4',
            'label_parametro_5',
            'label_parametro_6',
            'label_parametro_7',
            'label_parametro_8',
            'valida_parametro_1',
            'valida_parametro_2',
            'valida_parametro_3',
            'valida_parametro_4',
            'valida_parametro_5',
            'valida_parametro_6',
            'valida_parametro_7',
            'valida_parametro_8'
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Bandeja de Email se modificó correctamente');
    }

    public function formActualizarPassword($ide)
    {
        $this->id = $ide;
        $this->dispatch('abrir-modal-pass');
    }

    public function actualizarPassword()
    {
        $this->exigirPermiso('configuracion.bandeja.editar.contraseña'); // SEGURIDAD: permiso verificado en el servidor
        $this->validate($this->rules2);

        EmailBandeja::where("id", "=", $this->id)
        ->update([
            'password' => $this->password,
        ]);        

        $this->reset(['id', 'password']);
        $this->dispatch('cerrar-modal-pass');
        $this->dispatch('alerta', titulo: 'La contraseña fue modificada con éxito');
    }

    public function formCrearConfiguraciones($bandejaId)
    {
        $this->exigirPermiso('configuracion.bandeja.parametros.crear'); // SEGURIDAD: permiso verificado en el servidor
        $this->bandejaId = $bandejaId;
        $this->dispatch('modal', id:'crearConfiguracionBandejaModal', estado:'show');
    }

    public function createConfigurracion()
    {

        $this->validate($this->rulesCreate);

        ConfiguracionesBandeja::create([
            'grupo' => $this->grupo,
            'subgrupo' => trim($this->subgrupo),
            'tipo_dato' => trim($this->tipo_dato),
            'titulo' => trim($this->tituloConfig),
            'atributo' => $this->atributo,
            'valor' => trim($this->valor),
            'valor_posible' => trim($this->valor_posible),
            'bandeja_id' => $this->bandejaId,
            'nomina_id' => $this->nominaId
        ]);

        $this->reset([
            'grupo',
            'subgrupo',
            'tipo_dato',
            'titulo',
            'atributo',
            'valor',
            'valor_posible',
            'bandejaId',
            'nominaId',
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('modal', id:'crearConfiguracionBandejaModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'La Configuración se agregó correctamente', icono:'success');

    }

    public function formShowConfiguraciones($bandejaId)
    {
        $this->exigirPermiso('configuracion.bandeja.parametros'); // SEGURIDAD: permiso verificado en el servidor

        $this->reset(['valores']);
        
        $this->confiBandejas = ConfiguracionesBandeja::where("bandeja_id", "=", $bandejaId)->get();
    
        foreach($this->confiBandejas as $config)
        {
            $this->valores[$config->id] = $config->valor;
        }
    
        $this->dispatch('modal', id:'formShowConfiguracionesModal', estado:'show');
    
    }

    public function actualizarConfiguracion()
    {

        $this->validate(["valores.*" => "required"]);

        foreach($this->valores as $key => $value)
        {
            ConfiguracionesBandeja::where("id", "=", $key)->update(['valor' => $value]);
        }
        
        $this->reset(['valores', 'valor']);
        $this->dispatch('actualizaTable');
        $this->dispatch('modal', id:'formShowConfiguracionesModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'La Configuración se actualizó correctamente', icono:'success');

    }

    public function render()
    {
        return view('livewire.bandeja.bandeja-listado');
    }
}
