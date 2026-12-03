<?php

namespace App\Livewire\Subnomina;

use App\Mail\EnvioEmpleadorMailable;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\Contacto;
use App\Models\Debito;
use App\Models\Documento;
use App\Models\EnvioEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class SinEnvios extends Component
{
    use WithPagination, VerificaPermisos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $subnomina_id;
    public $registrosPagina = 35;

    #[Url(as: 'c', except: '')]
    public $contrato = '';
    #[Url(as: 'r', except: '')]
    public $rut = '';
    #[Url(as: 'rs', except: '')]
    public $razon_social = '';

    #[Url(as: 'p', except: '')]
    public $page = '';

    public $rutContacto;
    public $contactos;
    public $clientes;
    public $codigosDeuda;
    public $cliente;
    public $enviosEmails;

    public $codigo;
    public $nombre;
    public $valor;
    public $destino;
    public $tipo;
    public $cliente_id;


    protected $rules = [
        'nombre' => 'required',
        'codigo' => 'required',
        'valor' => 'required',
        'tipo' => 'required',
        ];


    public function reenvioEmailSubnomina($rut, $poliza, $periodo)
    {
        $this->exigirPermiso('nominas.archivos.reenviar'); // SEGURIDAD: permiso verificado en el servidor

        $documento = Documento::where("rut", "=", $rut)->where("parametro1", "=", $poliza)->where("parametro3", "=", $periodo)->first();

        $user = Auth::user();
        $ruta = $documento->ruta;
        $titulo = $documento->titulo;
        $rut = $documento->rut;
        $cobro_id = $documento->cobro_id;
        $empresa_id = $documento->empresa_id;
        $poliza = $documento->parametro1;//"340014374"
        $parametro2 = $documento->parametro2;//"76013119"
        $periodoArch = $documento->parametro3;//"2024-08-01"

        $contactos = Contacto::select(
                                    "contactos.nombre",
                                    "contactos.valor",
                                    "contactos.destino",
                                    "contactos.codigo"
                                    )
                                ->where('contactos.cobro_id', $cobro_id)
                                ->where('contactos.codigo', $poliza)
                                ->where('contactos.tipo', "email")
                                ->where('contactos.estado_id', 1)
                                ->get();

            //dd($contactos->count());

        if( $contactos->count() > 0 )
        {
            foreach($contactos as $contacto) {

                $archivo = $ruta.$titulo;
                $email = $contacto->valor;
                $parametro1 = $titulo;
                $parametro2 = $periodoArch;
                $parametro3 = $contacto->valor;
                $parametro4 = $poliza;
                $enviado = 0;//Omite la validación, siempre reenvía

                if( $enviado == 0 )
                {

                    $envio = EnvioEmail::create([
                        'categoria' => 'envío débito',
                        'periodo' => $periodoArch,
                        'email' => $email,
                        'asunto' => 'Nómina MetLife Seguro Póliza ' . $poliza,
                        'fecha' => now(),
                        'cuerpo' => 'info',
                        'parametro1' => $parametro1,
                        'parametro2' => $parametro2,
                        'parametro3' => $parametro3,
                        'parametro4' => $parametro4,
                        'emails' => $email,
                        'rut' => $rut,
                        'mensaje_id' => NULL,
                        'tipo_envio' => 'manual',
                        'evento' => 'enviado',
                        'evento_fecha' => now(),
                        'modulo' => 'deuda',
                        'modulo_id' => $cobro_id,
                        'modulo_type' => 'App\Models\Deuda',
                        'user_id' => $user->id,
                        'cobro_id' => $cobro_id,
                        'empresa_id' => $empresa_id,
                        'deuda_id' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                        $id_envio = $envio->id;
                        $mensaje_id = $id_envio.'-'.$poliza.'-'.$periodoArch.'@serviex.cl';

                        Mail::to($email)->queue(new EnvioEmpleadorMailable($poliza, $periodoArch, $archivo, $titulo, $id_envio, $email));

                            EnvioEmail::where('id', $id_envio)->update(['mensaje_id' => $mensaje_id]);

                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => "Período: $periodoArch A: $contacto->valor Archivo: $titulo",
                                'parametro1' => $titulo,
                                'parametro2' => $periodoArch,
                                'parametro3' => $contacto->valor,
                                'parametro4' => NULL,
                                'rut' => $rut,
                                'texto' => "Período: $periodoArch A: $contacto->valor Archivo: $titulo",
                                'clasificacion' => 'email',
                                'modulo' => 'deuda',
                                'modulo_id' => $envio->id,
                                'modulo_type' => 'App\Models\EnvioEmail',
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora
                }
            }

            $this->dispatch('alerta', titulo: 'Proceso ejecutado con éxito.');
        
        }else{

            $this->dispatch('alerta', titulo: 'No existen destinatarios para enviar la nómina.');

        }
    }

    public function verEnviosEmails($rut)
    {
        $this->exigirPermiso('nominas.subnominas.ver.sin.envios'); // SEGURIDAD: permiso verificado en el servidor
        $this->enviosEmails = EnvioEmail::where("envio_emails.rut", $rut)->orderBy("envio_emails.periodo", "DESC")->get();
        $this->dispatch('abrir-modal', modal:'detalleEmail');
        
    }

    public function verContactos()
    {
        //$polizas = Deuda::select("deudas.poliza")->where("deudas.rut", $this->ruts)->get();
        if( empty($this->rutContacto) )
        {
            $this->dispatch('alerta', titulo: 'Debes ingresar el número de rut');
        }else{

            $ids = Cliente::select("clientes.id")->where("clientes.rut", $this->rutContacto)->get();
            $this->contactos = Contacto::whereIn("contactos.cliente_id", $ids)->get();
            $this->dispatch('abrir-modal', modal:'detalle');
        }
    }

    public function formAgregarContactos()
    {
        $this->cliente = Cliente::where("clientes.rut", $this->rutContacto)->first();
        $ids = Cliente::select("clientes.id")->where("clientes.rut", $this->rutContacto)->get();
        $this->codigosDeuda = Contacto::whereIn("contactos.cliente_id", $ids)->distinct("contactos.codigo")->orderBy("contactos.codigo", "ASC")->get();
        $this->dispatch('cerrar-modal', modal:'detalle');
        $this->contactos = NULL;
        $this->dispatch('abrir-modal', modal:'formNuevo');
    }

    public function createContacto()
    {

        $this->validate($this->rules);

        $cliente = Cliente::where("rut", "=", $this->rutContacto)->first();

        Contacto::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'valor' => $this->valor,
            'destino' => $this->destino,
            'tipo' => $this->tipo,
            'cliente_id' => $cliente->id,
            'cobro_id' => $cliente->cobro_id,
            'empresa_id' => $cliente->empresa_id
        ]);

        $this->dispatch('cerrar-modal', modal:'formNuevo');
        $this->reset(['codigo', 'nombre', 'valor', 'destino', 'tipo', 'cliente_id']);
        $this->dispatch('alerta', titulo:'El contacto se agregó correctamente');
        //$this->cargarCodigos();
        $this->verContactos();
    }

    public function mount()
    {
        $this->clientes = [];
        $this->codigosDeuda = [];
        $this->enviosEmails = [];
    }
    
    public function updatingContrato()
    {
        $this->resetPage();
    }

    public function updatingRut()
    {
        $this->resetPage();
    }

    public function updatingRazon_social()
    {
        $this->resetPage();
    }

    public function render()
    {

        $subnominas = Debito::where("debitos.subnomina_id", "=", $this->subnomina_id)
                            ->when(!empty($this->contrato), fn($query) => 
                                    $query->where("debitos.contrato", "like", '%'.$this->contrato.'%')
                            )
                            ->when(!empty($this->rut), fn($query) => 
                                $query->where("debitos.rut", "like", '%'.$this->rut.'%')
                            )
                            ->when(!empty($this->razon_social), fn($query) => 
                                $query->where("debitos.razon_social", "like", '%'.$this->razon_social.'%')
                            )
                            ->whereNotExists(function($query){
                                        $query->select(DB::raw(1))
                                            ->from('envio_emails')
                                            ->whereRaw('envio_emails.rut = debitos.rut')
                                            ->whereRaw('envio_emails.parametro4 = debitos.contrato')
                                            ->whereRaw('envio_emails.periodo = debitos.periodo');
                            })
                            //->latest()->toSql();
                            ->paginate($this->registrosPagina);

        return view('livewire.subnomina.sin-envios')->with('subnominas', $subnominas);
    }
}
