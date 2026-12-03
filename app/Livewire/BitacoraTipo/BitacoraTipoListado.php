<?php

namespace App\Livewire\BitacoraTipo;

use App\Models\BitacoraTipo;
use App\Models\Cobro;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class BitacoraTipoListado extends Component
{
    use VerificaPermisos;


    #[Url(as: 'nid', except: '')]
    public $nominaIdFiltro = '';

    public $bitacoratipos;
    public $nominas;
    public $nominasFiltros;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $clasificacion;
    public $descripcion;
    public $modulo;
    public $cobro_id;
    public $estado_id;

    public $disabled;

    protected $rules = [
            'clasificacion' => 'required',
            'descripcion' => 'required',
            'modulo' => 'required',
            'cobro_id' => 'required',
            'estado_id' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function mount()
    {

        $this->nominas = Cobro::all();
        $this->nominasFiltros = Cobro::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.bitacora.tipos.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = BitacoraTipo::find($ide);

        $this->id = $Select->id;
        $this->clasificacion = $Select->clasificacion;
        $this->descripcion = $Select->descripcion;
        $this->modulo = $Select->modulo;
        $this->cobro_id = $Select->cobro_id;
        $this->estado_id = $Select->estado_id;      

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $Select = BitacoraTipo::find($ide);

        $this->id = $Select->id;
        $this->clasificacion = $Select->clasificacion;
        $this->descripcion = $Select->descripcion;
        $this->modulo = $Select->modulo;
        $this->cobro_id = $Select->cobro_id;
        $this->estado_id = $Select->estado_id;  

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.bitacora.tipos.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        BitacoraTipo::where("id", "=", $this->id)
        ->update([
            'clasificacion' => Str::slug($this->clasificacion),
            'descripcion' => $this->descripcion,
            'modulo' => ucwords($this->modulo),
            'estado_id' => $this->estado_id,
            'cobro_id' => $this->cobro_id
        ]);

        $this->reset([
            'clasificacion',
            'descripcion',
            'modulo',
            'estado_id'        
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Bitácora fue actualizada con éxito.');
    }

    public function render()
    {
        $this->bitacoratipos = BitacoraTipo::when(!empty($this->nominaIdFiltro), fn ($query) => 
                                        $query->where("cobro_id", "=", $this->nominaIdFiltro)
                                    )
                                    ->get();

        return view('livewire.bitacora-tipo.bitacora-tipo-listado');
    }
}
