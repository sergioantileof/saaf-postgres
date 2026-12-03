<?php

namespace App\Livewire\Rendicion;

use App\Class\BrevoComunicacion;
use App\Helpers\Fechas;
use App\Http\Controllers\ConciliacionController;
use App\Models\Banco;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Caja;
use App\Models\Cartola;
use App\Models\Cobro;
use App\Models\Credito;
use App\Models\Destinatario;
use App\Models\Estado;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class Detalle extends Component
{
    use WithPagination, VerificaPermisos;

    public $selectedIds = [];

    //Variables para las búsquedas de la tabla
    #[Url(as: 'ba', except: '')]
    public $bancoFiltro = '';

    #[Url(as: 'cc', except: '')]
    public $cta_cteFiltro = '';
    
    #[Url(as: 'fe', except: '')]
    public $fechaFiltro = '';
    
    #[Url(as: 'mo', except: '')]
    public $montoFiltro = '';
    
    #[Url(as: 'nd', except: '')]
    public $nroDepositoFiltro = '';
    
    #[Url(as: 'cl', except: '')]
    public $clasificacionFiltro = '';

    #[Url(as: 'es', except: '')]
    public $estadoFiltro = '4';

    #[Url(as: 'su', except: '')]
    public $sucursalFiltro = '';

    #[Url(as: 'cr', except: '')]
    public $creditosFiltro = '';

    #[Url(as: 'ce', except: '')]
    public $codigoEntregaFiltro = '';

    #[Url(as: 'fc', except: '')]
    public $fechaCartolaFiltro = '';

    #[Url(as: 'cp', except: '')]
    public $codigoPersonalFiltro = '';

    #[Url(as: 'ic', except: '')]
    public $idClienteFiltro = '';

    #[Url(as: 'd', except: '')]
    public $divididas = '';
    
    public $cobroId = 1;//por defecto la primera nómina configurada
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idEncabezado;

    public $creditosElegidos;
    public $rendicionConciliacion;
    public $caja;
    public $user;
    public $infoCartolas;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idRendicion;
    public $nroDepositoModificar;
    public $ctaCteModificar;
    public $fechaModificar;
    public $estadoModificar;
    public $tipoDepositoModificar;
    public $montoModificar;
    public $comentarioModificar;
    public $estado_id;

    public $sucursalModificar;
    public $codigoPersonalModificar;
    public $fechaRendicionModificar;
    public $imagenModificar;

    public $habilitaDividir = false;
    public $mostrarDividir = 'visible';
    public $montoDividir1, $fechaDividir1, $nroDepositoDividir1, $estadoDividir1, $bancoDividir1, $cuentaDividir1, $tipoDepositoDividir1;
    public $montoDividir2, $fechaDividir2, $nroDepositoDividir2, $estadoDividir2, $bancoDividir2, $cuentaDividir2, $tipoDepositoDividir2;
    public $montoDividir3, $fechaDividir3, $nroDepositoDividir3, $estadoDividir3, $bancoDividir3, $cuentaDividir3, $tipoDepositoDividir3;
    public $montoDividir4, $fechaDividir4, $nroDepositoDividir4, $estadoDividir4, $bancoDividir4, $cuentaDividir4, $tipoDepositoDividir4;
    public $montoDividir5, $fechaDividir5, $nroDepositoDividir5, $estadoDividir5, $bancoDividir5, $cuentaDividir5, $tipoDepositoDividir5;

    public $montoTotal = 0;
    public $cantidadTotal = 0;

    public $montoTotalPendiente = 0;
    public $cantidadTotalPendiente = 0;

    public $bancos;
    public $cuentas;

    public $urlImagen;

    public $glosaString;
    public $matrizBuscada = ["CHILOE", "CURICO", "CONCEPCION", "chiloe", "curico", "concepcion"];
    public $matrizReemplazo = ["CHILOÉ", "CURICÓ", "CONCEPCIÓN", "chiloé", "curicó", "concepción"];

    public $glosaCreditosOnLine;
    public $documentoCreditosOnLine;
    public $montoCreditosOnLine;
    public $fechaCartolaCreditosOnLine;

    public $sql;

    public function mount()
    {
        $this->user = Auth::user();
        $this->caja = Caja::where("cajas.user_id", "=", $this->user->id)->where("cajas.estado_id", "=", 8)->first();

        $this->bancos = Banco::all();
        $this->cuentas = Cartola::where("estado_id", "=", 1)->get();

        $rendicionCodigoEntrega = Rendicion::select(
                                                    "rendiciones.codigo_entrega",
                                                    DB::Raw("SUM(rendiciones.monto) as total"),
                                                    DB::Raw("COUNT(rendiciones.id) as cantidad")
                                                    )
                                                    ->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                                    ->groupBy("rendiciones.codigo_entrega")
                                                    ->first();
        $rendicionCodigoEntregaPendiente = Rendicion::select(
                                                    "rendiciones.codigo_entrega",
                                                    DB::Raw("SUM(rendiciones.monto) as total"),
                                                    DB::Raw("COUNT(rendiciones.id) as cantidad")
                                                    )
                                                    ->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                                    ->where("rendiciones.estado_id", "=", 4)
                                                    ->groupBy("rendiciones.codigo_entrega")
                                                    ->first();

        if(!empty($rendicionCodigoEntrega))
        {
            $this->montoTotal = $rendicionCodigoEntrega->total;
            $this->cantidadTotal = $rendicionCodigoEntrega->cantidad;
        }

        if(!empty($rendicionCodigoEntregaPendiente))
        {
            $this->montoTotalPendiente = $rendicionCodigoEntregaPendiente->total;
            $this->cantidadTotalPendiente = $rendicionCodigoEntregaPendiente->cantidad;
        }
    }

    public function updating($property, $value)
    {
        $propiedadesFiltros = [
            'bancoFiltro',
            'cta_cteFiltro',
            'fechaFiltro',
            'montoFiltro',
            'nroDepositoFiltro',
            'clasificacionFiltro',
            'estadoFiltro',
            'sucursalFiltro',
            'creditosFiltro',
            'codigoEntregaFiltro',
            'fechaCartolaFiltro',
            'codigoPersonalFiltro',
            'idClienteFiltro',
            'divididas',
        ];

        if( in_array($property, $propiedadesFiltros) ) {
            $this->resetPage();
        }

    }

    public function eliminarRendicion($estado, $idRendicion)
    {
        $this->exigirPermiso('rendicion.detalle.eliminar'); // SEGURIDAD: permiso verificado en el servidor

        if( $estado )
        {
            try {
                
                $rend = Rendicion::find($idRendicion);
                
                $e = Rendicion::where("id", "=", $idRendicion)->where("estado_id", "=", 4)->delete();

                    $rendEncab = Rendicion::select(
                                DB::Raw("COUNT(*) as cantidad"),
                                DB::Raw("SUM(rendiciones.monto) as total")
                            )
                            ->where("rendiciones.rendicion_encabezado_id", "=", $rend->rendicion_encabezado_id)
                            ->first();

                    //Actualizo la rendición
                    $matrizUpdate['total'] = $rendEncab->total;
                    $matrizUpdate['cantidad'] = $rendEncab->cantidad;
                    $matrizUpdate['updated_at'] = now();
                    RendicionEncabezado::updateRendicionEncabezado($rend->rendicion_encabezado_id, $matrizUpdate);

                if( $e )
                {
                    $this->dispatch('alerta', titulo: 'La eliminación se realizó correctamente');
                }else{
                    $this->dispatch('alerta', titulo: 'La eliminación no se pudo ejectar con éxito');
                }

            } catch(Exception $e) {
                
                $this->dispatch('alerta', titulo: 'ERROR: hubo un inconveniente.\n\n'.$e->getMessage());

            }

        }else{
        
            $this->dispatch('eventoEliminaRendicion', titulo: 'Estás seguro que quieres eliminar la rendición '.$idRendicion.'?', id: $idRendicion);

        }

        return 1;
    }

    public function reversarComprobante($estado, $id_encabezado)
    {
        $this->exigirPermiso('recaudacion.comprobante.reversar'); // SEGURIDAD: permiso verificado en el servidor

        if( $estado )
        {
            try {
                
                $e = ConciliacionController::storeReversaComprobante($id_encabezado);

                if( $e )
                {
                    $this->dispatch('alerta', titulo: 'La reversa se realizó correctamente');
                }else{
                    $this->dispatch('alerta', titulo: 'La reversa no se pudo ejectar con éxito');
                }

            } catch(Exception $e) {
                
                $this->dispatch('alerta', titulo: 'ERROR: hubo un inconveniente.\n\n'.$e->getMessage());

            }

        }else{
        
            $this->dispatch('eventoReversaComprobante', titulo: 'Estás seguro que quieres reversar el comprobante '.$id_encabezado.'?', id: $id_encabezado);

        }

        return 1;
    }

    public function exportarExcelFinal()
    {
        $this->exigirPermiso('rendicion.detalle.exportar.excel.final'); // SEGURIDAD: permiso verificado en el servidor
        if(empty($this->idEncabezado))
        {

            $this->dispatch('alerta', titulo:'Debes seleccionar el Código de Entrega');

        }else{

            return redirect()->route('rendiciones.descargar', $this->idEncabezado);
        
        }

    }

    public function cambioClasificacion($idRendicion, $clasificacion)
    {

        Rendicion::where("id", $idRendicion)->update(['clasificacion' => $clasificacion]);
        return $this->mount();

    }

    public function verDetalle($id)
    {
        $this->idRendicion = $id;
        $this->rendicionConciliacion = Rendicion::leftJoin('estados', 'estados.id', '=', 'rendiciones.estado_id')->select('rendiciones.*', 'estados.titulo')->find($id);
        $this->dispatch('abrirModal', id:'detalleModal', estado:'show');

    }

    public function UpdatedHabilitaDividir($value)
    {
        $this->infoCartolas = Cartola::leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                            ->select("cartolas.cta_cte", "cartolas.ctacte", "bancos.codigo", "bancos.abreviado")
                                            ->get();
    }

    public function filtroOnlineCreditos()
    {
        if(!empty($this->glosaCreditosOnLine) || !empty($this->montoCreditosOnLine) )
        {
            $this->formModificar($this->idRendicion);
        }
    }

    public function formModificar($id)
    {
        $this->exigirPermiso('rendicion.detalle.modificar'); // SEGURIDAD: permiso verificado en el servidor
        $disk = Storage::class;

        $fecha_actual = date("Y-m-d");
        $fechaSesentaDias = date("Y-m-d", strtotime($fecha_actual."- 75 days"));
        $this->habilitaDividir = false;
        $this->rendicionConciliacion = Rendicion::leftJoin('estados', 'estados.id', '=', 'rendiciones.estado_id')->select('rendiciones.*', 'estados.titulo')->find($id);;
                
        $cobro = Cobro::find($this->cobroId);

        if( $cobro->importar == 'sftp'){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 9222,
                'root' => '',
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3'){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }

        $this->idRendicion = $this->rendicionConciliacion->id;
        $this->nroDepositoModificar = $this->rendicionConciliacion->nro_deposito;
        $this->ctaCteModificar = $this->rendicionConciliacion->cta_cte;
        $this->fechaModificar = $this->rendicionConciliacion->fecha_cartola;
        $this->estadoModificar = $this->rendicionConciliacion->estado_id;
        $this->tipoDepositoModificar = $this->rendicionConciliacion->tipo_deposito;
        $this->montoModificar = $this->rendicionConciliacion->monto;
        $this->comentarioModificar = $this->rendicionConciliacion->comentario;
        $this->estado_id = $this->rendicionConciliacion->estado_id;
        $sucursalModificar = strtolower($this->rendicionConciliacion->sucursal);
        $sucursalModificar = str_replace($this->matrizBuscada, $this->matrizReemplazo, $sucursalModificar);
        $this->sucursalModificar = ucwords($sucursalModificar);
        $this->codigoPersonalModificar = $this->rendicionConciliacion->codigo_personal;
        $this->fechaRendicionModificar = $this->rendicionConciliacion->fecha_rendicion;
        $this->imagenModificar =  $this->rendicionConciliacion->imagen;

        $cuenta_cartola = $this->rendicionConciliacion->cta_cte_cartola;
        $fecha = $this->rendicionConciliacion->fecha_cartola;
        $monto = $this->rendicionConciliacion->monto;

        $this->urlImagen = NULL;
        $existeNivel1 = $disk->exists($cobro->disco_ruta.'rendiciones/imagenes/'.$this->fechaRendicionModificar.'/'.$this->sucursalModificar.'/'.$this->codigoPersonalModificar.'/'.$this->imagenModificar);
        $existeNivel2 = $disk->exists($cobro->disco_ruta.'rendiciones/imagenes/'.$this->fechaRendicionModificar.'/'.$this->imagenModificar);

        if($existeNivel1 == true)
        {
            $this->urlImagen = $disk->temporaryUrl($cobro->disco_ruta.'rendiciones/imagenes/'.$this->fechaRendicionModificar.'/'.$this->sucursalModificar.'/'.$this->codigoPersonalModificar.'/'.$this->imagenModificar, now()->addHour());

        }elseif($existeNivel2 == true)
        {
            $this->urlImagen = $disk->temporaryUrl($cobro->disco_ruta.'rendiciones/imagenes/'.$this->fechaRendicionModificar.'/'.$this->imagenModificar, now()->addHour());
        }
       
        $this->glosaString = Str::substr($this->rendicionConciliacion->nro_deposito, 0, 7);

        if(!empty($this->glosaCreditosOnLine) || !empty($this->montoCreditosOnLine) || !empty($this->fechaCartolaCreditosOnLine) || !empty($this->documentoCreditosOnLine)){

            $this->sql = 'Búsqueda';

            $this->creditosElegidos = Credito::when(!empty($this->glosaCreditosOnLine), fn($query) => 
                                                    $query->where("creditos.descripcion_movimiento", "like", "%".$this->glosaCreditosOnLine."%")
                                                )
                                            ->when(!empty($this->montoCreditosOnLine), fn($query) => 
                                                $query->where("creditos.monto", "=", $this->montoCreditosOnLine)
                                            )
                                            ->when(!empty($this->fechaCartolaCreditosOnLine), fn($query) => 
                                                $query->where("creditos.fecha", "=", $this->fechaCartolaCreditosOnLine)
                                            )
                                            ->when(!empty($this->documentoCreditosOnLine), fn($query) => 
                                                $query->where("creditos.documento", "like", "%" . $this->documentoCreditosOnLine . "%")
                                            )
                                            ->when(empty($this->fechaCartolaCreditosOnLine), fn($query) => 
                                                $query->where("creditos.fecha", ">=", $fechaSesentaDias)
                                            )
                                            ->where("creditos.cta_cte", "=", $cuenta_cartola)
                                            ->orderBy("creditos.estado_id", "ASC")
                                            ->orderBy("creditos.fecha", "DESC")
                                            ->get();

            $this->glosaCreditosOnLine = NULL;
            $this->montoCreditosOnLine = NULL;
            $this->fechaCartolaCreditosOnLine = NULL;
            $this->documentoCreditosOnLine = NULL;

        }else{

            $this->sql = 'Origen';

            $this->creditosElegidos = Credito::orWhere(function ($query) use($cuenta_cartola, $fecha, $monto){
                                                    $query->where("creditos.cta_cte", "=", $cuenta_cartola)
                                                            ->where("creditos.fecha", "=", $fecha)
                                                            ->where("creditos.monto", "=", $monto);
                                                })
                                                ->orWhere(function ($query) use($monto, $fechaSesentaDias, $cuenta_cartola){
                                                    $query->where("creditos.descripcion_movimiento", "like", "%".$this->glosaString."%")
                                                            ->where("creditos.cta_cte", "=", $cuenta_cartola)
                                                            ->where("creditos.fecha", ">=", $fechaSesentaDias)
                                                            ->where("creditos.monto", "=", $monto);
                                                })
                                                ->orderBy("creditos.estado_id", "ASC")
                                                ->orderBy("creditos.fecha", "DESC")
                                                ->get();

        }


        $this->infoCartolas = Cartola::leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                            ->select("cartolas.cta_cte", "cartolas.ctacte", "bancos.codigo", "bancos.abreviado")
                                            ->orderBy("bancos.abreviado", "ASC")
                                            ->get();

        $this->dispatch('abrirModal', id:'formModificarModal', estado:'show');
    }

    public function procesoModificar()
    {

        $matrizDivisiones = [];
        $matrizDivisiones =[
                            ['montoDividir' => $this->montoDividir1, 'fechaDividir' => $this->fechaDividir1, 'nroDepositoDividir' => $this->nroDepositoDividir1, 'estadoDividir' => $this->estadoDividir1, 'bancoDividir' => $this->bancoDividir1, 'cuentaDividir' => $this->cuentaDividir1, 'tipoDepositoDividir' => $this->tipoDepositoDividir1],
                            ['montoDividir' => $this->montoDividir2, 'fechaDividir' => $this->fechaDividir2, 'nroDepositoDividir' => $this->nroDepositoDividir2, 'estadoDividir' => $this->estadoDividir2, 'bancoDividir' => $this->bancoDividir2, 'cuentaDividir' => $this->cuentaDividir2, 'tipoDepositoDividir' => $this->tipoDepositoDividir2],
                            ['montoDividir' => $this->montoDividir3, 'fechaDividir' => $this->fechaDividir3, 'nroDepositoDividir' => $this->nroDepositoDividir3, 'estadoDividir' => $this->estadoDividir3, 'bancoDividir' => $this->bancoDividir3, 'cuentaDividir' => $this->cuentaDividir3, 'tipoDepositoDividir' => $this->tipoDepositoDividir3],
                            ['montoDividir' => $this->montoDividir4, 'fechaDividir' => $this->fechaDividir4, 'nroDepositoDividir' => $this->nroDepositoDividir4, 'estadoDividir' => $this->estadoDividir4, 'bancoDividir' => $this->bancoDividir4, 'cuentaDividir' => $this->cuentaDividir4, 'tipoDepositoDividir' => $this->tipoDepositoDividir4],
                            ['montoDividir' => $this->montoDividir5, 'fechaDividir' => $this->fechaDividir5, 'nroDepositoDividir' => $this->nroDepositoDividir5, 'estadoDividir' => $this->estadoDividir5, 'bancoDividir' => $this->bancoDividir5, 'cuentaDividir' => $this->cuentaDividir5, 'tipoDepositoDividir' => $this->tipoDepositoDividir5]
                        ];

        $rendicion = Rendicion::find($this->idRendicion);

        $nroDepositoActual = $rendicion->nro_deposito;
        $ctaCteActual = $rendicion->cta_cte;
        $codigoBancoActual = $rendicion->codigo_banco;
        $fechaActual = $rendicion->fecha_cartola;
        $estadoActual = $rendicion->estado_id;
        $tipoDepositoActual = $rendicion->tipo_deposito;
        $montoActual = $rendicion->monto;
        $fechaCarga = $rendicion->fecha_carga;
        $totalDividir = 0;
        $saldoDividir = 0;

        if( $this->habilitaDividir == true )
        {
            foreach($matrizDivisiones as $matrizDivision)
            {
                $totalDividir += $matrizDivision['montoDividir'];
            }

            $saldoDividir = $montoActual - $totalDividir;
        }

        $contar = 0;
        
        if(empty($this->nroDepositoModificar))
        {
            $this->dispatch('alerta', titulo:'El Nro Depósito no puede estar vacío.');

        }elseif(empty($this->ctaCteModificar)){

            $this->dispatch('alerta', titulo:'La Cuenta Corriente no puede estar vacío.');

        }elseif(empty($this->fechaModificar)){

            $this->dispatch('alerta', titulo:'La Fecha no puede estar vacía.');

        }elseif(empty($this->estadoModificar)){

            $this->dispatch('alerta', titulo:'El Estado no puede estar vacío.');
        
        }elseif(empty($this->tipoDepositoModificar)){

            $this->dispatch('alerta', titulo:'Debes seleccionar el Tipo Depósito.');

        }elseif(empty($this->montoModificar)){

            $this->dispatch('alerta', titulo:'El monto no puede estar vacío.');

        }elseif($this->habilitaDividir == true && $saldoDividir <= 0){

            $this->dispatch('alerta', titulo:'El saldo restante de la división no puede ser 0 o menor, favor revisa los montos.');

        }else{

            $update = [];

            $cartola = Cartola::leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                            ->select("cartolas.cta_cte", "cartolas.ctacte", "bancos.codigo", "bancos.abreviado")
                                            ->where("cartolas.ctacte", "=", $this->ctaCteModificar)
                                            ->first();
            
            if(!empty($cartola))
            {
                $cta_cte = $cartola->cta_cte;
                $codigo = $cartola->codigo;
            }else{
                $cta_cte = $ctaCteActual;
                $codigo = $codigoBancoActual;
            }


            if($nroDepositoActual !== $this->nroDepositoModificar){

                $this->nroDepositoFiltro = $this->nroDepositoModificar;
                $update['nro_deposito'] = $this->nroDepositoModificar;
                $update['respuesta_1'] = 'Nro Depósito:';
                $update['respuesta_2'] = $nroDepositoActual;
                $contar++;
            }

            if($ctaCteActual != $this->ctaCteModificar){

                $update['codigo_banco'] = $codigo;
                $update['cta_cte'] = $this->ctaCteModificar;
                $update['cta_cte_cartola'] = $cta_cte;
                $update['respuesta_1'] = 'Cta. Cte.:';
                $update['respuesta_2'] = $ctaCteActual;
                $contar++;
            }

            if($fechaActual != $this->fechaModificar){

                $update['fecha_cartola'] = $this->fechaModificar;
                $update['respuesta_1'] = 'Fecha:';
                $update['respuesta_2'] = $fechaActual;
                $contar++;
            }

            if($estadoActual != $this->estadoModificar){

                $feriados = Fechas::getFeriados();
                $fechaConciliacion = NOW();
                $update['fecha_conciliacion'] = $fechaConciliacion;
                $update['sla'] = Fechas::getDiasHabiles($fechaCarga, $fechaConciliacion, $feriados);
                $update['estado_id'] = $this->estadoModificar;
                $update['respuesta_1'] = 'Estado:';
                $update['respuesta_2'] = $estadoActual;
                $contar++;
            }

            if($tipoDepositoActual != $this->tipoDepositoModificar){

                $update['tipo_deposito'] = $this->tipoDepositoModificar;
                $update['respuesta_1'] = 'Tipo Depósito:';
                $update['respuesta_2'] = $tipoDepositoActual;
                $contar++;
            }

            if($montoActual != $this->montoModificar){

                $update['monto'] = $this->montoModificar;
                $update['respuesta_1'] = 'Monto:';
                $update['respuesta_2'] = $montoActual;
                $contar++;
            }

            if(!empty($this->comentarioModificar)){

                $update['comentario'] = $this->comentarioModificar;
                $contar++;
            }

            if($contar > 0 || $this->habilitaDividir == true){

                $creditos = Credito::select("id")->where("cta_cte", "=", $cta_cte)->where("fecha", "=", $this->fechaModificar)->where("monto", "=", $this->montoModificar)->get();
                $update['credito_id'] = ($creditos->count() == 1) ? $creditos[0]->id : NULL;
                $update['creditos'] = $creditos->count();

                Rendicion::where("id", $this->idRendicion)->update($update);

                if( $this->habilitaDividir == true )
                {

                    $cartolas = Cartola::all();

                    foreach ($cartolas as $cartola){
                        $cta_cte = $cartola->cta_cte;
                        $ctacte = $cartola->ctacte;
                        $formatearCtaCte[$ctacte] = $cta_cte;
                    }

                    foreach($matrizDivisiones as $matrizDivision)
                    {
                        $montoDividir = $matrizDivision['montoDividir'];
                        $rendicion = Rendicion::find($this->idRendicion);

                        if( !empty($montoDividir) && $montoDividir > 0)
                        {
                            $fechaDividir = (!empty($matrizDivision['fechaDividir'])) ? $matrizDivision['fechaDividir'] : $rendicion->fecha_cartola;
                            $nroDepositoDividir = (!empty($matrizDivision['nroDepositoDividir'])) ? $matrizDivision['nroDepositoDividir'] : $rendicion->nro_deposito;
                            $estadoDividir = (!empty($matrizDivision['estadoDividir'])) ? $matrizDivision['estadoDividir'] : $rendicion->estado_id;

                            $bancoCuentaDividir = (!empty($matrizDivision['cuentaDividir'])) ? explode(":", $matrizDivision['cuentaDividir']) : explode(":", $rendicion->codigo_banco.':'.$rendicion->ctacte);
                            $bancoDividir = $bancoCuentaDividir[0];
                            $cuentaDividir = $bancoCuentaDividir[1];
                            $tipoDepositoDividir = (!empty($matrizDivision['tipoDepositoDividir'])) ? $matrizDivision['tipoDepositoDividir'] : $rendicion->tipo_deposito;
                            $ctaCteCartola = $formatearCtaCte[$cuentaDividir];

                            $this->dividirRendicion($montoDividir, $fechaDividir, $nroDepositoDividir, $bancoDividir, $cuentaDividir, $tipoDepositoDividir, $estadoDividir, $ctaCteCartola, $this->idRendicion);
                        }
                    }

                    $creditos = Credito::select("id")->where("cta_cte", "=", $cta_cte)->where("fecha", "=", $this->fechaModificar)->where("monto", "=", $this->montoModificar)->get();
                    
                    $update['monto'] = $saldoDividir;
                    $update['credito_id'] = ($creditos->count() == 1) ? $creditos[0]->id : NULL;
                    $update['creditos'] = $creditos->count();
                    $update['dividida'] = '1';
                    Rendicion::where("id", $this->idRendicion)->update($update);

                    unset($matrizDivision);

                    $this->reset(['montoDividir1', 'fechaDividir1', 'nroDepositoDividir1', 'estadoDividir1', 'cuentaDividir1', 'tipoDepositoDividir1']);
                    $this->reset(['montoDividir2', 'fechaDividir2', 'nroDepositoDividir2', 'estadoDividir2', 'cuentaDividir2', 'tipoDepositoDividir2']);
                    $this->reset(['montoDividir3', 'fechaDividir3', 'nroDepositoDividir3', 'estadoDividir3', 'cuentaDividir3', 'tipoDepositoDividir3']);
                    $this->reset(['montoDividir4', 'fechaDividir4', 'nroDepositoDividir4', 'estadoDividir4', 'cuentaDividir4', 'tipoDepositoDividir4']);
                    $this->reset(['montoDividir5', 'fechaDividir5', 'nroDepositoDividir5', 'estadoDividir5', 'cuentaDividir5', 'tipoDepositoDividir5']);
                    $this->reset(['habilitaDividir']);

                }

                if(($estadoActual != $this->estadoModificar) && ($this->estadoModificar == 23))
                {   
                    $destinatarios = Destinatario::where("proceso_id", "=", 30)->where("estado_id", "=", 1)->get();

                    if(!empty($destinatarios))
                    {

                        $rendicionDev = Rendicion::find($this->idRendicion);
                        $idRen = $rendicionDev->id;
                        $banco = $rendicionDev->codigo_banco;
                        $cuenta = $rendicionDev->cta_cte;
                        $fechaRendicion = $rendicionDev->fecha;
                        $nroDeposito = $rendicionDev->nro_deposito;
                        $monto = $rendicionDev->monto;
                        $observacion = $rendicionDev->observacion;
                        $sucursal = $rendicionDev->sucursal;
                        $comentario = $rendicionDev->comentario;
                        $usuario = ucwords($this->user->name .' '.$this->user->lastname);
                        
                        $templateId = 14;
                        $emailSender = 'soportehdc@k-leu.cl';
                        $nombreSender = 'Soporte HDC';
                        $asunto = 'Notificación recaudación devuelta ID: ' . $idRen;
                        $emailProceso = new BrevoComunicacion();
                        $emailProceso->setSender($emailSender, $nombreSender);
                        $emailProceso->setReplyTo($emailSender, $nombreSender);
                        $emailProceso->setTemplateHTML($templateId);
                        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}', '{V11}', '{V12}', '{V13}', '{V14}', '{V15}', '{V16}', '{V17}', '{V18}', '{V19}', '{V20}']);
                        $emailProceso->setTags(['HDC-Conciliación']);
                        $emailProceso->setAsunto($asunto);
                        $emailProceso->setContenidoValores(['Id:', $idRen, 'Usuario:', $usuario, 'Banco:', $banco, 'Cuenta:', $cuenta, 'Fecha Rendición:', $fechaRendicion, 'Nro Depósito:', $nroDeposito, 'Monto', $monto, 'Observación', $observacion, 'Sucursal:', $sucursal, 'Comentario:', $comentario]);

                        foreach($destinatarios as $destinatario)
                        {
                            $emailProceso->setTo($destinatario->email);
                            $emailProceso->enviarEmailBrevo();
                            Log::info($emailProceso->getMensajeId());
                        }
                    
                    }

                }

                $this->dispatch('abrirModal', id:'formModificarModal', estado:'hide');
                $this->dispatch('alerta', titulo:'Se realizó correctamente la modificación');
                
                $this->reset(['idRendicion', 'nroDepositoModificar', 'ctaCteModificar', 'fechaModificar', 'estadoModificar', 'tipoDepositoModificar', 'montoModificar', 'comentarioModificar']);
            
            }elseif($contar == 0 && $this->habilitaDividir == false){

                $this->dispatch('alerta', titulo:'No se realizó ninguna modificación');
            }

        }

        return $this->render();

    }

    public function dividirRendicion($monto, $fecha, $nroDeposito, $banco, $cuenta, $tipoDeposito, $estadoId, $ctaCteCartola, $idRendicion)
    {

        $matrizDvRut = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "k"];

        $rendicion = Rendicion::find($idRendicion);

        $user_id = $this->user->id;
        $empresa_id = $this->user->empresa_id;
        $cobro_id = 1;
        $cta_cte_cartola = $ctaCteCartola;
        $observacion = $rendicion->observacion;
        $idCliente = $rendicion->id_cliente;
        $created_at = $rendicion->created_at;
        $rendicion_encabezado_id = $rendicion->rendicion_encabezado_id;

        $key = $banco.$cuenta.$fecha.$nroDeposito.$monto.$tipoDeposito.$observacion.$idCliente;

        $rut = NULL;
        $dv = NULL;
        $stringRut = str_replace("-", "", $nroDeposito);
        $largoStringRut = strlen($stringRut);
        $subStringRut = substr($stringRut, 0, 5);
        $tipoSubStringRut = is_numeric($subStringRut);
        
        if($tipoSubStringRut && (($largoStringRut == 8) || ($largoStringRut == 9))){
            $rut = substr($stringRut, 0, ($largoStringRut-1));
            $rut = is_numeric($rut) ? $rut : NULL;
            $dv = substr($stringRut, ($largoStringRut-1), 1);
        }

        $creditos = Credito::select("id")->where("cta_cte", "=", $cta_cte_cartola)->where("fecha", "=", $fecha)->where("monto", "=", $monto)->get();

        $insert['key'] = $key;
        $insert['codigo_banco'] = $banco;
        $insert['cta_cte'] = $cuenta;
        $insert['cta_cte_cartola'] = $cta_cte_cartola;//
        $insert['fecha'] = $rendicion->fecha;
        $insert['fecha_cartola'] = $fecha;
        $insert['fecha_rendicion'] = $rendicion->fecha_rendicion;
        $insert['nro_deposito'] = $nroDeposito;
        $insert['monto'] = $monto;
        $insert['monto_rendicion'] = $monto;
        $insert['tipo_deposito'] = $tipoDeposito;
        $insert['codigo_personal'] = $rendicion->codigo_personal;
        $insert['observacion'] = $observacion;
        $insert['proceso_carga'] = $rendicion->proceso_carga;
        $insert['sucursal'] = $rendicion->sucursal;
        $insert['codigo_entrega'] = $rendicion->codigo_entrega;
        $insert['codigo_recaudador'] = $rendicion->codigo_recaudador;
        $insert['id_cliente'] = $idCliente;
        $insert['clasificacion'] = $rendicion->clasificacion;
        $insert['categoria'] = $rendicion->categoria;
        $insert['rut'] = (in_array($dv, $matrizDvRut)) ? $rut : NULL;
        $insert['dv'] = (in_array($dv, $matrizDvRut)) ? $dv : NULL;
        $insert['archivo'] = $rendicion->archivo;
        $insert['proceso'] = $rendicion->proceso;
        $insert['imagen'] = $rendicion->imagen;
        $insert['fecha_carga'] = $rendicion->fecha_carga;
        $insert['dividida'] = '1';
        $insert['rendicion_encabezado_id'] = $rendicion_encabezado_id;
        $insert['estado_id'] = $estadoId;
        $insert['user_id'] = $user_id;
        $insert['credito_id'] = ($creditos->count() == 1) ? $creditos[0]->id : NULL;
        $insert['creditos'] = $creditos->count();
        $insert['created_at'] = $created_at;
        $insert['updated_at'] = NOW();

        $idRend = Rendicion::createRendicion($insert);

        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-rendicion")->where("cobro_id", "=", $cobro_id)->first();
                                        
        $asunto = "Nro Depósito: " . $nroDeposito . " Fecha: " . $fecha . " Monto: " . number_format($monto, 0, ',', '.') . " Cuenta: " . $cuenta;

        $datoBitacora = [
            'bitacora_tipo_id' => $bitacoraTipo->id,
            'categoria' => $bitacoraTipo->descripcion,
            'fecha' => now(),
            'glosa' => $asunto,
            'parametro1' => $rendicion->fecha_rendicion,
            'parametro2' => $fecha,
            'parametro3' => $monto,
            'parametro4' => $cuenta,
            'rut' => $rut,
            'texto' => $asunto,
            'clasificacion' => 'proceso',
            'modulo' => 'deuda',
            'modulo_id' => $idRend,
            'modulo_type' => 'App\Models\Rendicion',
            'cobro_id' => $cobro_id,
            'empresa_id' => $empresa_id,
        ];
        Bitacora::createBitacora($datoBitacora);
        //FIN Generar registro de bitácora

        return $idRend;


    }

    public function descargarImagen($idRendicion)
    {
        $disk = Storage::class;

        $rendicion = Rendicion::find($idRendicion);
        $sucursal = strtolower($rendicion->sucursal);
        $sucursal = str_replace($this->matrizBuscada, $this->matrizReemplazo, $sucursal);
        $sucursal = ucwords($sucursal);
        $codigoPersonal = $rendicion->codigo_personal;
        $fechaRendicion = $rendicion->fecha_rendicion;
        $imagen =  $rendicion->imagen;

        $cobro = Cobro::find($this->cobroId);

        if( $cobro->importar == 'sftp'){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 9222,
                'root' => '',
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3'){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);

        }
        //$path = 'nominas/hdc/rendiciones/imagenes/'.$fechaRendicion.'/'.$sucursal.'/'.$codigoPersonal.'/'.$imagen;
        $path = 'nominas/hdc/rendiciones/imagenes/'.$fechaRendicion.'/'.$imagen;
        
        $this->dispatch('alerta', titulo:'Se ejecutó la descarga de la imagen.');
        return $disk->download($path);

    }

    public function verCreditos($id)
    {
        $rendicion = Rendicion::find($id);

        $this->idRendicion = $id;
        $cuenta_cartola = $rendicion->cta_cte_cartola;
        $fecha = $rendicion->fecha_cartola;
        $monto = $rendicion->monto;
        $this->creditosElegidos = Credito::where("cta_cte", "=", $cuenta_cartola)->where("fecha", "=", $fecha)->where("monto", "=", $monto)->get();
        $this->rendicionConciliacion = $rendicion;
        
        $sucursalModificar = strtolower($this->rendicionConciliacion->sucursal);
        $this->sucursalModificar = ucwords($sucursalModificar);
        $this->codigoPersonalModificar = $this->rendicionConciliacion->codigo_personal;
        $this->fechaRendicionModificar = $this->rendicionConciliacion->fecha_rendicion;
        $this->imagenModificar =  $this->rendicionConciliacion->imagen;

        $this->dispatch('abrirModal', id:'aclararModal', estado:'show');

    }

    public function conciliarIndividual($creditosId, $idRendicion, $fechaCarga)
    {

        $fechaConciliacion = NOW();
        $feriados = Fechas::getFeriados();
        $debitosId = 1;
        $caja_id = $this->caja->id;
        $idEnc = ConciliacionController::storeConciliacionIndividualRendicion($debitosId, $creditosId, $caja_id, $idRendicion);

        $credito = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                            ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                            ->select("creditos.fecha", "creditos.rut", "creditos.dv", "creditos.descripcion_movimiento", "cartolas.cta_cte", "bancos.codigo")
                            ->where("creditos.id", "=", $creditosId)
                            ->first();
        
        $logicaNroDeposito = NULL;

        $fechaCredito = $credito->fecha;
        $rutCredito = $credito->rut;
        $dvCredito = $credito->dv;
        $descripcionMovimientoCredito = strtolower($credito->descripcion_movimiento);
        $codigoBanco = $credito->codigo;

        $traspasoDeGlosa = 'traspaso de:';
        $transferenciaBancoestadoDeGlosa = 'transferencia bancoestado de';
        $transfDeGlosa = 'transf. de';

        $traspasoDe = str_contains($descripcionMovimientoCredito, $traspasoDeGlosa);
        $transferenciaBancoestadoDe = str_contains($descripcionMovimientoCredito, $transferenciaBancoestadoDeGlosa);
        $transfDe = str_contains($descripcionMovimientoCredito, $transfDeGlosa);

        $this->nroDepositoFiltro = '';

        if(!empty($rutCredito) && !empty($dvCredito)){

            if($codigoBanco === '037'){

                $logicaNroDeposito = $rutCredito.strtoupper($dvCredito);
            
            }elseif(($codigoBanco === '012') || ($codigoBanco === '014')){

                $logicaNroDeposito = $rutCredito.'-'.strtoupper($dvCredito);
            
            }

        }elseif(($traspasoDe === true) && ($codigoBanco === '001')){

            $glosa = str_replace($traspasoDeGlosa, "", $descripcionMovimientoCredito);
            $logicaNroDeposito = trim($glosa);
        
        }elseif(($transferenciaBancoestadoDe === true) && ($codigoBanco === '012')){

            $glosa = str_replace($transferenciaBancoestadoDeGlosa, "", $descripcionMovimientoCredito);
            $logicaNroDeposito = trim($glosa);

        }elseif(($transfDe === true) && ($codigoBanco === '014')){

            $glosa = str_replace($transfDeGlosa, "", $descripcionMovimientoCredito);
            $logicaNroDeposito = trim($glosa);
        
        }else{

            $logicaNroDeposito = $this->nroDepositoModificar;

        }

        if( !empty($logicaNroDeposito))
        {
            $update['nro_deposito'] = substr($logicaNroDeposito, 0, 18);
        }
        $update['encabezado_id'] = $idEnc;
        $update['fecha_conciliacion'] = $fechaConciliacion;
        $update['fecha_cartola'] = $fechaCredito;
        $update['sla'] = Fechas::getDiasHabiles($fechaCarga, $fechaConciliacion, $feriados);
        Rendicion::where("id", $idRendicion)->update($update);

        $rendiciones = Rendicion::where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                ->where("rendiciones.estado_id", "=", 4)//pendiente
                                ->count();

        if( $rendiciones == 0)
        {
            $matrizUpdate['estado_id'] = 9;//Cuadratura
            $matrizUpdate['updated_at'] = now();
            RendicionEncabezado::updateRendicionEncabezado($this->idEncabezado, $matrizUpdate);
        }

        $this->dispatch('abrirModal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo:'Se ejecutó el proceso, se registró 1 comprobante.');
        return $this->mount();
    }

    public function aclararMasivo()
    {
        $this->exigirPermiso('rendicion.detalle.aclaracion.individual'); // SEGURIDAD: permiso verificado en el servidor


        if(count($this->selectedIds) == 0)
        {

            $this->dispatch('alerta', titulo:'Debes seleccionar a lo menos 1 registro.');
            return $this->mount();

        }else
        {

            $feriados = Fechas::getFeriados();
            $rendiciones = Rendicion::whereIn("rendiciones.id", $this->selectedIds)->where("rendiciones.estado_id", "=", 4)->get();
            $contar = 0;
            $debitosId = 1;
            $caja_id = $this->caja->id;

            foreach ($rendiciones as $i => $rendicion)
            {
                $creditosId = $rendicion->credito_id;
                $idRendicion = $rendicion->id;
                $fechaCarga = $rendicion->fecha_carga;
                $idEnc = ConciliacionController::storeConciliacionIndividualRendicion($debitosId, $creditosId, $caja_id, $idRendicion);

                $fechaConciliacion = NOW();
                $update['encabezado_id'] = $idEnc;
                $update['fecha_conciliacion'] = $fechaConciliacion;
                $update['sla'] = Fechas::getDiasHabiles($fechaCarga, $fechaConciliacion, $feriados);
                Rendicion::where("id", $idRendicion)->update($update);

                if($idEnc > 0){ $contar++; }

            }

            $rendiciones = Rendicion::where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                        ->where("rendiciones.estado_id", "=", 4)//pendiente
                                        ->count();

            if( $rendiciones == 0)
            {
                $matrizUpdate['estado_id'] = 9;//Cuadratura
                $matrizUpdate['updated_at'] = now();
                RendicionEncabezado::updateRendicionEncabezado($this->idEncabezado, $matrizUpdate);
            }

            $this->dispatch('alerta', titulo:'Se ejecutó el proceso masivo, se registraron ' . $contar . ' comprobante(s).');
            $this->reset('selectedIds');
            return $this->mount();
        
        }

    }

    public function abrirFormFiltros()
    {
        $this->exigirPermiso('rendicion.lateral.detalle'); // SEGURIDAD: permiso verificado en el servidor
        $this->dispatch('abrirModal', id:'filtrosModal', estado:'show');
    }

    public function borrarFiltros()
    {

        $this->bancoFiltro = '';
        $this->cta_cteFiltro = '';
        $this->fechaFiltro = '';
        $this->montoFiltro = '';
        $this->nroDepositoFiltro = '';
        $this->clasificacionFiltro = '';
        $this->estadoFiltro = '4';
        $this->sucursalFiltro = '';
        $this->creditosFiltro = '';
        $this->codigoEntregaFiltro;
        $this->fechaCartolaFiltro = '';
        $this->codigoPersonalFiltro = '';
        $this->resetPage();
        
        $this->dispatch('abrirModal', id:'filtrosModal', estado:'hide');

        return $this->render();

    }

    public function filtrarDivididas()
    {
        $this->exigirPermiso('rendicion.lateral.detalle'); // SEGURIDAD: permiso verificado en el servidor
        if($this->divididas == '')
        {
            $this->divididas = '1';

        }elseif($this->divididas == '1'){
            
            $this->divididas = '';
        }

        $this->mount();
    }

    public function render()
    {
        $infoBancos = Banco::all();
        $infoCuentas = Cartola::select(DB::Raw("DISTINCT cartolas.cta_cte as cta_cte"))->get();
        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "rendicion")
                                        ->orderBy("estados.titulo", "asc")
                                        ->get();
        $clasificaciones = Credito::select(DB::Raw("DISTINCT creditos.clasificacion as clasificacion"))->get();
        $sucursales = Rendicion::select(DB::Raw("DISTINCT rendiciones.sucursal as sucursal"))->orderBy("rendiciones.sucursal", "ASC")->get();

        $codigosPersonales = Rendicion::select(DB::Raw("DISTINCT rendiciones.codigo_personal"))->get();

        $cantidadCreditos = Rendicion::select(DB::Raw("DISTINCT rendiciones.creditos as creditos"))
                                                ->when(!empty($this->estadoFiltro), fn ($query) => 
                                                    $query->where("rendiciones.estado_id", "=", $this->estadoFiltro)
                                                )
                                                ->when(!empty($this->idEncabezado), fn ($query) => 
                                                    $query->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                                )
                                                ->orderBy("rendiciones.creditos", "ASC")
                                                ->get();
       
        $rendiciones = Rendicion::leftJoin("creditos", "creditos.id", "=", "rendiciones.credito_id")
                        ->leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                        ->select(
                            "rendiciones.id",
                            "rendiciones.codigo_banco",
                            "rendiciones.cta_cte",
                            "rendiciones.fecha",
                            "rendiciones.fecha_cartola",
                            "rendiciones.nro_deposito",
                            "rendiciones.codigo_personal",
                            "rendiciones.monto",
                            "rendiciones.creditos",
                            "rendiciones.credito_id",
                            "rendiciones.rut",
                            "rendiciones.sucursal",
                            "rendiciones.clasificacion as clasificacionRendicion",
                            "rendiciones.imagen",
                            "rendiciones.rendicion_encabezado_id",
                            "rendiciones.encabezado_id",
                            "rendiciones.estado_id",
                            "creditos.descripcion_movimiento",
                            "estados.titulo",
                            "estados.color",
                        )
                        ->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                        //->where("rendiciones.user_id", "=", $this->user->id)
                        ->when(!empty($this->bancoFiltro), fn ($query) => 
                            $query->where("rendiciones.codigo_banco", "=", $this->bancoFiltro)
                        )
                        ->when(!empty($this->cta_cteFiltro), fn ($query) => 
                            $query->where("rendiciones.cta_cte", "=", $this->cta_cteFiltro)
                        )
                        ->when(!empty($this->fechaFiltro), fn ($query) => 
                            $query->where("rendiciones.fecha", "=", $this->fechaFiltro)
                        )
                        ->when(!empty($this->fechaCartolaFiltro), fn ($query) => 
                            $query->where("rendiciones.fecha_cartola", "=", $this->fechaCartolaFiltro)
                        )
                        ->when(!empty($this->montoFiltro), fn ($query) => 
                            $query->where("rendiciones.monto", "=", $this->montoFiltro)
                        )
                        ->when(!empty($this->nroDepositoFiltro), fn ($query) => 
                            $query->where("rendiciones.nro_deposito", "like", "%".$this->nroDepositoFiltro."%")
                        )
                        ->when(!empty($this->clasificacionFiltro), fn ($query) => 
                            $query->where("creditos.clasificacion", "=", $this->clasificacionFiltro)
                        )
                        ->when(!empty($this->estadoFiltro), fn ($query) => 
                            $query->where("rendiciones.estado_id", "=", $this->estadoFiltro)
                        )
                        ->when(!empty($this->sucursalFiltro), fn ($query) => 
                            $query->where("rendiciones.sucursal", "=", $this->sucursalFiltro)
                        )
                        ->when(!empty($this->codigoPersonalFiltro), fn ($query) => 
                            $query->where("rendiciones.codigo_personal", "=", $this->codigoPersonalFiltro)
                        )
                        ->when($this->creditosFiltro == '0', fn ($query) => 
                            $query->where("rendiciones.creditos", "=", "0")
                        )
                        ->when(!empty($this->creditosFiltro)  , fn ($query) => 
                            $query->where("rendiciones.creditos", "=", $this->creditosFiltro)
                        )
                        ->when(!empty($this->divididas)  , fn ($query) => 
                            $query->where("rendiciones.dividida", "=", $this->divididas)
                        )
                        ->when(!empty($this->idClienteFiltro)  , fn ($query) => 
                            $query->where("rendiciones.id_cliente", "=", $this->idClienteFiltro)
                        )
                        ->paginate(10);

        return view('livewire.rendicion.detalle')
                                ->with('infoBancos', $infoBancos)
                                ->with('infoCuentas', $infoCuentas)
                                ->with('infoEstados', $infoEstados)
                                ->with('clasificaciones', $clasificaciones)
                                ->with('sucursales', $sucursales)
                                ->with('cantidadCreditos', $cantidadCreditos)
                                ->with('codigosPersonales', $codigosPersonales)
                                ->with('rendiciones', $rendiciones);
    }
}