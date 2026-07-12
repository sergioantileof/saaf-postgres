<?php

namespace App\Livewire\Envio;

use App\Exports\EnvioEmailExportar;
use App\Models\EnvioEmail;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class EnvioEmailTable extends Component
{
 
    use WithPagination;

    public int $empresa_id;
    public int $cobro_id;

    public object $entregaEventos;
    public object $lecturaEventos;
    public object $periodos;

    public int $registrosPaginas = 40;

    #[Url(as: 'ee', except: '')]
    public ?string $evento_envio = '';
    #[Url(as: 'el', except: '')]
    public ?string $evento_lectura = '';
    #[Url(as: 'p', except: '')]
    public ?string $periodo = '';     
    #[Url(as: 'r', except: '')]
    public ?string $rut = '';            
    #[Url(as: 'p', except: '')]
    public ?string $email = '';

    protected $listeners = [
        'actualizaCartolaTable' => 'mount'
    ];

    public function mount()
    {
        $this->entregaEventos = EnvioEmail::select(DB::Raw("DISTINCT evento as dato"))->get();
        $this->lecturaEventos = EnvioEmail::select(DB::Raw("DISTINCT evento_2 as dato"))->get();
        $this->periodos = EnvioEmail::select(DB::Raw("DISTINCT periodo as dato"))->orderBy("periodo", "DESC")->get();
    }

    public function exportarSelected()
    {
        if( empty($this->evento_envio) && empty($this->evento_lectura) && empty($this->periodo) && empty($this->rut) && empty($this->email) )
        {

            $this->mount();
            $this->render();
            $this->dispatch("error", titulo:'Debes realizar algún filtro', icono:'error');

        }else{

            $enviosEmails = EnvioEmail::where("envio_emails.cobro_id", $this->cobro_id)
                ->where("envio_emails.empresa_id", $this->empresa_id)
                ->when(!empty($this->evento_envio), fn ($query) => 
                    $query->where("evento", "=", $this->evento_envio)
                )
                ->when(!empty($this->evento_lectura), fn ($query) => 
                    $query->where("evento_2", "=", $this->evento_lectura)
                )
                ->when(!empty($this->periodo), fn ($query) => 
                    $query->where("periodo", "=", $this->periodo)
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->email), fn ($query) => 
                    $query->where("email", "=", $this->email)
                )
                ->get();

            return  Excel::download(new EnvioEmailExportar($enviosEmails), 'DetalleEnvioEmail_'.date("YmdHi").'.xlsx');
    
        }
    }    
        
    public function filtrar()
    {
        $this->mount();
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['evento_envio', 'evento_lectura', 'periodo', 'rut', 'email']);
        $this->mount();
        $this->render();
    }    

    public function render()
    {

        $enviosEmails = EnvioEmail::where("envio_emails.cobro_id", $this->cobro_id)
                ->where("envio_emails.empresa_id", $this->empresa_id)
                ->when(!empty($this->evento_envio), fn ($query) => 
                    $query->where("evento", "=", $this->evento_envio)
                )
                ->when(!empty($this->evento_lectura), fn ($query) => 
                    $query->where("evento_2", "=", $this->evento_lectura)
                )
                ->when(!empty($this->periodo), fn ($query) => 
                    $query->where("periodo", "=", $this->periodo)
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->email), fn ($query) => 
                    $query->where("email", "=", $this->email)
                )
                ->orderBy("created_at", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.envio.envio-email-table', compact('enviosEmails'));
    } 

}
