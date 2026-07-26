<?php

namespace App\Imports;

use App\Helpers\ValidaInput;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;

class DeudaTxtImportar
{

    public $delimitador;
    public $rutaDescarga;
    public $cobroId;
    public $empresaId;
    public $estadoId;
    public $userId;
    public $totalRegistros;
    public $matrizValidacion = [];
    public $matrizValidacionFijo = [];
    public $columnaFijos;
    public $columnaAutos;
    public $AutoIncrementar = 0;
    public $errores = [];
    public $limpiarCaracteres = [];
    public $reemplazarCaracteres = [];
    public $fracciones = [];
    public $ufs = [];
    private $rows = 0;
    private $rowsGuardados = 0;
    public $categoriaAgenda;
    public $stringArchivo;
    public $IdAgenda;
    public $accion;
    public $generaBitacora;
    public $periodoForm; 
    public $subnominaId;

    public function __construct($delimitador, $rutaDescarga, $cobroId, $empresaId, $estadoId, $userId, $IdAgenda, $periodo, $fecha_entrega, $plazo_sla, $categoriaNomina, $subnomina_id, $categoriaAgenda, $accion, $generaBitacora)
    {
        $this->generaBitacora = $generaBitacora;
        $this->accion = $accion;
        $this->delimitador = $delimitador;
        $this->rutaDescarga = $rutaDescarga;
        $this->cobroId = $cobroId;
        $this->empresaId = $empresaId;
        $this->estadoId = $estadoId;
        $this->subnominaId = $subnomina_id;
        $this->userId = $userId;
        $this->IdAgenda = $IdAgenda;
        $this->limpiarCaracteres = ["/", "-", "'", "´"];
        $this->reemplazarCaracteres = ["", "", "", ""];
        $this->categoriaAgenda = $categoriaAgenda; 
        $this->periodoForm = $periodo;
        $this->stringArchivo .= 'Fila;Indice;Titulo;Valor;Nulo;Tipo Dato;Matriz;Observacion' . PHP_EOL;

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

    public function generarImportacion()
    {

        $matrizValidacion = $this->matrizValidacion;

        $delimitador = ($this->delimitador == 'punto coma') ? ';' : ',';

        //Busco archivo en servidor y leo su contendo 
        //$contenido = file_get_contents($this->rutaDescarga, 'r');
        //$contenido = Storage::disk('public')->get($this->rutaDescarga);
        $fileSistem = new Filesystem;
        $contenido = $fileSistem->get($this->rutaDescarga);
        $filas = explode("\n", $contenido);

        //variables para seguir una secuencia
        $f = 1;
        $e = 0;
        $contar = 0;
        $guardados = 0;

        foreach($filas as $i => $fila)
        {
            if($i > 0)
            {
                $errorFila = false;
                $key = NULL;
                $insert['key'] = NULL;
                $inicio = 0;
                $errorDeFila = 0;
                $campos = explode($delimitador, str_replace('\n', '', $fila) );
                $rut = NULL;
                $rut_2 = NULL;
                $rut_3 = NULL;

                for($c = 0 ; $c < count($campos) ; $c++){

                    //Genera el indice para hacer coincidir con el número de columna del archivo 
                    $indice = ($c+1);
                    $existe_indice = array_key_exists($indice, $matrizValidacion);

                    //Si el indice existe en la matriz de campos configurados se realiza el proceso
                    if( $existe_indice == true)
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
                        
                        $valor = str_replace($this->limpiarCaracteres, $this->reemplazarCaracteres, strtolower(trim($campos[$c])));

                        //genera la validación de cada registro de acuerdo a sus configuraciones
                        $resp = ValidaInput::Valida($valor, $TipoDato, $LargoCampo, $MatrizDato, $EsNulo, $NombreCampo, $TituloCampo);
                        $val = $resp['estado'];
                        $valMensaje = $resp['mensaje'];
                    
                        //Para el campo Rut almaceno al valor en varia $rut para uso posterior 
                        if( $NombreCampo == 'rut')
                        {
                            $rut = $campos[$c];
                        }
                        if( $NombreCampo == 'rut_2')
                        {
                            $rut_2 = $campos[$c];
                        }
                        if( $NombreCampo == 'rut_3')
                        {
                            $rut_3 = $campos[$c];
                        }
                        //Se completa la matriz de errores para mostrar
                        if( $val == false)
                        {
                            $this->stringArchivo .= $f.';'.$indice.';'.$TituloCampo.';'.$valor.';'.$EsNulo.';'.$TipoDato.';'.$MatrizDato.';'.$valMensaje.PHP_EOL;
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
                            $key .= $campos[$c].'-';
                        }
                        $insert[$NombreCampo] = strtolower($campos[$c]);
                    }
                }
                $key .= $this->cobroId .'-';
                $key .= $this->empresaId;

                $insert = array_replace($insert, ['key' => $key]);
                $cliente = Cliente::where('rut', '=',$rut)->select('id')->first();

                $insert['estado_id'] = $this->estadoId;
                $insert['user_id'] = $this->userId;
                $insert['cobro_id'] = $this->cobroId;
                $insert['empresa_id'] = $this->empresaId;
                $insert['subnomina_id'] = $this->subnominaId;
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

                //Si no existen errores en la fila se realiza el insert en la tabla
                if( $errorFila == false)
                {
                    try{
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
       
                    }catch(\Exception $e){

                        $msj = 'Excepción 1: '.$e->getMessage() . ' Línea: ' . $e->getLine();
                        Log::info($msj);
                        AgendaProceso::updateAgenda($this->IdAgenda, 17, $msj, 'error', $this->categoriaAgenda);
                    }
                }

                $contar++; 
            }


        }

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

    public function batchSize(): int
    {
        return 1000;
    }

    public function getTotalRegistros(): int
    {
        return number_format($this->rows, 0, ',', '.');
    }

    public function getTotalRegistrosGuardados(): int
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
