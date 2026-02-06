<?php

namespace App\Livewire\MedioPago;

use App\Class\BrevoComunicacion;
use App\Class\EmailEnviosClass;
use App\Class\TipoDato;
use App\Helpers\Rut;
use App\Http\Controllers\PdfController;
use App\Models\Banco;
use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Cobro;
use App\Models\Configuracion;
use App\Models\Contacto;
use App\Models\Empleador;
use App\Models\MedioPago;
use App\Models\Suscripcion;
use App\Rules\ValidaCelularRule;
use App\Rules\ValidaRutRule;
use App\Traits\DiscoConexion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use LaravelQRCode\Facades\QRCode;
use Livewire\Attributes\Url;

class Inscribir extends Component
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

    #[Url(as: 'rut', except: '')]
    public string $rutDv = '';

    #[Url(as: 'medioPagoId', except: NULL)]
    public int|null $medioPagoId = NULL;

    #[Url(as: 'clienteId', except: NULL)]
    public int|null $clienteId = NULL;

    #[Url(as: 'suscripcionId', except: NULL)]
    public int|null $suscripcionId = NULL;

    #[Url(as: 'nombres', except: NULL)]
    public string|null $nombres = NULL;

    #[Url(as: 'paterno', except: NULL)]    
    public string|null $paterno;

    #[Url(as: 'materno', except: NULL)]    
    public string|null $materno;

    #[Url(as: 'fechaNacimiento', except: NULL)]    
    public string|null $fechaNacimiento;

    #[Url(as: 'email', except: NULL)] 
    public string|null $email;

    #[Url(as: 'celular', except: NULL)]    
    public string|null $celular;

    #[Url(as: 'diaCargo', except: NULL)]    
    public int|null $diaCargo;

    #[Url(as: 'identificador', except: NULL)]    
    public string|null $identificador;

    public int|null $folio;
    
    public string $vPaso1 = "";
    public string $vPaso2 = "d-none";
    public string $vPaso3 = "d-none";
    public string $vPaso4 = "d-none";

    public string $mensaje;
    public string $mensajeColor;    

    public object $user;
    public object $nominas;
    public object $mediosPagos;
    public object $bancos;

    public int $nominasTotales;

    public int $subnominaId;
    public int $cobroId;
    public int $empresaId;
    public int $estadoId;
    public string $path;
    public string $url;
    public string $urlQR;
    public int $empleadorId;
    public string $rutDvEmp;
    public string $razonSocial;
    public string $emailEmpresa;
    public string $encargado;
    public string $telefonoEmpresa;
    public object $disk;
    public int $medioPagoClienteId;
    public string $moneda;
    
    protected string $token;
    protected string $subscriptionKey;
    protected string $urlEndPoint;

    public array $configuraciones;

    public string $appCliente;
    public string $appLogoCliente;

    public int|null $medioPagoClienteExiste;

    public function mount()
    {

        $this->appCliente = config('app.cliente');
        $this->appLogoCliente = asset('assets/images/brand-logos/'.config('app.logo_cliente'));
        $this->nominas = Cobro::where("categoria", "=", "suscripcion-cliente")->get();
        $this->mediosPagos = MedioPago::where("flujo_inscripcion", "=", "1")->where("estado_id", "=", 1)->get();
        $this->bancos = Banco::orderBy("abreviado", "asc")->get();
        $this->nominasTotales = $this->nominas->count();

        $configuraciones = Configuracion::where("grupo", "=", "suscripcion_venta")->whereIn("subgrupo", ["form_inicial", "form_termino"])->get();

        foreach($configuraciones as $configuracion)
        {
            $atributo = $configuracion->atributo;
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $this->configuraciones[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        $this->moneda = (!empty($this->configuraciones['moneda'])) ? $this->configuraciones['moneda'] : NULL; 
        $this->empresaId = 1; 
        $this->estadoId = 4;
        $this->user = Auth::user();

        $rut  = request()->input('rut');
        $nombres  = request()->input('nombres');
        $paterno  = request()->input('paterno');
        $materno  = request()->input('materno');
        //$sexo  = request()->input('sexo');
        $fechaNacimiento  = request()->input('fechaNacimiento');
        $origen  = request()->input('origen');

        if(!empty($rut) && ($origen == 'scaner') )
        {
            $this->rutDv = str_replace([".", ","], ["", ""], $rut);
            $this->nombres = $nombres;;
            $this->paterno = $paterno;;
            $this->materno = $materno;;
            $this->fechaNacimiento = $fechaNacimiento;            
        }

        if(($this->configuraciones['inicioScaner'] == true) && ($origen == NULL) )
        {
            return redirect()->route('mediopago.inscribir.scaner');   
        }

        if(!empty($this->configuraciones['diaCargo']) && (count($this->configuraciones['diaCargo']) == 1))
        {
            $this->diaCargo = $this->configuraciones['diaCargo'][0];
        }

        if($this->nominasTotales === 1)
        {
            $this->nominaId = $this->nominas[0]->id;
        }
        
        if($this->ciclo == 'paso1')
        {
            $this->vPaso1 = '';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';

        }elseif($this->ciclo == 'paso2')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';
        }elseif($this->ciclo == 'paso3')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';
        }elseif($this->ciclo == 'paso4')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = '';                             
        }
    }

    public function render()
    {
        return view('livewire.medio-pago.inscribir');
    }

    /* MÉTODOS DE FLUJO DE INSCRIPCIÓN */
    //Paso 1 => Paso 2
    public function procesarVerificar()
    {
        $this->resetValidation();

        $validaReglas = [
            'nominaId' => ['required'],
            'medioPagoId' => ['required'],
            'monto' => ['required'],
            'moneda' => ['required'],
            'rutDv' => ['required', new ValidaRutRule()]
        ];

        $this->validate($validaReglas);

        $respuestaApiCliente = $this->consumirServicioCliente();

        if(!empty($this->configuraciones['identificador']) && !empty($this->rutDv))
        {
            $ruts = Rut::dividirRut(str_replace([".", ","], ["", ""], $this->rutDv));
            $rut = $ruts['rut'];
            $dv = $ruts['dv'];

            if($this->configuraciones['identificador'] == 'rut')
            {
            
                $this->identificador = $rut;
            
            }elseif($this->configuraciones['identificador'] == 'rut-dv')
            {

                $this->identificador = $rut.$dv;
            
            }
        }

        if($respuestaApiCliente == true)
        {

            $this->mensaje = '';
            $this->mensajeColor = 'success';
            $this->ciclo = 'paso2';
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';

        }else
        {
            $this->ciclo = 'paso1';
            $this->mensaje = 'No puede continuar con la inscripción';
            $this->mensajeColor = 'danger';
            $this->vPaso1 = '';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';

        }
    }

    //Paso 2 => Paso 3    
    public function procesarInscripcion()
    {
    
        $this->resetValidation();

        $emailRequerido = ($this->configuraciones['emailRequerido'] == true) ? 'required' : 'nullable' ;
        $celularRequerido = ($this->configuraciones['celularRequerido'] == true) ? 'required' : 'nullable' ;
        $maternoRequerido = ($this->configuraciones['maternoRequerido'] == true) ? 'required' : 'nullable' ;
        $fechaNacimientoRequerido = ($this->configuraciones['fechaNacimientoRequerido'] == true) ? 'required' : 'nullable' ;

        $validaReglas = [
            'nominaId' => ['required'],
            'medioPagoId' => ['required'],
            'monto' => ['required'],
            'nombres' => ['required', 'max:60'],
            'paterno' => ['required', 'max:60'],
            'materno' => [$maternoRequerido, 'max:60'],
            'fechaNacimiento' => [$fechaNacimientoRequerido, 'date'],
            'email' => [$emailRequerido, 'email'],
            'celular' => [$celularRequerido, new ValidaCelularRule()]
        ];

        $this->validate($validaReglas);
        
        $this->ciclo = 'paso3';
        $this->mensaje = 'Se registró el cliente';
        $this->vPaso1 = 'd-none';
        $this->vPaso2 = 'd-none';
        $this->vPaso3 = '';
        $this->vPaso4 = 'd-none';
    }

    //Paso 3 => Paso 4    
    public function procesarMedioPago()
    {

        $this->resetValidation();

        if(($this->medioPagoId == 5) || ($this->medioPagoId == 6))
        {
            $validaReglas = [
                'bancoId' => ['sometimes', 'required_if:medioPagoId,5,medioPagoId,6'],
                'diaCargo' => ['sometimes', 'required_if:medioPagoId,5,medioPagoId,6'],
                'identificador' => ['sometimes', 'required_if:medioPagoId,5,medioPagoId,6'],
            ];

        }elseif(($this->medioPagoId == 7))
        {
            $validaReglas = [
                'rutDvEmp' => ['sometimes', 'required_if:medioPagoId,7', new ValidaRutRule()],
                'razonSocial' => ['sometimes', 'required_if:medioPagoId,7', 'max:60'],
                'encargado' => ['sometimes', 'required_if:medioPagoId,7', 'max:60'],
                'emailEmpresa' => ['sometimes', 'required_if:medioPagoId,7', 'email'],
                'telefonoEmpresa' => ['sometimes', 'nullable', 'required_if:medioPagoId,7', new ValidaCelularRule()],
            ];
        }

        $this->validate($validaReglas);

        $secuencia = 1;

        $ruts = Rut::dividirRut(str_replace([".", ","], ["", ""], $this->rutDv));
        $rut = $ruts['rut'];
        $dv = $ruts['dv'];

        $tipoPersona = "natural";
        $estadoId = $this->estadoId;
        $empresaId = 1;
        $nuevosContactos = '0';
        $contactoCel = '1';
        $contactoSms = '1';
        $contactoWsp = '1';
        $contactoEmail = '1';
        $sexoCodigo = NULL;
        $sexo = NULL;
        $codigoPais = 'CP';

        $this->clienteId = Cliente::createClienteFull(Str::lower($this->nombres), Str::lower($this->paterno), Str::lower($this->materno), $rut, Str::lower($dv), $rut, $tipoPersona, $estadoId, $empresaId, $this->nominaId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail, $sexoCodigo, $sexo, $this->fechaNacimiento, $codigoPais);

        if(($this->clienteId > 0))
        {

            $this->medioPagoClienteExiste = ClienteMedioPago::where("cliente_id", "=", $this->clienteId)->whereIn("estado_id", [1, 4, 7])->count();

            if($this->medioPagoClienteExiste == 0)
            {

                $codigo = $rut;
                $nombre = Str::lower($this->nombres . ' ' . $this->paterno . ' ' . $this->materno);
                $destino = 'para';
                $clienteId = $this->clienteId;
                $estadoId = $this->estadoId;
                $empresaId = $this->empresaId;
                $cobroId = $this->nominaId;
                $observacion = 'creado en proceso de inscripción';
                $nuevo = '1';

                if(!empty($this->email))
                {
                    $valor = $this->email;
                    $tipo = 'email';
                    Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion, $nuevo);
                }

                if(!empty($this->celular))
                {
                    $valor = $this->celular;
                    $tipo = 'celular';
                    Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion, $nuevo);
                }

                if(($this->medioPagoId == 5) || ($this->medioPagoId == 6))
                {
                
                    $estadoId = 4;
                    $pagable_id =  $this->bancoId;
                    $pagable_type =  Banco::class;

                }elseif(($this->medioPagoId == 7))
                {

                    $estadoId = 1;
                    $ruts = Rut::dividirRut(str_replace([".", ","], ["", ""], $this->rutDvEmp));
                    $rut = $ruts['rut'];
                    $dv = $ruts['dv'];

                    $empleadorId = null;
                    $empleadorExiste = Empleador::where("rut", "=", $rut)->first();

                    if(empty($empleadorExiste))
                    {
                    
                        $empleador = Empleador::create([
                            'razon_social' => $this->razonSocial,
                            'rut' => $rut,
                            'dv' => $dv,
                            'encargado' => $this->encargado,
                            'email' => $this->emailEmpresa,
                            'telefono' => $this->telefonoEmpresa,
                            'estado_id' => 1,
                            'empresa_id' => 1,
                            'cobro_id' => $this->nominaId,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);

                        $empleadorId = $empleador->id;

                    }else
                    {

                        $empleadorId = $empleadorExiste->id;

                    }

                    $pagable_id =  $empleadorId;
                    $pagable_type =  Empleador::class;

                }

                if($this->configuraciones['generarFolio'] == true)
                {
                    $this->folio = ClienteMedioPago::getNuevoFolioMedioPago($this->configuraciones['generarFolioInicio']);
                }



                $medioPagoCliente = ClienteMedioPago::create([
                    'cliente_id' => $this->clienteId,
                    'medio_pago_id' => $this->medioPagoId,
                    'folio' =>  $this->folio,
                    'identificador' => !empty($this->identificador) ? $this->identificador : str_replace(["-", ".", ","], ["", "", ""], $this->rutDv),
                    'dia_cobro' => !empty($this->diaCargo) ? $this->diaCargo : 1,
                    'moneda' => $this->moneda,
                    'monto' => $this->monto,
                    'secuencia' => $secuencia,
                    'comentario' => NULL,
                    'pagable_id' => $pagable_id,
                    'pagable_type' => $pagable_type,
                    'user_id' => $this->user->id,
                    'estado_id' => $estadoId,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);

                $this->medioPagoClienteId = $medioPagoCliente->id;

                if(($this->medioPagoId == 5) || ($this->medioPagoId == 6))
                {

                    $proveedor = ($this->medioPagoId == 5) ? 'epac' : 'transbank';
                    $codigo_autorizacion = NULL;
                    $tipo_tarjeta = NULL;
                    $numero_tarjeta = NULL;
                    $codigo_respuesta = NULL;
                    $usuario = NULL;
                    $usuario_proveedor = NULL;
                    $token = NULL;
                    $user_id = $this->user->id;

                    Suscripcion::create([
                        'cliente_medio_pago_id' => $this->medioPagoClienteId,
                        'email_user' => $this->email,
                        'proveedor' => $proveedor,
                        'codigo_autorizacion' => $codigo_autorizacion,
                        'tipo_tarjeta' => $tipo_tarjeta,
                        'numero_tarjeta' => $numero_tarjeta,
                        'codigo_respuesta' => $codigo_respuesta,
                        'usuario' => $usuario,
                        'usuario_proveedor' => $usuario_proveedor,
                        'token' => $token,
                        'user_id' => $user_id,
                        'estado_id' => $estadoId,
                        'created_at' => NOW(),
                        'updated_at' => NOW(),
                    ]);
                
                }

                if(($this->medioPagoId == 5) || ($this->medioPagoId == 6))
                {
                
                    $this->generarQR($this->medioPagoId, $this->medioPagoClienteId, $this->clienteId);

                }elseif(($this->medioPagoId == 7))
                {

                    $this->generarPDF($this->medioPagoId, $this->medioPagoClienteId);

                }

                if(isset($this->urlQR) && !empty($this->urlQR))
                {
                        ClienteMedioPago::where("id", "=", $this->medioPagoClienteId)->update(['link' => $this->urlQR]);
                }

                if( ($this->configuraciones['enviaEmail'] == true) && (!empty($this->email)) && ($this->medioPagoClienteId > 0) )
                {
                    
                    $medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion', 'medio_pago'])->where("id", "=", $this->medioPagoClienteId)->first();
                    $nombres = Str::ucfirst($medioPagoCliente->cliente->nombres);
                    $paterno = Str::ucfirst($medioPagoCliente->cliente->apellidos);
                    $materno = Str::ucfirst($medioPagoCliente->cliente->apellido_materno);

                    $nombreCompleto = $nombres . ' ' . $paterno . ' ' . $materno;
                    $url = $medioPagoCliente->link;
                    $medioPagoTitulo = $medioPagoCliente->medio_pago->titulo;
                    $monto = $medioPagoCliente->monto;

                    if(($this->medioPagoId == 5) || ($this->medioPagoId == 6))
                    {
                        EmailEnviosClass::procesarEmailSuscripcionInicio($this->email, $nombreCompleto, $url, $medioPagoTitulo, $monto, $this->configuraciones['templateIdInicio'], $this->configuraciones['emailAsunto'], $this->appLogoCliente, $this->appCliente);
                    }elseif(($this->medioPagoId == 7))
                    {
                        EmailEnviosClass::procesarEmailSuscripcionTerrmino($this->email, $nombreCompleto, $medioPagoTitulo, $monto, $this->configuraciones['templateIdTermino'], $this->configuraciones['emailAsuntoTermino'], $this->appLogoCliente, $this->appCliente);
                    }

                    
                }

                $this->ciclo = 'paso4';
                $this->mensaje = 'Medio de pago registrado';
                $this->vPaso1 = 'd-none';
                $this->vPaso2 = 'd-none';
                $this->vPaso3 = 'd-none';
                $this->vPaso4 = ''; 

            }elseif($this->medioPagoClienteExiste > 0)
            {

                $this->ciclo = 'paso4';
                $this->mensaje = 'Cliente ya tiene un medio de pago vigente';
                $this->vPaso1 = 'd-none';
                $this->vPaso2 = 'd-none';
                $this->vPaso3 = 'd-none';
                $this->vPaso4 = ''; 

            }
        
        }//FIN if(($this->clienteId > 0))
    }

    /* MÉTODOS GENÉRICOS */
    public function regresarPaso($ciclo)
    {

        if($ciclo == 'paso1')
        {
            $this->vPaso1 = '';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';

        }elseif($ciclo == 'paso2')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';
        }elseif($ciclo == 'paso3')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = '';
            $this->vPaso4 = 'd-none';
        }elseif($ciclo == 'paso4')
        {
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = '';                             
        }

        $this->ciclo = $ciclo;
        return $this->render();

    }

    public function generarQR($medioPagoId, $medioPagoClienteId, $clienteId)
    {

        $disk = Storage::class;
        $respuestaDisco = $this->getDiscoById($this->configuraciones['discoId']);
        $disk = $respuestaDisco['disk'];
        $rutaDisco = $respuestaDisco['ruta'];
        $estadoDisco = $respuestaDisco['estado'];
        $mensajeDisco = $respuestaDisco['mensaje'];

        if($medioPagoId == 5)
        {
            
            $this->urlQR = route('mediopago.epac.paso1', [$medioPagoClienteId]); 

        }elseif($medioPagoId == 6)
        {
            
            $this->urlQR = route('mediopago.tokenizacion', [$medioPagoClienteId]);
        
        }

        $tituloImagen = $medioPagoClienteId."-".$clienteId.".png";
        $path = public_path($rutaDisco.$tituloImagen);
        QRCode::url($this->urlQR)->setOutfile($path)->png();

        $image = file_get_contents($path);
        // 4. Subir a S3
        $disk->put($rutaDisco.$tituloImagen, $image, 'public');
        $QrImagen = $disk->temporaryUrl($rutaDisco.$tituloImagen, now()->addHour());    
        $this->url = $QrImagen;
        unlink($path);

        $this->render();

        //QRCode::url($this->urlQR)->setOutfile($this->path)->png();

    }

    public function generarPDF($medioPagoId, $medioPagoClienteId)
    {
        if($medioPagoId == 7)
        {
         
            $disk = Storage::class;
            $respuestaDisco = $this->getDiscoById($this->configuraciones['discoId']);
            $disk = $respuestaDisco['disk'];
            $ruta = "mediopago/pdf/comprobante_".$medioPagoClienteId.".pdf";
            $generarPDF = new PdfController();
            $generarPDF->generarComprobantePDFDescuentoPlanilla($medioPagoClienteId, $disk, $ruta);

            $rutaLocal = storage_path("app/public/".$ruta);
            $pdf = file_get_contents($rutaLocal);
            $disk->put($ruta, $pdf, 'public');
            //$this->urlQR = asset($ruta);
            $this->urlQR = $disk->temporaryUrl($ruta, now()->addHour());  

            unlink($rutaLocal);

            $medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion'])->where("id", "=", $medioPagoClienteId)->first();
            $medioPagoClienteId = $medioPagoCliente->id;
            $clienteId = $medioPagoCliente->cliente->id;
            $estadoId = 7;//Finalizado
            $comentario = 'Comprobante descuento por planilla generado';

            Cliente::where("id", "=", $clienteId)->update(['estado_id' => $estadoId]);
            ClienteMedioPago::where("id", "=", $medioPagoClienteId)->update(['estado_id' => $estadoId, 'comentario' => $comentario]);

        }
    }

    public function descargarPdfEmpresa($medioPagoClienteId)
    {
        $disk = Storage::class;
        $respuestaDisco = $this->getDiscoById($this->configuraciones['discoId']);
        $disk = $respuestaDisco['disk'];
        $ruta = "mediopago/pdf/comprobante_".$medioPagoClienteId.".pdf";

        if($disk->exists($ruta))
        {
            return $disk->download($ruta);            
        }
        
        abort(404, 'Archivo no encontrado');

    }

    /* MÉTODOS PARA ADMINISTRAR EL SERVICIO DEL CLIENTE PARA LA VALIDACIÓN */
    public function getServicioRefreshToken()
    {
        return $this->token;
    }

    public function getServicioSubscriptionKey()
    {
        return $this->subscriptionKey;
    }
    
    public function getServicioUrl()
    {
        return $this->urlEndPoint;
    }    

    public function consumirServicioCliente()
    {

        /*
        $response = Http::withHeaders(
            [
                'Accept' => 'application/json',
                'debug' => true,
                'verifiy_host' => false,
                'Api-Version' => '1.0',
                'Cache-Control' => 'no-cache',
                'Authorization' => 'Bearer ' . $this->getServicioRefreshToken(),
                'Ocp-Apim-Subscription-Key' => $this->getServicioSubscriptionKey()
            ])
            ->get($this->getServicioUrl());

        //Recibo resultado de la API
        $datos = $response->json();
        */
        return true;

    }

    /*
    public function procesarInscripcion()
    {
    
        $this->resetValidation();

        $emailRequerido = ($this->configuraciones['emailRequerido'] == true) ? 'required' : 'nullable' ;
        $celularRequerido = ($this->configuraciones['celularRequerido'] == true) ? 'required' : 'nullable' ;
        $maternoRequerido = ($this->configuraciones['maternoRequerido'] == true) ? 'required' : 'nullable' ;
        $fechaNacimientoRequerido = ($this->configuraciones['fechaNacimientoRequerido'] == true) ? 'required' : 'nullable' ;

        $validaReglas = [
            'nominaId' => ['required'],
            'medioPagoId' => ['required'],
            'monto' => ['required'],
            'nombres' => ['required', 'max:60'],
            'paterno' => ['required', 'max:60'],
            'materno' => [$maternoRequerido, 'max:60'],
            'fechaNacimiento' => [$fechaNacimientoRequerido, 'date'],
            'email' => [$emailRequerido, 'email'],
            'celular' => [$celularRequerido, new ValidaCelularRule()]
        ];

        $this->validate($validaReglas);
        
        $ruts = Rut::dividirRut(str_replace([".", ","], ["", ""], $this->rutDv));
        $rut = $ruts['rut'];
        $dv = $ruts['dv'];

        $tipoPersona = "natural";
        $estadoId = $this->estadoId;
        $empresaId = 1;
        $nuevosContactos = '0';
        $contactoCel = '1';
        $contactoSms = '1';
        $contactoWsp = '1';
        $contactoEmail = '1';
        $sexoCodigo = NULL;
        $sexo = NULL;
        $codigoPais = 'CP';

        $this->clienteId = Cliente::createClienteFull($this->nombres, $this->paterno, $this->materno, $rut, $dv, $rut, $tipoPersona, $estadoId, $empresaId, $this->nominaId, $nuevosContactos, $contactoCel, $contactoSms, $contactoWsp, $contactoEmail, $sexoCodigo, $sexo, $this->fechaNacimiento, $codigoPais);

        if(($this->clienteId > 0))
        {

            $codigo = $rut;
            $nombre = $this->nombres . ' ' . $this->paterno . ' ' . $this->materno;
            $destino = 'para';
            $clienteId = $this->clienteId;
            $estadoId = $this->estadoId;
            $empresaId = $this->empresaId;
            $cobroId = $this->nominaId;
            $observacion = 'creado en proceso de inscripción';
            $nuevo = '1';

            if(!empty($this->email))
            {
                $valor = $this->email;
                $tipo = 'email';
                Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion, $nuevo);
            }

            if(!empty($this->celular))
            {
                $valor = $this->celular;
                $tipo = 'celular';
                Contacto::createContacto($codigo, $nombre, $valor, $destino, $tipo, $clienteId, $estadoId, $empresaId, $cobroId, $observacion, $nuevo);
            }

            $this->ciclo = 'paso3';
            $this->mensaje = 'Se registró el cliente';
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = 'd-none';
            $this->vPaso3 = '';
            $this->vPaso4 = 'd-none';

        }else
        {

            $this->ciclo = 'paso2';
            $this->mensaje = 'No se registró el cliente';
            $this->vPaso1 = 'd-none';
            $this->vPaso2 = '';
            $this->vPaso3 = 'd-none';
            $this->vPaso4 = 'd-none';

            $this->dispatch('alerta', titulo: 'No se puedo crear al cliente, inténtelo más tarde.');

        }

    }
    */
}
