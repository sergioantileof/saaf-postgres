<?php

namespace App\Livewire\Cobro;

use Exception;
use App\Class\NotificacionesClass;
use App\Exports\DebitosAccionMasivaExportar;
use App\Imports\DebitoAccionMasivaImportar;
use App\Models\Cliente;
use App\Models\Contacto;
use App\Models\Configuracion;
use App\Models\Deuda;
use App\Models\Debito;
use App\Models\UserAcceso;
use App\Models\UserCodigo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Url;
use Maatwebsite\Excel\Facades\Excel;
use App\Support\ArchivoSeguro;

class CobroNominasListado extends Component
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

    public array|null $debitosIds = [];

    public int $registrosPagina = 30;
    public $ruts = [];
    public $codigos = [];
    public $user;
    public $userCodigos;

    //variables para el contacto
    public $contactos;
    public $clientes;
    public $codigosDeuda;

    //varianles para crear nuevo contacto
    public $codigo;
    public $nombre;
    public $valor;
    public $destino = 'para';
    public $tipo;
    public $cliente_id;
    public $cobro_id;
    public $empresa_id;

    public $showGrilla = true;
    public $origen = 'debitos';

    public int $cobroId = 1;
    public array $procesoId = [42];
    public array $configuraciones;
    public bool $accionPagar;
    public bool $accionAprobar;
    public bool $accionRechazar;
    public bool $accionImportar;
    public array|null $listadoCodigoAcciones;
    public string|null $textoExplicativo;
    public bool|null $redirigirCambioEstado;
    public bool|null $notificarEmail;
    public int|null $idTemplateHtml;
    public string|null $asuntoEmail;
    public string|null $estadoDebito;
    public string|null $observacion;
    public string|null $urlLogo;
    public string|null $tituloEmail;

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

    public function formAccionMasiva()
    {
        if( count($this->debitosIds) > 0 )
        {
            $this->reset(['observacion', 'estadoDebito']);
            $this->dispatch('modal', id:'formAprobarRechazarModal', estado:'show');
            $this->mount();
        }else
        {
            $this->dispatch('alerta', titulo: 'Debes seleccionar a lo menos 1 registro', icono: 'error');
        }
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

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createContacto()
    {

        $this->validate($this->rules);

        $cliente = Cliente::find($this->cliente_id);

        Contacto::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'valor' => $this->valor,
            'destino' => $this->destino,
            'tipo' => $this->tipo,
            'cliente_id' => $this->cliente_id,
            'cobro_id' => $cliente->cobro_id,
            'empresa_id' => $cliente->empresa_id
        ]);

        $this->dispatch('modal', id:'formNuevoContactoModal', estado:'show');
        $this->reset(['codigo', 'nombre', 'valor', 'destino', 'tipo', 'cliente_id']);
        $this->dispatch('alerta', titulo:'El contacto se agregó correctamente', icono: 'info');
        $this->cargarCodigos();
        $this->verContactos();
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

        $this->urlLogo = asset('assets/images/brand-logos/' . config('app.logo_cliente') );
        
        $this->configuraciones = Configuracion::getConfiguraciones($this->cobroId, $this->procesoId);

        $this->accionPagar = (isset($this->configuraciones['accionPagar']['valor'])) ? $this->configuraciones['accionPagar']['valor'] : NULL;
        $this->accionAprobar = (isset($this->configuraciones['accionAprobar']['valor'])) ? $this->configuraciones['accionAprobar']['valor'] : NULL;
        $this->accionRechazar = (isset($this->configuraciones['accionRechazar']['valor'])) ? $this->configuraciones['accionRechazar']['valor'] : NULL;
        $this->accionImportar = (isset($this->configuraciones['accionImportar']['valor'])) ? $this->configuraciones['accionImportar']['valor'] : NULL;
        $this->listadoCodigoAcciones = (isset($this->configuraciones['listadoCodigoAcciones']['valor'])) ? $this->configuraciones['listadoCodigoAcciones']['valor'] : NULL;
        $this->textoExplicativo = (isset($this->configuraciones['textoExplicativo']['valor'])) ? $this->configuraciones['textoExplicativo']['valor'] : NULL;
        $this->redirigirCambioEstado = (isset($this->configuraciones['redirigirCambioEstado']['valor'])) ? $this->configuraciones['redirigirCambioEstado']['valor'] : NULL;
        $this->notificarEmail = (isset($this->configuraciones['notificarEmail']['valor'])) ? $this->configuraciones['notificarEmail']['valor'] : NULL;
        $this->idTemplateHtml = (isset($this->configuraciones['idTemplateHtml']['valor'])) ? $this->configuraciones['idTemplateHtml']['valor'] : NULL;
        $this->asuntoEmail = (isset($this->configuraciones['asuntoEmail']['valor'])) ? $this->configuraciones['asuntoEmail']['valor'] : NULL;
        $this->tituloEmail = (isset($this->configuraciones['tituloEmail']['valor'])) ? $this->configuraciones['tituloEmail']['valor'] : NULL;

        $this->cargarCodigos();
        $this->clientes = Cliente::whereIn("clientes.rut", $this->ruts)->get();
        $ids = Cliente::select("clientes.id")->whereIn("clientes.rut", $this->ruts)->get();
        $this->codigosDeuda = Contacto::whereIn("contactos.cliente_id", $ids)->distinct("contactos.codigo")->orderBy("contactos.codigo", "ASC")->get();
    }

    public function verContactos()
    {
        $ids = Cliente::select("clientes.id")->whereIn("clientes.rut", $this->ruts)->get();
        $this->contactos = Contacto::whereIn("contactos.cliente_id", $ids)->get();
        $this->dispatch('modal', id:'detalleModal', estado:'show');
    }

    public function formAgregarContactos()
    {
        $this->dispatch('modal', id:'detalleModal', estado:'hide');
        $this->contactos = NULL;
        $this->dispatch('modal', id:'formNuevoContactoModal', estado:'show');
    }

    public function notificarAcciones()
    {

        $debitos = Debito::whereIn("id", $this->debitosIds)->get();

        $html  = NULL;
        $html .= '<table border="0" bgcolor="#fff" style="background:#fff !important; background-color: #fff !important;" cellspacing="0" cellpadding="5" width="100%">';
        $html .= '<tr>';
        $html .= '<th>Rut</th>';
        $html .= '<th>Razón Social</th>';
        $html .= '<th>Período</th>';
        $html .= '<th>Total</th>';
        $html .= '<th>Observación</th>';
        $html .= '</tr>';

        foreach($debitos as $debito)
        {
            $html .= '<tr>';
            $html .= '<td>'.$debito->rut.'</td>';
            $html .= '<td>'.$debito->razon_social.'</td>';
            $html .= '<td>'.$debito->periodo.'</td>';
            $html .= '<td>'.$debito->total.'</td>';
            $html .= '<td>'.$debito->observacion.'</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';

        $idTemplate = $this->idTemplateHtml;
        $Asunto = $this->asuntoEmail;
        $Tags = ["Proceso-".$this->procesoId[0]];
        $Variables = ["{UrlLogo}", "{Titulo}", "{TablaHmtl}"];
        $Contenido = [$this->urlLogo, $this->tituloEmail, $html];
        $EmailUsers = [];

        NotificacionesClass::enviarNotificacionPrefactura($idTemplate, $Asunto, $Tags, $Variables, $Contenido, $EmailUsers);

    }

    public function accionMasivaExportar()
    {

        if( count($this->debitosIds) > 0)
        {

            $debitos = Debito::whereIn('id', $this->debitosIds)->get();
            
            $this->reset(['debitosIds']);

            return Excel::download(new DebitosAccionMasivaExportar($debitos), 'Detalle_Debitos_'.date('YmdHis').'.xlsx');

        }else{

            $this->dispatch("alerta", titulo: "No hay registros seleccionados", icono: "info");
    
        }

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

            $importar = new DebitoAccionMasivaImportar();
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

    public function render()
    {
        $user = Auth::user();
        $acceso = UserAcceso::where("user_id", "=", $user->id)->first();
        $codigos = UserCodigo::select("codigo")->where("user_id", "=", $user->id)->get();
        $acceso_tipo = (!isset($acceso->tipo) || empty($acceso->tipo)) ? 'rut' : $acceso->tipo;
        $nominas = [];

        if($codigos->count() > 0 && $this->origen == 'deudas')
        {

            $nominas = Deuda::select(
                            "deudas.poliza", 
                            "deudas.rut",
                            "deudas.periodo",
                            "deudas.razon_social",
                            DB::Raw("ROUND(".\App\Support\SqlCompat::decimal("SUM(deudas.total)").", 0) as total")
                )
                ->whereIn("deudas.$acceso_tipo", $codigos)
                ->groupBy(["deudas.poliza", "deudas.rut", "deudas.periodo", "deudas.razon_social",])
                ->orderBy("deudas.periodo", "DESC")->orderBy("deudas.poliza", "ASC")
                ->paginate($this->registrosPagina);

        }elseif($this->origen == 'debitos')
        {

            $nominas = Debito::select(
                    "debitos.id", 
                    "debitos.contrato as poliza", 
                    "debitos.rut",
                    "debitos.periodo",
                    "debitos.razon_social",
                    "debitos.total as total",
                    "debitos.estado",
                    "debitos.observacion"
                )
                ->when(!empty($this->estadoFiltro), fn ($query) => 
                    $query->where("debitos.estado", "=", $this->estadoFiltro)
                )
                ->when(!empty($this->rutFiltro), fn ($query) => 
                    $query->where("debitos.rut", "=", $this->rutFiltro)
                )
                ->when(!empty($this->montoFiltro), fn ($query) => 
                    $query->where("debitos.total", "=", $this->montoFiltro)
                )
                ->when(!empty($this->periodoFiltro), fn ($query) => 
                    $query->where("debitos.periodo", "=", $this->periodoFiltro)
                )
                ->whereIn("debitos.$acceso_tipo", $codigos)
                ->orderBy("debitos.periodo", "DESC")->orderBy("debitos.rut", "ASC")->orderBy("debitos.contrato", "ASC")
                ->paginate($this->registrosPagina);        
        }

        return view('livewire.cobro.cobro-nominas-listado', compact('nominas'));
    }
}
