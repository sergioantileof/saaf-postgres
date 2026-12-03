<?php

namespace App\Livewire\Conciliacion;

use App\Class\BrevoComunicacion;
use App\Http\Controllers\ConciliacionController;
use App\Models\Banco;
use App\Models\BitacoraTipo;
use App\Models\Caja;
use App\Models\Cartola;
use App\Models\Cobro;
use App\Models\ComprobanteConcepto;
use App\Models\ComprobanteConceptosGrupo;
use App\Models\Credito;
use App\Models\Debito;
use App\Models\Estado;
use App\Models\GlosaHistorico;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use App\Livewire\Concerns\VerificaPermisos;

class ConciliacionTable extends Component
{
    use WithPagination, VerificaPermisos;

    public string $urlLogo;
    public ?string $urlPlataforma;

    //Variables del form de búsqueda
    public string $buscarAvanzado;
    public array $formBusqueda = [];

    public bool $filtrarUsuario = true;
    public string $glosaF;
    public string $fecha_inicioF;
    public string $fecha_finF;
    public string $bancoF;
    public string $cuentaF;
    public string $rutF;
    public string $estadoF;
    public string $sucursalF;
    public string $sucursal1F; 

    //Indica el proceso que se ejecutará para generar el Modal
    public ?string $proceso = NULL;

    //Variables para buscar 
    #[Url(as: 'dr', except: '')]
    public ?string $rutDebitoFiltro = '';
    #[Url(as: 'drz', except: '')]
    public ?string $razonSocialDebitoFiltro = '';
    #[Url(as: 'dm', except: '')]
    public ?string $montoDebitoFiltro = '';
    #[Url(as: 'dni', except: NULL)]
    public ?int $nominaIdDebitoFiltro = NULL;

    //Variables para las búsquedas de la tabla
    #[Url(as: 'r', except: '')]
    public ?string $rut = '';
    #[Url(as: 'c', except: '')]
    public ?string $cta_cte = '';
    #[Url(as: 'e', except: NULL)]
    public int $estado = 4;
    #[Url(as: 'f', except: '')]
    public ?string $fecha = '';
    #[Url(as: 'm', except: '')]
    public ?string $monto = '';
    #[Url(as: 'g', except: '')]
    public ?string $glosa = '';

    #[Url(as: 'b', except: '')]
    public ?string $banco = '';
    #[Url(as: 'ba', except: '')]
    public ?string $bancoAbreviado = '';
    
    #[Url(as: 'ff', except: '')]
    public ?string $fecha_fin = '';
    #[Url(as: 's1', except: '')]
    public ?string $sucursal1 = '';
    #[Url(as: 's', except: '')]
    public ?string $sucursal = '';
    #[Url(as: 'ca', except: '')]
    public ?string $cargo_abono = '';
    #[Url(as: 'd', except: '')]
    public ?string $documento = '';

    public int $registrosPaginas = 25;
    public ?Caja $caja;
    public User $user;
    public Collection|Cobro $nominas;
    public int $empresa_id;
    public string $texto;

    public array $selectedIds = [];
    public array $selectedIds2 = [];
    public array $selectedIds3 = [];
    public Collection|Credito $creditosElegidos;
    public object $debitos;
    public array $debitoElegidos1 = [];

    public array $conceptoIngreso = [];
    public array $conceptoIngresoCredito = [];

    public bool $formarCuadratura;
    public int $sumaDebitos = 0;
    public int $sumaCreditos = 0;
    public int $diferenciaCreditosDebitos = 0;

    public int $totalEncontrados;
    public int $totalProcesados;

    //DERIVACIÓN
    public ?object $derivarUsers;
    public ?int $derivarUserId;
    public ?string $derivarPoliza;
    public ?string $derivarContrato;
    public ?string $derivarObservacion;
    public ?string $derivararchivo;
    public int $derivarEstadoId = 5;


    //GESTIONAR
    public $gestionaId = '';
    public $gestionaAccion = '';
    public $gestionaRut = '';
    public $gestionaPoliza = '';
    public $gestionaContrato = '';
    public $gestionaAgrupa = '';
    public $gestionaNomina = '';
    public $gestionaAgrupaCampos = '';
    public $gestionaDeriva = '';
    public $gestionaDerivaUserId = '';
    public $gestionaObservacion = '';
    public $gestionaDerivaEstadoId = 4;

    public array $distribucionDebito = [];
    public array $montoPagar = [];
    public int|null $rutPagador = NULL;  
    
    public array $conceptos = [];
    public array $conceptosCreditos = [];
    public array $conceptosGrupos = [];

    public int|null $totalCreditos = 0;

    public array $debitosSelectsIds = [];

    protected $rulesGestionar = [
            'gestionaAccion' => 'required',
            'gestionaContrato' => 'required_if:gestionaPoliza,""',
            'gestionaAgrupa' => 'required',
            'gestionaNomina' => 'required',
            'gestionaAgrupaCampos' => 'required_if:gestionaAgrupa,1',
            'gestionaDeriva' => 'required',
            'gestionaDerivaUserId' => 'required',
            'gestionaObservacion' => 'required',
            'gestionaDerivaEstadoId' => 'required'
    ];

