<?php

namespace App\Imports;

use App\Class\TipoDato;
use App\Helpers\Fechas;
use App\Helpers\Rut;
use App\Helpers\ValidaInput;
use App\Models\AgendaProceso;
use App\Models\Auxiliar;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Indicadore;
use App\Models\Subnomina;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; // RRG: para batch insert en deudas - 02/12/2025
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
//ToModel

class Deuda3Importar implements ToCollection, WithBatchInserts, WithChunkReading, WithStartRow, WithCalculatedFormulas
{
    use Importable;

    public $cobroId;
    public $userId;
    public $estadoId;
    public $empresaId;
    public $periodo;
    public $periodoForm;
    public $fechaEntrega;
    public $feriados;
    public $plazoSla;
    public $categoriaNomina;
    public $subnominaId;
    public $IdAgenda;
    public $categoriaAgenda;
    public $matrizValidacion = [];
    public $matrizValidacionFijo = [];
    public $errores = [];
    public $limpiarCaracteres = [];
    public $reemplazarCaracteres = [];
    public $fracciones = [];
    public $columnaFijos;
    public $columnaAutos;
    public $ufs = [];
    public $AutoIncrementar = 0;
    private $rows = 0;
    private $rowsGuardados = 0;
    public $stringArchivo;
    public $accion;
    public $generaBitacora;
    public $filaRecorrida = 1;
    //RRG: Mejora performance lectura excel 01/12/2025
    protected $clienteCache = [];    
    public $chunk = 1;
    public $columnaActualizarIndices;
    public $ufPeriodoAnterior;
    public $ufPeriodoActual;
    public $ufPeriodoSiguiente;
    public $ufPeriodoUltimoDia;

    public $matrizAuxiliares = [];

    // RRG: Optimizaciones importación 02/12/2025
    /**
     * Tipo de bitácora cacheado para no consultarlo en cada fila.
     */
    protected $bitacoraTipo = null;
    /**
     * Valores de SLA precalculados (no cambian por fila).
     */
    protected $diasSla = null;
    protected $slaEstado = null;

    // RRG: helper para filtrar solo las columnas válidas de la tabla deudas
    protected static $deudaAllowedCols = null;

    public $batchSize;
    public $chunkSize;

    public function __construct($IdAgenda, $cobro_id, $user_id, $estado_id, $empresa_id, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora)
    {
        //if( (int)$cobro_id == 26 || (int)$cobro_id == 28 || (int)$cobro_id == 49 )
        //{
        //    $this->batchSize = 500;
        //    $this->chunkSize = 4500;
        //}else
        //{
            $this->batchSize = 500;
            $this->chunkSize = 4500;
        //}

        $this->filaRecorrida = $this->startRow();
        $this->generaBitacora = $generaBitacora;
        $this->accion = $accion;
        $this->cobroId = $cobro_id;
        $this->userId = $user_id;
        $this->estadoId = $estado_id;
        $this->empresaId = $empresa_id;
        $this->periodo = $periodo;
        $this->plazoSla = $plazo_sla;
        $this->periodoForm = $periodo;
        $this->fechaEntrega = $fecha_entrega;
        $this->feriados = Fechas::getFeriados();
        $this->categoriaNomina = $categoriaNomina;
        $this->subnominaId = $subnomina_id;
        $this->IdAgenda = $IdAgenda;
        $this->categoriaAgenda = $categoriaAgenda; 
        $this->stringArchivo .= 'Fila;Indice;Titulo;Valor;Nulo;Tipo Dato;Matriz;Observacion' . PHP_EOL;

        //RRG: Optimizaciones importación 02/12/2025
        // --- NUEVO: precalcular SLA una vez por importación ---
        if (!empty($this->fechaEntrega) && $this->plazoSla > 0) {
            $this->diasSla   = Fechas::getDiasHabiles($this->periodoForm, $this->fechaEntrega, $this->feriados);
            $this->slaEstado = ($this->diasSla <= $this->plazoSla) ? 'cumple' : 'no cumple';
        }

        //RRG: Optimizaciones importación 02/12/2025
        // --- NUEVO: cachear el tipo de bitácora para no consultarlo por fila ---
        $this->bitacoraTipo = BitacoraTipo::where('clasificacion', '=', 'proceso')
            ->where('descripcion', '=', 'carga-detalle')
            ->where('cobro_id', '=', $this->cobroId)
            ->first();

        $subnomina = Subnomina::find($subnomina_id);
        $periodoSubnomina = $subnomina->periodo;

        $this->ufPeriodoAnterior = date("Y-m", strtotime($periodoSubnomina . "-1 months"));
        $this->ufPeriodoActual = date("Y-m",  strtotime($periodoSubnomina . "0 months"));
        $this->ufPeriodoSiguiente = date("Y-m",  strtotime($periodoSubnomina . "+1 months"));
        $this->ufPeriodoUltimoDia = date('t', strtotime($periodoSubnomina));
        $ultimoDiaPeriodoSiguiente = date('t', strtotime($this->ufPeriodoSiguiente."-01"));

        //Declaro matrices para tratamiento de validaciones
        $matrizValidacion = array();
        $fechaini = $this->ufPeriodoAnterior . "-01";
        $fechaini = date('Y-m-d', strtotime($fechaini . ' -180 day'));
        $fechafin = $this->ufPeriodoSiguiente . "-" . $ultimoDiaPeriodoSiguiente;
        
        //Obtiene las columnas definidas con valores Fijos
        $this->columnaFijos = ColumnaNomina::getColumnaNominaActivoValorFijo($cobro_id, "entrada");
        $this->columnaAutos = ColumnaNomina::getColumnaNominaActivoAutoIncrementar($cobro_id, "entrada");
        $this->columnaActualizarIndices =  ColumnaNomina::getColumnaNominaActivoActualizarIndice($cobro_id, "entrada", "deudas", ["actualizar-indice"]);

        $columnas = ColumnaNomina::getColunaNominaActivo($cobro_id, "entrada");
        $ufsSelects = Indicadore::where("codigo", "=", "uf")->where("fecha", ">=", $fechaini)->where("fecha", "<=", $fechafin)->get();

        foreach($ufsSelects as $ufSelect)
        {
            $fecha = \Carbon\Carbon::parse($ufSelect->fecha)->format("Y-m-d");
            $this->ufs[$fecha] = round($ufSelect->valor, 2);
        }

        //Genero el relleno de la matriz que contiene los datos de la configuración de los campos
        foreach($columnas as $columna)
        {
            $matrizValidacion[$columna->indice]['indice'] = $columna->indice;
            $matrizValidacion[$columna->indice]['titulo'] = $columna->titulo;
            $matrizValidacion[$columna->indice]['formato'] = $columna->formato;
            $matrizValidacion[$columna->indice]['origen'] = $columna->origen;
            $matrizValidacion[$columna->indice]['valor_fijo'] = $columna->valor_fijo;
            $matrizValidacion[$columna->indice]['ancho'] = $columna->ancho;
            $matrizValidacion[$columna->indice]['grilla'] = $columna->grilla;
            $matrizValidacion[$columna->indice]['key'] = $columna->key;
            $matrizValidacion[$columna->indice]['nombre'] = $columna->nombre;
            $matrizValidacion[$columna->indice]['tipo_dato'] = $columna->tipo_dato;
            $matrizValidacion[$columna->indice]['nulo'] = $columna->nulo;
            $matrizValidacion[$columna->indice]['esnulo'] = $columna->esnulo;
            $matrizValidacion[$columna->indice]['largo'] = $columna->largo;
            $matrizValidacion[$columna->indice]['matriz'] = $columna->matriz;
            $matrizValidacion[$columna->indice]['valor_matriz'] = $columna->valor_matriz;
            $matrizValidacion[$columna->indice]['formateo_entrada'] = $columna->formateo_entrada;
            $matrizValidacion[$columna->indice]['formateo_salida'] = $columna->formateo_salida;
            $matrizValidacion[$columna->indice]['formateo_matriz'] = $columna->formateo_matriz;
        }

        $this->matrizValidacion = $matrizValidacion;

        for($i = 1 ; $i <= 1000 ; $i++)
        {
            $fracciones[] = $i * 1000;
        }

        $this->fracciones = $fracciones;

        $auxiliares = Auxiliar::where("auxiliaresable_id", "=", $cobro_id)->where("estado_id", "=", 1)->where("grupo", "=", "entrada")->get();

        foreach($auxiliares as $auxiliar)
        {
            $auxiliarKey = $auxiliar->key;
            $auxiliarValor1 = $auxiliar->valor_1;
            $auxiliarValor2 = $auxiliar->valor_2;
            $auxiliarValor3 = $auxiliar->valor_3;
            $auxiliarValor4 = $auxiliar->valor_4;
            $this->matrizAuxiliares["$auxiliarKey"]['valor_1'] = $auxiliarValor1;
            $this->matrizAuxiliares["$auxiliarKey"]['valor_2'] = $auxiliarValor2;
            $this->matrizAuxiliares["$auxiliarKey"]['valor_3'] = $auxiliarValor3;
            $this->matrizAuxiliares["$auxiliarKey"]['valor_4'] = $auxiliarValor4;
        }
    }

