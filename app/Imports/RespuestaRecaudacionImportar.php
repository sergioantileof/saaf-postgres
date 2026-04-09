<?php

namespace App\Imports;

use Exception;
use App\Helpers\ExcepcionHelpers;
use App\Helpers\Rut;
use App\Helpers\Fechas;
use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\Log;

class RespuestaRecaudacionImportar implements ToCollection
{
    use Importable;

    public $agendaId;
    public $cobroId;

    public $contarActualizados = 0;
    public $contarTotales = 0;    

    public $categoriaAgendaProceso;

    public $columnas;
    public $columnasKeys;
    public $matrizColumnas;
    public $matrizColumnasKeys;

    public $matrizNoProcesados = [];

    public $feriados;
    public $nomina;
    public $nominaPlazoSla;

    public function __construct($agendaId, $cobroId, $categoriaAgendaProceso)
    {
        $this->agendaId = $agendaId;
        $this->cobroId = $cobroId;
        $this->categoriaAgendaProceso = $categoriaAgendaProceso;

        $this->feriados = Fechas::getFeriados();
        $this->nomina = Cobro::find($cobroId);
        $this->nominaPlazoSla = $this->nomina->plazo_sla;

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

        AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia proceso de importación', 'importación', $this->categoriaAgendaProceso);
    }

    public function collection(Collection $filas)
    {
        try{

            $contarActualizados = 0;
            
            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de filas del archivo', 'importación', $this->categoriaAgendaProceso);

            foreach($filas as $f => $fila)
            {
                $matrizWhere = [];
                $matrizUpdate = [];
                $matrizWhere2 = [];

                if($f > 0)
                {
                    foreach($this->matrizColumnasKeys as $matrizColumnaKey)
                    {
                        $Indice = $matrizColumnaKey['indice']-1;
                        $Nombre = $matrizColumnaKey['nombre'];
                        $Titulo = $matrizColumnaKey['titulo'];
                        $TipoDato = $matrizColumnaKey['tipo_dato'];
                        $FormateoEntrada = $matrizColumnaKey['formateo_entrada'];

                        if($TipoDato == 'fecha' && $FormateoEntrada == 'Excel')
                        {
                            
                            $valorWhere = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fila[$Indice]);

                        }elseif($FormateoEntrada == 'Entero')
                        {

                            $valorWhere = ltrim($fila[$Indice], '0');
                        
                        }else
                        {                            
                        
                            $valorWhere = $fila[$Indice];
                        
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

                        if($TituloUpdate == 'fecha' && $FormateoEntradaUpdate == 'Excel')
                        {
                            
                            $valorUpdate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fila[$IndiceUpdate]);

                        }elseif($FormateoEntradaUpdate == 'Entero')
                        {

                            $valorUpdate = ltrim($fila[$IndiceUpdate], '0');

                        }elseif($FormateoEntradaUpdate == 'Entero')
                        {

                            $valorUpdate = ltrim($fila[$IndiceUpdate], '0');                            
                        
                        }elseif($FormateoEntradaUpdate == 'CondicionalIf')
                        {
                            $matriz = explode(":", $ValorMatrizUpdate);
                            $indiceCampo = $matriz[0];
                            $valorEvaluar = $matriz[1];
                            $origenAsignar = $matriz[2];
                            $valorAsignar = $matriz[3];
                            $valorCampo = $fila[($indiceCampo-1)];

                            if($valorCampo === $valorEvaluar)
                            {
                                if($origenAsignar === 'fijo')
                                {
                                    $valorUpdate = $valorAsignar;                                    
                                }elseif($origenAsignar === 'base')
                                {
                                    $valorUpdate = $fila[($valorAsignar-1)];
                                }

                            }else{
                                $valorUpdate = NULL;
                            }

                        }else
                        {                            
                        
                            $valorUpdate = $fila[$IndiceUpdate];
                        
                        }                        

                        if(!empty($valorUpdate))
                        {
                            $matrizUpdate[$NombreUpdate] = $valorUpdate;
                            $matrizWhere2[] = [$NombreUpdate, "=", $valorUpdate];

                        }elseif($valorUpdate === '0' || $valorUpdate === 0)
                        {
                            $valorUpdate = '0';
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

                        if($DeudaActualizada == 0)
                        {
                            $actualizacion = Deuda::where("deudas.id", $Deuda->id)->update($matrizUpdate);

                            if($actualizacion)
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
            return false;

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

            AgendaProceso::updateAgenda($this->agendaId, 16, $html, 'no procesados', $this->categoriaAgendaProceso);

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

    public function getQueryColumnas($cobroId, $tipoNomina, $modulos, $keyCuadraturas)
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