    protected $rulesDerivar = [
        'derivarContrato' => 'required_if:derivarPoliza,""',
        'derivarUserId' => 'required',
        'derivarObservacion' => 'required',
        'derivarEstadoId' => 'required'
    ];

    protected $rulesDerivarMasivo = [
        'derivarUserId' => 'required',
        'derivarObservacion' => 'required',
        'derivarEstadoId' => 'required'
    ];

    public function mount()
    {
        $this->urlLogo = env('APP_URL') . 'assets/images/brand-logos/' . env('LOGO_COMPROBANTE');
        $this->urlPlataforma = env('APP_URL');

        $this->user = Auth::user();
        $this->nominas = Cobro::where("cobros.empresa_id", $this->user->empresa_id)->orderBy("titulo", "asc")->get();
        $this->caja = Caja::where("cajas.user_id", $this->user->id)->where("cajas.estado_id", 8)->first();

        $comprobantesConceptos = ComprobanteConcepto::where("estado_id", "=", 1)->where("cuenta_origen", "=", "debito")->orderBy("titulo", "asc")->get();
        $comprobantesConceptosCreditos = ComprobanteConcepto::where("estado_id", "=", 1)->where("cuenta_origen", "=", "credito")->orderBy("titulo", "asc")->get();
        $comprobantesConceptosGrupos = ComprobanteConceptosGrupo::where("estado_id", "=", 1)->orderBy("titulo", "asc")->get();

        foreach($comprobantesConceptos as $comprobanteConcepto)
        {
            $this->conceptos[$comprobanteConcepto->id]["codigo"] = ucwords($comprobanteConcepto->codigo);
            $this->conceptos[$comprobanteConcepto->id]["titulo"] = ucwords($comprobanteConcepto->titulo);
        }

        foreach($comprobantesConceptosCreditos as $comprobanteConceptoCredito)
        {
            $this->conceptosCreditos[$comprobanteConceptoCredito->id]["codigo"] = ucwords($comprobanteConceptoCredito->codigo);
            $this->conceptosCreditos[$comprobanteConceptoCredito->id]["titulo"] = ucwords($comprobanteConceptoCredito->titulo);
        }

        foreach($comprobantesConceptosGrupos as $comprobanteConceptoGrupo)
        {
            $this->conceptosGrupos[$comprobanteConceptoGrupo->titulo] = $comprobanteConceptoGrupo->concepto_id;
        }
    }
    
    public function buscarDebitos()
    {
        $this->reset(['sumaDebitos', 'diferenciaCreditosDebitos']);
        $this->reset(['montoPagar', 'conceptoIngreso', 'selectedIds2']);

        if( !empty($this->nominaIdDebitoFiltro) || !empty($this->rutDebitoFiltro) || !empty($this->razonSocialDebitoFiltro) || !empty($this->montoDebitoFiltro) )
        {

            $this->debitos = Debito::when(($this->rutDebitoFiltro), fn ($query) => 
                                        $query->where("debitos.rut", "=", $this->rutDebitoFiltro)
                                    )
                                    ->when(($this->razonSocialDebitoFiltro), fn ($query) => 
                                        $query->where("debitos.razon_social", "LIKE", "%".$this->razonSocialDebitoFiltro."%")
                                    )
                                    ->when(($this->montoDebitoFiltro), fn ($query) => 
                                        $query->where("debitos.total", "=", $this->montoDebitoFiltro)
                                    )
                                    ->when(($this->nominaIdDebitoFiltro), fn ($query) => 
                                        $query->where("debitos.cobro_id", "=", $this->nominaIdDebitoFiltro)
                                    )
                                    ->get();

            if( !empty($this->rutDebitoFiltro) && ($this->debitos->count() > 0) )
            {
                $this->rutPagador = $this->rutDebitoFiltro;   
            }

            foreach($this->debitos as $debito)
            {
                $this->montoPagar[$debito->id] = 0;
            }


        }
    }

    public function aclararIndividualOtros()
    {
        $this->exigirPermiso('recaudacion.conciliacion.aclarar.multiple'); // SEGURIDAD: permiso verificado en el servidor

        if( count($this->selectedIds) == 0 )
        {
            $this->dispatch('alerta', titulo: 'Debes seleccionar 1 registro.');

        }elseif( count($this->selectedIds) > 1 )
        {
                $this->dispatch('alerta', titulo: 'Debes seleccionar sólo 1 registro.');
        }else{

            $credito_id = $this->selectedIds;
            redirect()->route('conciliacion.multiple', $credito_id[0]);

        }

    }

