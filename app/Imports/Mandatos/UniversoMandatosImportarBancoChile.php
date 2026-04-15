<?php

namespace App\Imports\Mandatos;

use App\Helpers\Fechas;
use App\Models\AgendaProceso;
use App\Models\UniversoMandato;
use App\Models\UniversoTemporalMandato;
use Illuminate\Support\Facades\DB;

class UniversoMandatosImportarBancoChile
{

    public $categoria;
    public $codigoBanco;
    public $delimitador;
    public $rutaDescarga;
    public $fileName;
    public $IdAgenda;
    public $categoriaAgenda;
    public $totalRegistros;
    public $rowsGuardados;
    public $totalEliminados;
    public $totalNuevos;

    public function __construct($categoria, $codigoBanco, $delimitador, $importar, $IdAgenda, $categoriaAgenda)
    {
        $this->categoria = $categoria;
        $this->codigoBanco = $codigoBanco;
        $this->delimitador = $delimitador;
        $this->rutaDescarga = $importar;
        $this->IdAgenda = $IdAgenda;
        $this->categoriaAgenda = $categoriaAgenda; 
        $this->fileName = basename($importar);

        $this->truncateTable();

    }

    public function generarImportacion()
    {

        $manejo_del_archivo = fopen($this->rutaDescarga, "r");

        //variables para seguir una secuencia
        $f = 0;
        $p = 0;
        $i = 0;
        $contar = 0;
        $insert = [];
        
        while(($fila = fgets($manejo_del_archivo)) !== false)
        {

            if($f >= 0)
            {
            
                if( ($p % $this->largoRegistroAvance()) == 0)
                {
                    $msj = 'Filas procesadas: ' . number_format(($f+1), 0, ',', '.');
                    AgendaProceso::updateAgenda($this->IdAgenda, 16, $msj, 'importacion', $this->categoriaAgenda);
                }                

                $bancoDebitador = substr($fila, 0, 3);
                $convenio = substr($fila, 3, 3);
                $bancoConcentrador =  substr($fila, 6, 3);
                $tipoRegistro =  substr($fila, 9, 1);
                $identificador = substr($fila, 10, 22);
                $espacio = substr($fila, 32, 1);
                $fechaUniverso = substr($fila, 33, 4).'-'.substr($fila, 37, 2).'-'.substr($fila, 39, 2);
                $fechaActivacion = substr($fila, 41, 4).'-'.substr($fila, 45, 2).'-'.substr($fila, 47, 2) . " 12:00:00";

                if( $tipoRegistro === "D")
                {

                    $insert[$i]['categoria'] = $this->categoria;
                    $insert[$i]['banco_concentrador'] = $bancoConcentrador;
                    $insert[$i]['banco_debitador'] = $bancoDebitador;
                    $insert[$i]['tipo'] = "MA";
                    $insert[$i]['convenio'] = $convenio;
                    $insert[$i]['identificador'] = $identificador;
                    $insert[$i]['cuenta'] = NULL;
                    $insert[$i]['fecha_expira'] = NULL;
                    $insert[$i]['codigo_comision'] = NULL;
                    $insert[$i]['tipo_accion'] = 1;
                    $insert[$i]['estado'] = "VIG";
                    //$insert[$i]['fecha_activacion'] = (Fechas::fechaValida($fechaActivacion)) ? $fechaActivacion : NULL;
                    $insert[$i]['fecha_activacion'] = (strtotime($fechaActivacion)) ? $fechaActivacion : NULL;
                    

                    $insert[$i]['created_at'] = NOW();
                    $insert[$i]['updated_at'] = NOW();
                    

                    if( $p%$this->largoInsert() == 0 )
                    {
                        UniversoTemporalMandato::insert($insert);
                        
                        $insert = [];
                        $i = 0;
                    }     

                    $contar++;

                }

            }

            $this->rowsGuardados = $contar;
                
            $f++;
            $p++;
            $i++;

        }//FIN Iteración de cada fila del archivo


        if( count($insert) > 0 )
        {
            //UniversoMandato::insert($insert);
            UniversoTemporalMandato::insert($insert);
            $insert = [];
            $i = 0;
        }    
        
        $msj = 'Filas procesadas: ' . number_format($contar, 0, ',', '.');
        AgendaProceso::updateAgenda($this->IdAgenda, 16, $msj, 'importacion', $this->categoriaAgenda);

        fclose($manejo_del_archivo);


        $this->totalRegistros = $contar;   

        $this->totalEliminados = $this->getMandatosEliminados($this->categoria);
        $this->totalNuevos = $this->getMandatosNuevos($this->categoria);

    }

