<?php

namespace App\Livewire\Subnomina;

use App\Exports\DebitosExportar;
use App\Models\Debito;
use App\Models\EnvioEmail;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class DebitoListado extends Component
{
    
    use WithPagination, VerificaPermisos;
    
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $subnomina_id;
    public object $enviosEmails;

    public int $registrosPaginas = 40;

    #[Url(as: 'c', except: '')]
    public ?string $contrato = '';
    #[Url(as: 'r', except: '')]
    public ?string $rut = '';
    #[Url(as: 'rz', except: '')]
    public ?string $razon_social = '';     
    #[Url(as: 'p', except: '')]
    public ?string $periodo = '';            

    protected $listeners = [
        'actualizaContactoTable' => 'mount'
    ];

    public function filtrar()
    {
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['contrato', 'rut', 'razon_social', 'periodo']);
        $this->render();
    }

    public function exportarSelected()
    {
        if( empty($this->contrato) && empty($this->rut) && empty($this->razon_social) && empty($this->periodo) )
        {

            $this->dispatch("error", titulo:'Debes realizar algún filtro', icono:'error');

        }else{

            $debitos = Debito::where("subnomina_id", "=", $this->subnomina_id)
                ->when(!empty($this->contrato), fn ($query) => 
                    $query->where("contrato", "=", $this->contrato)
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->razon_social), fn ($query) => 
                    $query->where("razon_social", "LIKE", "%{$this->razon_social}%")
                )
                ->when(!empty($this->periodo), fn ($query) => 
                    $query->where("periodo", "=", $this->periodo)
                )
                ->get();

            return Excel::download(new DebitosExportar($debitos), 'DetalleDebitos_'.$this->subnomina_id.'.xlsx');
    
        }
    }

    public function verEnviosEmails(int $rut, string $contrato)
    {
        $this->exigirPermiso('nominas.subnominas.ver.sin.envios'); // SEGURIDAD: permiso verificado en el servidor
        $this->enviosEmails = EnvioEmail::where("envio_emails.rut", $rut)->where("envio_emails.parametro4", $contrato)->orderBy("envio_emails.periodo", "DESC")->get();
        $this->dispatch('modal', id:'detalleEnviosEmailsModal', estado:'show');
    }

    public function render()
    {
        $debitos = Debito::where("subnomina_id", "=", $this->subnomina_id)
                ->when(!empty($this->contrato), fn ($query) => 
                    $query->where("contrato", "=", $this->contrato)
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->razon_social), fn ($query) => 
                    $query->where("razon_social", "LIKE", "%{$this->razon_social}%")
                )
                ->when(!empty($this->periodo), fn ($query) => 
                    $query->where("periodo", "=", $this->periodo)
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.subnomina.debito-table', compact('debitos'));
    }

}