    public function filtroAvanzado()
    {
        $this->banco = (!empty($this->bancoF)) ? $this->bancoF : '';
        $this->cta_cte = (!empty($this->cuentaF)) ? $this->cuentaF : '';
        $this->rut = (!empty($this->rutF)) ? $this->rutF : '';
        $this->glosa = (!empty($this->glosaF)) ? $this->glosaF : '';
        $this->fecha = (!empty($this->fecha_inicioF)) ? $this->fecha_inicioF : '';
        $this->fecha_fin = (!empty($this->fecha_finF)) ? $this->fecha_finF : '';
        if(!empty($this->fecha_finF) && empty($this->fecha_inicioF))
        {
            $this->fecha = $this->fecha_finF;
        }
        $this->estado = (!empty($this->estadoF)) ? $this->estadoF : $this->estado;
        $this->sucursal = (!empty($this->sucursalF)) ? $this->sucursalF : '';
        $this->sucursal1 = (!empty($this->sucursal1F)) ? $this->sucursal1F : '';
        $this->reset(['bancoF', 'cuentaF', 'rutF', 'glosaF', 'fecha_inicioF', 'fecha_finF', 'estadoF', 'sucursalF',  'sucursal1F']);
        $this->dispatch('cerrarModalFiltros');
    }

    public function procesoAclarar(string $proceso)
    {
        $this->exigirPermiso('recaudacion.conciliacion.aclarar.individual', 'recaudacion.conciliacion.aclarar.masivo', 'recaudacion.conciliacion.derivar', 'recaudacion.conciliacion.derivar.masivo', 'recaudacion.conciliacion.gestionar'); // SEGURIDAD: permiso verificado en el servidor

        $this->reset(['nominaIdDebitoFiltro', 'rutDebitoFiltro', 'razonSocialDebitoFiltro', 'montoDebitoFiltro']);
        $this->reset(['sumaDebitos', 'sumaCreditos', 'diferenciaCreditosDebitos']);
        $this->reset(['montoPagar', 'conceptoIngreso', 'selectedIds2', 'rutPagador']);

        $this->sumaCreditos = 0;
        $this->sumaDebitos = 0;
        $this->debitoElegidos1 = [];
        $this->selectedIds2 = [];
        $this->proceso = $proceso;

        for($i = 0 ; $i < count($this->selectedIds) ; $i++ )
        {
            array_push($this->selectedIds2 , $this->selectedIds[$i]);
        }

        if( count($this->selectedIds) > 0 )
        {
            $this->creditosElegidos = Credito::whereIn("id", $this->selectedIds)->get();
            $sumaCreditos = Credito::select(DB::Raw("SUM(creditos.monto) as total_credito"))->whereIn("creditos.id", $this->selectedIds2)->first();
            $this->sumaCreditos = $sumaCreditos->total_credito;

            foreach($this->creditosElegidos as $creditoElegido)
            {
                $credClasificacion = $creditoElegido->clasificacion;
                $credId = $creditoElegido->id;
                $this->conceptoIngresoCredito[$credId] = $this->conceptosGrupos[$credClasificacion];
            }

        }

        if( $proceso == 'individual' || $proceso == 'gestionar' || $proceso == 'derivar' )
        {
            //dd($this->selectedIds);

            if( $proceso == 'derivar' )
            {
                $this->derivarUsers = NULL;
                $this->derivarUserId = NULL;
                $this->derivarPoliza = '';
                $this->derivarContrato = '';
                $this->derivarObservacion = '';
                $this->derivararchivo = '';
            }

            $ruts = [];
            $creditos = Credito::select("rut", "descripcion_movimiento")->whereIn("creditos.id", $this->selectedIds)->get();
            
            $rutsIguales = 1;

            foreach($creditos as $credito)
            {
                $exist = in_array($credito->rut, $ruts);
                if($exist) { $rutsIguales++; };
                array_push($ruts, $credito->rut);
            }

            if(count($this->selectedIds) > $rutsIguales)
            {
                
                $this->dispatch('procesoConciliacion', titulo: 'Debes seleccionar recaudaciones con el mismo rut');

            }else{
                
                if(count($this->selectedIds) > 0)
                {

                    if( $proceso == 'gestionar' )
                    {
                        $glosaActual = GlosaHistorico::where("glosa", "=", $creditos[0]->descripcion_movimiento)->first(); 

                        if($glosaActual)
                        {
                            $this->gestionaId = $glosaActual->id;
                            $this->gestionaAccion = $glosaActual->accion;
                            $this->gestionaRut = $glosaActual->rut;
                            $this->gestionaPoliza = $glosaActual->poliza;
                            $this->gestionaContrato = $glosaActual->contrato;
                            $this->gestionaAgrupa = $glosaActual->agrupa;
                            $this->gestionaNomina = $glosaActual->cobro_ids;
                            $this->gestionaAgrupaCampos = $glosaActual->cobro_agrupa;
                            $this->gestionaDeriva = $glosaActual->deriva;
                            $this->gestionaDerivaUserId = $glosaActual->deriva_user_id;
                        }else{
                            $this->gestionaId = NULL;
                            $this->gestionaAccion = NULL;
                            $this->gestionaRut = NULL;
                            $this->gestionaPoliza = NULL;
                            $this->gestionaContrato = NULL;
                            $this->gestionaAgrupa = NULL;
                            $this->gestionaNomina = NULL;
                            $this->gestionaAgrupaCampos = NULL;
                            $this->gestionaDeriva = NULL;
                            $this->gestionaDerivaUserId = NULL;
                        }
                    }

                    $this->sumaDebitos = 0;
                    $this->sumaCreditos = 0;
                    $this->distribucionDebito = [];
                    $this->debitos = Debito::where("debitos.rut", $ruts[0])->where("debitos.estado_id", "=", 1)->get();//cambio_20240821

                    $this->rutPagador = (!empty($ruts[0])) ? $ruts[0] : NULL;
                    $this->rutDebitoFiltro = (!empty($ruts[0])) ? $ruts[0] : NULL;

                    foreach($this->debitos as $debito)
                    {
                        $debCategoria = $debito->categoria;
                        $debId = $debito->id * 1;
                        $this->montoPagar[$debId] = 0;
                        $this->conceptoIngreso[$debId] = $this->conceptosGrupos[$debCategoria];
                        $this->debitosSelectsIds[] = $debId;
                    }

                    //dd($this->debitos, $this->montoPagar);
                    //$sumaDebitos = Deuda::select(DB::Raw("SUM(deudas.total) as total_debito"))->whereIn("deudas.id", $this->selectedIds2)->first();
                    //$this->sumaDebitos = ($sumaDebitos->total_debito) ? $sumaDebitos->total_debito : 0;
                    $sumaCreditos = Credito::select(DB::Raw("SUM(creditos.monto) as total_credito"))->whereIn("creditos.id", $this->selectedIds)->first();
                    $this->sumaCreditos = $sumaCreditos->total_credito;
                    $this->diferenciaCreditosDebitos = $this->sumaCreditos - $this->sumaDebitos;
                }

                $this->dispatch('aclararAbrirModal', count($this->selectedIds));
                $this->reset(['selectedIds']);

            }

        }elseif($proceso == 'masivo'){
        
            //$creditosId = $this->selectedIds2;

            $rut = (empty($this->rut)) ? 0 : 1;
            $cta_cte = (empty($this->cta_cte)) ? 0 : 1;
            $estado = (empty($this->estado)) ? 0 : 1;
            $fecha = (empty($this->fecha)) ? 0 : 1;
            $monto = (empty($this->monto)) ? 0 : 1;
            $glosa = (empty($this->glosa)) ? 0 : 1;
            $banco = (empty($this->banco)) ? 0 : 1;
            $fecha_fin = (empty($this->fecha_fin)) ? 0 : 1;
            $sucursal1 = (empty($this->sucursal1)) ? 0 : 1;
            $sucursal = (empty($this->sucursal)) ? 0 : 1;
            $suma = ($rut+$cta_cte+$estado+$fecha+$monto+$glosa+$banco+$fecha_fin+$sucursal1+$sucursal);

            if( empty($cta_cte) ){

                $this->dispatch('procesoConciliacion', titulo: 'Debes seleccionar un número de cuenta corriente');
            }elseif( $suma < 2 )
            {
                $this->dispatch('aclararCerrarModal');
                $this->dispatch('procesoConciliacion', titulo: 'Debes seleccionar a lo menos 2 filtros');
            }else{

                $filtros = [
                    'empresa_id' => $this->empresa_id,
                    'rut' => $this->rut,
                    'cta_cte' => $this->cta_cte,
                    'estado' => $this->estado,
                    'fecha' => $this->fecha,
                    'monto' => $this->monto,
                    'glosa' => $this->glosa,
                    'banco' => $this->banco,
                    'fecha_fin' => $this->fecha_fin,
                    'sucursal1' => $this->sucursal1,
                    'sucursal' => $this->sucursal
                ];
    
                $this->totalProcesados = Credito::getCreditosMasivosContar($this->selectedIds, $filtros);
                $this->creditosElegidos = Credito::getCreditosMasivos($this->selectedIds, $filtros);

                if( count($this->selectedIds) > 0 )
                {
                    $this->selectedIds2 = [];
                }
                foreach($this->creditosElegidos as $creditosElegido)
                {
                    array_push($this->selectedIds2 , $creditosElegido->id);
                }

                $this->totalEncontrados = $this->creditosElegidos->count();

                if( $this->creditosElegidos->count() == 0 )
                {
                    $this->dispatch('alerta', titulo: 'No existen registros para conciliar masivamente, prueba con otros filtros.');

                }elseif($this->creditosElegidos->count() > 0)
                {
                    $this->dispatch('aclararAbrirModal', $this->creditosElegidos->count());
                }
            }

        }else{

            $this->dispatch('aclararAbrirModal', count($this->selectedIds));
            $this->reset(['selectedIds']);

        }
        
    }

