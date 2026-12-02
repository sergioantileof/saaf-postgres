<?php

namespace App\Livewire\Conciliacion;

use Exception;
use App\Exports\DebitosExportarFiltro;
use App\Exports\DeudaPersonasImputarExportar;
use App\Imports\DeudasImputacionMasivaImportar;
use App\Models\Cobro;
use App\Models\ComprobanteDetalle;
use App\Models\Configuracion;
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
use Livewire\Attributes\Locked;
use App\Support\ArchivoSeguro;

class DebitosComprobantes extends Component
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

    public object $detalles;
    public object $debitoDetalle;
    public array $montoDistribucion = [];

    public object $nominasCobros;

    //Procesos individuales
    public ?int $debitoId = NULL;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public ?int $comprobanteId = NULL;
    public ?int $rut = NULL;
    public ?string $contrato = NULL;
    public ?string $periodo = NULL;
    public int|null $totalDistribuido = 0;
    public int|null $diferenciaDistribucion = 0;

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

    public function updatedMontoDistribucion($valor, $key)
    {
        $this->totalDistribuido = 0;
        foreach($this->montoDistribucion as $idDeuda => $montoDistrib)
        {
            if( (int)$montoDistrib > 0 )
            {
                $this->totalDistribuido += (int)$montoDistrib;
            }
        }

        $this->diferenciaDistribucion = (int)$this->debitoDetalle->abono - (int)$this->totalDistribuido;
    }

    public function showDetallePersonas($debitoId, $rut, $contrato, $periodo)
    {

        $this->reset(['montoDistribucion', 'diferenciaDistribucion', 'totalDistribuido']);

        $this->debitoId = $debitoId;

        $select[] = "deudas.id";
        $select[] = "deudas.rut_2";
        $select[] = "deudas.nombres";
        $select[] = "deudas.apellidos_1";
        $select[] = "deudas.apellidos_2";
        $select[] = "deudas.total";
        $select[] = "deudas.abono";
        
        $this->totalDistribuido = 0;
        $this->debitoDetalle = Debito::where("id", "=", $debitoId)->first();
        $cobroId = $this->debitoDetalle->cobro_id;

        $nombreCampoRelacionContrato = Configuracion::getConfiguracionAtributo($cobroId, [48], 'nombreCampoRelacionContrato');

        $where[] = ["deudas.rut", "=", $rut];
        $where[] = ["deudas.$nombreCampoRelacionContrato", "=", $contrato];
        $where[] = ["deudas.periodo", "=", $periodo];

        $this->detalles = Deuda::select($select)->where($where)->orderBy("deudas.rut_2", "asc")->get();

        foreach($this->detalles as $detalle)
        {
            $this->montoDistribucion[$detalle->id] = $detalle->total;
            $this->totalDistribuido += $detalle->total;
        }

        $this->diferenciaDistribucion = $this->debitoDetalle->abono - $this->totalDistribuido;

        $this->dispatch('modal', id:'formShowDetallePersonas', estado:'show');

    }

    public function procesoCuadratura()
    {

        $monto = 0;
        $actualizados = 0;
        $procesar = count($this->montoDistribucion);
        $Ids = array_keys($this->montoDistribucion);
        $totalPagado = (int)$this->debitoDetalle->abono;
        
        $deudas = Deuda::whereIn("id", $Ids)->whereIn("estado_id", [1,4])->get();
           
        foreach($deudas as $deuda)
        {
            $deudaId = $deuda->id;
            $montoPagado = (int)$this->montoDistribucion[$deudaId];
            $deuda->update(['estado_id' => 7, 'abono' => $montoPagado, 'updated_at' => NOW()]);
            $actualizados++;
            $monto += $montoPagado;
        }

        //dd($procesar, $actualizados, $totalPagado, $monto, $this->debitoId);

        if( (($procesar === $actualizados) && ($totalPagado === $monto)) )
        {
        
            $this->actualizaDebito($this->debitoId);
            $this->dispatch('modal', id:'formShowDetallePersonas', estado:'hide');
            $this->dispatch("alerta", titulo: "Proceso ejecutado con éxito, se distribuyó un total de " . number_format($monto, 0, ',', '.'), icono: "success");
        
        }else
        {

            $msj = "Proceso ejecutado con diferencias, monto pagado: <strong>".number_format($totalPagado, 0, ',', '.')."</strong>, total distribuido <strong>" . number_format($monto, 0, ',', '.') ."</strong>";
            $this->dispatch("alerta", titulo: $msj, icono: "warning");

        }


    }

    public function actualizaDebito($debitoId)
    {
        Debito::where("id", "=", $debitoId)->update(['procesado' => 1, 'updated_at' => NOW()]);
    }    

    public function showFormImportar($debitoId, $rut, $contrato, $periodo)
    {
        $this->debitoId = (int)$debitoId;
        $this->rut = (int)$rut;
        $this->contrato = $contrato;
        $this->periodo = $periodo;
        
        $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'show');
    } 

    public function procesoAccionMasivaImportar()
    {

        $this->errores = [];
        $diskPublic = Storage::disk('public');

        $this->validate([
            'excel' => ['required', 'file', 'mimes:xlsx,XLSX','max:3072'], // 4. Validación opcional
        ]);

        $dirTemporal = "temporal/";
        
        $extensionFile =  $this->excel->getClientOriginalExtension();
        $nameFile = ArchivoSeguro::nombre($this->excel); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
        
        $path = $this->excel->storeAs($dirTemporal, $nameFile, 'public');

        $existeFile = $diskPublic->exists($path);

        if(!$existeFile)
        {
            $this->dispatch("alerta", titulo: "No se pudo procesar con éxito el archivo, favor vuelva a intentarlo", icono: "error");
            $this->reset(['excel']);
            $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'hide');
            return false;
        }

        try{

            $importar = new DeudasImputacionMasivaImportar($this->debitoId);
            Excel::import($importar, $path);
            $actualizados = $importar->getActualizados();
            $procesados = $importar->getProcesados();

            $this->reset(['excel', 'errores']);
            $this->dispatch('modal', id:'formAccionMasivaImportar', estado:'hide');
            $this->dispatch("alerta", titulo: "Se procesó con éxito el archivo, registros procesados $procesados y actualizados $actualizados", icono: "success");

        }catch(\Maatwebsite\Excel\Validators\ValidationException $e)
        {
            $failures = $e->failures();
            
            foreach($failures as $er => $failure)
            {
                $this->errores[$er]["row"] = $failure->row();
                $this->errores[$er]["attribute"] = $failure->attribute();
                $this->errores[$er]["errors"] = $failure->errors();
                $this->errores[$er]["values"] = $failure->values();
            }

            $this->reset(['excel']);
        }
   

    }

    public function procesoExortar($comprobanteId, $rut, $contrato, $periodo, $cobroId)
    {

        if( !empty($comprobanteId) || !empty($rut) || !empty($contrato) || !empty($periodo) )
        {

            $nombreCampoRelacionContrato = Configuracion::getConfiguracionAtributo($cobroId, [48], 'nombreCampoRelacionContrato');

            $where[] = ["deudas.rut", "=", $rut];
            $where[] = ["deudas.periodo", "=", $periodo];
            $where[] = ["deudas.$nombreCampoRelacionContrato", "=", $contrato];

            $deudas = Deuda::with(['nomina', 'estado'])
                            ->select(
                                "deudas.id",
                                "deudas.agrupador_1",
                                "deudas.rut",
                                "deudas.dv",
                                "deudas.razon_social",
                                "deudas.poliza",
                                "deudas.rut_2",
                                "deudas.dv_2",
                                "deudas.nombres",
                                "deudas.apellidos_1",
                                "deudas.apellidos_2",
                                "deudas.total",
                                "deudas.abono",
                                "deudas.periodo",
                                "deudas.estado_id",
                                "deudas.cobro_id",
                            )
                            ->where($where)
                            ->orderBy("deudas.id", "asc")
                            ->orderBy("deudas.rut_2", "asc")
                            ->get();

            return Excel::download(new DeudaPersonasImputarExportar($deudas), 'Detalle_Personas_'.date('YmdHis').'.xlsx');

        }else{

            $this->dispatch("alerta", titulo: "Debes seleccionar al menos un filtro", icono: "error");
    
        }

    }

    public function render()
    {
        $nominas = ComprobanteDetalle::leftJoin("debitos", "debitos.id", "=", "comprobante_detalles.debito_id")
                ->leftJoin("estados", "estados.id", "=", "comprobante_detalles.estado_id")
                ->select(
                    "comprobante_detalles.id",
                    "comprobante_detalles.debito_id",
                    "comprobante_detalles.fecha",
                    "comprobante_detalles.total_debito",
                    "comprobante_detalles.documento",
                    "comprobante_detalles.tipo_documento",
                    "estados.titulo as estado_titulo",
                    "debitos.periodo",
                    "debitos.razon_social",
                    "debitos.total",
                    "debitos.rut",
                    "debitos.contrato",
                    "debitos.cobro_id",
                )
                ->where("debitos.procesado", "=", "0")
                ->whereNotNull("comprobante_detalles.debito_id")
            // ->when(!empty($this->rutFiltro), fn ($query) => 
            //     $query->where("debitos.rut", "=", $this->rutFiltro)
            // )
            // ->orderBy("debitos.periodo", "DESC")->orderBy("debitos.rut", "ASC")->orderBy("debitos.contrato", "ASC")
            ->paginate($this->registrosPagina);        

        return view('livewire.conciliacion.debitos-comprobantes', compact('nominas'));

    }
}