    public function getMandatosEliminados($categoria)
    {

        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Identificando mandatos eliminados', 'importacion', $this->categoriaAgenda);

        $eliminados = UniversoMandato::where("categoria", "=", $categoria)
                                ->whereNotExists(function ($query) use($categoria){
                                    $query->select(DB::raw(1))
                                    ->from('universo_temporal_mandatos')
                                    ->where("categoria", "=", $categoria)
                                    ->whereColumn('universo_temporal_mandatos.categoria', '=', 'universo_mandatos.categoria')
                                    ->whereColumn('universo_temporal_mandatos.convenio', '=', 'universo_mandatos.convenio')
                                    ->whereColumn('universo_temporal_mandatos.identificador', '=', 'universo_mandatos.identificador');
                                })
                                ->get();

        if( $eliminados->count() > 0)
        {
            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Procesando mandatos eliminados', 'importacion', $this->categoriaAgenda);

            foreach($eliminados as $eliminado)
            {
                $id = $eliminado->id;
                UniversoMandato::where('id', '=', $id)->update(['estado_proceso' => 'eliminado', 'novedades' => $this->fileName]);
            }            
        }else{

            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'No se encontraron mandatos eliminados', 'importacion', $this->categoriaAgenda);

        }

        return $eliminados->count();
    }

    public function getMandatosNuevos($categoria)
    {

        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Identificando mandatos eliminados', 'importacion', $this->categoriaAgenda);

        $insert = [];

        $nuevos = UniversoTemporalMandato::where("categoria", "=", $categoria)
                                ->whereNotExists(function ($query) use($categoria){
                                    $query->select(DB::raw(1))
                                    ->from('universo_mandatos')
                                    ->where("categoria", "=", $categoria)
                                    ->whereColumn('universo_mandatos.categoria', '=', 'universo_temporal_mandatos.categoria')
                                    ->whereColumn('universo_mandatos.convenio', '=', 'universo_temporal_mandatos.convenio')
                                    ->whereColumn('universo_mandatos.identificador', '=', 'universo_temporal_mandatos.identificador');
                                })
                                ->get();

        if( $nuevos->count() > 0)
        {
            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Procesando mandatos nuevos', 'importacion', $this->categoriaAgenda);

            $i = 0;
            $contar = 0;
            
            foreach($nuevos as $p => $nuevo)
            {
                $insert[$i]['categoria'] = $nuevo->categoria;
                $insert[$i]['banco_concentrador'] = $nuevo->banco_concentrador;
                $insert[$i]['banco_debitador'] = $nuevo->banco_debitador;
                $insert[$i]['tipo'] = $nuevo->tipo;
                $insert[$i]['convenio'] = $nuevo->convenio;
                $insert[$i]['identificador'] = $nuevo->identificador;
                $insert[$i]['cuenta'] = $nuevo->cuenta;
                $insert[$i]['fecha_expira'] = $nuevo->fecha_expira;
                $insert[$i]['codigo_comision'] = $nuevo->codigo_comision;
                $insert[$i]['tipo_accion'] = $nuevo->tipo_accion;
                $insert[$i]['estado'] = $nuevo->estado;
                $insert[$i]['fecha_activacion'] = $nuevo->fecha_activacion;
                $insert[$i]['estado_proceso'] = 'nuevo';
                $insert[$i]['novedades'] = $this->fileName;
                $insert[$i]['created_at'] = NOW();
                $insert[$i]['updated_at'] = NOW();

                if( $p%$this->largoInsert() == 0 )
                {
                    UniversoMandato::insert($insert);
                    $insert = [];
                    $i = 0;
                } 
                $contar++;
                $i++;

            }

            if( count($insert) > 0 )
            {
                UniversoMandato::insert($insert);
                $insert = [];
                $i = 0;
            }       
        
        }else{

            AgendaProceso::updateAgenda($this->IdAgenda, 16, 'No se encontraron mandatos nuevos', 'importacion', $this->categoriaAgenda);

        }

        return $contar;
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

    public function getTotalEliminados()
    {
        return number_format($this->totalEliminados, 0, ',', '.');
    }
    
    public function getTotalNuevos()
    {
        return number_format($this->totalNuevos, 0, ',', '.');
    }    

    public function truncateTable()
    {
        AgendaProceso::updateAgenda($this->IdAgenda, 16, 'Truncando tabla temporal', 'vaceo tablas', $this->categoriaAgenda);
        UniversoTemporalMandato::where("created_at", ">=", "2026-04-01 00:00:00")->delete();
    }    

}