    // public function updatedMontoPagar($valor, $key)
    // {
    //     $this->reset(['sumaDebitos']);

    //     foreach($this->montoPagar as $idDebito => $montoPagar)
    //     {
    //         if( ($idDebito > 0) && in_array($idDebito, $this->debitosSelectsIds))
    //         {
    //             $this->sumaDebitos += (int)$montoPagar;
             
    //         }
    //     }

    //     $this->diferenciaCreditosDebitos = $this->sumaCreditos - $this->sumaDebitos;

    // }

    public function updated(string $property)
    {

        if( count($this->debitoElegidos1) > 0 )
        {
            $sumaDebitos = Debito::select(DB::Raw("SUM(debitos.total) as total_debito"))->whereIn("debitos.id", $this->debitoElegidos1)->first();//cambio_20240821
            $this->sumaDebitos = $sumaDebitos->total_debito;
        }

        if( count($this->selectedIds2) > 0 )
        {
            $sumaCreditos = Credito::select(DB::Raw("SUM(creditos.monto) as total_credito"))->whereIn("creditos.id", $this->selectedIds2)->first();
            $this->sumaCreditos = $sumaCreditos->total_credito;
        }

        if( count($this->selectedIds) > 0 )
        {
            $sumaCreditos = Credito::select(DB::Raw("SUM(creditos.monto) as total_credito"))->whereIn("creditos.id", $this->selectedIds)->first();
            $this->sumaCreditos = $sumaCreditos->total_credito;
        }

        if(($property === "rut") || ($property === "monto") || ($property === "bancoAbreviado") || ($property === "cta_cte") || ($property === "fecha") || ($property === "glosa") || ($property === "documento") || ($property === "cargo_abono") || ($property === "estado") )
        {
            $this->resetPage();            
        }
        
    }

