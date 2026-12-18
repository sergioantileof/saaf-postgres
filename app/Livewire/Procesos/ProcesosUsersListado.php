<?php

namespace App\Livewire\Procesos;

use App\Models\Cobro;
use App\Models\EmailBandeja;
use App\Models\Proceso;
use App\Models\ProcesoUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class ProcesosUsersListado extends Component
{
    use VerificaPermisos;


    #[Url(as: 'p', except: '')]
    public $procesoIdFiltro = '';
    #[Url(as: 'e', except: '')]
    public $emailBandejaIdFiltro = '';
    #[Url(as: 'u', except: '')]
    public $userIdFiltro = '';
    #[Url(as: 'e', except: '')]
    public $estadoIdFiltro = '';
    #[Url(as: 'n', except: '')]
    public $nominaIdFiltro = '';

    public $procesoId = '';
    public $emailBandejaId = '';
    public $userId = '';
    public $estadoId = '';

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $disabled;

    public $nominaId;
    public $nominas;
    public $nominasFiltros;

    public $procesosUsers;
    public $user;

    public $procesos;
    public $users;
    public $emailsBandejas;

    protected $rules = [
        'procesoId' => 'required',
        //'emailBandejaId' => 'required',
        'userId' => 'required',
        'estadoId' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->nominas = Cobro::orderByRaw('LOWER(titulo)')->get(); // orden alfabético
        $this->nominasFiltros = $this->nominas;
        $this->procesos = Proceso::orderByRaw('LOWER(titulo)')->get(); // orden alfabético
        $this->users = User::orderByRaw('LOWER(name)')->orderByRaw('LOWER(lastname)')->get(); // orden alfabético
        $this->emailsBandejas = EmailBandeja::orderByRaw('LOWER(titulo)')->get(); // orden alfabético

        $this->procesosUsers = ProcesoUser::with(['estado', 'user', 'proceso', 'email_bandeja', 'procesousersable'])
                    ->when(!empty($this->procesoIdFiltro), fn ($query) => 
                        $query->where("proceso_users.proceso_id", "=", $this->procesoIdFiltro)
                    )
                    ->when(!empty($this->emailBandejaIdFiltro), fn ($query) => 
                        $query->where("proceso_users.email_bandeja_id", "=", $this->emailBandejaIdFiltro)
                    )
                    ->when(!empty($this->userIdFiltro), fn ($query) => 
                        $query->where("proceso_users.user_id", "=", $this->userIdFiltro)
                    )
                    ->when(!empty($this->nominaIdFiltro), fn ($query) => 
                        $query->where("proceso_users.procesousersable_id", "=", $this->nominaIdFiltro)
                    )                    
                    ->when(!empty($this->estadoIdFiltro), fn ($query) => 
                        $query->where("proceso_users.estado_id", "=", $this->estadoIdFiltro)
                    )                    
                    ->get();
    }

    public function filtrar()
    {
        $this->procesoIdFiltro = $this->procesoIdFiltro;
        $this->emailBandejaIdFiltro = $this->emailBandejaIdFiltro;
        $this->userIdFiltro = $this->userIdFiltro;
        $this->estadoIdFiltro = $this->estadoIdFiltro;
        $this->mount();        
    }

    public function filtrarReset()
    {
        $this->nominaIdFiltro = '';
        $this->procesoIdFiltro = '';
        $this->emailBandejaIdFiltro = '';
        $this->userIdFiltro = '';
        $this->estadoIdFiltro = '';
        $this->mount();        
    }    

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.polizas.grupos.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->disabled = "";
        $procesoUserSelect = ProcesoUser::find($ide);
        
        $this->id = $procesoUserSelect->id;
        $this->procesoId = $procesoUserSelect->proceso_id;
        $this->emailBandejaId = $procesoUserSelect->email_bandeja_id;
        $this->userId = $procesoUserSelect->user_id;
        $this->nominaId = $procesoUserSelect->procesousersable_id;
        $this->estadoId = $procesoUserSelect->estado_id;

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $procesoUserSelect = ProcesoUser::find($ide);
        
        $this->id = $procesoUserSelect->id;
        $this->procesoId = $procesoUserSelect->proceso_id;
        $this->emailBandejaId = $procesoUserSelect->email_bandeja_id;
        $this->userId = $procesoUserSelect->user_id;
        $this->nominaId = $procesoUserSelect->procesousersable_id;
        $this->estadoId = $procesoUserSelect->estado_id;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.polizas.grupos.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        ProcesoUser::where("id", "=", $this->id)
            ->update([
                'proceso_id' => $this->procesoId,
                'email_bandeja_id' => $this->emailBandejaId,
                'user_id' => $this->userId,
                'procesousersable_id' => $this->nominaId,
                'estado_id' => $this->estadoId,
                'updated_at' => NOW()
        ]);

        $this->reset([
            'id',
            'procesoId',
            'emailBandejaId',
            'userId', 
            'nominaId',
            'estadoId'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La modificación se realizó con éxito');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.procesos.procesos-users-listado');
    }
}
