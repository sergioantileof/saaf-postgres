<?php

namespace App\Livewire\MedioPago;

use App\Class\SubNominaClass;
use App\Class\TipoDato;
use App\Helpers\Rut;
use App\Models\Banco;
use App\Models\Cliente;
use App\Models\Configuracion;
use App\Models\Contacto;
use App\Models\Deuda;
use App\Models\MedioPago;
use App\Rules\ValidaRutRule;
use App\Traits\DiscoConexion;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use LaravelQRCode\Facades\QRCode;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;

class PagoUnico extends Component
{

    use DiscoConexion;

    #[Url(as: 'ciclo', except: 'paso1')]
    public string $ciclo = 'paso1';

    #[Url(as: 'monto', except: NULL)]
    public int|null $monto = NULL;

    #[Url(as: 'nominaId', except: NULL)]
    public int|null $nominaId = NULL;

    #[Url(as: 'bancoId', except: NULL)]
    public int|null $bancoId = NULL;

    #[Url(as: 'medioPagoId', except: NULL)]
    public int|null $medioPagoId = NULL;

    #[Url(as: 'rut', except: '')]
    public string $rutDv = '';

    #[Url(as: 'email', except: NULL)] 
    public string|null $email;

    public int $procesoId = 49;

    public string $vPaso1 = "";
    public string $vPaso2 = "d-none";

    public string $mensaje;
    public string $mensajeColor;    

    public object $user;
    public object $bancos;
    public object $mediosPagos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public ?int $deudaId;
    public int $subnominaId;
    public int $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $empresaId;
    public int $estadoId;

    public string $path;
    public string $url;
    public string $urlQR;

    public object $disk;
    
    protected string $token;
    protected string $subscriptionKey;
    protected string $urlEndPoint;

    public array $configuraciones;

    public string $appCliente;
    public string $appLogoCliente;