    public function procesoConciliacion()
    {

        if( $this->proceso == 'derivar' || $this->proceso == 'derivar_masivo' )
        {


            $emailProceso = new BrevoComunicacion();
            $emailProceso->setTemplateHTML(5);
            $emailProceso->setTags(['Créditos', 'Derivación']);

            if( $this->proceso == 'derivar' )
            {
                $this->validate($this->rulesDerivar);
            }

            if( $this->proceso == 'derivar_masivo' )
            {
                $this->validate($this->rulesDerivarMasivo);
            }

            //DATOS NO SIRVEN PARA EL PROCESO
            $derivarDatos = [
                'user' => $this->derivarUserId,
                'poliza' => $this->derivarPoliza,
                'contrato' => $this->derivarContrato,
                'observacion' => $this->derivarObservacion,
                'archivo' => $this->derivararchivo,
                'ids' => $this->selectedIds2
            ];

            $ids = $this->selectedIds2;
            $matrizEstados = [];
            $estados = Estado::all();
            foreach($estados as $estado)
            {
                $matrizEstados[$estado->id] = ucwords($estado->titulo);
            }

            for($i = 0 ; $i < count($ids) ; $i++)
            {
                $datoCredito = [
                    'credito_id' => $ids[$i],
                    'estado_id' => $this->derivarEstadoId,
                    'user_id' => $this->derivarUserId,
                ];

                $credito = Credito::where("id", $ids[$i])->first();
                $user = User::find($datoCredito['user_id']);
                $user_nuevo = ucwords($user->name . ' ' . $user->lastname);
                $estado_actual = $credito->estado_id;
                $empresa_id = $credito->empresa_id;
                $cartola_id = $credito->cartola_id;
                $cartola = Cartola::find($cartola_id);
                $cobro_id = $cartola->cobro_id;
                
                $parametro1 = NULL;
                if( !empty($this->derivarPoliza) )
                {
                    $parametro1 .= $this->derivarPoliza;                    
                }
                if( !empty($this->derivarPoliza) && !empty($this->derivarContrato) )
                {
                    $parametro1 .= ' / ';                    
                }
                if( !empty($this->derivarContrato) )
                {
                    $parametro1 .= $this->derivarContrato;                    
                }                
                
                //INICIO Generar registro de bitácora
                $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "derivacion-recaudacion")->where("cobro_id", "=", $cobro_id)->first();
                $datoBitacora = [
                    'bitacora_tipo_id' => $bitacoraTipo->id,
                    'categoria' => $bitacoraTipo->descripcion,
                    'fecha' => now(),
                    'glosa' => 'Derivado a: '. $user_nuevo .' | Estado: ' .$matrizEstados[$estado_actual] . ' a ' .  $matrizEstados[$datoCredito['estado_id']] . ' para el ID: ' . $datoCredito['credito_id'],
                    'parametro1' => $parametro1,
                    'parametro2' => $matrizEstados[$estado_actual],
                    'parametro3' => $matrizEstados[$datoCredito['estado_id']],
                    'parametro4' => $datoCredito['credito_id'],
                    'rut' => $credito->rut,
                    'texto' => $this->derivarObservacion,
                    'clasificacion' => 'proceso',
                    'modulo' =>'conciliacion',
                    'modulo_id' => $credito->id,
                    'modulo_type' => 'App\Models\Credito',
                    'empresa_id' => $empresa_id,
                ];
                //FIN Generar registro de bitácora

                ConciliacionController::storeDerivacion($datoBitacora, $datoCredito);

            }

            $usuarioEnvia = $user;
            $usuarioDeriva = User::find($this->derivarUserId);
            $observacion = $this->derivarObservacion;
            $cantidad = count($this->selectedIds2);

            if( $this->proceso == 'derivar' )
            {
                
                
                $creditoDerivado = Credito::whereIn("id", $this->selectedIds2)->first();
                $poliza = $this->derivarPoliza;
                $contrato = $this->derivarContrato;
                
                $emailProceso->setAsunto('Derivación de conciliacion ID: ' .$creditoDerivado->id);
                $emailProceso->setContenidoVariable([
                                                    '{urlPlataforma}',
                                                    '{urlLogo}',
                                                    '{rut}', 
                                                    '{fecha}', 
                                                    '{descripcionMovimiento}', 
                                                    '{monto}', 
                                                    '{cta_cte}', 
                                                    '{sucursal}', 
                                                    '{clasificacion}', 
                                                    '{estado}', 
                                                    '{poliza}', 
                                                    '{contrato}',
                                                    '{name}',
                                                    '{lastname}',
                                                    '{observacion}'
                                                ]);

                $emailProceso->setContenidoValores([
                                                    $this->urlPlataforma,
                                                    $this->urlLogo,
                                                    $creditoDerivado->rut, 
                                                    $creditoDerivado->fecha, 
                                                    $creditoDerivado->descripcion_movimiento, 
                                                    number_format($creditoDerivado->monto, 0, ',', '.'), 
                                                    $creditoDerivado->cta_cte,
                                                    ucwords($creditoDerivado->sucursal), 
                                                    ucwords($creditoDerivado->clasificacion), 
                                                    ucwords($creditoDerivado->estado->titulo), 
                                                    $poliza, 
                                                    $contrato,
                                                    ucwords($usuarioEnvia->name),
                                                    ucwords($usuarioEnvia->lastname),
                                                    $observacion
                                                ]);

                $emailProceso->setTo($usuarioDeriva->email);
                $emailProceso->enviarEmailBrevo();


            }elseif( $this->proceso == 'derivar_masivo' )
            {
                $creditosDerivados = Credito::whereIn("id", $this->selectedIds2)->get();
                $poliza = NULL;
                $contrato = NULL;

                foreach($creditosDerivados as $creditoDerivado)
                {

                    $emailProceso->setAsunto('Derivación de conciliacion ID: ' .$creditoDerivado->id);
                    $emailProceso->setContenidoVariable([
                                                        '{urlPlataforma}',
                                                        '{urlLogo}',
                                                        '{rut}', 
                                                        '{fecha}', 
                                                        '{descripcionMovimiento}', 
                                                        '{monto}', 
                                                        '{cta_cte}', 
                                                        '{sucursal}', 
                                                        '{clasificacion}', 
                                                        '{estado}', 
                                                        '{poliza}', 
                                                        '{contrato}',
                                                        '{name}',
                                                        '{lastname}',
                                                        '{observacion}'
                                                    ]);

                    $emailProceso->setContenidoValores([
                                                        $this->urlPlataforma,
                                                        $this->urlLogo,
                                                        $creditoDerivado->rut, 
                                                        $creditoDerivado->fecha, 
                                                        $creditoDerivado->descripcion_movimiento, 
                                                        number_format($creditoDerivado->monto, 0, ',', '.'), 
                                                        $creditoDerivado->cta_cte,
                                                        ucwords($creditoDerivado->sucursal), 
                                                        ucwords($creditoDerivado->clasificacion), 
                                                        ucwords($creditoDerivado->estado->titulo), 
                                                        $poliza, 
                                                        $contrato,
                                                        ucwords($usuarioEnvia->name),
                                                        ucwords($usuarioEnvia->lastname),
                                                        $observacion
                                                    ]);

                    $emailProceso->setTo($usuarioDeriva->email);
                    $emailProceso->enviarEmailBrevo();

                }
                                
            }
            
            $this->derivarUserId = NULL;
            $this->derivarPoliza = NULL;
            $this->derivarContrato = NULL;
            $this->derivarObservacion = NULL;
            $this->derivararchivo = NULL;

            $this->dispatch('aclararCerrarModal');
            $this->dispatch('procesoConciliacion', titulo: 'Se ejecuto con éxito la derivación de ' . count($this->selectedIds2) . ' registros');

        }elseif( $this->proceso == 'individual' )
        {

            $diferencia = $this->diferenciaCreditosDebitos;
            $rutPagador = $this->rutPagador;
            $conceSelect = [];
            $debitosId = [];
            $debitosIds = [];

            foreach($this->montoPagar as $idDebito => $montoPagar)
            {
                if($montoPagar > 0)
                {
                    $idDeb = (int)$idDebito;
                    $debitosId[] = $idDeb;
                    $debitosIds[$idDeb] = (int)$montoPagar;
                    if( !empty($this->conceptoIngreso[$idDeb]) )
                    {
                        $conceSelect[] = $this->conceptoIngreso;                        
                    }
                }
            }
            
            $cantidadMontos = count($debitosId);
            $cantidadconceptosIngresos = count($conceSelect);

            if( count($this->selectedIds2) == 0 )
            {
            
                $this->dispatch('procesoConciliacion', titulo: 'Debes seleccionar a lo menos 1 crédito');            
            
            }elseif( ($cantidadMontos == 0) && ($cantidadconceptosIngresos == 0) )
            {

                $this->dispatch('procesoConciliacion', titulo: 'Debes distribuir el monto y seleccionar el concepto de ingreso');

            }elseif( (int)$cantidadMontos != (int)$cantidadconceptosIngresos )
            {

                $this->dispatch('procesoConciliacion', titulo: 'Debes seleccionar el concepto de ingreso');

            }elseif( empty($rutPagador) )
            {

                $this->dispatch('procesoConciliacion', titulo: 'Debes ingresar el Rut del Pagador');

            }elseif( count($debitosId) == 0 )
            {

                $this->dispatch('procesoConciliacion', titulo: 'Debes seleccionar a lo menos 1 débito');                
            
            }elseif( ($diferencia > 0) && empty($this->formarCuadratura) )
            {
                $this->dispatch('procesoConciliacion', titulo: 'Existe una diferencia de ' . number_format($diferencia, 0, ',', '.') .', para procesar debes seleccionar formar cuadratura.');

            }else{

                $debitosId = $debitosIds;
                $creditosId = $this->selectedIds2;
                $caja_id = $this->caja->id;
                $idEnc = ConciliacionController::storeConciliacionIndividual($debitosId, $creditosId, $caja_id, $this->conceptoIngreso, $rutPagador, $this->conceptos, $this->conceptoIngresoCredito);
                $this->reset(['nominaIdDebitoFiltro', 'rutDebitoFiltro', 'razonSocialDebitoFiltro', 'montoDebitoFiltro']);
                $this->reset(['sumaDebitos', 'sumaCreditos', 'diferenciaCreditosDebitos']);
                $this->reset(['montoPagar', 'conceptoIngreso', 'selectedIds2']);
                $this->dispatch('aclararCerrarModal');
                $this->dispatch('procesoConciliacion', titulo: 'Se ejecuto con éxito la conciliación, se generó comprobante' . $idEnc);
            
            }

        }elseif( $this->proceso == 'gestionar' )
        {
            $this->validate($this->rulesGestionar);

            $creditosId = $this->selectedIds2;

            $datos = [
                'id' => $this->gestionaId,
                'accion' => $this->gestionaAccion,
                'rut' => $this->gestionaRut,
                'poliza' => $this->gestionaPoliza,
                'contrato' => $this->gestionaContrato,
                'agrupa' => $this->gestionaAgrupa,
                'nomina' => $this->gestionaNomina,
                'agrupa_campo' => $this->gestionaAgrupaCampos,
                'deriva' => $this->gestionaDeriva,
                'deriva_user_id' => $this->gestionaDerivaUserId,
                'observacion' => $this->gestionaObservacion,
                'estado_id' => $this->gestionaDerivaEstadoId,
            ];

            $e = ConciliacionController::storeConciliacionGestionar($creditosId, $datos);

            if( $e > 0 )
            {
            
                $this->dispatch('procesoConciliacion', titulo: 'Se ejecuto con éxito la gestión de la glosa');
                $this->reset([ 'gestionaId', 'gestionaAccion', 'gestionaRut', 'gestionaPoliza', 'gestionaContrato', 'gestionaAgrupa', 'gestionaNomina', 
                            'gestionaAgrupaCampos', 'gestionaDeriva', 'gestionaDerivaUserId', 'gestionaObservacion']);
            
            }else{
                
                $this->dispatch('procesoConciliacion', titulo: 'No se pudo ejecutar el proceso');

            }

            $this->dispatch('aclararCerrarModal');

        }elseif( $this->proceso == 'masivo' )
        {

            $est = ConciliacionController::storeConciliacionMasivo($this->selectedIds2, $this->caja->id, $this->cta_cte);
            $this->selectedIds = [];
            $this->dispatch('procesoConciliacion', titulo: 'Se ejecuto con éxito la gestión');
            $this->dispatch('aclararCerrarModal');

        }

