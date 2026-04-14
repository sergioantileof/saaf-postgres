<?php

namespace App\Livewire\Bitacora;

use App\Models\Agrupador;
use App\Models\Bitacora;
use App\Models\UserCobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BitacoraTable extends Component
{
    use WithPagination;

    #[Url(as: 'c', except: '')]
    public $clasificaciones = [];

    #[Url(as: 'r', except: '')]
    public $rut = '';

    #[Url(as: 'g', except: '')]
    public $glosa = '';

    public $empresa_id;
    public $registrosPaginas = 20;
    public $cobrosListados;
    public $clasificacionesListados;
    public $codigos;

    public $bitacoraVista;
    public $texto;
    public $jsonValido;

    public function mount()
    {
        $this->codigos = [];
        $user = Auth::user();
        $userCobros = UserCobro::where("user_id", "=", $user->id)->get();

        foreach($userCobros as $userCobro)
        {
            array_push($this->codigos, $userCobro->cobro_id);
        }
        $this->clasificacionesListados = Agrupador::where("modulo", "=", "tabla_bitacoras_clasificaciones")->orderBy("titulo", "asc")->get();
    }

    public function aplicarFiltros()
    {
        $this->rut = $this->rut;
        $this->glosa = $this->glosa;
        $this->clasificaciones = $this->clasificaciones;
        $this->render();
    }

    public function borrarFiltros()
    {
        $this->rut = '';
        $this->glosa = '';
        $this->clasificaciones = [];
        $this->render();
    }

    public function formDetalle($id)
    {

        $this->bitacoraVista = Bitacora::find($id);
        $this->jsonValido = json_validate($this->bitacoraVista->texto);
        $this->texto = ($this->jsonValido ===  true) ? json_decode($this->bitacoraVista->texto) : $this->bitacoraVista->texto;
        $this->dispatch('modal', estado:'show');
        
    }

    public function render()
    {
        $bitacoras = Bitacora::when(!empty($this->codigos), fn ($query) => 
                            $query->whereIn("bitacoras.cobro_id", $this->codigos)
                        )
                        ->when(($this->clasificaciones), fn ($query) => 
                            $query->whereIn("bitacoras.clasificacion", $this->clasificaciones)
                        )
                        ->when(!empty($this->rut), fn ($query) => 
                            $query->where("bitacoras.rut", "=", $this->rut)
                        )
                        ->when(!empty($this->glosa), fn ($query) => 
                            $query->where("bitacoras.glosa", "LIKE", "%".$this->glosa."%")
                        )
                        ->when(empty($this->glosa) && empty($this->rut) && empty($this->clasificaciones), fn ($query) => 
                            $query->where("bitacoras.id", "=", "0")
                        )
                        ->orderBy("id", "desc")
                        ->paginate($this->registrosPaginas);

        return view('livewire.bitacora.bitacora-table')->with('bitacoras', $bitacoras);
    }
}
