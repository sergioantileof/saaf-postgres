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
use App\Models\Deuda;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;

class DeudaTxtAnchoFijoImportar
{
    public $delimitador;
    public $rutaDescarga;
    public $totalRegistros;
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
    public $AutoIncrementar = 0;
    private $rows = 0;
    private $rowsGuardados = 0;
    public $stringArchivo;
    public $accion;
    public $generaBitacora;

    public function __construct($delimitador, $rutaDescarga, $cobroId, $empresaId, $estadoId, $userId, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora)
    {
        $this->generaBitacora = $generaBitacora;
        $this->accion = $accion;
        $this->delimitador = $delimitador;
        $this->rutaDescarga = $rutaDescarga;
        $this->cobroId = $cobroId;
        $this->empresaId = $empresaId;
        $this->estadoId = $estadoId;
        $this->userId = $userId;
        $this->limpiarCaracteres = ["/", "-", "'", "´"];
        $this->reemplazarCaracteres = ["", "", "", ""];
        $this->periodo = $periodo;
        $this->plazoSla = $plazo_sla;
        $this->periodoForm = $periodo;
        $this->fechaEntrega = $fecha_entrega;
        $this->feriados = Fechas::getFeriados();
        $this->categoriaNomina = $categoriaNomina;
        $this->subnominaId = $subnomina_id;
        $this->IdAgenda = $IdAgenda;
        $this->limpiarCaracteres = ["/", "-", "'", "´"];
        $this->reemplazarCaracteres = ["", "", "", ""];
        $this->categoriaAgenda = $categoriaAgenda; 
        $this->stringArchivo .= 'Fila;Indice;Titulo;Valor;Nulo;Tipo Dato;Matriz;Observacion' . PHP_EOL;

        //Declaro matrices para tratamiento de validaciones
        $matrizValidacion = array();

        //Obtiene las columnas definidas con valores Fijos
        $this->columnaFijos = ColumnaNomina::getColumnaNominaActivoValorFijo($this->cobroId, "entrada");
        $this->columnaAutos = ColumnaNomina::getColumnaNominaActivoAutoIncrementar($this->cobroId, "entrada");
        $columnas = ColumnaNomina::getColunaNominaActivo($this->cobroId, "entrada");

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
        $matrizInsert = [];

        $matrizValidacion = $this->matrizValidacion;
       
        $manejo_del_archivo = fopen($this->rutaDescarga, "r");

        //variables para seguir una secuencia
        $f = 1;
        $e = 0;
        $i = 0;
        $contar = 0;
        $insert = [];
        $stringFila = NULL;
        
        //foreach($filas as $i => $fila)
        while(($fila = fgets($manejo_del_archivo)) !== false)
        {
            if($i > 0)
            {            

                $this->rows++;
                $this->AutoIncrementar++;

                if($this->rows % $this->largoRegistroAvance() == 0)
                {
                    $msj = 'Filas procesadas: ' . number_format($this->rows, 0, ',', '.');
                    AgendaProceso::updateAgenda($this->IdAgenda, 16, $msj, 'importacion', $this->categoriaAgenda);
                }                


                $errorFila = false;
                $key = NULL;
                $insert['key'] = NULL;
                $inicio = 0;
                $errorDeFila = 0;

                for($c = 0 ; $c < count($matrizValidacion) ; $c++)
                {

                    $indice = ($c+1);
                    $existeIndice = array_key_exists($indice, $matrizValidacion);

                    if( $existeIndice )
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
                        $Ancho = $matrizValidacion[$indice]['ancho'];
                        $Formato = $matrizValidacion[$indice]['formato'];
                        $Reemplazos = explode(",", $Formato);
                        foreach($Reemplazos as $r => $Reemplazo)
                        {
                            array_push($this->limpiarCaracteres, $Reemplazo);
                            array_push($this->reemplazarCaracteres, "");
                        }
                        
                        $inicio = $inicio;
                        $valor = mb_convert_encoding(substr($fila, $inicio, $Ancho), 'UTF-8', 'ISO-8859-1');

                        $valor = str_replace($this->limpiarCaracteres, $this->reemplazarCaracteres, strtolower(trim($valor)));

                        $stringFila .= $valor . ';';

                        $resp = ValidaInput::Valida($valor, $TipoDato, $LargoCampo, $MatrizDato, $EsNulo, $NombreCampo, $TituloCampo);
                        $val = $resp['estado'];
                        $valMensaje = $resp['mensaje'];
                        /*
                        if($Nulo == 'no')
                        {
                            $val = ValidaInput::Valida($valor, $TipoDato, 0, $MatrizDato, $Nulo);
                        }else{
                            $val = true;
                        }
                        */
                        if( $NombreCampo == 'total' || $NombreCampo == 'SUM(total)')
                        {
                            $total = $valor;
                        }

                        //Se completa la matriz de errores para mostrar
                        if( $val == false)
                        {
                            $this->stringArchivo .= $f.';'.$indice.';'.$TituloCampo.';'.$valor.';'.$EsNulo.';'.$TipoDato.';'.$MatrizDato.';'.$valMensaje.PHP_EOL;
                            $errorDeFila++;
                            $this->errores[$i]['fila'] = $f;
                            $this->errores[$i]['indice'] = $indice;
                            $this->errores[$i]['titulo'] = $TituloCampo;
                            $this->errores[$i]['valor'] =$valor;
                            $this->errores[$i]['nulo'] = $EsNulo;
                            $this->errores[$i]['tipo_dato'] = $TipoDato;
                            $this->errores[$i]['matriz'] = $MatrizDato;
                            //$e++;
                            $errorFila = true;
                        }

                        //Construcción del Key para hacer único el registro
                        if( $EsKey == 'si')
                        {
                            $key .= $valor.'-';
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
                                }elseif($NombreCampo == 'rut_3'){
                                    $dv_3 = Rut::calcularDigitoVerificador($r);
                                    $insert['dv_3'] = $dv_3;
                                    $rut_3 = $r;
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

                if( $this->plazoSla > 0 )
                {
                    $dias =  Fechas::getDiasHabiles($this->periodoForm, $this->fechaEntrega, $this->feriados);
                    $insert['fecha_respuesta'] = $this->fechaEntrega;
                    $insert['sla'] = $dias;
                    $insert['sla_estado'] = ($dias <= $this->plazoSla) ? "cumple" : "no cumple";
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

                if( empty($rut_3) )
                {
                    $rut_3 =NULL;
                }

                $insert['categoria'] = $this->categoriaNomina;
                $insert['subnomina_id'] = $this->subnominaId;
                $insert['cobro_id'] = $this->cobroId;
                $insert['empresa_id'] = $this->empresaId;
                $insert['cliente_id'] = (empty($cliente->id)) ? NULL : $cliente->id;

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
                    $ValorFijo = $columnaFijo->valor_fijo;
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

                if( $errorFila == false)
                {

                    try{

                        $matrizInsert[] = $insert;

                        if($this->rows % $this->largoInsert() == 0)
                        {
                            if(!empty($matrizInsert))
                            {
                                Deuda::insert($matrizInsert);
                                unset($matrizInsert);
                            }
                        }
                        /*
                        $deuda = Deuda::where("deudas.key", "=", $key)->count();
                        if(($deuda == 0) && ($this->accion == 'ejecutar'))
                        {
                            $deu = Deuda::create($insert);

                                if(($this->generaBitacora == 1) && (!empty($deu)))
                                {
                                    $this->generaBitacora($rut, $rut_2, $rut_3, $deu->id);
                                }
                            
                            $this->rowsGuardados++;
                        }
                        */

                    }catch(\Exception $e){

                        $msj = 'Excepción 1: '.$e->getMessage() . ' Línea: ' . $e->getLine();
                        Log::info($msj);
                        AgendaProceso::updateAgenda($this->IdAgenda, 17, $msj, 'error', $this->categoriaAgenda);
                    }
                }

                $contar++;
            }
            $f++;
            $i++;
        }//FIN Iteración de cada fila del archivo

        if(!empty($matrizInsert))
        {
            Deuda::insert($matrizInsert);
            unset($matrizInsert);
        }

        fclose($manejo_del_archivo);
        
        $this->totalRegistros = $contar;   

    }

    public function generaBitacora($rut, $rut2, $rut3, $deudaId)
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
                    'empresa_id' => $this->empresaId,
                ];
                Bitacora::createBitacora($datoBitacora);
            }
    }

    public function largoRegistroAvance()
    {
        return 6000;
    }

    public function largoInsert(): int
    {
        return 1500;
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