        $this->render();
        $this->mount();
    }

    public function borrarUrl(string $var)
    {
        
        if($var == 'rut')
        {
            $this->rut = '';
        }elseif($var == 'cta_cte')
        {
            $this->cta_cte = '';
        }elseif($var == 'bancoAbreviado')
        {
            $this->bancoAbreviado = '';
        }elseif($var == 'fecha')
        {
            $this->fecha = '';
        }elseif($var == 'monto')
        {
            $this->monto = '';
        }elseif($var == 'glosa')
        {
            $this->glosa = '';
        }elseif($var == 'estado')
        {
            $this->estado = '';
        }elseif($var == 'fecha_fin')
        {
            $this->fecha_fin = '';
        }elseif($var == 'sucursal')
        {
            $this->sucursal = '';
        }elseif($var == 'sucursal1')
        {
            $this->sucursal1 = '';
        }elseif($var == 'cargo_abono')
        {
            $this->cargo_abono = '';
        }elseif($var == 'user')
        {
            $this->filtrarUsuario = false;
        }elseif($var == 'userF')
        {
            $this->filtrarUsuario = true;
        }elseif($var == 'documento')
        {
            $this->documento = '';
        }
    }

    public function render()
    {

        if($this->proceso === 'derivar' || $this->proceso === 'derivar_masivo' || $this->proceso === 'gestionar')
        {
            $this->derivarUsers = User::where("users.empresa_id", $this->user->empresa_id)->get();
        }
        $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
                                ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
                                ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
                                ->select(
                                    "creditos.*",
                                    "estados.titulo",
                                    "bancos.abreviado",
                                    DB::Raw("
                                                (SELECT 
                                                    COUNT(c.id) 
                                                FROM creditos c 
                                                WHERE c.descripcion_movimiento = creditos.descripcion_movimiento 
                                                AND c.estado_id IN(4) 
                                                GROUP BY c.descripcion_movimiento) as cantidad
                                            "),
                                )
                                ->where("creditos.empresa_id", $this->empresa_id)
                                ->when(!empty($this->bancoAbreviado), fn ($query) => 
                                    $query->where("bancos.abreviado", "=", $this->bancoAbreviado)
                                )
                                ->when(($this->filtrarUsuario), fn ($query) => 
                                    $query->where("creditos.user_id", "=", $this->user->id)
                                )
                                ->when(!empty($this->cargo_abono), fn ($query) => 
                                    $query->where("creditos.cargo_abono", "=", $this->cargo_abono)
                                )
                                ->when(!empty($this->rut), fn ($query) => 
                                    $query->where("creditos.rut", "like", "%$this->rut%")
                                )
                                ->when(!empty($this->cta_cte), fn ($query) => 
                                    $query->where("creditos.cta_cte", "=", $this->cta_cte)
                                )
                                ->when(!empty($this->estado), fn ($query) => 
                                    $query->where("creditos.estado_id", "=", $this->estado)
                                )
                                ->when(!empty($this->monto), fn ($query) => 
                                    $query->where("creditos.monto", "=", str_replace([".", ","], ["", ""], $this->monto) )
                                )
                                ->when(!empty($this->glosa), fn ($query) => 
                                    $query->where(DB::Raw("LOWER(creditos.descripcion_movimiento)"), "like", "%".strtolower($this->glosa)."%")
                                )
                                ->when(!empty($this->documento), fn ($query) => 
                                    $query->where("creditos.documento", "like", "%$this->documento%")
                                )                                
                                ->when(!empty($this->banco), fn ($query) => 
                                    $query->where("bancos.id", "=", $this->banco)
                                )
                                ->when(!empty($this->sucursal), fn ($query) => 
                                    $query->where("creditos.sucursal", "like", "%$this->sucursal%")
                                )
                                ->when(!empty($this->sucursal1F), fn ($query) => 
                                    $query->where("creditos.sucursal_1", "like", "%$this->sucursal1F%")
                                )
                                ->when(!empty($this->fecha) && !empty($this->fecha_fin), fn ($query) => 
                                    $query->where("creditos.fecha", ">=", $this->fecha)
                                    ->where("creditos.fecha",  "<=", $this->fecha_fin)
                                )
                                ->when(!empty($this->fecha), fn ($query) => 
                                    $query->where("creditos.fecha", "=", $this->fecha)
                                )
                                ->paginate($this->registrosPaginas);

        $this->totalCreditos = $creditos->total();

        $infoBancos = Banco::all();
        $infoCuentas = Cartola::select(DB::Raw("DISTINCT cartolas.cta_cte as cta_cte"))->get();
        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "credito")
                                        ->get();
        $sucursales = Credito::select(DB::Raw("DISTINCT creditos.sucursal as sucursal"))
                                        ->get(); 
        $matrizSucursales = Credito::select(DB::Raw("DISTINCT creditos.sucursal_1 as sucursal_1"))
                                        ->get();

        return view('livewire.conciliacion.conciliacion-table', compact('infoBancos', 'infoCuentas', 'infoEstados', 'sucursales', 'matrizSucursales', 'creditos'));
    }
}
