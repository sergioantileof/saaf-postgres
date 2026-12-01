<?php

namespace App\Imports;

use Exception;
use App\Helpers\ExcepcionHelpers;
use App\Helpers\Fechas;
use App\Helpers\Rut;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\ColumnaNomina;
use App\Models\Configuracion;
use App\Models\Deuda;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class RespuestaRecaudacionImportar implements ToCollection
{
    use Importable;

    public int $agendaId;
    public int $cobroId;

    public int $contarActualizados = 0;
    public int $contarTotales = 0;    

    public string $categoriaAgendaProceso;

    public object $columnas;
    public object $columnasKeys;
    public array $matrizColumnas;
    public array $matrizColumnasKeys;

    public array $matrizNoProcesados = [];

    public array $feriados;
    public Cobro $nomina;
    public int $nominaPlazoSla;

    public ?int $indiceColumnaCondicional;
    public array $matrizExcluir = [];
    public array $matrizTransformar = [];

    public function __construct(int $agendaId, int $cobroId, string $categoriaAgendaProceso)
    {

        
        $this->agendaId = $agendaId;
        $this->cobroId = $cobroId;
        $this->categoriaAgendaProceso = $categoriaAgendaProceso;
        
        AgendaProceso::updateAgenda($agendaId, 16, 'Inicia proceso de importación', 'importación', $this->categoriaAgendaProceso);

        $this->feriados = Fechas::getFeriados();
        $this->nomina = Cobro::find($cobroId);
        $this->nominaPlazoSla = $this->nomina->plazo_sla;

        $configs = Configuracion::getConfiguraciones($cobroId, [34]);

        $indiceColumnaEvaluaValorEstado = (isset($configs["indiceColumnaEvaluaValorEstado"]) && !empty($configs["indiceColumnaEvaluaValorEstado"]["valor"])) ? $configs["indiceColumnaEvaluaValorEstado"]["valor"] : NULL;
        $matrizEstadosExcluir = (isset($configs["matrizEstadosExcluir"]) && !empty($configs["matrizEstadosExcluir"]["valor"])) ? $configs["matrizEstadosExcluir"]["valor"] : [];
        $matrizEstadosTransformar = (isset($configs["matrizEstadosTransformar"]) && !empty($configs["matrizEstadosTransformar"]["valor"])) ? $configs["matrizEstadosTransformar"]["valor"] : [];
        $activaActualizacionParcial = $configs["activaActualizacionParcial"]["valor"];

        if(($activaActualizacionParcial === true) && (empty($indiceColumnaEvaluaValorEstado) || !is_numeric($indiceColumnaEvaluaValorEstado)))
        {
            AgendaProceso::updateAgenda($agendaId, 17, 'Debes definir la variable indiceColumnaEvaluaValorEstado asignando un valor numérico, nómina ID: ' . $cobroId, 'importación', $this->categoriaAgendaProceso);
            exit;
        }

        if(($activaActualizacionParcial === true) && (empty($matrizEstadosExcluir) || !is_array($matrizEstadosExcluir)))
        {
            AgendaProceso::updateAgenda($agendaId, 17, 'Debes definir la variable matrizEstadosExcluir asignando valores separados por coma, nómina ID: ' . $cobroId, 'importación', $this->categoriaAgendaProceso);
            exit;
        }
         
        if(($activaActualizacionParcial === true) && (empty($matrizEstadosTransformar) || !is_array($matrizEstadosTransformar)))
        {
            AgendaProceso::updateAgenda($agendaId, 17, 'Debes definir la variable matrizEstadosTransformar asignando par valor key=valor separando por coma, nómina ID: ' . $cobroId, 'importación', $this->categoriaAgendaProceso);
            exit;
        }        

        if($activaActualizacionParcial === false)
        { 
            $matrizEstadosExcluir = [];
        }

        $this->indiceColumnaCondicional = $indiceColumnaEvaluaValorEstado;
        $this->matrizExcluir = $matrizEstadosExcluir;
        $this->matrizTransformar = $matrizEstadosTransformar;

        $tipoNomina = 'respuesta';
        $modulos = ['deudas', 'poliza_grupos'];

        $columnas = $this->getQueryColumnas($cobroId, $tipoNomina, $modulos, ['no']);
        $columnasKeys = $this->getQueryColumnas($cobroId, $tipoNomina, $modulos, ['si']); 
                
        foreach($columnasKeys as $ks => $columnaKey)
        {
            $this->matrizColumnasKeys[$columnaKey->indice]['indice'] = $columnaKey->indice;
            $this->matrizColumnasKeys[$columnaKey->indice]['nombre'] = $columnaKey->nombre;
            $this->matrizColumnasKeys[$columnaKey->indice]['titulo'] = $columnaKey->titulo;
            $this->matrizColumnasKeys[$columnaKey->indice]['tipo_dato'] = $columnaKey->tipo_dato;
            $this->matrizColumnasKeys[$columnaKey->indice]['formateo_entrada'] = $columnaKey->formateo_entrada;
        }

        foreach($columnas as $kn => $columna)
        {
            $this->matrizColumnas[$columna->indice]['indice'] = $columna->indice;
            $this->matrizColumnas[$columna->indice]['nombre'] = $columna->nombre;
            $this->matrizColumnas[$columna->indice]['titulo'] = $columna->titulo;
            $this->matrizColumnas[$columna->indice]['tipo_dato'] = $columna->tipo_dato;
            $this->matrizColumnas[$columna->indice]['formateo_entrada'] = $columna->formateo_entrada;
            $this->matrizColumnas[$columna->indice]['valor_matriz'] = $columna->valor_matriz;
        }        

    }

    public function collection(Collection $filas): void
    {
        try{

            $contarActualizados = 0;
            $f = 0;
            
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de filas del archivo', 'importación', $this->categoriaAgendaProceso);

            foreach($filas as $f => $fila)
            {
                $valorUpdate = NULL;
                $matrizWhere = [];
                $matrizUpdate = [];
                $matrizWhere2 = [];
                
                $excluir = $this->matrizExcluir;
                $asignar = $this->matrizTransformar;
                $IndiceCondicional = $this->indiceColumnaCondicional;

                if(!empty($IndiceCondicional))
                {
                    $valorCondicional = strtolower($fila[$IndiceCondicional-1]);
                }else{
                    $valorCondicional = NULL;
                }
                
                if($f > 0 && !in_array($valorCondicional, $excluir))
                {

                    foreach($this->matrizColumnasKeys as $matrizColumnaKey)
                    {
                        $Indice = $matrizColumnaKey['indice']-1;
                        $Nombre = $matrizColumnaKey['nombre'];
                        $Titulo = $matrizColumnaKey['titulo'];
                        $TipoDato = $matrizColumnaKey['tipo_dato'];
                        $FormateoEntrada = $matrizColumnaKey['formateo_entrada'];
                        $valorFila = $fila[$Indice];

                        if($TipoDato == 'fecha' && $FormateoEntrada == 'Excel')
                        {
                            
                            $valorWhere = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valorFila);

                        }elseif($TipoDato == 'rut')
                        {
                            
                            $ruts = Rut::getRutFormato($valorFila, $FormateoEntrada);
                            $valorWhere = $ruts['rut'];

                        }elseif($FormateoEntrada == 'Entero')
                        {

                            $valorWhere = ltrim($valorFila, '0');
                        
                        }else
                        {                            
                        
                            $valorWhere = $valorFila;
                        
                        }

                        $matrizWhere[] = [$Nombre, "=", $valorWhere];
                    
                    }

                    foreach($this->matrizColumnas as $matrizColumna)
                    {
                        $IndiceUpdate = $matrizColumna['indice']-1;
                        $NombreUpdate = $matrizColumna['nombre'];
                        $TituloUpdate = $matrizColumna['titulo'];
                        $TipoDatoUpdate = $matrizColumna['tipo_dato'];
                        $FormateoEntradaUpdate = $matrizColumna['formateo_entrada']; 
                        $ValorMatrizUpdate = $matrizColumna['valor_matriz']; 
                        $valorOriginalFila = strtolower($fila[$IndiceUpdate]);

                        if($TituloUpdate == 'fecha' && $FormateoEntradaUpdate == 'Excel')
                        {
                            
                            $valorUpdate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fila[$IndiceUpdate]);

                        }elseif($FormateoEntradaUpdate == 'Entero')
                        {

                            $valorUpdate = ltrim($valorOriginalFila, '0');

                        }elseif($FormateoEntradaUpdate == 'Entero')
                        {

                            $valorUpdate = ltrim($valorOriginalFila, '0');                            
                        
                        }elseif($FormateoEntradaUpdate == 'CondicionalIf')
                        {
                            $matriz = explode(":", $ValorMatrizUpdate);
                            $indiceCampo = $matriz[0];
                            $valorEvaluar = $matriz[1];
                            $origenAsignar = $matriz[2];
                            $valorAsignar = $matriz[3];
                            $valorCampo = strtolower($fila[($indiceCampo-1)]);

                            if($valorCampo === $valorEvaluar)
                            {
                                if($origenAsignar === 'fijo')
                                {
                                    $valorUpdate = strtolower($valorAsignar);                                    
                                }elseif($origenAsignar === 'base')
                                {
                                    $valorUpdate = strtolower($fila[($valorAsignar-1)]);
                                }

                            }else{
                                $valorUpdate = NULL;
                            }

                        }else
                        {                            
                        
                            $valorUpdate = $valorOriginalFila;
                        
                        }                        

                        if(array_key_exists($valorOriginalFila, $asignar))
                        {
                            
                            $valorUpdate = $asignar[$valorCondicional];
                            $matrizUpdate[$NombreUpdate] = $valorUpdate;
                            $matrizWhere2[] = [$NombreUpdate, "=", $valorUpdate];

                        }elseif($valorUpdate === '0' || $valorUpdate === 0)
                        {
                        
                            $valorUpdate = '0';
                            $matrizWhere2[] = [$NombreUpdate, "=", $valorUpdate];                            
                        
                        }else{

                            $matrizUpdate[$NombreUpdate] = $valorUpdate;
                            $matrizWhere2[] = [$NombreUpdate, "=", $valorUpdate];
                        
                        }
                    }

                    $Deuda = Deuda::select("deudas.id", "deudas.estado", "deudas.poliza", "deudas.rut", "deudas.agrupador_2", "deudas.created_at")->where($matrizWhere)->first();

                    $cadenaCuerpo = str_replace(["{", "}", "\"", ":", ","], ["", "", "", ": ", ", "], json_encode($matrizUpdate));

                    if(!empty($Deuda))
                    {

                        $IdDeuda = $Deuda->id;
                        $EstadoDeuda = $Deuda->estado;
                        $Poliza = $Deuda->poliza;
                        $Rut = $Deuda->rut;
                        $Tramo = $Deuda->agrupador_2;
                        $CreatedAt = $Deuda->created_at;

                        //Calculo SLA
                        $fecha_inicio = $CreatedAt;
                        $fecha_fin = NOW();
                        $sla_plazo = (empty($this->nominaPlazoSla)) ? 0 : $this->nominaPlazoSla;
                        $sla = Fechas::getDiasHabiles($fecha_inicio, $fecha_fin, $this->feriados);
                        $sla_estado = ($sla <= $sla_plazo) ? 'cumple' : 'no cumple';

                        $matrizUpdate['fecha_cierre'] = $fecha_fin; 
                        $matrizUpdate['sla'] = $sla;
                        $matrizUpdate['sla_estado'] = $sla_estado;
                        // $matrizUpdate['estado_id'] = 7;//Finalizado
                        $matrizUpdate["updated_at"] = $fecha_fin;

                        $DeudaActualizada = Deuda::select("deudas.id")->where("deudas.id", "=", $IdDeuda)->where($matrizWhere2)->count();

                        if($DeudaActualizada === 0)
                        {
                            $actualizacion = Deuda::where("deudas.id", $IdDeuda)->update($matrizUpdate);

                            if($actualizacion === 1)
                            {
                                //INICIO Generar registro de bitácora
                                $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "actualizacion-masiva")->where("cobro_id", "=", $this->cobroId)->first();
                                $datoBitacora = [
                                    'bitacora_tipo_id' => $bitacoraTipo->id,
                                    'categoria' => $bitacoraTipo->descripcion,
                                    'fecha' => now(),
                                    'glosa' => "Seguimiento a ID: $IdDeuda Rut: $Rut Póliza: $Poliza",
                                    'parametro1' => $Rut,
                                    'parametro2' => $Tramo,
                                    'parametro3' => $EstadoDeuda,
                                    'parametro4' => 'estado cierre',
                                    'rut' => $Rut,
                                    'texto' => date("Y-m-d")." actualización masiva por novedades, $cadenaCuerpo",
                                    'clasificacion' => 'masivo',
                                    'modulo' => 'deuda',
                                    'modulo_id' => $IdDeuda,
                                    'modulo_type' => 'App\Models\Deuda',
                                    'empresa_id' => $this->nomina->empresa_id,
                                ];
                                Bitacora::createBitacora($datoBitacora);
                                //FIN Generar registro de bitácora

                            }
                            $contarActualizados++;
                        }

                    }else
                    {
                        $cadenaWhere = str_replace(["{", "}", "\"", ":", ",", "[[", "], [", "]]"], ["", "", "", ": ", ", ", "", "<br>", ""], json_encode($matrizWhere));
                        $IdDeuda = 0;
                        $EstadoDeuda = NULL;
                        $this->matrizNoProcesados[$f+1]['fila'] = $f+1;
                        $this->matrizNoProcesados[$f+1]['glosa'] = $cadenaCuerpo;
                        $this->matrizNoProcesados[$f+1]['where'] = $cadenaWhere;
                    }
                }
            }

            $this->contarActualizados = $contarActualizados;
            $this->contarTotales = $f;

            AgendaProceso::updateAgenda($this->agendaId, 16, 'Termino iteración de filas del archivo', 'importación', $this->categoriaAgendaProceso);

            $this->generaTablaNoCargados();

        }catch(Exception $e)
        {
            
            $msj = ExcepcionHelpers::getExcepcion($e);
            AgendaProceso::updateAgenda($this->agendaId, 17, $msj, 'error', $this->categoriaAgendaProceso);

        }
    }

    public function generaTablaNoCargados()
    {
        if(count($this->matrizNoProcesados) > 0)
        {

            $html  = NULL;
            $html .= '<div class="table-responsive">';
            $html .= '<table class="table text-nowrap table-bordered" style="width:100%">';
            $html .= '<thead>';
            $html .= '<tr>';
            $html .= '<th>Fila</th>';
            $html .= '<th>Glosa</th>';
            $html .= '<th>Filtro</th>';
            $html .= '</tr>';
            $html .= '</thead>';
            $html .= '<tbody>';
            foreach($this->matrizNoProcesados as $noprocesado)
            {
                $html .= '<tr scope="row">';
                $html .= '<td>'.$noprocesado['fila'].'</td>';
                $html .= '<td>'.$noprocesado['glosa'].'</td>';
                $html .= '<td>'.$noprocesado['where'].'</td>';
                $html .= '</tr>';
            }
            $html .= '</tbody>';
            $html .= '</table>';
            $html .= '</div>';

            //AgendaProceso::updateAgenda($this->agendaId, 16, $html, 'no procesados', $this->categoriaAgendaProceso);

        }
        return true;
    }

    public function getContarActualizados()
    {
        return $this->contarActualizados;
    }

    public function getContarTotales()
    {
        return $this->contarTotales;
    }

    public function getQueryColumnas(int $cobroId, string $tipoNomina, array $modulos, array $keyCuadraturas)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                    ->select(
                        'columna_nominas.id',
                        'columna_nominas.columna_id',
                        'columna_nominas.indice',
                        'columna_nominas.titulo',
                        'columna_nominas.origen',
                        'columna_nominas.ancho',
                        'columna_nominas.inicio',
                        'columna_nominas.nulo as esnulo',
                        'columna_nominas.key_cuadratura',
                        'columna_nominas.formateo_entrada',
                        'columna_nominas.valor_matriz',
                        'columnas.nombre as nombre',
                        'columnas.matriz',
                        'columnas.tipo_dato'
                    )
                    ->where('columna_nominas.cobro_id', $cobroId)
                    ->where('columna_nominas.tipo', $tipoNomina)
                    ->whereIn('columna_nominas.modulo',  $modulos)
                    ->whereIn('columna_nominas.key_cuadratura', $keyCuadraturas)
                    ->where('columna_nominas.estado_id', 1)//1=activo
                    ->orderBy('columna_nominas.indice', 'asc')
                    ->get();
        return $sql;
    }    
}