    public function mount()
    {

        $this->nominaId = Configuracion::getConfiguracionAtributo(NULL, [$this->procesoId], 'idNomina');
        $this->mediosPagos = MedioPago::where("flujo_pago", "=", "1")->where("estado_id", "=", 1)->get();
        $this->appCliente = config('app.cliente');
        $this->appLogoCliente = asset('assets/images/brand-logos/'.config('app.logo_cliente'));
        $this->bancos = Banco::orderBy("abreviado", "asc")->get();
        
        $this->empresaId = 1; 
        $this->estadoId = 4;
        $this->user = Auth::user();

        if($this->ciclo == 'paso1')
        {
            $this->vPaso1 = '';
            $this->vPaso2 = 'd-none';
        }elseif($this->ciclo == 'paso2')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
        }

    }

    public function getConfiguraciones(int|null $nominaId)
    {

        if(!empty($nominaId))
        {
            $configuraciones = Configuracion::where("grupo", "=", "proceso_pago_único_botón_pago")->where("proceso_id", "=", $this->procesoId)->where("cobro_id", "=", $nominaId)->get();

            foreach($configuraciones as $configuracion)
            {
                $atributo = $configuracion->atributo;
                $valor = $configuracion->valor;
                $tipoDato = $configuracion->tipo_dato;
                $this->configuraciones[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
            }
            
        }else 
        {
            $this->configuraciones = [];

        }

        $this->configuraciones;
    }

    public function render()
    {
        $this->getConfiguraciones($this->nominaId);

        return view('livewire.medio-pago.pago-unico');
    }

    /* MÉTODOS DE FLUJO DE INSCRIPCIÓN */
    //Paso 1 => Paso 2
    public function procesarVerificar()
    {
        $this->resetValidation();

        $aporteMinimo = (isset($this->configuraciones['aporteMinimo']) && !empty($this->configuraciones['aporteMinimo'])) ? $this->configuraciones['aporteMinimo'] : 1;

        $validaReglas = [
            'nominaId' => ['required'],
            'medioPagoId' => ['required'],
            'bancoId' => ['required'],
            'monto' => ['required', 'numeric', 'min:'.$aporteMinimo],
            'rutDv' => ['required', new ValidaRutRule()]
        ];

        $validaReglasMensajes = [
            'monto.min' => 'El monto debe ser mayor o igual a '.$aporteMinimo,
            'medioPagoId.required' => 'Debes seleccionar un medio de pago',
            'bancoId.required' => 'Debes seleccionar un banco',
        ];

        $this->validate($validaReglas, $validaReglasMensajes);

        $periodoForm = date("Y-m-01");
        $archivo = 'Pago Único Período: ' . $periodoForm;
        $subnominaId = SubNominaClass::generarSubNomina(0, $this->nominaId, $this->empresaId, $periodoForm, $this->user->id, $archivo, NULL);

        $ruts = Rut::dividirRut(str_replace([".", ","], ["", ""], $this->rutDv));
        $rut = $ruts['rut'];
        $dv = $ruts['dv'];

        $deudaInsert['key'] = $this->rutDv.$this->medioPagoId.$this->nominaId.$this->bancoId.$this->monto;
        $deudaInsert['rut'] = $rut;
        $deudaInsert['dv'] = $dv;
        $deudaInsert['rut_2'] = $rut;
        $deudaInsert['dv_2'] = $dv;
        $deudaInsert['total'] = $this->monto;
        $deudaInsert['banco_debitador'] = $this->bancoId;
        $deudaInsert['fecha_cargo'] = date("Y-m-d");
        $deudaInsert['periodo'] = $periodoForm;
        
        $deudaInsert['fecha_respuesta'] = NULL;
        $deudaInsert['codigo_respuesta_1'] = NULL;
        $deudaInsert['codigo_respuesta_2'] = NULL;        

        $deudaInsert['categoria'] = 'pago-único';
        $deudaInsert['subnomina_id'] = $subnominaId;
        $deudaInsert['user_id'] = $this->user->id;
        $deudaInsert['cobro_id'] = $this->nominaId;
        $deudaInsert['estado_id'] = $this->estadoId;
        $deudaInsert['empresa_id'] = $this->empresaId;
        $deudaInsert['medio_pago_id'] = $this->medioPagoId;

        try{
            
            $deuda = Deuda::create($deudaInsert);

            if($deuda){

                $this->deudaId = $deuda->id;

                $nombres = "no definido";
                $paterno = NULL;
                $materno = NULL;
                $tipoPersona = "natural";
                $estadoId = $this->estadoId;
                $empresaId = $this->user->empresa_id;
                $nuevosContactos = '0';
                $contactoCel = '1';
                $contactoSms = '1';
                $contactoWsp = '1';
                $contactoEmail = '1';
                $sexoCodigo = NULL;
                $sexo = NULL;
                $fechaNacimiento = NULL;
                $codigoPais = 'CP';

                $clienteId = Cliente::createClienteFull($nombres, $paterno, $materno, $rut, strtolower($dv), $rut, $tipoPersona, $estadoId, $empresaId, $this->nominaId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail, $sexoCodigo, $sexo, $fechaNacimiento, $codigoPais);

                if(($clienteId > 0))
                {

                    $codigo = $rut;
                    $nombre = strtolower($nombres . ' ' . $paterno . ' ' . $materno);
                    $destino = 'para';
                    $clienteId = $clienteId;
                    $estadoId = $this->estadoId;
                    $empresaId = $this->empresaId;
                    $cobroId = $this->nominaId;
                    $observacion = 'creado en proceso de pago único';
                    $nuevo = '1';

                    if(!empty($this->email))
                    {
                        $valor = $this->email;
                        $tipo = 'email';
                        Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion, $nuevo);
                    }

                    // if(!empty($this->celular))
                    // {
                    //     $valor = $this->celular;
                    //     $tipo = 'celular';
                    //     Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion, $nuevo);
                    // }
                                
                    Deuda::where("id", "=", $this->deudaId)->update(['cliente_id' => $clienteId]);

                }//FIN if(($clienteId > 0))            

                $this->generarQR($this->medioPagoId, $this->deudaId);
        
                $this->mensaje = '';
                $this->mensajeColor = 'success';
                $this->ciclo = 'paso2';
                $this->vPaso1 = 'd-none';
                $this->vPaso2 = '';

            }else{

                $this->mensaje = 'Ocurrió un error al generar el comprobante para iniciar pago único, por favor intenta nuevamente.';
                $this->mensajeColor = 'danger';
            }
        }catch(\Exception $e){

            // SEGURIDAD: el detalle técnico va al log, no a la pantalla del cliente.
            \Illuminate\Support\Facades\Log::error('PagoUnico: '.$e->getMessage(), ['deuda_id' => $this->deudaId ?? null]);
            $this->mensaje = "Ocurrió un error al generar el comprobante para iniciar pago único, por favor intenta nuevamente.";
            $this->mensajeColor = 'danger';
        }

    }

    /* MÉTODOS GENÉRICOS */
    public function regresarPaso(string $ciclo)
    {

        if($ciclo == 'paso1')
        {
            $this->vPaso1 = '';
            $this->vPaso2 = 'd-none';

        }elseif($ciclo == 'paso2')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
        }elseif($ciclo == 'paso3')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = 'd-none';

        }elseif($ciclo == 'paso4')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = 'd-none';

        }

        $this->ciclo = $ciclo;
        return $this->render();

    }

    public function generarQR(int $medioPagoId, int $deudaId)
    {

        $disk = Storage::class;
        $diskLocal = Storage::disk('raiz');
        $respuestaDisco = $this->getDiscoById($this->configuraciones['idDisco']);
        $disk = $respuestaDisco['disk'];
        $rutaDisco = $respuestaDisco['ruta'];
        $estadoDisco = $respuestaDisco['estado'];
        $mensajeDisco = $respuestaDisco['mensaje'];
        
        $existePathLocal = $diskLocal->exists($rutaDisco);
        $existePathDisco = $disk->exists($rutaDisco);

        if(!$existePathLocal)
        {
            $diskLocal->makeDirectory($rutaDisco);
        }

        if(!$existePathDisco)
        {
            $disk->makeDirectory($rutaDisco);
        }

        if($medioPagoId == 3)//WebPay
        {
            
            $this->urlQR = route('mediopago.inicia.flujo.pago', [$deudaId]);

        }elseif($medioPagoId == 8)//MercadoPago
        {
            
            $this->urlQR = route('mediopago.inicia.flujo.pago', [$deudaId]);
        
        }

        $tituloImagen = $deudaId."-".$medioPagoId.".png";
        $path = public_path($rutaDisco.$tituloImagen);
        QRCode::url($this->urlQR)->setOutfile($path)->png();

        $image = file_get_contents($path);
        // 4. Subir a S3
        $disk->put($rutaDisco.$tituloImagen, $image, 'public');
        $QrImagen = $disk->temporaryUrl($rutaDisco.$tituloImagen, now()->addHour());    
        $this->url = $QrImagen;
        unlink($path);

        $this->render();

    }

}