    /**
     * Dejamos en $insert solo las columnas que realmente existen / se usan en Deuda.
     * Así evitamos errores tipo "Unknown column.
     */
    protected function filtrarCamposDeuda(array $insert): array
    {
        if(self::$deudaAllowedCols === null)
        {
            $model = new Deuda();

            // columnas que el modelo considera "fillable"
            $cols = $model->getFillable();

            // añadimos timestamps por si no están en fillable pero la tabla los tiene
            $cols[] = 'created_at';
            $cols[] = 'updated_at';

            // mapa para intersectar rápido
            self::$deudaAllowedCols = array_fill_keys($cols, true);
        }

        return array_intersect_key($insert, self::$deudaAllowedCols);
    }

    public function collection(Collection $filas): void
    {
    
        // --- Conteo simple del chunk y timer ---
        $__filasCount = $filas->count();          // Collection de Laravel, siempre contable
        $__t0_chunk   = microtime(true);
        // --- fin conteo ---

        // === OPTIMIZACIÓN WHEREIN POR CHUNK (prefetch de keys) ===
        $__matriz = $this->matrizValidacion; // matriz ya existente
        $__keysCandidatas = [];

        foreach($filas as $__r => $__row)
        {
            
            $__keyParts = [];

            foreach($__row as $__i => $__valor)
            {
                $__indice = $__i + 1;
                if (!isset($__matriz[$__indice]))
                {
                    continue; 
                }

                $__EsKey = $__matriz[$__indice]['es_key'] ?? 'no';
                
                if($__EsKey === 'si')
                {
                    $__keyParts[] = (string)$__valor;
                }
            }

            if(!empty($__keyParts))
            {
                $__keysCandidatas[] = implode('-', $__keyParts);
            }
        }

        $__keysCandidatas = array_values(array_unique(array_filter($__keysCandidatas, fn($v) => $v !== '' && $v !== null)));

        $__lookupExiste = [];
        if(!empty($__keysCandidatas))
        {
            $__yaExisten = Deuda::whereIn('deudas.key', $__keysCandidatas)->pluck('key')->toArray();
            if(!empty($__yaExisten))
            {
                $__lookupExiste = array_fill_keys($__yaExisten, true);
            }
        }

        $__t1_prefetch = microtime(true);
        $__ms_prefetch = number_format((($__t1_prefetch - $__t0_chunk) * 1000), 2, ',', '.');
        AgendaProceso::updateAgenda($this->IdAgenda, 16, "[Import] Prefetch keys (whereIn) en {$__ms_prefetch} ms · keys=" . number_format(count($__keysCandidatas), 0, ',', '.'), 'importacion', $this->categoriaAgenda);
        // === FIN OPTIMIZACIÓN WHEREIN POR CHUNK ===

        $f = 1;

        // === CONFIGURACIÓN BATCH INSERT (UNA SOLA VEZ POR CHUNK) ===
        // OJO: estas variables se definen SIEMPRE para evitar "Undefined variable"
        $__usarBatchInsert = true;                 // pon en false si quieres desactivar batch
        $__batchSize       = 1000;                 // tamaño del sub-lote (500–2000 recomendado)
        $__batchBuffer     = [];                   // aquí acumulamos las filas nuevas (no existentes)
        $__nowTs           = \Carbon\Carbon::now(); // timestamp base para created_at / updated_at
        // ===========================================================

        foreach($filas as $r => $row)
        {

            $f = ($r+1);
            $this->rows++;
            $this->AutoIncrementar++;

            if(in_array($this->rows, $this->fracciones))
            {
                $msj = 'Inicia lectura de los datos del archivo Excel, filas leidas: ' . number_format($this->rows, 0, ',', '.');
                AgendaProceso::updateAgenda($this->IdAgenda, 16, $msj, 'importacion', $this->categoriaAgenda);
            }

            $msj = NULL;
            $e = 0;
            $insert = [];
            $errorFila = false;
            $matrizValidacion = $this->matrizValidacion;
            $key = NULL;
            $errorDeFila = 0;

            //Iteración de columnas
            foreach($row as $i => $valor)
            {

                $limpiarCaracteres = [];
                $reemplazarCaracteres = [];
                $indice = $i+1;
                $existeIndice = array_key_exists($indice, $matrizValidacion);

                if($existeIndice)
                {

                    $TipoDato = $matrizValidacion[$indice]['tipo_dato'];
                    $MatrizDato = $matrizValidacion[$indice]['matriz'];
                    $Nulo = $matrizValidacion[$indice]['nulo'];
                    $EsNulo = $matrizValidacion[$indice]['esnulo'];
                    $NombreCampo = $matrizValidacion[$indice]['nombre'];
                    $TituloCampo = $matrizValidacion[$indice]['titulo'];
                    $EsKey = $matrizValidacion[$indice]['key'];
                    $FormateoEntrada = $matrizValidacion[$indice]['formateo_entrada'];
                    $LargoCampo = $matrizValidacion[$indice]['largo'];
                    $ValorFijo = $matrizValidacion[$indice]['valor_fijo'];
                    $ValorMatriz = $matrizValidacion[$indice]['valor_matriz'];
                    $Formato = $matrizValidacion[$indice]['formato'];
                    $Reemplazos = explode(":", $Formato);                    
                    foreach($Reemplazos as $r => $Reemplazo)
                    {
                        array_push($limpiarCaracteres, trim($Reemplazo));
                        array_push($reemplazarCaracteres, "");
                    }

                    $valor = str_replace($limpiarCaracteres, $reemplazarCaracteres, strtolower(trim($valor)));
                    $resp = ValidaInput::Valida($valor, $TipoDato, $LargoCampo, $MatrizDato, $EsNulo, $NombreCampo, $TituloCampo, $FormateoEntrada);
                    $val = $resp['estado'];
                    $valMensaje = $resp['mensaje'];

                    if( $NombreCampo == 'total' || $NombreCampo == 'SUM(total)')
                    {
                        $total = $valor;
                    }

                    //Se completa la matriz de errores para mostrar
                    if( $val == false)
                    {
                        $this->stringArchivo .= $this->filaRecorrida.';'.$indice.';'.$TituloCampo.';'.$valor.';'.$EsNulo.';'.$TipoDato.';'.$MatrizDato.';'.$valMensaje.PHP_EOL;
                        $errorDeFila++;
                        $this->errores[$e]['fila'] = $f;
                        $this->errores[$e]['indice'] = $indice;
                        $this->errores[$e]['titulo'] = $TituloCampo;
                        $this->errores[$e]['valor'] =$valor;
                        $this->errores[$e]['nulo'] = $Nulo;
                        $this->errores[$e]['tipo_dato'] = $TipoDato;
                        $this->errores[$e]['matriz'] = $MatrizDato;
                        $errorFila = true;
                        $e++;
                    }

                    //Construcción del Key para hacer único el registro
                    if( $EsKey == 'si')
                    {
                        $key .= $valor.'-';
                    }

                    //if( ($Nulo == 'si' && empty($valor) && $valor != 0) || ($Nulo == 'si' && $valor == '') )
                    //{
                    
                    //    Log::info('A: ' . $NombreCampo . ' => ' . $valor);
                    //    $insert[$NombreCampo] = NULL;
                    
                    //}else
                    //{

                    if( $TipoDato == 'fecha')
                    {

                        $insert[$NombreCampo] = TipoDato::fecha($valor, $FormateoEntrada, $LargoCampo, $ValorMatriz);

                    }elseif( $TipoDato == 'rut')
                    {

                        $r = TipoDato::rut($valor, $FormateoEntrada, $LargoCampo);
                        $insert[$NombreCampo] = $r;

                        if($NombreCampo == 'rut')
                        {
                        
                            $dv = Rut::calcularDigitoVerificador($r);
                            $insert['dv'] = $dv;
                            $rut = $r;
                        
                        }elseif($NombreCampo == 'rut_2')
                        {
                        
                            $dv_2 = Rut::calcularDigitoVerificador($r);
                            $insert['dv_2'] =  $dv_2;
                            $rut_2 = $r;
                        
                        }elseif($NombreCampo == 'rut_3')
                        {

                            $dv_3 = Rut::calcularDigitoVerificador($r);
                            $insert['dv_3'] =  $dv_3;
                            $rut_3 = $r;

                        }

                    }elseif( $TipoDato == 'texto')
                    {

                        if($NombreCampo == 'nombres' && $FormateoEntrada == 'Separar-Nombre')
                        {
                            
                            $NombreApellidos = TipoDato::textoSepararNombre($valor, $FormateoEntrada, $LargoCampo);
                            $insert['nombres'] = $NombreApellidos['nombre'];
                            $insert['apellidos_1'] = $NombreApellidos['apellido_pat'];
                            $insert['apellidos_2'] = $NombreApellidos['apellido_mat'];

                        }elseif($NombreCampo == 'nombres_3' && $FormateoEntrada == 'Separar-Nombre')
                        {

                            $NombreApellidos = TipoDato::textoSepararNombre($valor, $FormateoEntrada, $LargoCampo);
                            $insert['nombres_3'] = $NombreApellidos['nombre'];
                            $insert['apellidos_p_3'] = $NombreApellidos['apellido_pat'];
                            $insert['apellidos_m_3'] = $NombreApellidos['apellido_mat']; 

                        }elseif($NombreCampo == 'nombres' && $FormateoEntrada == 'Separar-Nombre-Inverso')
                        {

                            $NombreApellidos = TipoDato::textoSepararNombreInverso($valor, $FormateoEntrada, $LargoCampo);
                            $insert['nombres'] = $NombreApellidos['nombre'];
                            $insert['apellidos_1'] = $NombreApellidos['apellido_pat'];
                            $insert['apellidos_2'] = $NombreApellidos['apellido_mat'];

                        }elseif($NombreCampo == 'nombres_3' && $FormateoEntrada == 'Separar-Nombre-Inverso')
                        {

                            $NombreApellidos = TipoDato::textoSepararNombreInverso($valor, $FormateoEntrada, $LargoCampo);
                            $insert['nombres_3'] = $NombreApellidos['nombre'];
                            $insert['apellidos_p_3'] = $NombreApellidos['apellido_pat'];
                            $insert['apellidos_m_3'] = $NombreApellidos['apellido_mat'];  

                        }else
                        {
                            $insert[$NombreCampo] = TipoDato::texto($valor, $FormateoEntrada, $LargoCampo);
                        }

                    }elseif( $TipoDato == 'numero')
                    {

                        $insert[$NombreCampo] = TipoDato::numero($valor, $FormateoEntrada, $LargoCampo, $ValorFijo, $this->ufs);

                    }elseif( $TipoDato == 'decimal')
                    {

                        $insert[$NombreCampo] = TipoDato::decimal($valor, $FormateoEntrada, $LargoCampo, $ValorFijo, $this->ufs);

                    }elseif( ($TipoDato == 'numero' || $TipoDato == 'texto' || $TipoDato == 'decimal') && ($FormateoEntrada == 'AutoIncremento'))
                    {

                        $insert[$NombreCampo] = $this->AutoIncrementar;                            

                    }else
                    {
                        $insert[$NombreCampo] = $valor;
                    }
                    //}
                            
                }//Fin existe indice de columna
            
            }

            //póliza es un valor necesario, si no esta definida en el array, se autorrellena con el rut
            $existePoliza = array_key_exists("poliza", $insert);
            if(!$existePoliza)
            {
                if(!empty($rut)){
                    $insert['poliza'] = $rut;
                }elseif(!empty($rut_2)){
                    $insert['poliza'] = $rut_2;
                }
            }

            $existeRut = array_key_exists("rut", $insert);
            if(!$existeRut)
            {
                if(!empty($rut_2)){
                    $rut = $rut_2;
                    $insert['rut'] = $rut_2;
                    $insert['dv'] = $dv_2;
                }elseif(!empty($rut_3)){
                    $rut = $rut_3;
                    $insert['rut'] = $rut_3;
                    $insert['dv'] = $dv_3;
                }
            }

            $existeUserId = array_key_exists("user_id", $insert);
            if(!$existeUserId)
            {
                $insert['user_id'] = $this->userId;
            }

            $existeEstadoId = array_key_exists("estado_id", $insert);
            if(!$existeEstadoId)
            {
                $insert['estado_id'] = $this->estadoId;
            }

            $key .= $this->periodo .'-';
            $key .= $this->cobroId .'-';
            $key .= $this->empresaId;

            $insert = array_replace($insert, ['key' => $key]);
            $existePeriodo = array_key_exists('periodo', $matrizValidacion);
            if( !$existePeriodo )
            {
                $insert['periodo'] = $this->periodoForm;
            }

            // RRG: Optimizaciones importación 02/12/2025
            //usar SLA precalculado dentro de collection()
            /*if( $this->plazoSla > 0 )
            {
                $dias =  Fechas::getDiasHabiles($this->periodoForm, $this->fechaEntrega, $this->feriados);
                $insert['fecha_respuesta'] = $this->fechaEntrega;
                $insert['sla'] = $dias;
                $insert['sla_estado'] = ($dias <= $this->plazoSla) ? "cumple" : "no cumple";
            }*/
            if ($this->plazoSla > 0 && !empty($this->fechaEntrega) && $this->diasSla !== null)
            {
                $insert['fecha_respuesta'] = $this->fechaEntrega;
                $insert['sla']             = $this->diasSla;
                $insert['sla_estado']      = $this->slaEstado;
            }
            
            //RRG: Mejora performance lectura excel 01/12/2025
            //if( !empty($rut) )
            //{
            //    $cliente = Cliente::where('rut', '=', $rut)->select('id')->first();
            //}
            $clienteId = null;
            if(!empty($rut))
            {
                // si ya lo buscamos antes, usamos la cache
                if (array_key_exists($rut, $this->clienteCache))
                {
                    $clienteId = $this->clienteCache[$rut];
                }else
                {
                    $cliente = Cliente::where('rut', '=', $rut)->select('id')->first();
                    $clienteId = $cliente ? $cliente->id : null;
                    $this->clienteCache[$rut] = $clienteId;
                }
            }

            if( empty($rut) )
            {
                $rut = NULL;
            }

            if( empty($rut_2) )
            {
                $rut_2 = NULL;
            }

            if( empty($rut_3) )
            {
                $rut_3 =NULL;
            }

            $insert['categoria'] = $this->categoriaNomina;
            $insert['subnomina_id'] = $this->subnominaId;
            $insert['cobro_id'] = $this->cobroId;
            $insert['empresa_id'] = $this->empresaId;
            //RRG: Mejora performance lectura excel 02/12/2025
            //Usar siempre el ID ya resuelto (cacheado o consultado)
            //$insert['cliente_id'] = (empty($cliente->id)) ? NULL : $cliente->id;
            $insert['cliente_id']   = $clienteId ?? null;

            foreach($this->columnaAutos as $columnaAuto)
            {
                $NombreCampo = $columnaAuto->nombre;
                $TipoDato = $columnaAuto->tipo_dato;
                $Nulo = $columnaAuto->nulo;
                $LargoCampo = $columnaAuto->largo;
                $FormateoEntrada = $columnaAuto->formateo_entrada;

                $existeNombreCampo = array_key_exists($NombreCampo, $insert);
                if(!$existeNombreCampo)
                {
                    if( ($TipoDato == 'numero' || $TipoDato == 'texto' || $TipoDato == 'decimal') && ($FormateoEntrada == 'AutoIncremento'))
                    {
                        $insert[$NombreCampo] = $this->AutoIncrementar; 
                    }
                }
            }

            foreach($this->columnaFijos as $columnaFijo)
            {
                $ValorFijo = $columnaFijo->valor_fijo;
                $NombreCampo = $columnaFijo->nombre;

                $insert[$NombreCampo] = trim($ValorFijo); 

            }

            //Ejemplo: 5:1=25212121,2=121112121
            foreach($this->columnaActualizarIndices as $columnaActualizarIndice)
            {
                $matrizActInd = [];
                $NombreCampo = $columnaActualizarIndice->nombre;
                $ValorMatriz = $columnaActualizarIndice->valor_matriz;
                $TipoDato = $columnaActualizarIndice->tipo_dato;
                $EsNulo = $columnaActualizarIndice->esnulo;
                $TituloCampo = $columnaActualizarIndice->titulo;
                $FormateoEntrada = $columnaActualizarIndice->formateo_entrada;

                if($FormateoEntrada == 'ConvertirUF')
                {
                    list($indi, $diaUF, $decimales, $bruto, $origenfactor, $factor, $indiceNomina, $indiceAuxiliar) = explode(":", $ValorMatriz);
                    $indi = trim($indi)-1;
                    $indiceNomina = trim($indiceNomina)-1;
                    $diaUF = str_pad(abs($diaUF), 2, "0", STR_PAD_LEFT);
                    $bruto = strtolower($bruto);

                    if($origenfactor == 'factor')
                    {
                        
                        $factor = $factor;

                    }elseif($origenfactor == 'auxiliar')
                    {
                        $indiceValor = $row[$indiceNomina];
                        
                        $existeKey = array_key_exists($indiceValor, $this->matrizAuxiliares);

                        if($existeKey)
                        {
                            $factor = (int)$this->matrizAuxiliares["$indiceValor"]["$indiceAuxiliar"];
                        }else
                        {

                            $insert[$NombreCampo] = NULL;
                            $valMensaje = 'Valor indice ' . $indiceValor . ' no existe en la matriz Auxiliar.';
                            $this->stringArchivo .= $this->filaRecorrida.';'.$indice.';'.$TituloCampo.';'. $indiceValor.';'.$EsNulo.';'.$TipoDato.';'.$ValorMatriz.';'.$valMensaje.PHP_EOL;
                            $errorDeFila++;
                            $this->errores[$e]['fila'] = $f;
                            $this->errores[$e]['indice'] = $indice;
                            $this->errores[$e]['titulo'] = $TituloCampo;
                            $this->errores[$e]['valor'] =$valor;
                            $this->errores[$e]['nulo'] = $Nulo;
                            $this->errores[$e]['tipo_dato'] = $TipoDato;
                            $this->errores[$e]['matriz'] = $MatrizDato;
                            $errorFila = true;
                            $e++;   
                        
                            continue;
                        }

                    }

                    if( (is_numeric($diaUF) == true) && (($diaUF*1) > 0))
                    {
                        $fecha = $this->ufPeriodoActual ."-" . $diaUF;
                    
                    }elseif((is_numeric($diaUF) == true) && (($diaUF*1) < 0))
                    {
                        $fecha = $this->ufPeriodoAnterior ."-" . $diaUF;

                    }elseif((is_numeric($diaUF) == true) && (($diaUF*1) == 0))
                    {
                        $fecha = $this->ufPeriodoActual ."-" . date("d");

                    }elseif(strtolower($diaUF) == "d30")
                    {
                        $fecha = $this->ufPeriodoActual ."-" . $this->ufPeriodoUltimoDia;                        
                        
                    }

                    if(strtolower($bruto) == 'si')
                    {
                        $valorBruto = $row[$indi];

                        if(is_numeric($valorBruto))
                        {

                            $valorBrutoFraccion = $valorBruto*($factor/100);
                            $valorNetoFraccion = $valorBrutoFraccion/1.19;
                            $valorIVA = $valorBrutoFraccion - $valorNetoFraccion;
                            $valorNeto = $valorBruto - $valorIVA;

                        }else
                        {

                            $insert[$NombreCampo] = NULL;
                            $valMensaje = 'Valor no es un número.';
                            $this->stringArchivo .= $this->filaRecorrida.';'.$indice.';'.$TituloCampo.';'. $valorBruto.';'.$EsNulo.';'.$TipoDato.';'.$ValorMatriz.';'.$valMensaje.PHP_EOL;
                            $errorDeFila++;
                            $this->errores[$e]['fila'] = $f;
                            $this->errores[$e]['indice'] = $indice;
                            $this->errores[$e]['titulo'] = $TituloCampo;
                            $this->errores[$e]['valor'] =$valor;
                            $this->errores[$e]['nulo'] = $Nulo;
                            $this->errores[$e]['tipo_dato'] = $TipoDato;
                            $this->errores[$e]['matriz'] = $MatrizDato;
                            $errorFila = true;
                            $e++;   
                        
                        }
                    }else
                    {
                        $valorNeto = $row[$indi];
                    }

                    $valorUF = $this->ufs[$fecha];
                    $insert[$NombreCampo] = round($valorNeto / $valorUF, $decimales); 

                }elseif($FormateoEntrada == 'ConvertirUFFecha')
                {
                    [$indiceColumnaValor, $indiceColumnaFecha, $decimales] = explode(":", $ValorMatriz);
                    $indiceValor = (!empty($indiceColumnaValor) && is_numeric($indiceColumnaValor)) ? $row[$indiceColumnaValor-1] : NULL;                    
                    $fecha = (!empty($indiceColumnaFecha) && is_numeric($indiceColumnaFecha)) ? $row[$indiceColumnaFecha-1] : NULL;
                    
                    if(!empty($fecha))
                    {
                        $fechaReeal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fecha);
                        $fecha = \Carbon\Carbon::parse($fechaReeal)->format("Y-m-d");
                    }

                    $valorUF = (!empty($fecha) && array_key_exists($fecha, $this->ufs)) ? $this->ufs[$fecha] : NULL;

                    echo "indiceValor: $indiceValor, fecha: $fecha, valorUF: $valorUF\n";

                    if(!empty($valorUF))
                    {
                        $insert[$NombreCampo] = round($indiceValor / $valorUF, $decimales);                        
                    
                    }else{

                        $insert[$NombreCampo] = NULL;
                    }

                }elseif($FormateoEntrada == 'CalcularFecha')
                {
                    [$indiceColumnaFechaInicial, $sumar, $queSumar] = explode(":", $ValorMatriz);

                    $indiceValor = (!empty($indiceColumnaFechaInicial) && is_numeric($indiceColumnaFechaInicial)) ? $row[$indiceColumnaFechaInicial-1] : NULL;                    
                    $sumar = (!empty($sumar) && is_numeric($sumar)) ? (int) $sumar : 0;

                    if(!empty($indiceValor))
                    {
                        $fechaReeal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($indiceValor);

                        if($queSumar === "dias")
                        {
                            $insert[$NombreCampo] = Carbon::parse($fechaReeal)->addDays($sumar);                            
                        
                        }elseif($queSumar === "meses")
                        {
                            $insert[$NombreCampo] = Carbon::parse($fechaReeal)->addMonths($sumar);
                        
                        }elseif($queSumar === "años")
                        {
                            $insert[$NombreCampo] = Carbon::parse($fechaReeal)->addYears($sumar);
                        }
                    
                    }else{

                        $insert[$NombreCampo] = NULL;
                    }
                                        
                }elseif($FormateoEntrada == 'ConvertirCLP')
                {

                    list($indi, $diaUF, $decimales) = explode(":", $ValorMatriz);
                    $indi = trim($indi)-1;
                    $diaUF = str_pad(abs($diaUF), 2, "0", STR_PAD_LEFT);

                    if( (is_numeric($diaUF) == true) && (($diaUF*1) > 0))
                    {
                        $fecha = $this->ufPeriodoActual ."-" . $diaUF;
                    
                    }elseif((is_numeric($diaUF) == true) && (($diaUF*1) < 0))
                    {
                        $fecha = $this->ufPeriodoAnterior ."-" . $diaUF;

                    }elseif((is_numeric($diaUF) == true) && (($diaUF*1) == 0))
                    {
                        $fecha = $this->ufPeriodoActual ."-" . date("d");

                    }elseif(strtolower($diaUF) == "d30")
                    {
                        $fecha = $this->ufPeriodoActual ."-" . $this->ufPeriodoUltimoDia;                        
                        
                    }

                    $catidadUF = $row[$indi];
                    $valorUF = $this->ufs[$fecha];
                    $clp = round($catidadUF * $valorUF, $decimales);
                    Log::info($NombreCampo .' => ' . $valorUF . ' => ' . $catidadUF . ' => ' . $clp);
                    $insert[$NombreCampo] = $clp; 

                }elseif($FormateoEntrada == 'MatrizReemplazo')
                {
                    list($indi, $valores) = explode(":", $ValorMatriz);
                    $indi = trim($indi)-1;
                    //5 , 1=25212121,2=121112121
                    $listas = explode(",", trim($valores));

                    foreach($listas as $lista)
                    {
                        list($ind, $value) = explode("=", trim($lista));
                        $matrizActInd[trim($ind)] = trim($value);
                    }
                    //5:1=25212121,2=121112121
                    $NombreCampo = $columnaActualizarIndice->nombre;
                    $existeIndice = array_key_exists($row[$indi], $matrizActInd);
                    if($existeIndice)
                    {
                        $insert[$NombreCampo] = trim($matrizActInd[$row[$indi]]); 
                    }else
                    {
                        $insert[$NombreCampo] = NULL;
                        $valMensaje = 'Valor indice ' . $row[$indi] . ' no existe en la matriz de configuración.';
                        $this->stringArchivo .= $this->filaRecorrida.';'.$indice.';'.$TituloCampo.';'.$row[$indi].';'.$EsNulo.';'.$TipoDato.';'.$ValorMatriz.';'.$valMensaje.PHP_EOL;
                        $errorDeFila++;
                        $this->errores[$e]['fila'] = $f;
                        $this->errores[$e]['indice'] = $indice;
                        $this->errores[$e]['titulo'] = $TituloCampo;
                        $this->errores[$e]['valor'] =$valor;
                        $this->errores[$e]['nulo'] = $Nulo;
                        $this->errores[$e]['tipo_dato'] = $TipoDato;
                        $this->errores[$e]['matriz'] = $MatrizDato;
                        $errorFila = true;
                        $e++;                    
                    }
                }elseif($FormateoEntrada == 'Concatenar')
                {

                    $matrizSeparadores = ["espacio" => " ", "coma" => ",", "coma-espacio" => ", ", "ninguno" => ""];
                    $matrizIndices = [];
                    list($_indices, $_stringSeparador) = explode(":", $ValorMatriz);
                    $matrizIndices = explode(",", $_indices);

                    $separador = $matrizSeparadores[$_stringSeparador];
                    $nuevoString = NULL;

                    foreach($matrizIndices as $k => $_indice)
                    {
                        $indiceFinal = (int)($_indice-1);
                        $nuevoString .= ($k == 0) ? "" : $separador;
                        if($TipoDato == 'numero')
                        {
                            $nuevoString .= (int)trim($row[$indiceFinal]);
                        }else
                        {
                            $nuevoString .= trim($row[$indiceFinal]);
                        }
                    }

                    if($TipoDato == 'numero')
                    {
                        $insert[$NombreCampo] = (int)(trim($nuevoString));                        
                    }else
                    {
                        $insert[$NombreCampo] = strtolower(trim($nuevoString));
                    }

                }elseif($FormateoEntrada == 'SepararDatos')
                {

                    list($_indiceColumna, $_indice, $_stringSeparador, $valorDefault) = explode(":", $ValorMatriz);
                    $indiceColumna = (int)($_indiceColumna-1);
                    $indiceFinal = (int)($_indice-1);

                    if(!empty($row[$indiceColumna]))
                    {
                        $nuevaMatriz = explode($_stringSeparador, $row[$indiceColumna]);
                        $insert[$NombreCampo] = strtolower(trim($nuevaMatriz[$indiceFinal]));
                    }else
                    {
                        $insert[$NombreCampo] = $valorDefault;
                    }
                }elseif($FormateoEntrada == 'DiasEntreFechas')
                {

                    list($_indiceCampo1, $_FormatoCampo1, $_indiceCampo2, $_FormatoCampo2) = explode(":", $ValorMatriz);
                    $indiceCampo1 = (int)($_indiceCampo1-1);
                    $indiceCampo2 = (int)($_indiceCampo2-1);

                    if(!empty($row[$indiceCampo1]) && !empty($row[$indiceCampo2]))
                    {

                        $fecha1 = TipoDato::fecha($row[$indiceCampo1], $_FormatoCampo1, NULL, NULL);
                        $fecha2 = TipoDato::fecha($row[$indiceCampo2], $_FormatoCampo2, NULL, NULL);
                        $fecha11 = \Carbon\Carbon::parse($fecha1);
                        $fecha22 = \Carbon\Carbon::parse($fecha2);
                        $diasDiferencia = $fecha11->diffInDays($fecha22);

                        $insert[$NombreCampo] = $diasDiferencia + 1;

                    }else
                    {
                        $insert[$NombreCampo] = NULL;
                    }
                }elseif($FormateoEntrada == 'FuncionSI')
                {
                    //IndiceColumnaEvaluar:
                    $ValorMatriz = "5:>:0:alta:baja";
                    list($_indice, $_operador, $_valorComparacion, $_valorTrue, $_valorFalse) = explode(":", $ValorMatriz);
                    $_indice = (int)($_indice-1);
                    $_valorFinal = NULL;

                    if(!empty($row[$_indice]))
                    {
                        if($_operador == "=")
                        {
                            $_valorFinal = ($row[$_indice] == $_valorComparacion) ? $_valorTrue : $_valorFalse;
                        }elseif($_operador == ">")
                        {
                            $_valorFinal = ($row[$_indice] > $_valorComparacion) ? $_valorTrue : $_valorFalse;
                        }elseif($_operador == "<")
                        {
                            $_valorFinal = ($row[$_indice] < $_valorComparacion) ? $_valorTrue : $_valorFalse;
                        }elseif($_operador == "<=")
                        {
                            $_valorFinal = ($row[$_indice] <= $_valorComparacion) ? $_valorTrue : $_valorFalse;
                        }elseif($_operador == ">=")
                        {
                            $_valorFinal = ($row[$_indice] >= $_valorComparacion) ? $_valorTrue : $_valorFalse;                                                                                    
                        }
                        $insert[$NombreCampo] = $_valorFinal;
                    }else
                    {
                        $insert[$NombreCampo] = NULL;
                    }
                }

            }

            if ($errorFila == false) {
                try {
                    //$deudaExiste = Deuda::where('deudas.key', '=', $key)->exists();
                    // === OPTIMIZACIÓN WHEREIN POR CHUNK (uso de lookup) ===
                    $deudaExiste = isset($__lookupExiste[$key]);
                    // === FIN OPTIMIZACIÓN WHEREIN POR CHUNK ===    

                    if (!$deudaExiste && $this->accion == 'ejecutar') {

                        // 1) Si necesitas bitácora por fila → camino tradicional
                        if ($this->generaBitacora == 1) {

                            $deu = Deuda::create($insert);

                            if (!empty($deu)) {
                                $this->generaBitacora($rut, $rut_2, $rut_3, $deu->id);
                            }

                            $this->rowsGuardados++;

                        } else {



                            // 2) Camino optimizado: batch insert sin bitácora por fila

                            // 2.1) timestamps si la tabla los usa
                            $insert['created_at'] = $insert['created_at'] ?? $__nowTs;
                            $insert['updated_at'] = $insert['updated_at'] ?? $__nowTs;

                            // 2.2) IMPORTANTÍSIMO: dejar solo columnas válidas de Deuda
                            $insert = $this->filtrarCamposDeuda($insert);

                            // 2.3) agregar al buffer del lote
                            $__batchBuffer[] = $insert;

                            // 2.4) ¿se llenó el sub-lote? → insert masivo
                            if (count($__batchBuffer) >= $__batchSize)
                            {
                                DB::transaction(function () use (&$__batchBuffer)
                                {
                                    DB::table('deudas')->insert($__batchBuffer);
                                });

                                \App\Models\AgendaProceso::updateAgenda($this->IdAgenda, 16, "[Import] Batch insert ejecutado (" . number_format($__batchSize, 0, ',', '.') . " filas) ", 'importar-debito', $this->categoriaAgenda);

                                // limpiar lote
                                $__batchBuffer = [];
                            }

                            $this->rowsGuardados++;
                        }

                    } elseif (!$deudaExiste && $this->accion == 'validar') {

                        $this->rowsGuardados++;
                        $this->stringArchivo .= $this->filaRecorrida.';0;Validación;'.$rut.';;;;registro válido'.PHP_EOL;

                    } elseif ($deudaExiste && ($this->accion == 'ejecutar' || $this->accion == 'validar')) {

                        $this->stringArchivo .= $this->filaRecorrida.';0;Validación;'.$rut.';;;;registro repetido según la definición de Key'.PHP_EOL;
                    }

                } catch (\Exception $e) {
                    $msj = 'Excepción 1: '.$e->getMessage() . ' Línea: ' . $e->getLine();

                    // recortamos para no reventar la columna de agenda_procesos
                    $msj = mb_substr($msj, 0, 240);

                    Log::info($msj);
                    AgendaProceso::updateAgenda($this->IdAgenda, 17, $msj, 'error', $this->categoriaAgenda);
                }
            }

            $f++;
            if($this->filaRecorrida < $this->chunkSize())
            {
                $this->filaRecorrida++;
            }elseif($this->filaRecorrida == $this->chunkSize())
            {
                $this->filaRecorrida = $f;

            }elseif($this->filaRecorrida > $this->chunkSize())
            {
                $this->filaRecorrida = ((($this->chunk-1)*$this->chunkSize())+$f);                
            }
        }

