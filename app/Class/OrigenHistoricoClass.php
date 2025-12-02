<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use Illuminate\Support\Facades\Log;

class OrigenHistoricoClass 
{

    public $IdAgenda;
    public $tipo;
    public $cobroId;
    public $subnominaId;
    public $categoriaAgenda;
    public $subCategoriaAgenda;
    public $modulo;
    public $origen;

    public $camposMatriz = [];

    public function __construct($IdAgenda, $tipo, $cobroId, $subnominaId, $categoriaAgenda)
    {
        Log::info('Inicializa');

        $this->origen = ['base-historica'];
        $this->modulo = 'deudas';
        $this->IdAgenda = $IdAgenda;
        $this->tipo = $tipo;
        $this->cobroId = $cobroId;
        $this->subnominaId = $subnominaId;
        $this->categoriaAgenda = $categoriaAgenda;
        $this->subCategoriaAgenda = "actualización base histórica";
        $this->generarMatrizColumnas();

    }

    public function generarMatrizColumnas()
    {
        $columnas = ColumnaNomina::leftJoin("columnas", "columnas.id", "=", "columna_nominas.columna_id")
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.valor_matriz',
                                    'columna_nominas.ancho',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz', 
                                    'columnas.nombre'
                                )
                                ->where("columna_nominas.tipo", "=", "entrada")
                                ->where("columna_nominas.origen", "=", "base-historica")
                                ->where("columna_nominas.modulo", "=", "deudas")
                                ->where("columna_nominas.cobro_id", "=", $this->cobroId)
                                ->get();

        foreach($columnas as $c => $columna)
        {
            $titulo = $columna->titulo;
            $nombre = $columna->nombre;
            $valorMatriz = $columna->valor_matriz;

            $this->camposMatriz[$c]['titulo'] = $titulo;
            $this->camposMatriz[$c]['nombre'] = $nombre;
            $this->camposMatriz[$c]['valor_matriz'] = $valorMatriz;
            
            $valoresMatriz = explode(":", $valorMatriz);

            $this->camposMatriz[$c]['campo_select'] = $valoresMatriz[0];//"periodo";
            $this->camposMatriz[$c]['campos_where'] = $valoresMatriz[1];//"rut_2,afecto,folio_documento";
            $this->camposMatriz[$c]['campo_where_deuda'] = $valoresMatriz[2];//"afecto";
            $this->camposMatriz[$c]['operador_where_deuda'] = $valoresMatriz[3];//"<=";
            $this->camposMatriz[$c]['valor_where_deuda'] = $valoresMatriz[4];//"0";

        }

        return $this->camposMatriz;

    }

    public function generarConsumo()
    {

        $chunk = 2000;
        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Inicia búsqueda y actualización de base histórica.', $this->subCategoriaAgenda, $this->categoriaAgenda);

        Log::info($this->camposMatriz);

        if(count($this->camposMatriz) > 0)
        {

            foreach($this->camposMatriz as $col => $campoMatriz)
            {
                $titulo = $this->camposMatriz[$col]['titulo'];
                $nombre = $this->camposMatriz[$col]['nombre'];
                $campoSelect = $this->camposMatriz[$col]['campo_select'];
                $camposWhere = (!empty($this->camposMatriz[$col]['campos_where'])) ? explode(",", $this->camposMatriz[$col]['campos_where']) : NULL;

                $campoWhereDeuda = $this->camposMatriz[$col]['campo_where_deuda'];
                $operadorWhereDeuda = $this->camposMatriz[$col]['operador_where_deuda'];
                $valorWhereDeuda = $this->camposMatriz[$col]['valor_where_deuda'];


                $CamposSelect = [];
                $update = [];

                $CamposSelect[] = "deudas.id";
                foreach($camposWhere as $campoWhere)
                {
                    $CamposSelect[] = "deudas." . $campoWhere;
                }

                Log::info('Select deudas');

                Deuda::select($CamposSelect)
                    ->where("deudas.cobro_id", "=", $this->cobroId)
                    ->where("deudas.subnomina_id", "=", $this->subnominaId)
                    ->where("deudas.".$campoWhereDeuda, $operadorWhereDeuda, $valorWhereDeuda)
                    ->chunk($chunk, function($datos) use($campoSelect, $camposWhere, $update)
                    {
                        foreach($datos as $q => $dato)
                        {
                            $where = [];
                            $update = [];
                            $deudaId = $dato->id;

                            foreach($camposWhere as $campoWhere)
                            {
                                $where[] = [$campoWhere, "=", abs($dato->$campoWhere)];
                            }

                            $datoBuscado = Deuda::select($campoSelect)
                                                    ->where("cobro_id", "=", $this->cobroId)
                                                    ->where($where)
                                                    ->orderBy("id", "desc")
                                                    ->first();

                            if(!empty($datoBuscado))
                            {
                                $update['fecha_5'] = $datoBuscado->$campoSelect;
                                Deuda::where('id', '=', $deudaId)->where('subnomina_id', '=', $this->subnominaId)->update($update);
                                Log::info($datoBuscado->$campoSelect);

                            }

                            unset($where, $update, $deudaId);

                        }

                        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Filas procesadas ' . ($q+1), $this->subCategoriaAgenda, $this->categoriaAgenda);
                    }
                );
            
            }

            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Finalización actualización de campos desde base histórica.', $this->subCategoriaAgenda, $this->categoriaAgenda);

        }else
        {
            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Finaliza proceso, no existen campos para actualizar.', $this->subCategoriaAgenda, $this->categoriaAgenda);
        }

        return true;
    }
}