<?php

namespace App\Imports\Mandatos;

use App\Models\AgendaProceso;
use App\Models\UniversoMandato;
use App\Models\UniversoTemporalMandato;
use Illuminate\Support\Facades\DB;

class UniversoMandatosImportar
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

            if($f >= 1)
            {
            
                $columna = explode($this->delimitador, $fila);

                if( ($p % $this->largoRegistroAvance()) == 0)
                {
                    $msj = 'Filas procesadas: ' . number_format(($f+1), 0, ',', '.');
                    AgendaProceso::updateAgenda($this->IdAgenda, 16, $msj, 'importacion', $this->categoriaAgenda);
                }                

                $fechaExpira = explode("/", $columna[6]);
                $fecha_expira = "20" . $fechaExpira[1] . "-". $fechaExpira[0] . "-01";

                //20130131 015305
                $fecha = substr($columna[10], 0, 4)."-".substr($columna[10], 4, 2)."-".substr($columna[10], 6, 2);
                $hora = substr($columna[11], 0, 2).":".substr($columna[11], 2, 2).":".substr($columna[11], 4, 2);

                $insert[$i]['categoria'] = $this->categoria;
                $insert[$i]['banco_concentrador'] = $this->codigoBanco;
                $insert[$i]['banco_debitador'] = $this->codigoBanco;
                $insert[$i]['tipo'] = $columna[0];
                $insert[$i]['convenio'] = $columna[1];
                $insert[$i]['identificador'] = $columna[2];
                $insert[$i]['cuenta'] = $columna[5];
                $insert[$i]['fecha_expira'] = $fecha_expira;
                $insert[$i]['codigo_comision'] = $columna[7];
                $insert[$i]['tipo_accion'] = $columna[8];
                $insert[$i]['estado'] = $columna[9];
                $insert[$i]['fecha_activacion'] = $fecha . " " . $hora;
                $insert[$i]['created_at'] = NOW();
                $insert[$i]['updated_at'] = NOW();
                

                if( $p%$this->largoInsert() == 0 )
                {
                    //UniversoMandato::insert($insert);
                    UniversoTemporalMandato::insert($insert);
                    
                    $insert = [];
                    $i = 0;
                }     

                $contar++;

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
