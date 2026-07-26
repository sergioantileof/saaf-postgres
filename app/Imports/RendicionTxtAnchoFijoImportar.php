<?php

namespace App\Imports;

use App\Class\TipoDato;
use App\Helpers\Fechas;
use App\Helpers\Rut;
use App\Helpers\ValidaInput;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\ColumnaNomina;
use App\Models\Rendicion;
use App\Models\RendicionRecaudador;
use App\Models\ColumnaInformeFiltro;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;

class RendicionTxtAnchoFijoImportar
{
    public $delimitador;
    public $rutaDescarga;
    public $totalRegistros;
    public $cobroId;
    public $userId;
    public $estadoId;
    public $rendicionEncabezadoId;
    public $periodo;
    public $periodoForm;
    public $fechaEntrega;
    public $feriados;
    public $plazoSla;
    public $categoriaNomina;
    public $filaInicio;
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
    public $AutoIncrementar = 0;
    private $rows = 0;
    private $rowsGuardados = 0;
    public $stringArchivo;
    public $generaBitacora;
    public $accion;
    public $rendicionRecaudadorId;
    public $rendicionRecaudadorDatos;
    public $filtros;

    public int $empresaId;

    public function __construct($delimitador, $rutaDescarga, $cobroId, $rendicionEncabezadoId, $estadoId, $userId, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $fila_inicio, $categoriaAgenda, $accion, $generaBitacora, $rendicionRecaudadorId)
    {
        $this->rendicionRecaudadorId = $rendicionRecaudadorId;
        $this->generaBitacora = $generaBitacora;
        $this->accion = $accion;
        $this->delimitador = $delimitador;
        $this->rutaDescarga = $rutaDescarga;
        $this->cobroId = $cobroId;
        $this->rendicionEncabezadoId = $rendicionEncabezadoId;
        //$this->estadoId = $estadoId;
        $this->estadoId = 4;//Pendiente
        $this->userId = $userId;
        $this->limpiarCaracteres = ["/", "-", "'", "´"];
        $this->reemplazarCaracteres = ["", "", "", ""];
        $this->periodo = $periodo;
        $this->plazoSla = $plazo_sla;
        $this->periodoForm = $periodo;
        $this->fechaEntrega = $fecha_entrega;
        $this->feriados = Fechas::getFeriados();
        $this->categoriaNomina = $categoriaNomina;
        $this->filaInicio = $fila_inicio;
        $this->IdAgenda = $IdAgenda;
        $this->limpiarCaracteres = ["/", "-", "'", "´"];
        $this->reemplazarCaracteres = ["", "", "", ""];
        $this->categoriaAgenda = $categoriaAgenda; 
        $this->stringArchivo .= 'Fila;Indice;Titulo;Valor;Nulo;Tipo Dato;Matriz;Observacion' . PHP_EOL;
        //Declaro matrices para tratamiento de validaciones
        $matrizValidacion = array();

        $this->rendicionRecaudadorDatos = RendicionRecaudador::find($this->rendicionRecaudadorId);

        $this->empresaId = $this->rendicionRecaudadorDatos->empresa_id;

        $this->filtros = ColumnaInformeFiltro::getColumnaFiltrosRendiciones($this->rendicionRecaudadorId);

        //Obtiene las columnas definidas con valores Fijos
        $this->columnaFijos = ColumnaNomina::getColumnaNominaActivoValorFijo($this->cobroId, "rendicion", "rendiciones");
        $this->columnaAutos = ColumnaNomina::getColumnaNominaActivoAutoIncrementar($this->cobroId, "rendicion", "rendiciones");
        $columnas = ColumnaNomina::getColunaNominaActivo($this->rendicionRecaudadorId, "rendicion", ['base', 'actualizar'], "rendiciones");

        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Columnas dínamicas seleccionadas', 'importación rendición', $this->categoriaAgenda);

        //Genero el relleno de la matriz que contiene los datos de la configuración de los campos
        foreach($columnas as $columna)
        {
            $matrizValidacion[$columna->indice]['indice'] = $columna->indice;
            $matrizValidacion[$columna->indice]['titulo'] = $columna->titulo;
            $matrizValidacion[$columna->indice]['formato'] = $columna->formato;
            $matrizValidacion[$columna->indice]['origen'] = $columna->origen;
            $matrizValidacion[$columna->indice]['valor_fijo'] = $columna->valor_fijo;
            $matrizValidacion[$columna->indice]['inicio'] = $columna->inicio;
            $matrizValidacion[$columna->indice]['ancho'] = $columna->ancho;
            $matrizValidacion[$columna->indice]['grilla'] = $columna->grilla;
            $matrizValidacion[$columna->indice]['key'] = $columna->key;
            $matrizValidacion[$columna->indice]['key_cuadratura'] = $columna->key_cuadratura;
            $matrizValidacion[$columna->indice]['nombre'] = $columna->nombre;
            $matrizValidacion[$columna->indice]['tipo_dato'] = $columna->tipo_dato;
            $matrizValidacion[$columna->indice]['nulo'] = $columna->nulo;
            $matrizValidacion[$columna->indice]['esnulo'] = $columna->esnulo;
            $matrizValidacion[$columna->indice]['largo'] = $columna->largo;
            $matrizValidacion[$columna->indice]['matriz'] = $columna->matriz;
            $matrizValidacion[$columna->indice]['formateo_entrada'] = $columna->formateo_entrada;
            $matrizValidacion[$columna->indice]['formateo_salida'] = $columna->formateo_salida;
            $matrizValidacion[$columna->indice]['formateo_matriz'] = $columna->formateo_matriz;
        }

        $this->matrizValidacion = $matrizValidacion;

        for($i = 1 ; $i <= 1000 ; $i++)
        {
            $fracciones[] = $i * $this->batchSize();
        }

        $this->fracciones = $fracciones;

    }

