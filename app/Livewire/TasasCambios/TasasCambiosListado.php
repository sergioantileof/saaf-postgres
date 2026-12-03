<?php

namespace App\Livewire\TasasCambios;

use App\Helpers\Rut;
use App\Models\Indicadore;
use App\Models\Poliza;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class TasasCambiosListado extends Component
{
    use VerificaPermisos;


    #[Url(as: 'c', except: '')]
    public $codigoF = '';
    #[Url(as: 'fi', except: '')]
    public $fechaFI = '';
    #[Url(as: 'ff', except: '')]
    public $fechaFF = '';

    public $indicadores;
    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $fecha;
    public $valor;
    public $disabled;

    protected $rules = [
        'codigo' => 'required',
        'fecha' => 'required',
        'valor' => 'required'         
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->indicadores = Indicadore::when(!empty($this->codigoF), fn ($query) => 
                        $query->where("indicadores.codigo", "=", $this->codigoF)
                    )
                    ->when(!empty($this->fechaFI) && empty($this->fechaFF), fn ($query) => 
                        $query->where("indicadores.fecha", "=", $this->fechaFI)
                    )
                    ->when(!empty($this->fechaFI) && !empty($this->fechaFF), fn ($query) => 
                        $query->whereBetween("indicadores.fecha", [$this->fechaFI, $this->fechaFF])
                    )
                    ->orderBy("indicadores.fecha", "desc")
                    ->limit(45)
                    ->get();

    }
    public function updated()
    {
        $this->mount();        
    }

    public function borrarFiltros()
    {
        $this->reset(['codigoF', 'fechaFI', 'fechaFF']);
        $this->mount();
    }    

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.lateral.tasascambios.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->disabled = "";
        $indicadorSelect = Indicadore::find($ide);
        
        $this->id = $indicadorSelect->id;
        $this->codigo = $indicadorSelect->codigo;
        $this->fecha = $indicadorSelect->fecha->format("Y-m-d");
        $this->valor = $indicadorSelect->valor;

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $indicadorSelect = Indicadore::find($ide);

        $this->id = $indicadorSelect->id;
        $this->codigo = $indicadorSelect->codigo;
        $this->fecha = $indicadorSelect->fecha->format("Y-m-d");
        $this->valor = $indicadorSelect->valor;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.lateral.tasascambios.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        $indicador = Indicadore::whereNot("id", "=", $this->id)->where("codigo", "=", $this->codigo)->where("fecha", "=", $this->fecha)->first();

        if($indicador)
        {
            $this->dispatch('alerta', titulo: 'Ya existe una tasa de cambio para: Código <strong>' . strtoupper($this->codigo) . '</strong> Fecha <strong>' . $this->fecha .'</strong>', icono:'error');            
        }else
        {
            Indicadore::where("id", "=", $this->id)->update(['codigo' => $this->codigo, 'fecha' => $this->fecha, 'valor' => $this->valor]);
            $this->reset(['codigo', 'fecha', 'valor']);
            $this->dispatch('cerrar-modal');
            $this->dispatch('alerta', titulo: 'La Tasa de Cambio se actualizó correctamente', icono:'success');
            $this->dispatch('actualizaTable');
        }



    }

    public function render()
    {
        return view('livewire.tasascambios.tasas-cambios-listado');
    }
}
