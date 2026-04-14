<?php

namespace App\Livewire\Conciliacion;

use Exception;
use App\Exports\DebitosExportarFiltro;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Debito;
use App\Models\UserCodigo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Url;
use Maatwebsite\Excel\Facades\Excel;

class BuscarDebitos extends Component
{

    use WithPagination;
    use WithFileUploads;

    #[Url(as: 'e', except: '')]
    public string|null $estadoFiltro = '';

    #[Url(as: 'r', except: null)]
    public int|null $rutFiltro = null;

    #[Url(as: 'm', except: null)]
    public int|null $montoFiltro = null;

    #[Url(as: 'p', except: '')]
    public string|null $periodoFiltro = '';

    #[Url(as: 'rz', except: '')]
    public string $razonSocialFiltro = '';

    #[Url(as: 'nid', except: NULL)]
    public int|null $nominaIdFiltro = NULL;

    public array|null $debitosIds = [];

    public int $registrosPagina = 30;
    public array $ruts = [];
    public array $codigos = [];
    public object $user;
    public object $userCodigos;

    public bool $showGrilla = true;
    public string $origen = 'debitos';

    public object $detalles;
    public object $debitoDetalle;
    public array $detallesIds = [];

    public object $nominasCobros;

    public $excel;
    public $errores = [];

    protected $rules = 
    [
        'nombre' => 'required',
        'valor' => 'required',
        'tipo' => 'required',
        'cliente_id' => 'required'
    ];

    public function procesarFiltro()
    {
        $this->render();
    }

    public function ejecutarAprobarRechazar()
    {
        $contar = 0;

        try{

            if( empty($this->estadoDebito) )
            {
                $this->dispatch('alerta', titulo: 'Debes seleccionar el estado', icono: 'error');
                return false;
            }

            if( empty($this->observacion) )
            {
                $this->dispatch('alerta', titulo: 'Debes agregar una observación', icono: 'error');
                return false;
            }

            foreach($this->debitosIds as $debitoId)
            {
                $deb = Debito::where("id", "=", $debitoId)->update(['observacion' => $this->observacion, 'estado' => $this->estadoDebito, 'updated_at' => NOW()]);
                if($deb) $contar++;
            }

            if( $contar > 0)
            {

                if( $this->notificarEmail === true)
                {
                    $this->notificarAcciones();                    
                }

                $msj = 'Se procesó correctamente el cambio de estado de ' . $contar . ' registros';
                $icono = 'info'; 
            }else
            {
                $msj = 'No se pudo procesar la solicitud, favor intentalo más tarde';
                $icono = 'error';
            }

            $this->dispatch('modal', id:'formAprobarRechazarModal', estado:'hide');
            $this->reset(['observacion', 'estadoDebito', 'debitosIds']);
            $this->dispatch('alerta', titulo: $msj, icono: $icono);
            $this->mount();

        }catch(Exception $e){

            $msj = 'Se generó un error: : ' . $e->getMessage();

        }
    }

    public function cargarCodigos()
    {
        $this->user = Auth::user();
        $this->userCodigos = UserCodigo::where("user_codigos.user_id", "=", $this->user->id)->where("user_codigos.estado_id", "=", 1)->get();
        foreach($this->userCodigos as $userCodigo)
        {
            array_push($this->ruts, $userCodigo->rut);
            array_push($this->codigos, $userCodigo->codigo);
        }
    }

    public function mount()
    {
        $this->nominasCobros = Cobro::where("estado_id", "=", 1)->orderBy("id", "asc")->get();
        $this->cargarCodigos();
    }

    public function exportarFiltroAplicado()
    {

        if( !empty($this->rutFiltro) || !empty($this->montoFiltro) || !empty($this->periodoFiltro) || !empty($this->nominaIdFiltro) || !empty($this->razonSocialFiltro) )
        {

            $debitos = Debito::with(['estadoTable'])
                ->when(!empty($this->rutFiltro), fn ($query) => 
                    $query->where("debitos.rut", "=", $this->rutFiltro)
                )
                ->when(!empty($this->montoFiltro), fn ($query) => 
                    $query->where("debitos.total", "=", $this->montoFiltro)
                )
                ->when(!empty($this->periodoFiltro), fn ($query) => 
                    $query->where("debitos.periodo", "=", $this->periodoFiltro)
                )
                ->when(!empty($this->nominaIdFiltro), fn ($query) => 
                    $query->where("debitos.cobro_id", "=", $this->nominaIdFiltro)
                )
                ->when(!empty($this->razonSocialFiltro), fn ($query) => 
                    $query->where(DB::Raw("LOWER(debitos.razon_social)"), "like", "%".strtolower($this->razonSocialFiltro)."%")
                )
                ->orderBy("debitos.periodo", "DESC")->orderBy("debitos.rut", "ASC")->orderBy("debitos.contrato", "ASC")
                ->get();
            
            $this->reset(['debitosIds']);

            return Excel::download(new DebitosExportarFiltro($debitos), 'Detalle_Debitos_'.date('YmdHis').'.xlsx');

        }else{

            $this->dispatch("alerta", titulo: "Debes seleccionar al menos un filtro", icono: "error");
    
        }

    }

    public function showDetallePersonas($debitoId, $rut, $contrato, $periodo)
    {
        $select[] = "deudas.id";
        $select[] = "deudas.rut_2";
        $select[] = "deudas.nombres";
        $select[] = "deudas.apellidos_1";
        $select[] = "deudas.apellidos_2";
        $select[] = "deudas.total";
        $select[] = "deudas.abono";

        $where[] = ["deudas.rut", "=", $rut];
        $where[] = ["deudas.numero_documento", "=", $contrato];
        $where[] = ["deudas.periodo", "=", $periodo];

        $this->detalles = Deuda::select($select)->where($where)->orderBy("deudas.rut_2", "asc")->get();
        $this->debitoDetalle = Debito::where("id", "=", $debitoId)->first();

        foreach($this->detalles as $detalle)
        {
            $this->detallesIds[$detalle->id] = $detalle->total;
        }

        $this->dispatch('modal', id:'formShowDetallePersonas', estado:'show');

    }

    public function render()
    {
        $nominas = Debito::with(['estadoTable'])
            ->when(!empty($this->rutFiltro), fn ($query) => 
                $query->where("debitos.rut", "=", $this->rutFiltro)
            )
            ->when(!empty($this->montoFiltro), fn ($query) => 
                $query->where("debitos.total", "=", $this->montoFiltro)
            )
            ->when(!empty($this->periodoFiltro), fn ($query) => 
                $query->where("debitos.periodo", "=", $this->periodoFiltro)
            )
            ->when(!empty($this->nominaIdFiltro), fn ($query) => 
                $query->where("debitos.cobro_id", "=", $this->nominaIdFiltro)
            )
            ->when(!empty($this->razonSocialFiltro), fn ($query) => 
                $query->where(DB::Raw("LOWER(debitos.razon_social)"), "like", "%".strtolower($this->razonSocialFiltro)."%")
            )
            ->orderBy("debitos.periodo", "DESC")->orderBy("debitos.rut", "ASC")->orderBy("debitos.contrato", "ASC")
            ->paginate($this->registrosPagina);        

        return view('livewire.conciliacion.buscar-debitos', compact('nominas'));

    }
}