    public function generarImportacion2()
    {
        
        $matrizValidacion = $this->matrizValidacion;

        //Busco archivo en servidor y leo su contendo 
        $fileSistem = new Filesystem;
        $contenido = $fileSistem->get($this->rutaDescarga);
        $filas = explode("\n", $contenido);

        //variables para seguir una secuencia
        $f = 1;
        $e = 0;
        $contar = 0;
        $guardados = 0;
        $insert = [];
        $stringFila = NULL;
        
        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Incio de iteración de filas del archivo', 'importación rendición', $this->categoriaAgenda);

        foreach($filas as $i => $fila)
        {
            if($i >= $this->filaInicio && !empty($fila))
            {
                $errorFila = false;
                $key = NULL;
                $keyCuadratura = NULL;
                $insert['key'] = NULL;
                $insert['key_cuadratura'] = NULL;
                $inicio = 0;
                $errorDeFila = 0;
                $matrizB = [];
                $matrizR = [];

                for($c = 0 ; $c < count($matrizValidacion) ; $c++)
                {

                    $indice = ($c+1);
                    $existeIndice = array_key_exists($indice, $matrizValidacion);

                    if( $existeIndice )
                    {

                        $IndiceArray = $matrizValidacion[$indice]['indice'];
                        $TipoDato = $matrizValidacion[$indice]['tipo_dato'];
                        $MatrizDato = $matrizValidacion[$indice]['matriz'];
                        $Nulo = $matrizValidacion[$indice]['nulo'];
                        $EsNulo = $matrizValidacion[$indice]['esnulo'];
                        $NombreCampo = $matrizValidacion[$indice]['nombre'];
                        $TituloCampo = $matrizValidacion[$indice]['titulo'];
                        $EsKey = $matrizValidacion[$indice]['key'];
                        $EsKeyCuadratura = $matrizValidacion[$indice]['key_cuadratura'];
                        $FormateoEntrada = $matrizValidacion[$indice]['formateo_entrada'];
                        $FormateoMatrices = (empty($matrizValidacion[$indice]['formateo_matriz'])) ? NULL : explode(",", $matrizValidacion[$indice]['formateo_matriz']);
                        if(!empty($FormateoMatrices))
                        {
                            foreach($FormateoMatrices as $FormateoMatriz)
                            {
                                $matrizRem = explode("=", $FormateoMatriz);
                                array_push($matrizB, $matrizRem[0]);
                                array_push($matrizR, $matrizRem[1]);
                            }
                        }
                        $LargoCampo = $matrizValidacion[$indice]['largo'];
                        $InicioCampo = (empty($matrizValidacion[$indice]['inicio'])) ? NULL : ($matrizValidacion[$indice]['inicio'] - 1);
                        $Ancho = $matrizValidacion[$indice]['ancho'];
                        $Formato = $matrizValidacion[$indice]['formato'];
                        $Reemplazos = explode(",", $Formato);
                        foreach($Reemplazos as $r => $Reemplazo)
                        {
                            array_push($this->limpiarCaracteres, $Reemplazo);
                            array_push($this->reemplazarCaracteres, "");
                        }

                        $inicio = $inicio;

                        if($InicioCampo >= 0)
                        {
                            $valor = substr($fila, $InicioCampo, $Ancho);
                        }else
                        {
                            $valor = substr($fila, $inicio, $Ancho);
                        }

                        $valor = str_replace($this->limpiarCaracteres, $this->reemplazarCaracteres, strtolower(trim($valor)));

                        if(!empty($FormateoMatrices))
                        {
                            $valor = str_replace($matrizB, $matrizR, $valor);
                        }    
                        $resp = ValidaInput::Valida($valor, $TipoDato, $LargoCampo, $MatrizDato, $EsNulo, $NombreCampo, $TituloCampo, $FormateoEntrada);
                        $val = $resp['estado'];
                        $valMensaje = $resp['mensaje'];

                        //Se completa la matriz de errores para mostrar
                        if( $val == false)
                        {
                            $this->stringArchivo .= $f.';'.$indice.';'.$TituloCampo.';'.$valor.';'.$EsNulo.';'.$TipoDato.';'.$MatrizDato.';'.$valMensaje.PHP_EOL;
                            $errorDeFila++;                            
                            $this->errores[]['fila'] = $i;
                            $this->errores[]['indice'] = $indice;
                            $this->errores[]['titulo'] = $TituloCampo;
                            $this->errores[]['valor'] =$valor;
                            $this->errores[]['nulo'] = $Nulo;
                            $this->errores[]['tipo_dato'] = $TipoDato;
                            $this->errores[]['matriz'] = $MatrizDato;
                            $errorFila = true;
                        }

                        //Construcción del Key para hacer único el registro
                        if( $EsKey == 'si')
                        {
                            $key .= $valor.'-';
                        }

                        //Construcción del Key para hacer único el registro
                        if( $EsKeyCuadratura == 'si')
                        {
                            $keyCuadratura .= $valor.'-';
                        }

                        if( ($Nulo == 'si' && empty($valor) && $valor != 0) || ($Nulo == 'si' && $valor == '') )
                        {

                            $insert[$NombreCampo] = NULL;

                        }else{

                            if( $TipoDato == 'fecha'){

                                $insert[$NombreCampo] = TipoDato::fecha($valor, $FormateoEntrada, $LargoCampo);

                            }elseif( $TipoDato == 'rut'){

                                $r = TipoDato::rut($valor, $FormateoEntrada, $LargoCampo);
                                $insert[$NombreCampo] = $r;
                                if($NombreCampo == 'rut'){
                                    $dv = Rut::calcularDigitoVerificador($r);
                                    $insert['dv'] = $dv;
                                    $rut = $r;
                                }elseif($NombreCampo == 'rut_2'){
                                    $dv_2 = Rut::calcularDigitoVerificador($r);
                                    $insert['dv_2'] = $dv_2;
                                    $rut_2 = $r;
                                }

                            }elseif( $TipoDato == 'texto'){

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
                                }else{
                                    $insert[$NombreCampo] = TipoDato::texto($valor, $FormateoEntrada, $LargoCampo);
                                }

                            }elseif( $TipoDato == 'numero'){

                                $insert[$NombreCampo] = TipoDato::numero($valor, $FormateoEntrada, $LargoCampo);

                            }elseif( $TipoDato == 'decimal'){

                                $insert[$NombreCampo] = TipoDato::decimal($valor, $FormateoEntrada, $LargoCampo);

                            }elseif( ($TipoDato == 'numero' || $TipoDato == 'texto' || $TipoDato == 'decimal') && ($FormateoEntrada == 'AutoIncremento')){

                                $insert[$NombreCampo] = $this->AutoIncrementar;                            

                            }else{
                                $insert[$NombreCampo] = $valor;
                            }
                        }
                                
                        $inicio = ceil($inicio + $Ancho);

                    }//Fin existe indice de columna
                }

                $existeRut = array_key_exists("rut", $insert);
                if(!$existeRut)
                {
                    if(!empty($rut_2)){
                        $rut = $rut_2;
                        $insert['rut'] = $rut_2;
                        $insert['dv'] = $dv_2;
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
                $key .= $this->rendicionEncabezadoId;

                if( $this->plazoSla > 0 )
                {
                    $dias =  Fechas::getDiasHabiles($this->periodoForm, $this->fechaEntrega, $this->feriados);
                    $insert['sla'] = $dias;
                }
                
                if( !empty($rut) )
                {
                    $cliente = Cliente::where('rut', '=', $rut)->select('id')->first();
                }

                if( empty($rut) )
                {
                    $rut = NULL;
                }

                if( empty($rut_2) )
                {
                    $rut_2 = NULL;
                }

                $insert['categoria'] = $this->categoriaNomina;
                $insert['rendicion_recaudador_id'] = $this->rendicionRecaudadorId;
                $insert['rendicion_encabezado_id'] = $this->rendicionEncabezadoId;

                foreach($this->columnaAutos as $columnaAuto)
                {
                    //$Iindice = $columnaAuto->indice;
                    //$Titulo = $columnaAuto->titulo;
                    //$Formato = $columnaAuto->formato;
                    //$Origen = $columnaAuto->origen;
                    //$ValorFijo = $columnaAuto->valor_fijo;
                    //$Ancho = $columnaAuto->ancho;
                    //$Grilla = $columnaAuto->grilla;
                    //$Key = $columnaAuto->key;
                    $NombreCampo = $columnaAuto->nombre;
                    $TipoDato = $columnaAuto->tipo_dato;
                    $Nulo = $columnaAuto->nulo;
                    $LargoCampo = $columnaAuto->largo;
                    //$Matriz = $columnaAuto->matriz;
                    $FormateoEntrada = $columnaAuto->formateo_entrada;
                    //$FormateoSalida = $columnaAuto->formateo_salida;
                    //$FormateoMatriz = $columnaAuto->formateo_matriz;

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
                    //$Iindice = $columnaAuto->indice;
                    //$Titulo = $columnaAuto->titulo;
                    //$Formato = $columnaAuto->formato;
                    //$Origen = $columnaAuto->origen;
                    $ValorFijo = $columnaAuto->valor_fijo;
                    //$Ancho = $columnaAuto->ancho;
                    //$Grilla = $columnaAuto->grilla;
                    //$Key = $columnaAuto->key;
                    $NombreCampo = $columnaFijo->nombre;
                    //$TipoDato = $columnaFijo->tipo_dato;
                    //$Nulo = $columnaFijo->nulo;
                    //$LargoCampo = $columnaFijo->largo;
                    //$Matriz = $columnaAuto->matriz;
                    //$FormateoEntrada = $columnaFijo->formateo_entrada;
                    //$FormateoSalida = $columnaAuto->formateo_salida;
                    //$FormateoMatriz = $columnaAuto->formateo_matriz;

                    $insert[$NombreCampo] = trim($ValorFijo); 

                }
                $insert['key'] = $key;
                $insert['key_cuadratura'] = substr($keyCuadratura, 0, -1);

                if( $errorDeFila == 0 )
                {
                    try{
                        $deuda = Rendicion::where("rendiciones.key", "=", $key)->count();
                        if(($deuda == 0) && ($this->accion == 'ejecutar'))
                        {
                            $ren = Rendicion::create($insert);

                                if(($this->generaBitacora == 1) && (!empty($ren)))
                                {
                                    $this->generaBitacora($rut, $rut_2, $ren->id, $this->empresaId);
                                }
                            
                            $this->rowsGuardados++;
                        }
       
                    }catch(\Exception $e){

                        $msj = 'Excepción 1: '.$e->getMessage() . ' Línea: ' . $e->getLine();
                        Log::info($msj);
                        AgendaProceso::updateAgenda($this->IdAgenda, 17, $msj, 'error', $this->categoriaAgenda);
                    }
                }

                $contar++;
                $f++;
            }

        }//FIN Iteración de cada fila del archivo

        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Termino de iteración de filas del archivo', 'importación rendición', $this->categoriaAgenda);
        $this->totalRegistros = $contar;   
        $this->getLogErrores();

    }

    public function generaBitacora($rut, $rut2, $rendicionId)
    {
        if(!empty($rut)){
            $rut = $rut;
        }elseif(!empty($rut2)){
            $rut = $rut2;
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
                    'modulo_id' => $rendicionId,
                    'modulo_type' => 'App\Models\Rendicion',
                    'cobro_id' => $this->cobroId,
                    'empresa_id' => $this->empresaId,
                ];
                Bitacora::createBitacora($datoBitacora);
            }
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function getTotalRegistros()
    {
        return number_format($this->totalRegistros, 0, ',', '.');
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
