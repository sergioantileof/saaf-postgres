<?php

namespace App\Http\Controllers;

use App\Class\BrevoComunicacion;
use App\Class\HelpersClass;
use App\Class\NotificacionesClass;
use App\Models\Deuda;
use App\Models\Debito;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\ColumnaNomina;
use App\Models\Documento;
use App\Models\Bitacora;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use App\Models\AgendaProceso;
use App\Models\BitacoraTipo;
use App\Models\User;
use App\Models\BitacoraProceso;
use App\Traits\DiscoConexion;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelEmpresaExportar;
use App\Exports\TxtAnchoFijoEmpresaExportar;
use App\Helpers\Columnas;
use App\Helpers\ExcepcionHelpers;
use App\Jobs\AgendaEnvioEmailEmpleador;
use App\Models\Agrupador;
use App\Models\App;
use App\Models\ClienteParametrosCodigo;
use App\Models\Configuracion;
use App\Models\Disco;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Crypt;
use App\Support\SqlSeguro;

class DeudaController extends Controller
{

    use DiscoConexion;

    public function archivoShow(int $id)
    {
        $cobro = Cobro::where('id', $id)->first();

        $empresa_id = $cobro->empresa_id;

        $clientes = Cliente::where('empresa_id', $empresa_id)->where('cobro_id', $id)->get()->count();

        $contactos = Contacto::where('empresa_id', $empresa_id)->where('cobro_id', $id)->get()->count();

        $deudas = Deuda::where('cobro_id', $id)->get()->count();

        return view('web.deudas.emailshow')
                        ->with('cobro', $cobro)
                        ->with('deudas', $deudas)
                        ->with('contactos', $contactos)
                        ->with('clientes', $clientes)
                        ->with('cobro_id', $id)
                        ->with('empresa_id', $empresa_id);
    }

    public function index(int $id)
    {
        $corredor =  NULL;
        $idSub =  request()->input('idSub');
        $cobro = Cobro::where('id', $id)->first();
        $columnaEstados = Agrupador::where("modulo", "=", "tabla_deuda_estados")->orderBy("titulo", "asc")->get();
        $periodo = Deuda::select("deudas.periodo")->distinct("deudas.periodo")->where("deudas.cobro_id", "=", $id)->first();
        return view('web.deudas.index', compact('idSub'))->with('cobro', $cobro)->with('corredor', $corredor)->with('columnaEstados', $columnaEstados)->with('periodo', $periodo);

    }

    public function imagenes(int $id)
    {
        return view('web.deudas.imagenes')->with('deudaId', $id);
    }

    public function indexDashboard(int $id, string $corredor)
    {
        $idSub =  request()->input('idSub');
        $cobro = Cobro::where('id', $id)->first();
        $columnaEstados = Agrupador::where("modulo", "=", "tabla_deuda_estados")->orderBy("titulo", "asc")->get();
        $periodo = Deuda::select("deudas.periodo")->distinct("deudas.periodo")->where("deudas.cobro_id", "=", $id)->first();
        return view('web.deudas.index', compact('idSub'))->with('cobro', $cobro)->with('corredor', $corredor)->with('columnaEstados', $columnaEstados)->with('periodo', $periodo);
    }

    public function show(int $id)
    {
        $matrizCampos = [];
        $matrizTitulos = [];
        $deuda = Deuda::find($id);
        $cobro_id = $deuda->cobro_id;
        $origen = ['base', 'actualizar', 'digitacion', 'autollenado'];        
        $disk = NULL;

        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada", $origen);

        foreach($columnas as $columna)
        {
            array_push($matrizCampos, $columna->nombre);
            array_push($matrizTitulos, $columna->titulo);
        }
        array_push($matrizTitulos, "imagen_1");

        $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $id)->first();

        $cobro = Cobro::where('id', $cobro_id)->first();
        if( $cobro->importar == 'sftp' && !empty($cobro->importar) && !empty($cobro->disco_url) && !empty($cobro->disco_nombre) && !empty($cobro->disco_clave) ){

            $disk = Storage::build([
                'driver' => $cobro->importar,
                'host' => $cobro->disco_url,
                'username' => $cobro->disco_nombre,
                'password' => $cobro->disco_clave,
                'port' => 9222,
                'root' => '',//$rutaS3
                'timeout' => 30,
            ]);

        }elseif( $cobro->importar == 's3' && !empty($cobro->importar) && !empty($cobro->disco_url) && !empty($cobro->disco_nombre) && !empty($cobro->disco_clave) && !empty($cobro->disco_key)){
            
            $disk = Storage::build([
                'driver' => $cobro->importar,
                'key' => $cobro->disco_key,
                'secret' => $cobro->disco_clave,
                'region' => $cobro->disco_region,
                'bucket' => $cobro->disco_nombre,
                'url' => $cobro->disco_url
            ]);
        
        }

