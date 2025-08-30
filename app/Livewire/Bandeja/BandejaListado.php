<?php

namespace App\Livewire\Bandeja;

use App\Models\Cobro;
use App\Models\EmailBandeja;
use Livewire\Component;

class BandejaListado extends Component
{
    public $bandejas;
    public $nominas;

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

    protected $rules = [
            'titulo' => 'required',
            'servidor' => 'required',
            'puerto' => 'required',
            'encriptacion' => 'required',
            'protocolo' => 'required',
            'bandeja' => 'required',
            'usuario' => 'required|email',
            //'password' => 'required',
            //'smtp' => 'required',
            'visible' => 'required',
            'sla_tipo' => 'required',
            'sla_valor' => 'required',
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
        $this->bandejas = EmailBandeja::all();
        $this->nominas = Cobro::all();
    }

    public function formActualizar($ide)
    {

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
        $this->password = $emailBandejaSelect->password;
        $this->smtp = $emailBandejaSelect->smtp;
        $this->visible = $emailBandejaSelect->visible;
        $this->sla_tipo = $emailBandejaSelect->sla_tipo;
        $this->sla_valor = $emailBandejaSelect->sla_valor;
        $this->cobro_id = $emailBandejaSelect->cobro_id;
        $this->estado_id = $emailBandejaSelect->estado_id;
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
        $this->password = $emailBandejaSelect->password;
        $this->smtp = $emailBandejaSelect->smtp;
        $this->visible = $emailBandejaSelect->visible;
        $this->sla_tipo = $emailBandejaSelect->sla_tipo;
        $this->sla_valor = $emailBandejaSelect->sla_valor;
        $this->cobro_id = $emailBandejaSelect->cobro_id;
        $this->estado_id = $emailBandejaSelect->estado_id;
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
            'encriptacion' => $this->encriptacion,
            'protocolo' => $this->protocolo,
            'bandeja' => $this->bandeja,
            'usuario' => $this->usuario,
            'smtp' => $this->smtp,
            'visible' => $this->visible,
            'sla_tipo' => $this->sla_tipo,
            'sla_valor' => $this->sla_valor,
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
        $this->validate($this->rules2);

        EmailBandeja::where("id", "=", $this->id)
        ->update([
            'password' => $this->password,
        ]);        

        $this->reset(['id', 'password']);
        $this->dispatch('cerrar-modal-pass');
        $this->dispatch('alerta', titulo: 'La contraseña fue modificada con éxito');
    }

    public function render()
    {
        return view('livewire.bandeja.bandeja-listado');
    }
}