        // === Flush final del batch (si quedó remanente) ===
        if ($__usarBatchInsert && !empty($__batchBuffer))
        {
            DB::transaction(function () use (&$__batchBuffer)
            {
                DB::table('deudas')->insert($__batchBuffer);
            });

            AgendaProceso::updateAgenda($this->IdAgenda, 16, "[Import] Batch insert final (" . number_format(count($__batchBuffer), 0, ',', '.') . " filas) ", 'importar-debito', $this->categoriaAgenda);

            $__batchBuffer = [];
        }
        // === fin flush ===

        $this->chunk++;

        // === MÉTRICAS DE CHUNK ===
        $__t2_fin_chunk = microtime(true);
        $__ms_total_chunk = number_format((($__t2_fin_chunk - $__t0_chunk) * 1000), 2, ',', '.');
        AgendaProceso::updateAgenda($this->IdAgenda, 16, "[Import] Chunk procesado en {$__ms_total_chunk} ms · filas=" . number_format(count($filas), 0, ',', '.'), 'importacion', $this->categoriaAgenda);
        // === FIN MÉTRICAS DE CHUNK ===
        
        //RRG: Mejoras lectura de archivos excel 01/12/2025
        unset($filas);
        gc_collect_cycles();
        
    }

    ////RRG: Mejora performance lectura excel 02/12/2025
    /*public function generaBitacora($rut, $rut2, $rut3, $deudaId)
    {
        if(!empty($rut)){
            $rut = $rut;
        }elseif(!empty($rut2)){
            $rut = $rut2;
        }elseif(!empty($rut3)){
            $rut = $rut3;            
        }
        $glosa = "Período: " . $this->periodoForm . " Rut: " . $rut;
        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "carga-detalle")->where("cobro_id", "=", $this->cobroId)->first();
            if(!empty($bitacoraTipo))
            {
                $datoBitacora = [
                    'bitacora_tipo_id' => $bitacoraTipo->id,
                    'categoria' => $bitacoraTipo->descripcion,
                    'fecha' => now(),
                    'glosa' => $glosa,
                    'parametro1' => $this->periodoForm,
                    'parametro2' => $rut,
                    'parametro3' => NULL,
                    'parametro4' => NULL,
                    'rut' => $rut,
                    'texto' => $glosa,
                    'clasificacion' => 'proceso',
                    'modulo' => 'deuda',
                    'modulo_id' => $deudaId,
                    'modulo_type' => 'App\Models\Deuda',
                    'cobro_id' => $this->cobroId,
                ];
                Bitacora::createBitacora($datoBitacora);
            }
    }*/
    function generaBitacora($rut, $rut2, $rut3, $deudaId)
    {
        if (!empty($rut)) {
            $rut = $rut;
        } elseif (!empty($rut2)) {
            $rut = $rut2;
        } elseif (!empty($rut3)) {
            $rut = $rut3;
        }

        // Si no tenemos un tipo de bitácora cacheado, no hacemos nada
        if (empty($this->bitacoraTipo)) {
            return;
        }

        $glosa = "Período: " . $this->periodoForm . " Rut: " . $rut;

        // Usamos el tipo cacheado en el constructor
        $bitacoraTipo = $this->bitacoraTipo;

        $datoBitacora = [
            'bitacora_tipo_id' => $bitacoraTipo->id,
            'categoria'        => $bitacoraTipo->descripcion,
            'fecha'            => now(),
            'glosa'            => $glosa,
            'parametro1'       => $this->periodoForm,
            'parametro2'       => $rut,
            'parametro3'       => null,
            'parametro4'       => null,
            'rut'              => $rut,
            'texto'            => $glosa,
            'clasificacion'    => 'proceso',
            'modulo'           => 'deuda',
            'modulo_id'        => $deudaId,
            'modulo_type'      => 'App\Models\Deuda',
            'cobro_id'         => $this->cobroId,
            'empresa_id'       => $this->empresaId,
        ];

        Bitacora::createBitacora($datoBitacora);
    }

    public function batchSize(): int
    {
        //RRG: Mejora performance lectura de excel 01/12/2025
        //return 1;
        return $this->batchSize;
    }
    
    public function chunkSize(): int
    {
        return $this->chunkSize;
    }

    public function startRow(): int
    {
        return 2;
    }

    public function getTotalRegistros()
    {
        return number_format($this->rows, 0, ',', '.');
    }

    public function getTotalRegistrosGuardados()
    {
        return number_format($this->rowsGuardados, 0, ',', '.');
    }
    
    public function getLogErrores()
    {
        $nombre_archivo = NULL;

        if(count($this->errores) > 0)
        {
            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Generando log de excepciones', 'log excepciones', $this->categoriaAgenda);

            $nombre_archivo = "Resultado_Validacion_".date("Ymd_His").".txt";
            $ruta = storage_path("app/public/".$nombre_archivo);
            
            file_put_contents($ruta, $this->stringArchivo);
            
            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Reporte '.$nombre_archivo.' generando', 'log excepciones', $this->categoriaAgenda);
        }

        return $nombre_archivo;
    }
}