        return view('web.deudas.show')
                            ->with('deuda', $deuda)
                            ->with('detalle', $detalle)
                            ->with('matrizCampos', $matrizCampos)
                            ->with('matrizTitulos', $matrizTitulos)
                            ->with('cobro_id', $cobro_id)
                            ->with('disk', $disk)
                            ->with('idDeuda', $id);
    }

    public function edit(int $id)
    {
        $matrizCampos = [];
        $matrizTitulos = [];
        $matrizTipoDatos = [];
        $matrizNulos = [];
        $matrizEditables = [];
        $deuda = Deuda::find($id);
        $cobro_id = $deuda->cobro_id;

        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada", ['base', 'actualizar', 'autollenado']);

        foreach($columnas as $columna)
        {
            array_push($matrizCampos, $columna->nombre);
            array_push($matrizTitulos, $columna->titulo);
            array_push($matrizTipoDatos, $columna->tipo_dato);
            array_push($matrizNulos, $columna->nulo);
            array_push($matrizEditables, $columna->editable);
        }

        $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $id)->first();

        return view('web.deudas.edit', compact('matrizEditables'))
                            ->with('deuda', $deuda)
                            ->with('detalle', $detalle)
                            ->with('matrizCampos', $matrizCampos)
                            ->with('matrizTitulos', $matrizTitulos)
                            ->with('matrizTipoDatos', $matrizTipoDatos)
                            ->with('matrizNulos', $matrizNulos);

    }

    public function update(Request $request, Deuda $deuda)
    {
        $request = $request->all();
        $matrizCampos = [];
        $cobro_id = $request['cobro_id'];
        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada", ['base', 'actualizar', 'autollenado']);

        foreach($columnas as $columna)
        {
            if($columna->editable == '1')
            {
                $matrizCampos[$columna->nombre] = $request[$columna->nombre];
            }
        }
        
        Deuda::where('id', $request['id'])->update($matrizCampos);

        $deuda = $deuda->find($request['id']);

        Session::flash('mensaje', 'Documento actualizada: ' . $deuda->razon_social);
        return redirect()->route('deudas.show', $request['id']);


    }

    public function descargarId(int $idDeuda, string $nombreArchivo)
    {
        $disk = NULL;
        $deuda = Deuda::find($idDeuda);
        $cobro_id = $deuda->cobro_id;
        $cobro = Cobro::find($cobro_id);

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
        //return response($disk->temporaryUrl($cobro->imagenes_ruta.'SER96481993.pdf', now()->addHour()));
        return $disk->download($cobro->imagenes_ruta.$nombreArchivo);
    }

    /** Extensiones que se pueden descargar o visualizar con descargar() (H-03). */
    private const DESCARGA_EXTENSIONES = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'tif' => 'image/tiff',
        'tiff' => 'image/tiff',
        'bmp' => 'image/bmp',
    ];

    /**
     * Descarga o visualización de las imágenes de una deuda ({ruta} con "/" escritas como ";").
     *
     * SEGURIDAD (H-03 del informe de ethical hacking): antes {ruta} se pasaba tal cual a
     * public_path() y readfile(), y con "..;" se leía cualquier archivo del servidor
     * (por ejemplo /deudas/descargar/descarga/..;.env). Ahora:
     *  - la ruta debe ser relativa, sin "..", sin caracteres de control y con una extensión de
     *    imagen o PDF (DESCARGA_EXTENSIONES);
     *  - en "descarga", el archivo real (realpath) debe quedar dentro de public/ o de
     *    storage/app/public; se entrega con response()->file();
     *  - en "visualizacion" (disco SFTP/S3) se aplican las mismas reglas a la ruta.
     */
    public function descargar(string $metodo, string $ruta)
    {
        $ruta = $this->rutaDescargaSegura($ruta);
        if ($ruta === null) {
            Log::warning('Deudas: descarga rechazada por ruta no permitida', [
                'user_id' => Auth::id(),
                'metodo' => $metodo,
                'ip' => request()->ip(),
            ]);
            abort(404);
        }

        if($metodo == 'descarga')
        {
            $rutaReal = realpath(public_path($ruta));
            $permitidas = array_filter([realpath(public_path()), realpath(storage_path('app/public'))]);
            $dentro = false;
            foreach ($permitidas as $base) {
                if ($rutaReal !== false && str_starts_with($rutaReal, rtrim($base, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)) {
                    $dentro = true;
                    break;
                }
            }

            if (! $dentro || ! is_file($rutaReal)) {
                abort(404);
            }

            $extension = strtolower(pathinfo($rutaReal, PATHINFO_EXTENSION));

            return response()->file($rutaReal, [
                'Content-Type' => self::DESCARGA_EXTENSIONES[$extension],
                'X-Content-Type-Options' => 'nosniff',
            ]);

        }elseif($metodo == 'visualizacion')
        {

            $disk = Storage::class;
            $discoId = 1;
            $disco = Disco::find($discoId);
        
            if( $disco->driver == 'sftp')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'host' => $disco->url,
                    'username' => $disco->nombre,
                    'password' => Crypt::decryptString($disco->clave),
                    'port' => $disco->puerto,
                    'root' => '',
                    'timeout' => $disco->tiempo,
                ]);
        
            }elseif( $disco->driver == 's3')
            {
        
                $disk = Storage::build([
                    'driver' => $disco->driver,
                    'key' => $disco->key,
                    'secret' => Crypt::decryptString($disco->clave),
                    'region' => $disco->region,
                    'bucket' => $disco->nombre,
                    'url' => $disco->url
                ]);
        
            }
            try {
                $urlImagen = $disk->temporaryUrl($ruta, now()->addHour());
            } catch (Exception $e) {
                Log::error('Deudas: no se pudo generar la URL temporal de la imagen', ['error' => $e->getMessage()]);
                abort(404);
            }

            return redirect($urlImagen);

        }

        abort(404);
    }

    /**
     * Ruta relativa segura a partir del parámetro de la URL, o null si no se permite.
     * ";" representa "/" (así se arma el enlace en las vistas).
     */
    private function rutaDescargaSegura(string $ruta): ?string
    {
        $ruta = str_replace([';', '\\'], '/', rawurldecode($ruta));
        $ruta = ltrim($ruta, '/');

        if ($ruta === '' || preg_match('/[\x00-\x1F\x7F]/', $ruta) || str_contains($ruta, ':')) {
            return null;
        }
        foreach (explode('/', $ruta) as $parte) {
            // Sin "..", sin "." y sin archivos o carpetas ocultos (.env, .git, .htaccess).
            if ($parte === '' || $parte === '.' || $parte === '..' || str_starts_with($parte, '.')) {
                return null;
            }
        }

        $extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));

        return array_key_exists($extension, self::DESCARGA_EXTENSIONES) ? $ruta : null;
    }

    public function exportar(int $id, Deuda $deuda)
    {
        return view('web.deudas.exportar');
    }

    public function importar(int $id, Deuda $deuda)
    {

        $cobro = Cobro::where('id', $id)->first();
        $columnas = ColumnaNomina::getColunaNomina($id);

        return view('web.deudas.importar')
                        ->with('columnas', $columnas)
                        ->with('cobro', $cobro);

    }

    public function importarResultado(int $id)
    {

        $cobro = Cobro::where('id', $id)->first();
        $titulo = $cobro->titulo;
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;

        return view('web.deudas.resultado')
                        ->with('cobro_id', $cobro_id)
                        ->with('titulo', $titulo)
                        ->with('empresa_id', $empresa_id);

    }

    public function exportarShow(int $id)
    {

            $tipo = 'salida';
            $cobro = Cobro::where('id', $id)->first();
            $campoTitulos = array();
            $agrupa_select = array();
    
            // Almaceno el archivo
            $ruta_storage = storage_path();
            $dir_apppublic = '/app/public/';
            $dir_cobro = 'cobro_'.$cobro->id.'/';
            $nombre = $cobro->titulo;
            $rutaGuardar = $ruta_storage.$dir_apppublic.$dir_cobro.$nombre.'.txt';

            $datos = NULL;

            $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                            ->select(
                                                                'columna_nominas.indice',
                                                                'columna_nominas.titulo',
                                                                'columna_nominas.formato',
                                                                'columna_nominas.origen',
                                                                'columna_nominas.valor_fijo',
                                                                'columna_nominas.ancho',
                                                                'columna_nominas.key',
                                                                'columnas.nombre'
                                                            )
                                                            ->where('cobro_id', $cobro->id)
                                                            ->where('tipo', $tipo)
                                                            ->where('estado_id', 1)
                                                            ->get();
    
            foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle) {
                
                if( !empty($ColumnaInformeDetalle->formato) )
                {
                    
                        $string = str_replace(array('[valor]', '[largo]'), array($ColumnaInformeDetalle->nombre, $ColumnaInformeDetalle->ancho), $ColumnaInformeDetalle->formato) . " as " . $ColumnaInformeDetalle->nombre;
                        array_push($agrupa_select, DB::Raw($string));
                        array_push($campoTitulos, $ColumnaInformeDetalle->nombre);
    
                }else{

                    if( $ColumnaInformeDetalle->nombre == 'default' )
                    {

                        $string =  "'".$ColumnaInformeDetalle->valor_fijo . "' as " . $ColumnaInformeDetalle->titulo;
                        array_push($agrupa_select, DB::Raw($string));
                        array_push($campoTitulos, $ColumnaInformeDetalle->titulo);

                    }else{

                        array_push($agrupa_select, $ColumnaInformeDetalle->nombre);
                        array_push($campoTitulos, $ColumnaInformeDetalle->nombre);

                    }

                }
                
            }
    
            $deudas = DB::table('deudas')->select($agrupa_select)->where('cobro_id', $id)->limit(1500)->get();

            foreach ($deudas as $deuda) {

                for($i = 0 ; $i < count($campoTitulos) ; $i++)
                { 

                    $campo = $campoTitulos[$i];
                    $datos .= $deuda->$campo;

                }
                
                $datos .= PHP_EOL;

            }
            
            file_put_contents($rutaGuardar, $datos, LOCK_EX);//FILE_APPEND

            return view('web.cobros.resumen')
                                ->with('cobro', $cobro)
                                ->with('deudas', $deudas)
                                ->with('campoTitulos', $campoTitulos);
    


    }

    public function generarArchivoEmpleador(int $IdAgenda, int $cobro_id, int $subnomina_id, string $periodo, int $user_id, $matriz = [])
    {
        
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags(['Procesos']);

        $user = User::find($user_id); 
        $tipo = 'salida';
        $cobro = Cobro::where('id', $cobro_id)->first();
        $nominaId = $cobro->id;
        $empresa_id = $cobro->empresa_id;
        $categoria_empresa = 'empresa';
        $categoria_cliente = 'cliente';
        $periodoArch = str_replace(array("/", "-"), "", $periodo);
        $Categoria = 'generación archivo empleador';

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'inicio', $Categoria);

        $asunto = 'Generación archivo débitos ' . date("Y-m-d H:i:s");
        $proceso = 'Generación archivo débitos';
        $mensaje ='Ha iniciado el proceso de generación de archivos de débito';
        
        $emailProceso->setAsunto($asunto);
        $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
        $emailProceso->setTo($user->email);
        $emailProceso->enviarEmailBrevo();

        $campoTitulos = array();
        $agrupa_select = array();
        $agrupa_query = array();

        // Almaceno el archivo
        $ruta_storage = storage_path('app/public/');
        $dir_cobro = 'cobro_'.$cobro->id.'/'.$periodoArch.'/';

        $poliza = NULL;
        $rut = NULL;
        $cantidadDetalle = NULL;

        try {

            $columna = Columnas::getColumnasArchivo($nominaId, $categoria_empresa, $tipo);
            $agrupa_select = $columna['agrupa_select'];
            $agrupa_query = $columna['agrupa_query'];
            $campoTitulos = $columna['campoTitulos'];

            $config = Configuracion::getConfiguraciones($nominaId, [16]);

            $atributoNombreArchivo = (isset($config['atributoNombreArchivo'])) ? (string)$config['atributoNombreArchivo']['valor'] : NULL;
            // SEGURIDAD: el nombre de columna se valida contra la tabla deudas (evita inyección SQL).
            $atributoNombreArchivo = SqlSeguro::columnaOpcional('deudas', $atributoNombreArchivo);
            $formatoGeneracionPlanilla = (isset($config['formatoGeneracionPlanilla'])) ? (string)$config['formatoGeneracionPlanilla']['valor'] : NULL;
            $filaInicioPlanilla = (isset($config['filaInicioPlanilla'])) ? (string)$config['filaInicioPlanilla']['valor'] : NULL;                        
            $columnaInicioPlanilla = (isset($config['columnaInicioPlanilla'])) ? (string)$config['columnaInicioPlanilla']['valor'] : NULL;

            $campoDistinct = $atributoNombreArchivo;
            
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando base de clientes', 'selección de datos', $Categoria);

            $clientesPeriodos = DB::table('deudas')
                            ->leftJoin("clientes", "clientes.rut", "deudas.rut")
                            ->leftJoin('cliente_parametros', function($join) use($campoDistinct){
                                $join->on("cliente_parametros.cliente_id", "=", "clientes.id")->on("cliente_parametros.codigo", "=", "deudas.$campoDistinct");
                            })
                            ->select(
                                DB::raw("DISTINCT deudas.$campoDistinct AS poliza"),
                                DB::raw(\App\Support\SqlCompat::decimal("deudas.rut", 0)." AS rut"),
                                DB::raw("clientes.id AS cliente_id"),
                                DB::raw("COALESCE(cliente_parametros.id, 0) AS cliente_parametro_id"),
                                DB::raw("COALESCE(cliente_parametros.generar_comprobante, 0) AS envio_pdf"),
                                DB::raw("COALESCE(cliente_parametros.generar_nomina_asegurado, 1) AS envio_excel"),
                                DB::raw("COALESCE(cliente_parametros.formato_planilla, 'excel') AS formato_planilla"),
                                DB::raw("COALESCE(cliente_parametros.fila_inicio, 1) AS fila_inicio"),
                                DB::raw("COALESCE(cliente_parametros.columna_inicio, 'A') AS columna_inicio"),                                
                                DB::raw("
                                (SELECT 
                                        COUNT(columna_nominas.id) 
                                    FROM columna_nominas 
                                    WHERE columna_nominas.cobro_id = deudas.cobro_id
                                    AND columna_nominas.tipo = 'salida' 
                                    AND columna_nominas.categoria = 'cliente'
                                    AND columna_nominas.columnable_id = clientes.id 
                                    AND columna_nominas.estado_id = 1
                                ) as columnanominas
                                "),
                                DB::raw("
                                (SELECT 
                                        COUNT(cliente_parametros_codigos.id) 
                                    FROM cliente_parametros_codigos 
                                    WHERE cliente_parametros_codigos.cobro_id = deudas.cobro_id
                                    AND cliente_parametros_codigos.codigo_matriz = deudas.$campoDistinct 
                                    AND cliente_parametros_codigos.cliente_id = clientes.id 
                                    AND cliente_parametros_codigos.estado_id = 1
                                ) as parametroscodigos
                                ")                                
                            )
                            ->where('deudas.cobro_id', $cobro_id)
                            ->where('deudas.subnomina_id', $subnomina_id)
                            ->where('deudas.periodo', $periodo)
                            ->get();

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generando archivos...', 'generación', $Categoria);

            foreach ($clientesPeriodos as $clientePeriodo)
            {

                $polizaArchivo = $clientePeriodo->poliza;
                $poliza = [$clientePeriodo->poliza];
                $rut = $clientePeriodo->rut;
                $cliente_id = $clientePeriodo->cliente_id;
                $cliente_parametro_id = $clientePeriodo->cliente_parametro_id;
                $envio_pdf = $clientePeriodo->envio_pdf;
                $envio_excel = $clientePeriodo->envio_excel;
                $formato_planilla = $clientePeriodo->formato_planilla;
                $fila_inicio = $clientePeriodo->fila_inicio;
                $columna_inicio = $clientePeriodo->columna_inicio;
                $columnanominas = $clientePeriodo->columnanominas;
                $parametroscodigos = $clientePeriodo->parametroscodigos;
                
                $titulo = 'Debitos_'.$polizaArchivo.'_'.$rut.'_'.$periodoArch;
                
                if( $parametroscodigos > 0)
                {
                    $codigos = ClienteParametrosCodigo::select("codigo_asociado")->where("cliente_id", "=", $cliente_id)->where("codigo_matriz", "=", $polizaArchivo)->where("estado_id", "=", 1)->get();

                    foreach ($codigos as $codigo)
                    {
                        $poliza[] = $codigo->codigo_asociado;
                    }
                }

                if( $columnanominas > 0 )
                {
                    $columnaCli = Columnas::getColumnasArchivoClienteById($cobro->id, $categoria_cliente, $tipo, $cliente_id);
                    $agrupa_select1 = $columnaCli['agrupa_select'];
                    $agrupa_query1 = $columnaCli['agrupa_query'];
                    $campoTitulos1 = $columnaCli['campoTitulos'];

                    $deudas = DB::table('deudas')
                        ->select($agrupa_select1)
                        ->where('deudas.cobro_id', $cobro_id)
                        ->where('deudas.subnomina_id', $subnomina_id)
                        ->where('deudas.periodo', $periodo)
                        ->whereIn('deudas.'.$campoDistinct, $poliza)
                        ->where("deudas.rut", $rut)
                        ->groupBy($agrupa_query1)
                        ->get();

                }else{

                    $deudas = DB::table('deudas')
                            ->select($agrupa_select)
                            ->where('deudas.cobro_id', $cobro_id)
                            ->where('deudas.subnomina_id', $subnomina_id)
                            ->where('deudas.periodo', $periodo)
                            ->whereIn('deudas.'.$campoDistinct, $poliza)
                            ->where("deudas.rut", $rut)
                            ->groupBy($agrupa_query)
                            ->get();

                }

                $cantidadDetalle = $deudas->count();

                if( ($cantidadDetalle > 0) && ($envio_excel == 1) )
                {

                    $deudas = json_decode( json_encode($deudas), true);

                    $formatoPlanilla = ((int)$cliente_parametro_id > 0 && $columnanominas > 0) ? $formato_planilla : $formatoGeneracionPlanilla;
                    $filaInicio = ((int)$cliente_parametro_id > 0 && $columnanominas > 0) ? $fila_inicio : $filaInicioPlanilla;
                    $columnaInicio = ((int)$cliente_parametro_id > 0 && $columnanominas > 0) ? $columna_inicio : $columnaInicioPlanilla;

                    if($formatoPlanilla == "excel")
                    {

                        $extension = '.xlsx';
                        $titulo = $titulo.$extension;
                        array_unshift($deudas, ( $columnanominas > 0 ) ? $campoTitulos1 :  $campoTitulos);

                        $export = new ExcelEmpresaExportar([$deudas], "Debitos $periodoArch", $filaInicio, $columnaInicio);
                        Excel::store($export, $dir_cobro.$titulo, 'public'); 

                    }elseif($formatoPlanilla == "txt-ancho-fijo")
                    {

                        $extension = '.txt';
                        $titulo = $titulo.$extension;
                        $export = new TxtAnchoFijoEmpresaExportar([$deudas], "Debitos $periodoArch", $filaInicio, $columnaInicio);
                        $export->generarArchivo($ruta_storage.$dir_cobro.$titulo);

                    }
                            
                    $existeArchivo = file_exists($ruta_storage.$dir_cobro.$titulo) ;
        
                    if( $existeArchivo )
                    {
                        
                        $tamano = (filesize($ruta_storage.$dir_cobro.$titulo) / 1024);

                        Documento::insert([
                            'titulo' => $titulo,
                            'extension' => $extension,
                            'ruta' => $ruta_storage.$dir_cobro,
                            'tamano' => $tamano,
                            'cantidad' => $cantidadDetalle,
                            'parametro1' => $polizaArchivo,
                            'parametro2' => $rut,
                            'parametro3' => $periodo,
                            'parametro4' => NULL,
                            'rut' => $rut,
                            'modulo' => 'deuda',
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                            'user_id' => $user->id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id,
                            'deuda_id' => NULL,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);

                        //INICIO Generar registro de bitácora
                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "generar-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                        $datoBitacora = [
                            'bitacora_tipo_id' => $bitacoraTipo->id,
                            'categoria' => $bitacoraTipo->descripcion,
                            'fecha' => now(),
                            'glosa' => "Período: $periodoArch Cantidad: $cantidadDetalle Archivo: $titulo",
                            'parametro1' => $titulo,
                            'parametro2' => $periodoArch,
                            'parametro3' => $cantidadDetalle,
                            'parametro4' => NULL,
                            'rut' => $rut,
                            'texto' => "Período: $periodoArch Cantidad: $cantidadDetalle Archivo: $titulo",
                            'clasificacion' => 'archivo',
                            'modulo' => 'deuda',
                            'modulo_id' => 1,
                            'modulo_type' => 'App\Models\Deuda',
                            'empresa_id' => $empresa_id,
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora

                    }
                }
                
                if( ($cantidadDetalle > 0) && ($envio_pdf == 1) )
                {
                    $pdf = new PdfController();
                    $pdf->generarComprobanteCobro($cobro_id, $subnomina_id, $periodo, 1, $rut, $poliza);
                }
            } 

            $registros = $clientesPeriodos->count();

            $datoBitacoraProceso = [
                'categoria' => 'generar archivo',
                'fecha' => now(),
                'glosa' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                'parametro1' => $periodoArch,
                'parametro2' => $registros,
                'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                'modulo' =>'deudas',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
            
            $asunto = 'Generación archivo débitos ' . date("Y-m-d H:i:s");
            $proceso = 'Generación archivo débitos';
            $mensaje ='Proceso finalizado con éxito, se generaron ' . $registros . ' documentos.';

            AgendaProceso::updateAgenda($IdAgenda, 7, $mensaje, 'termino', $Categoria);

            $emailProceso->setAsunto($asunto);
            $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
            $emailProceso->setTo($user->email);
            $emailProceso->enviarEmailBrevo();

            return $registros;

        } catch (Exception $e)
        {
            $error = ExcepcionHelpers::getExcepcion($e);

            AgendaProceso::updateAgenda($IdAgenda, 17, 'Proceso fallido: ' . $error, 'error', $Categoria);

            $asunto = 'Generación archivo débitos ' . date("Y-m-d H:i:s");
            $proceso = 'Generación archivo débitos';
            $mensaje ='Se ha generado una excepción en el proceso: '.$e->getMessage();

            $emailProceso->setAsunto($asunto);
            $emailProceso->setContenidoValores(['Proceso:', $proceso, 'Línea:',  $e->getLine(), 'File:',  $e->getFile(), 'Mensaje:', $mensaje, 'Fecha:', date('d-m-Y H:i:s')]);
            $emailProceso->setTo($user->email);
            $emailProceso->enviarEmailBrevo();

            return false;
        }


    }

    public function asignacionArchivoEmpleador(int $IdAgenda, int $cobro_id, int $subnomina_id, string $periodo, int $user_id, $matriz = [])
    {

        $diskPublic = Storage::disk('public');

        $idDiscoAlmacenamiento = ( isset($matriz['idDiscoAlmacenamiento']) ) ? (int)$matriz['idDiscoAlmacenamiento'] : NULL;
        $rutaAlmacenamiento = ( isset($matriz['rutaAlmacenamiento']) ) ? (string)$matriz['rutaAlmacenamiento'] : NULL;
        $rutaAlmacenamientoServer = ( isset($matriz['rutaAlmacenamientoServer']) ) ? (string)$matriz['rutaAlmacenamientoServer'] : NULL;
        $idDiscoAlmacenamientoServer = ( isset($matriz['idDiscoAlmacenamientoServer']) ) ? (int)$matriz['idDiscoAlmacenamientoServer'] : NULL;
        $atributoNombreArchivo = ( isset($matriz['atributoNombreArchivo']) ) ? (string)$matriz['atributoNombreArchivo'] : NULL;
        // SEGURIDAD: el nombre de columna se valida contra la tabla deudas (evita inyección SQL).
        $atributoNombreArchivo = SqlSeguro::columnaOpcional('deudas', $atributoNombreArchivo);

        $agenda = AgendaProceso::with(['user'])->where("id", "=", $IdAgenda)->first();
        $EmailUsers = [$agenda->user->email];

        $categoriaAgenda = 'asignar reporte empresas';
        $ClienteApp = config('app.app_cliente');
        $Proceso = 'Asignación de archivos para proceso de notificación';
        $Asunto = "Asignación de archivos para proceso de notificación"; 
        $Tags = ["Empresa"];

        $Titulo = "Inicio";
        $EstadoId = 16;
        $Mensaje = "Inicio del proceso de asignación de archivos";
        $Contenido = ['Proceso: ', $Proceso, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
        NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);


        AgendaProceso::updateAgenda($IdAgenda, 16, 'Validaciones en proceso', 'validaciones', $categoriaAgenda);
        
        //Obtener el Storage
        $diskRespuesta = $this->getDiscoById($idDiscoAlmacenamiento);
        $disk = $diskRespuesta['disk'];
        $rutaDisco = ( (($diskRespuesta['ruta'] === '/' || empty($diskRespuesta['ruta'])) && !empty($rutaAlmacenamiento) ) ) ? $rutaAlmacenamiento : $diskRespuesta['ruta'];
        $rutaFormateada = HelpersClass::generarNombreArchivos($periodo, $rutaDisco);

        //Si no existe el disco de sale del proceso finalizandolo con error
        if($disk == null)
        {
            $EstadoId = 17;
            $Mensaje = "No existe el disco de conexión con el ID: $idDiscoAlmacenamiento";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;
        }

        //Obtener el Storage
        $diskServerRespuesta = $this->getDiscoById($idDiscoAlmacenamientoServer);
        $diskServer = $diskServerRespuesta['disk'];
        $rutaDiscoServer = ( (($diskServerRespuesta['ruta'] === '/' || empty($diskServerRespuesta['ruta'])) && !empty($rutaAlmacenamientoServer) ) ) ? $rutaAlmacenamientoServer : $diskServerRespuesta['ruta'];
        $rutaFormateadaServer = HelpersClass::generarNombreArchivos($periodo, $rutaDiscoServer);

        //Si no existe el disco de sale del proceso finalizandolo con error
        if($diskServer == null)
        {
            $EstadoId = 17;
            $Mensaje = "No existe el disco de conexión de Servidor con el ID: $idDiscoAlmacenamientoServer";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;
        }

        $existeDirrectorio = $disk->exists($rutaFormateada);

        //Si no existe el directorio definido de sale del proceso finalizándolo con error
        if( !$existeDirrectorio )
        {
            $EstadoId = 17;
            $Mensaje = "No existe el directorio: $rutaFormateada";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateada, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;
        }
                
        $cobro = Cobro::where('id', $cobro_id)->first();
        $empresa_id = $cobro->empresa_id;

        $poliza = NULL;
        $rut = NULL;
        $cantidadDetalle = NULL;

        try {

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Seleccionando información de clientes y archivos', 'query', $categoriaAgenda);

            $Select = [$atributoNombreArchivo, "poliza", "rut", "cliente_id"];

            $clientesPeriodos = DB::table('deudas')
                            ->select($Select)
                            ->groupBy($Select)
                            ->where('deudas.cobro_id', $cobro_id)
                            ->where('deudas.subnomina_id', $subnomina_id)
                            ->where('deudas.periodo', $periodo)
                            ->get();


            $archivosProcesados = 0;
            $archivosGrabados = 0;

            $totalRegistros = $clientesPeriodos->count();

            if( $totalRegistros > 0 )
            {

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia iteración de clientes y archivos, se encontrarron '. $totalRegistros .' registros', 'query', $categoriaAgenda);

                foreach ($clientesPeriodos as $clientePeriodo)
                {

                    $archivoName = $clientePeriodo->$atributoNombreArchivo;
                    $archivoPath = $rutaFormateada . $archivoName;
                    $existeArchivo = $disk->exists($archivoPath);
                    $poliza = $clientePeriodo->poliza;
                    $rut = $clientePeriodo->rut;
                    $cliente_id = $clientePeriodo->cliente_id;
                    
                    if( $existeArchivo )
                    {
                        
                        $titulo = basename($archivoPath);
                        $rutaDescarga = "debitosTemporal/" . $titulo;
                        $descargaLocal = $diskPublic->put($rutaDescarga, $disk->get($archivoPath));


                        if( $descargaLocal )
                        {

                            $archivoLocal = $diskPublic->path($rutaDescarga);
                            $tamano = ceil((filesize($archivoLocal) / 1024));
                            $cargaServer = $disk->put($rutaFormateadaServer.$titulo, $diskPublic->get($rutaDescarga));

                            if( $cargaServer )
                            {

                                $existeArchivo = Documento::where("titulo", "=", $titulo)->where("parametro1", "=", $poliza)->where("parametro2", "=", $rut)->where("parametro3", "=", $periodo)->count();

                                if( $existeArchivo === 0 )
                                {

                                    $docto = Documento::create([
                                        'storage' => 'disco',
                                        'titulo' => $titulo,
                                        'extension' => 'xlsx',
                                        'ruta' => $rutaFormateada,
                                        'tamano' => $tamano,
                                        'cantidad' => 0,
                                        'parametro1' => $poliza,
                                        'parametro2' => $rut,
                                        'parametro3' => $periodo,
                                        'parametro4' => NULL,
                                        'rut' => $rut,
                                        'modulo' => 'deuda',
                                        'modulo_id' => $cobro_id,
                                        'modulo_type' => 'App\Models\Deuda',
                                        'user_id' => $user_id,
                                        'cobro_id' => $cobro_id,
                                        'empresa_id' => $empresa_id,
                                        'deuda_id' => NULL,
                                        'created_at' => NOW(),
                                        'updated_at' => NOW()
                                    ]);

                                    //INICIO Generar registro de bitácora
                                    $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "generar-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                                    $datoBitacora = [
                                        'bitacora_tipo_id' => $bitacoraTipo->id,
                                        'categoria' => $bitacoraTipo->descripcion,
                                        'fecha' => now(),
                                        'glosa' => "Período: $periodo Rut: $rut Archivo: $titulo",
                                        'parametro1' => $titulo,
                                        'parametro2' => $periodo,
                                        'parametro3' => $cantidadDetalle,
                                        'parametro4' => NULL,
                                        'rut' => $rut,
                                        'texto' => "Período: $periodo Rut: $rut Archivo: $titulo",
                                        'clasificacion' => 'archivo',
                                        'modulo' => 'documentos',
                                        'modulo_id' => $docto->id,
                                        'modulo_type' => 'App\Models\Documento',
                                        'empresa_id' => $empresa_id,
                                    ];
                                    Bitacora::createBitacora($datoBitacora);
                                    //FIN Generar registro de bitácora

                                    //Elimina el archivo poara no acumular en el servidor
                                    Storage::disk('public')->delete($rutaDescarga);

                                    $archivosGrabados++;

                                }
                            }
                        }
                    }

                    $archivosProcesados++;
                } 

                $Glosa = 'Asignación de Archivos: Período ' . $periodo . ' Registros '. $archivosProcesados . ' Grabados '. $archivosGrabados;
                $datoBitacoraProceso = [
                    'categoria' => 'asignación archivos',
                    'fecha' => now(),
                    'glosa' => $Glosa,
                    'parametro1' => $rutaFormateada,
                    'parametro2' => $periodo,
                    'parametro3' => 'Procesados: ' . number_format($archivosProcesados, 0, ',', '.') . ' | ' . 'Grabados: ' . number_format($archivosGrabados, 0, ',', '.'),
                    'parametro4' => $rutaFormateadaServer,
                    'texto' => $Glosa,
                    'modulo' =>'deudas',
                    'cobro_id' => $cobro_id,
                    'empresa_id' => $empresa_id,
                ];
                BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);
                

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Se procesaron '. $archivosProcesados .' registros', 'termino', $categoriaAgenda);
 
                $EstadoId = 7;
                $Mensaje = "Proceso finalizado con éxito.";
                $Mensaje .= "<br><br>".$Glosa;
                $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateada, 'Ruta Servidor: ', $rutaFormateadaServer, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
                NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);

                return true;
            
            }else
            {

                $EstadoId = 7;
                $Mensaje = "Proceso finalizado, no se encontraron registros para procesar.";
                $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateada, 'Ruta Servidor: ', $rutaFormateadaServer, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
                NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);

                return false;
            }

        } catch (Exception $e) {

            $Error = 'Proceso fallido: '.$e->getMessage() . ' Línea: ' . $e->getLine() . ' File: ' . $e->getFile();
            $EstadoId = 17;
            $Mensaje = $Error;
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateada, 'Ruta Servidor: ', $rutaFormateadaServer, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobro_id, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);

            return false;
       }
    }    

    public function archivoGenerar(Request $request)
    {

        $user = Auth::user();
        
        $tratamientoArchivo = $request->input('tratamientoArchivo');
        $idDiscoAlmacenamiento = $request->input('idDiscoAlmacenamiento');
        $idDiscoAlmacenamientoServer = $request->input('idDiscoAlmacenamientoServer');
        $rutaAlmacenamientoServer = $request->input('rutaAlmacenamientoServer');
        $rutaAlmacenamiento = $request->input('rutaAlmacenamiento');
        $atributoNombreArchivo = $request->input('atributoNombreArchivo');
        // SEGURIDAD: el nombre de columna se valida contra la tabla deudas (evita inyección SQL).
        try {
            $atributoNombreArchivo = SqlSeguro::columnaOpcional('deudas', $atributoNombreArchivo);
        } catch (\InvalidArgumentException $e) {
            abort(422, $e->getMessage());
        }

        $matriz = [
            "tratamientoArchivo" => $tratamientoArchivo, 
            "idDiscoAlmacenamiento" => $idDiscoAlmacenamiento,
            "idDiscoAlmacenamientoServer" => $idDiscoAlmacenamientoServer,
            "rutaAlmacenamientoServer" => $rutaAlmacenamientoServer,
            "rutaAlmacenamiento" => $rutaAlmacenamiento,
            "atributoNombreArchivo" => $atributoNombreArchivo 
        ];

        $Estados = [1, 16];
        $Proceso = "genera-archivo-debito";
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $request->input('cobro_id');
        $SubnominaId = $request->input('subnomina_id');
        $Fecha = date("Y-m-d");
        $Archivo = NULL;
        $Periodo = $request->input('periodo');
        $FechaEntrega = NULL;
        $UserAsignaId = NULL;
        $Parametro1 = $tratamientoArchivo;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Matriz = $matriz;
        $Accion = 'ejecutar';
        $Hora = NULL;
        $Estado = 1;
        $Salida = NULL;

        $existeProceso = AgendaProceso::verificaAgendamiento($Proceso, $CobroId, $Estados);

        if( $existeProceso )
        {
            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado, $Salida);
            $msj = 'Se agendó correctamente la ejecución del proceso, ID del proceso: '. $agenda->id;
            $alerta = 'success';
        }else
        {
            $alerta = 'danger';
            $msj = 'No se agendó el proceso dado que ya existe un proceso activo o en ejecución';
        }
                
        return redirect()->route('subnominas', $CobroId)->with('mensaje', $msj)->with('alerta', $alerta);
    }

    public function emailProcesar(int $IdAgenda, bool $masivo, int $cobroId, int $subnominaId, string $periodo, $matriz = [])
    {

        $diskServer = Storage::class;
        $diskPublic = Storage::disk('public');
        $rutaPublic = "debitosTemporal/";

        $atributoNombreArchivo = ( isset($matriz['atributoNombreArchivo']) ) ? (string)$matriz['atributoNombreArchivo'] : NULL;
        // SEGURIDAD: el nombre de columna se valida contra la tabla deudas (evita inyección SQL).
        $atributoNombreArchivo = SqlSeguro::columnaOpcional('deudas', $atributoNombreArchivo);
        $tratamientoArchivo = ( isset($matriz['tratamientoArchivo']) ) ? (string)$matriz['tratamientoArchivo'] : NULL;
        $senderEmail = ( isset($matriz['senderEmail']) ) ? (string)$matriz['senderEmail'] : NULL;
        $senderName = ( isset($matriz['senderName']) ) ? (string)$matriz['senderName'] : NULL;
        $replyToEmail = ( isset($matriz['replyToEmail']) ) ? (string)$matriz['replyToEmail'] : NULL;
        $replyToName = ( isset($matriz['replyToName']) ) ? (string)$matriz['replyToName'] : NULL;
        $idTemplateEnvio = ( isset($matriz['idTemplateEnvio']) ) ? (int)$matriz['idTemplateEnvio'] : NULL;
        $tagsEmail = ( isset($matriz['tagsEmail']) ) ? (array)explode(",", $matriz['tagsEmail']) : NULL;
        $asuntoEmail = ( isset($matriz['asuntoEmail']) ) ? (string)$matriz['asuntoEmail'] : NULL;
        $rutaAlmacenamientoServer = ( isset($matriz['rutaAlmacenamientoServer']) ) ? (string)$matriz['rutaAlmacenamientoServer'] : NULL;
        $idDiscoAlmacenamientoServer = ( isset($matriz['idDiscoAlmacenamientoServer']) ) ? (string)$matriz['idDiscoAlmacenamientoServer'] : NULL;

        $categoriaAgenda = 'envío email empleador';
        $ClienteApp = config('app.app_cliente');
        $Proceso = 'Envío de emails a empleadores / empresas';
        $Asunto = "Envío de emails a empleadores / empresas"; 
        $Tags = ["Empresa", "Notificaciones"];

        $agenda = AgendaProceso::with(['user'])->where("id", "=", $IdAgenda)->first();
        $EmailUsers = [$agenda->user->email];
        $user = $agenda->user;
        $userId = $user->id; 

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Proceso iniciado', 'inicio', $categoriaAgenda);

        $periodo = $periodo;
        $dia = date("d");

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Validaciones de configuración de email remitente', 'remitente', $categoriaAgenda);

        //Obtener el Storage
        $diskServerRespuesta = $this->getDiscoById($idDiscoAlmacenamientoServer);
        $diskServer = $diskServerRespuesta['disk'];
        $rutaDiscoServer = ( (($diskServerRespuesta['ruta'] === '/' || empty($diskServerRespuesta['ruta'])) && !empty($rutaAlmacenamientoServer) ) ) ? $rutaAlmacenamientoServer : $diskServerRespuesta['ruta'];
        $rutaFormateadaServer = HelpersClass::generarNombreArchivos($periodo, $rutaDiscoServer);

        //Si no existe el disco de sale del proceso finalizandolo con error
        if($diskServer == null)
        {
            $EstadoId = 17;
            $Titulo = "error en disco";
            $Mensaje = "No existe el disco de conexión de Servidor con el ID: $idDiscoAlmacenamientoServer";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;
        }

        $existeDirrectorio = $diskServer->exists($rutaFormateadaServer);

        //Si no existe el directorio definido de sale del proceso finalizándolo con error
        if( !$existeDirrectorio )
        {
            $EstadoId = 17;
            $Titulo = "error en disco";
            $Mensaje = "No existe el directorio: $rutaFormateadaServer";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateadaServer, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;
        }


        if(empty($senderEmail))
        {

            $EstadoId = 17;
            $Titulo = "error";
            $Mensaje = "Falta configurar el Email del Remitente";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);

            return false;

        }elseif(empty($senderName))
        {

            $EstadoId = 17;
            $Titulo = "error";
            $Mensaje = "Falta configurar el Nombre del Remitente";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);        

            return false;

        }elseif(empty($replyToEmail))
        {

            $EstadoId = 17;
            $Titulo = "error";
            $Mensaje = "Falta configurar el Email para responder";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);

            return false;

        }elseif(empty($replyToName))
        {

            $EstadoId = 17;
            $Titulo = "error";
            $Mensaje = "Falta configurar el Nombre del Email para Responder";
            $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
            NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);

            return false;

        }else
        {

            try{

                $matrizConfirg = [
                    'senderEmail' => $senderEmail,
                    'senderName' => $senderName,
                    'replyToEmail' => $replyToEmail,
                    'replyToName' => $replyToName,
                    'templateHTML' => $idTemplateEnvio,
                    'tags' => $tagsEmail,
                    'asunto' => $asuntoEmail
                ];

                $cobro = Cobro::where('id', $cobroId)->first();
                $empresa_id = $cobro->empresa_id;
                $periodoArch = str_replace(array("/", "-"), "", $periodo);

                AgendaProceso::updateAgenda($IdAgenda, 16, 'Selecionando base de cliente para el período.', 'query', $categoriaAgenda);

                if( $tratamientoArchivo == 'asignacion')
                {

                    $clientesPeriodos = Debito::leftJoin("clientes", "clientes.rut", "debitos.rut")
                            ->select(
                                "debitos.contrato",
                                "debitos.rut",
                                "debitos.razon_social",
                                "clientes.id as cliente_id"
                            )
                            ->where('debitos.cobro_id', "=", $cobroId)
                            ->where('debitos.subnomina_id', "=", $subnominaId)
                            ->where('debitos.periodo', "=", $periodo)
                            ->get();

                    $registros = $clientesPeriodos->count();

                }elseif( $tratamientoArchivo == 'generacion')
                {

                    $clientesPeriodos = Deuda::
                            leftJoin("clientes", "clientes.rut", "deudas.rut")
                            ->leftJoin('cliente_parametros', function ($join) use($atributoNombreArchivo) {
                                $join->on("cliente_parametros.cliente_id", "=", "clientes.id")->on("cliente_parametros.codigo", "=", "deudas.$atributoNombreArchivo");
                            })
                            ->select(
                                DB::raw("deudas.$atributoNombreArchivo as poliza"),
                                DB::raw(\App\Support\SqlCompat::decimal("deudas.rut", 0)." as rut"),
                                DB::raw("deudas.razon_social"),
                                DB::raw("clientes.id as cliente_id"),
                                DB::raw("COALESCE(cliente_parametros.dia_aviso, 0) as dia_aviso"),
                                DB::raw("COALESCE(cliente_parametros.generar_comprobante, 0) as envio_pdf"),
                                DB::raw("COALESCE(cliente_parametros.generar_nomina_asegurado, 1) as envio_excel"),
                                DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE LTRIM(contactos.codigo) = LTRIM(deudas.$atributoNombreArchivo) AND contactos.cliente_id = clientes.id AND contactos.estado_id = 1) as contactos")
                            )
                            ->where('deudas.cobro_id', "=", $cobroId)
                            ->where('deudas.subnomina_id', "=", $subnominaId)
                            ->where('deudas.periodo', "=", $periodo)
                            ->when($masivo, fn($query) => 
                                $query->whereNull("cliente_parametros.dia_aviso")
                            )
                            ->when(!$masivo, fn($query, $dia) => 
                                $query->where("cliente_parametros.dia_aviso", "=", $dia)
                            )
                            ->groupBy([
                                "deudas.$atributoNombreArchivo", 
                                "deudas.rut", 
                                "deudas.razon_social", 
                                "clientes.id",
                                DB::raw("cliente_parametros.dia_aviso"),
                                DB::raw("cliente_parametros.generar_comprobante"),
                                DB::raw("cliente_parametros.generar_nomina_asegurado"),
                            ])
                            ->having(DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE LTRIM(contactos.codigo) = LTRIM(deudas.$atributoNombreArchivo) AND contactos.cliente_id = clientes.id AND contactos.estado_id = 1)"), ">", "0")
                            ->get();

                    $registros = $clientesPeriodos->count();                            
                
                }else
                {
                    $registros = 0;
                }

                $ciclos = 500;
                $cant = 250;
                $bloques = [];

                for($i = 1 ; $i <= $ciclos ; $i++)
                {
                    $bloques[] = $i*$cant;
                }
                $minuto = 0;
                $minutoSuma = 2;
                $contador = 0;

                if($registros > 0)
                {

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Procesando clientes seleccionados para el período.', 'procesamiento', $categoriaAgenda);

                    foreach ($clientesPeriodos as $clientePeriodo)
                    {

                        $archivos = [];
                        $titulos = [];
                        $poliza = (isset($clientePeriodo->contrato) ) ? $clientePeriodo->contrato : $clientePeriodo->poliza;
                        $rut = $clientePeriodo->rut;
                        $cliente_id = $clientePeriodo->cliente_id;
                        $envio_pdf = (isset($clientePeriodo->envio_pdf) ) ? $clientePeriodo->envio_pdf : 0;
                        $envio_excel = (isset($clientePeriodo->envio_excel) ) ? $clientePeriodo->envio_excel : 1;

                        $contactos = $clientePeriodo->contactos;

                        $documentos = Documento::where("rut", "=", $rut)->where("parametro1", "=", $poliza)->where("parametro3", "=", $periodo)->get();
                        
                        foreach($documentos as $documento)
                        {
                            $titulo = $documento->titulo;
                            $ruta = $documento->ruta;
                            $storage = $documento->storage;
                            $rutaDescarga = NULL;

                            if( $storage == 'servidor')
                            {
                                $existeArchivo = file_exists($ruta.$titulo);
                               
                            }elseif( $storage == 'disco')
                            {
                                $existeArchivo = $diskServer->exists($ruta.$titulo);
                                $diskPublic->put($rutaPublic.$titulo, $diskServer->get($ruta.$titulo));
                                $rutaDescarga = $diskPublic->path($rutaPublic.$titulo);

                            }

                            if($existeArchivo)
                            {
                                $archivos[] = (empty($rutaDescarga)) ? $ruta.$titulo : $rutaDescarga;
                                $titulos[] = $titulo;
                            }

                        }

                        if( $documentos->count() > 0 )
                        {

                            $contactos = Contacto::select("contactos.nombre", "contactos.valor", "contactos.destino", "contactos.codigo")
                                                    ->where('contactos.cobro_id', $cobroId)
                                                    ->where('contactos.cliente_id', $cliente_id)
                                                    ->where(DB::Raw('LTRIM(contactos.codigo)'), $poliza)
                                                    ->where('contactos.tipo', "email")
                                                    ->where('contactos.estado_id', 1)
                                                    ->get();

                            foreach($contactos as $contacto)
                            {
                                $email = $contacto->valor;
                                $parametro1 = $titulos[0];
                                $parametro2 = $periodoArch;
                                $parametro3 = $contacto->valor;
                                $parametro4 = $poliza;
                            
                                $enviado = EnvioEmail::where('envio_emails.email', $email)
                                                        ->where('envio_emails.parametro2', $periodoArch)
                                                        ->where('envio_emails.parametro4', $poliza)
                                                        ->where('envio_emails.rut', $rut)
                                                        ->where('envio_emails.categoria', 'envío débito')
                                                        ->get()
                                                        ->count();

                                if( $enviado == 0 )
                                {

                                    $envio = EnvioEmail::create([
                                        'categoria' => 'envío débito',
                                        'canal' => 'email',
                                        'periodo' => $periodoArch,
                                        'email' => $email,
                                        'asunto' => str_replace(['{poliza}', '{periodo}'], [$poliza, $periodo], $matrizConfirg['asunto']),
                                        'fecha' => now(),
                                        'cuerpo' => 'info',
                                        'parametro1' => $parametro1,
                                        'parametro2' => $parametro2,
                                        'parametro3' => $parametro3,
                                        'parametro4' => $parametro4,
                                        'emails' => $email,
                                        'rut' => $rut,
                                        'mensaje_id' => NULL,
                                        'tipo_envio' => 'masivo',
                                        'evento' => 'enviado',
                                        'evento_fecha' => now(),
                                        'modulo' => 'deuda',
                                        'modulo_id' => $cobroId,
                                        'modulo_type' => 'App\Models\Deuda',
                                        'user_id' => $userId,
                                        'cobro_id' => $cobroId,
                                        'empresa_id' => $empresa_id,
                                        'deuda_id' => 1,
                                        'created_at' => now(),
                                        'updated_at' => now()
                                    ]);

                                        $id_envio = $envio->id;
                                        $existe = in_array($contador, $bloques);
                                        $minuto = ($existe == true) ? $minuto+$minutoSuma : $minuto; 
                                        AgendaEnvioEmailEmpleador::dispatch($poliza, $periodo, $archivos, $titulos, $id_envio, $email, $matrizConfirg)->delay(Carbon::now()->addMinutes($minuto));
                                        $contador++;

                                        //INICIO Generar registro de bitácora
                                        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-archivo-debito")->where("cobro_id", "=", $cobroId)->first();
                                        $datoBitacora = [
                                            'bitacora_tipo_id' => $bitacoraTipo->id,
                                            'categoria' => $bitacoraTipo->descripcion,
                                            'fecha' => now(),
                                            'glosa' => "Período: $periodoArch A: $contacto->valor Archivo: $titulos[0]",
                                            'parametro1' => $titulos[0],
                                            'parametro2' => $periodoArch,
                                            'parametro3' => $contacto->valor,
                                            'parametro4' => NULL,
                                            'rut' => $rut,
                                            'texto' => "Período: $periodoArch A: $contacto->valor Archivo: $titulos[0]",
                                            'clasificacion' => 'email',
                                            'modulo' => 'deuda',
                                            'modulo_id' => $cobroId,
                                            'modulo_type' => 'App\Models\Deuda',
                                            'empresa_id' => $empresa_id,
                                        ];
                                        Bitacora::createBitacora($datoBitacora);
                                        //FIN Generar registro de bitácora

                                }
                            }

                        }

                        foreach($archivos as $arch)
                        {
                            $diskPublic->delete($arch);   
                        }
                    }

                    AgendaProceso::updateAgenda($IdAgenda, 16, 'Finaliza el procesamiento de clientes seleccionados para el período.', 'procesamiento', $categoriaAgenda);

                }else
                {
                    AgendaProceso::updateAgenda($IdAgenda, 16, 'No se encontraron registros para procesar en el período.', 'procesamiento', $categoriaAgenda);
                }

                $datoBitacoraProceso = [
                    'categoria' => 'envío archivo email',
                    'fecha' => now(),
                    'glosa' => 'Envío de Archivo a Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                    'parametro1' => $periodoArch,
                    'parametro2' => $registros,
                    'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
                    'parametro4' => NULL,
                    'texto' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
                    'modulo' =>'deudas',
                    'cobro_id' => $cobroId,
                    'empresa_id' => $empresa_id,
                ];

                BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

                $EstadoId = 7;
                $Titulo = "termino";
                $Mensaje = "Proceso finalizado con éxito";
                $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateadaServer, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
                NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);                

                return true;

            }catch(Exception $e)
            {

                $Error = 'Proceso fallido: '.$e->getMessage() . '<br>Línea: ' . $e->getLine() . '<br>File: ' . $e->getFile();
                $EstadoId = 17;
                $Titulo = "error";
                $Mensaje = $Error;
                $Contenido = ['Proceso: ', $Proceso, 'Período: ', $periodo, 'Ruta: ', $rutaFormateadaServer, 'Mensaje: ', $Mensaje, 'Cliente: ', $ClienteApp];
                NotificacionesClass::enviarNotificacionProceso($cobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);     

                return false;
                
            }
        }
    }

    public function reenvioEmailSubnomina(int $id)
    {

        $documento = Documento::find($id);
        $user = Auth::user();
        $ruta = $documento->ruta;
        $titulo = $documento->titulo;
        $rut = $documento->rut;
        $cobro_id = $documento->cobro_id;
        $empresa_id = $documento->empresa_id;
        $poliza = $documento->parametro1;//"340014374"
        $parametro2 = $documento->parametro2;//"76013119"
        $periodoArch = $documento->parametro3;//"2024-08-01"

        $apps = App::where("key", "=", "envio-email-planillas-excel")->first();
        if(!empty($apps))
        {
            $matrizInfoAdicional = json_decode($apps->valor);
        }else{
            $matrizInfoAdicional = [];
        }

        $senderEmail = (empty($matrizInfoAdicional->senderEmail)) ? NULL : $matrizInfoAdicional->senderEmail;
        $senderName = (empty($matrizInfoAdicional->senderName)) ? NULL : $matrizInfoAdicional->senderName;
        $replyToEmail = (empty($matrizInfoAdicional->replyToEmail)) ? NULL : $matrizInfoAdicional->replyToEmail;
        $replyToName = (empty($matrizInfoAdicional->replyToName)) ? NULL : $matrizInfoAdicional->replyToName;
        $templateHTML = (empty($matrizInfoAdicional->templateHTML)) ? NULL : $matrizInfoAdicional->templateHTML;
        $tags = (empty($matrizInfoAdicional->tags)) ? NULL : explode(",", $matrizInfoAdicional->tags);
        $asunto = (empty($matrizInfoAdicional->asunto)) ? NULL : $matrizInfoAdicional->asunto;

        $matrizConfirg = [
            'senderEmail' => $senderEmail,
            'senderName' => $senderName,
            'replyToEmail' => $replyToEmail,
            'replyToName' => $replyToName,
            'templateHTML' => $templateHTML,
            'tags' => $tags,
            'asunto' => $asunto
            ];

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

        foreach($contactos as $contacto) {

            $archivo = $ruta.$titulo;
            $email = $contacto->valor;
            
            $parametro1 = $titulo;
            $parametro2 = $periodoArch;
            $parametro3 = $contacto->valor;
            $parametro4 = $poliza;
            $enviado = 0;//Omite la validación, siempre reenvía
            /*
            $enviado = EnvioEmail::where('envio_emails.email', $email)
                                    ->where('envio_emails.parametro2', $periodoArch)
                                    ->where('envio_emails.parametro4', $poliza)
                                    ->where('envio_emails.rut', $rut)
                                    ->where('envio_emails.categoria', 'envío débito')
                                    ->get()
                                    ->count();
            */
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
                    AgendaEnvioEmailEmpleador::dispatch($poliza, $periodoArch, [$archivo], [$titulo], $id_envio, $email, $matrizConfirg);

                        $glosa = "Envío de archivo débito: período $periodoArch a $contacto->valor archivo $titulo";
                        $parametro1 = $titulo;
                        $parametro2 = $periodoArch;
                        $parametro3 = $contacto->valor;
                        $parametro4 = NULL;
                        $texto = "Envío de archivo débito: período $periodoArch a $contacto->valor archivo $titulo";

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
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                            'empresa_id' => $empresa_id,
                        ];
                        Bitacora::createBitacora($datoBitacora);
                        //FIN Generar registro de bitácora
            }
        }
        
        return 1;
    }

    public function emailLectura(int $id, string $email)
    {
    
        EnvioEmailSeguimiento::insert([
            'envio_email_id' => $id,
            'email' => $email,
            'ip' => '10.1.21.212',
            'navegador' => 'algo',
            'dispositivo' => 'algo más',
            'created_at' => now(),
            'updated_at' => now()
        ]);

    }

    public function createMandatoBancario(int $idDeuda)
    {
        return view('web.deudas.create-mandato-bancario')->with('idDeuda', $idDeuda);
    }
}