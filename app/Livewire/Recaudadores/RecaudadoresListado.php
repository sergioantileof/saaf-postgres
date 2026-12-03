<?php

namespace App\Livewire\Recaudadores;

use App\Models\Recaudador;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class RecaudadoresListado extends Component
{

    use WithPagination, VerificaPermisos;

    #[Url(as: 'r', except: '')]
    public ?string $rutFiltro = '';
    #[Url(as: 'rs', except: '')]
    public ?string $razonSocialFiltro = '';

    public int $registrosPaginas = 30;

    public User $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public ?int $id;
    public ?int $rut;
    public ?string $dv;
    public ?string $razon_social;
    public ?string $tamano;
    public ?string $region;
    public ?string $ciudad;
    public ?string $comuna;
    public ?string $calle;
    public ?string $numero;
    public ?int $estado_id;

    protected $rules = [
        'rut' => ['required', 'unique:recaudadores,rut'],
        'dv' => ['required', 'max:1'],
        'razon_social' => ['required', 'max:150'],
        'tamano' => ['required'],
        'region' => ['nullable', 'min:3', 'max:80'],
        'ciudad' => ['nullable', 'min:3', 'max:80'],
        'comuna' => ['nullable', 'min:3', 'max:80'],
        'calle' => ['nullable', 'min:3', 'max:150'],
        'numero' => ['nullable', 'min:1', 'max:20']
     ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->estado_id = 1;
        $this->user = Auth::user();
    }

    public function updated()
    {
        $this->mount();        
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.recaudadores.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $recaudadorSele = Recaudador::find($ide);

        $this->id = $recaudadorSele->id;
        $this->rut = $recaudadorSele->rut;
        $this->dv = $recaudadorSele->dv;
        $this->razon_social = $recaudadorSele->razon_social;
        $this->tamano = $recaudadorSele->tamano;
        $this->region = $recaudadorSele->region;
        $this->ciudad = $recaudadorSele->ciudad;
        $this->comuna = $recaudadorSele->comuna;
        $this->calle = $recaudadorSele->calle;
        $this->numero = $recaudadorSele->numero;
        $this->estado_id = $recaudadorSele->estado_id;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.recaudadores.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        Recaudador::where("id", "=", $this->id)
            ->update([
                'rut' => trim($this->rut),
                'dv' => trim($this->dv),
                'razon_social' => trim($this->razon_social),
                'tamano' => trim($this->tamano),
                'region' => trim($this->region),
                'ciudad' => trim($this->ciudad),
                'comuna' => trim($this->comuna),
                'calle' => trim($this->calle),
                'numero' => trim($this->numero),
                'estado_id' => $this->estado_id,
                'updated_at' => NOW(),
        ]);

        $this->reset([
            'rut',
            'dv',
            'razon_social',
            'tamano',
            'region',
            'ciudad',
            'comuna',
            'calle',
            'numero'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Recaudador se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {

        $recaudadores = Recaudador::when(!empty($this->rutFiltro), fn ($query) => 
                    $query->where("recaudadores.rut", "=", $this->rutFiltro)
                )
                ->when(!empty($this->razonSocialFiltro), fn ($query) => 
                    $query->where("recaudadores.razon_social", "LIKE", '%'.$this->razonSocialFiltro.'%')
                )
                ->paginate($this->registrosPaginas);

        return view('livewire.recaudadores.recaudadores-listado', compact('recaudadores'));
    }
}
