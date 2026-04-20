<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ColumnaNomina extends Model
{
    use HasFactory;

    protected $fillable = 
    [
        'modulo',
        'tipo',
        'cobro_id',
        'rendicion_recaudador_id',
        'columna_id',
        'indice',
        'titulo',
        'formato',
        'formateo_entrada',
        'formateo_salida',
        'editable',
        'hoja_excel',
        'formateo_matriz',
        'origen',
        'valor_fijo',
        'valor_matriz',
        'ancho',
        'grilla',
        'key',
        'key_cuadratura',
        'nulo',
        'tipo_input',
        'enlace_sql',
        'base_campo',
        'auxiliar_nombre',
        'auxiliar_campo',
        'actualizar',
        'actualizar_campo',
        'proceso',
        'columnable_id',
        'columnable_type',
        'categoria',
        'filtro_exportar',
        'estado_id',
        'created_at',
        'updated_at'
    ];
    
    public $timestamps = false;

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function columna(){
        return $this->hasOne(Columna::class, "id", "columna_id");
    }    

    public static function getColunmasNominaTodoCobroId($cobro_id, $tipo = "entrada")
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz', 
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                                                       
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.estado_id', 1)
                                ->where('columnas.modulo', 'deudas')
                                ->whereNotIn('columna_nominas.columna_id', [1, 47, 48, 96])
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunmaNominaTodoCobroId($cobro_id, $tipo = "entrada")
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz', 
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                                                       
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunmaNominaTipoCliente($tipo, $cobroId, $columnableId, $columnableType)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz', 
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                                                    
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobroId)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.columnable_id', $columnableId)
                                ->where('columna_nominas.columnable_type', $columnableType)
                                 ->where('columna_nominas.modulo', 'deudas')
                                //->where('columna_nominas.estado_id', 1)//1=activo
                                //->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunaNominaBusqueda($cobro_id)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                                                        
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', 'busqueda')
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunaNominaGrilla($cobro_id)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz', 
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                                                       
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.grilla', 'si')
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunmaNominaTipo($tipo, $cobro_id, $hoja = NULL, $modulos = ['deudas'], $categoria = ['empresa'])
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.inicio',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.proceso',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.editable',
                                    'columna_nominas.hoja_excel',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',
                                    'columnas.id as id_columna',                                    
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->when(!empty($hoja), fn ($query) => 
                                    $query->where('columna_nominas.hoja_excel', $hoja)
                                )
                                ->whereIn('columna_nominas.categoria', $categoria)
                                ->whereIn('columnas.modulo', $modulos)
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunmaMaxIndice($tipo, $cobro_id, $hoja = NULL)
    {
        $sql = ColumnaNomina::select(DB::Raw('MAX(columna_nominas.indice) as maximo_indice'))
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->when(!empty($hoja), fn ($query) => 
                                    $query->where('columna_nominas.hoja_excel', $hoja)
                                )
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->first();
        return $sql->maximo_indice;
    }

    public static function getColunmaNominaTipoModulo($modulo, $tipo, $cobro_id, $rend_rec_id, $hoja = NULL, $origen = ['base'])
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.inicio',
                                    'columna_nominas.grilla',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.proceso',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.editable',
                                    'columna_nominas.hoja_excel',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',
                                    'columnas.id as id_columna',                                    
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.rendicion_recaudador_id', $rend_rec_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->when(!empty($hoja), fn ($query) => 
                                    $query->where('columna_nominas.hoja_excel', $hoja)
                                )
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->whereIn('columna_nominas.origen', $origen)
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunmaMaxIndiceModulo($modulo, $tipo, $cobro_id, $rend_rec_id, $hoja = NULL, $origen = ['base'])
    {
        $sql = ColumnaNomina::select(DB::Raw('MAX(columna_nominas.indice) as maximo_indice'))
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.rendicion_recaudador_id', $rend_rec_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->when(!empty($hoja), fn ($query) => 
                                    $query->where('columna_nominas.hoja_excel', $hoja)
                                )
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->whereIn('columna_nominas.origen', $origen)
                                ->first();
        return $sql->maximo_indice;
    }

    public static function getColunmaNominaTipoAll($modulo= ['deudas'], array $ids = [])
    {

        $sql = Columna::select(
                            'columnas.id as id_columna',                                    
                            'columnas.titulo as titulo',
                            'columnas.nombre as nombre',
                            'columnas.posicion as posicion',
                            'columnas.nulo',
                            'columnas.tipo_dato',
                            'columnas.largo',
                            'columnas.matriz',
                        )
                        ->whereIn('columnas.modulo', $modulo)
                        ->when(!empty($ids), fn($query) =>  
                           $query->whereNotIn('columnas.id', $ids)
                        )
                        ->orderBy('columnas.titulo', 'asc')
                        ->get();
        return $sql;
    }

    public static function getColunaNomina($cobro_id)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy("columnas.titulo", "ASC")
                                ->get();
        return $sql;
    }

    public static function getColunaNominaTipo($cobro_id, $tipo)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',  
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                  
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                 ->where('columna_nominas.modulo', 'deudas')
                                 //->where('columna_nominas.origen', 'base')
                                //->where('columna_nominas.estado_id', 1)//1=activo
                                //->orderBy('columna_nominas.estado_id', 'asc')
                                //->orderBy('columna_nominas.indice', 'asc')
                                ->orderBy("columnas.titulo", "ASC")
                                ->get();
        return $sql;
    }

    public static function getColunaNominaActivoProceso($cobro_id, $tipo, $origen = ['base', 'actualizar'], $proceso)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.tipo_input',
                                    'columna_nominas.enlace_sql',
                                    'columna_nominas.valor_matriz',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',  
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                  
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.proceso', 'LIKE', "%$proceso%")
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->whereIn('columna_nominas.origen', $origen)
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunaNominaActivoEditable($cobro_id, $tipo, $origen = ['base', 'actualizar'])
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.tipo_input',
                                    'columna_nominas.enlace_sql',
                                    'columna_nominas.valor_matriz',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',  
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',
                                    'columna_nominas.editable',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->whereIn('columna_nominas.editable', ['0', '1'])
                                ->whereIn('columna_nominas.origen', $origen)
                                ->whereNotIn('columna_nominas.columna_id', [96, 163])
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.editable', 'desc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunaNominaActivo($cobro_id, $tipo, $origen = ['base', 'actualizar'], $modulo = 'deudas')
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.inicio',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.tipo_input',
                                    'columna_nominas.enlace_sql',
                                    'columna_nominas.valor_matriz',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columna_nominas.base_campo',
                                    'columna_nominas.editable',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->when($modulo == 'deudas', fn ($query) => 
                                    $query->where('columna_nominas.cobro_id', $cobro_id)
                                )
                                ->when($modulo == 'rendiciones', fn ($query) => 
                                    $query->where('columna_nominas.rendicion_recaudador_id', $cobro_id)
                                )
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->whereIn('columna_nominas.origen', $origen)
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunaReporteActivo($cobro_id, $informeId, $tipo, $informeTipo = NULL, $HojasExcel = NULL, $origen = ['base', 'actualizar'])
    {
        $columnableType = 'App\\Models\\ColumnaInforme';

        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.relleno',
                                    'columna_nominas.direccion',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.tipo_input',
                                    'columna_nominas.enlace_sql',
                                    'columna_nominas.valor_matriz',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columnas.nombre',
                                    'columnas.posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz'
                                )
                                ->where('columna_nominas.cobro_id', '=', $cobro_id)
                                ->where('columna_nominas.tipo', '=', $tipo)
                                ->where('columna_nominas.modulo', '=', 'deudas')
                                ->where('columna_nominas.columnable_id', '=', $informeId)
                                ->where('columna_nominas.hoja_excel', '=', $HojasExcel)
                                ->where('columna_nominas.columnable_type', $columnableType)
                                ->where('columna_nominas.estado_id', '=', 1)//1=activo
                                ->whereIn('columna_nominas.origen', $origen)
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                //->toSql();
                                ->get();

        return $sql;
    }

    public static function getColunaNominaAll($cobro_id, $tipo)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColumnaNominaActivoValorFijo($cobro_id, $tipo, $modulo = 'deudas')
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',   
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                                                     
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->when($modulo == 'deudas', fn ($query) => 
                                    $query->where('columna_nominas.cobro_id', $cobro_id)
                                )
                                ->when($modulo == 'rendiciones', fn ($query) => 
                                    $query->where('columna_nominas.rendicion_recaudador_id', $cobro_id)
                                )
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->where('columna_nominas.origen', 'fijo')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColumnaNominaActivoAutoIncrementar($cobro_id, $tipo, $modulo = 'deudas')
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->when($modulo == 'deudas', fn ($query) => 
                                    $query->where('columna_nominas.cobro_id', $cobro_id)
                                )
                                ->when($modulo == 'rendiciones', fn ($query) => 
                                    $query->where('columna_nominas.rendicion_recaudador_id', $cobro_id)
                                )
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->where('columna_nominas.origen', 'autollenado')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColumnaNominaActivoActualizarIndice($cobro_id, $tipo, $modulo = 'deudas', $origen = ['actualizar-indice'])
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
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
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->when($modulo == 'deudas', fn ($query) => 
                                    $query->where('columna_nominas.cobro_id', $cobro_id)
                                )
                                ->when($modulo == 'rendiciones', fn ($query) => 
                                    $query->where('columna_nominas.rendicion_recaudador_id', $cobro_id)
                                )
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->where('columna_nominas.origen', $origen)
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }    

    public static function getColunaNominaPoliza($cobro_id, $tipo)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo',
                                    'columna_nominas.formato',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.origen', 'base')
                                ->where('columnas.nombre', 'poliza')
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColunaMatrizEstado($cobro_id, $tipo)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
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
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.key_cuadratura',
                                    'columna_nominas.estado_id',
                                    'columnas.nombre as nombre',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.auxiliar_nombre',
                                    'columna_nominas.auxiliar_campo',                                    
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columnas.nombre', 'estado')
                                ->where('columna_nominas.estado_id', 1)
                                ->first();
        return $sql;
    }

    public static function getColunaCuadraturasRendiciones($rendicionRecaudadorId)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columnas.nombre',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.titulo',
                                    'columna_nominas.campo_cuadratura'
                                )
                                ->where('columna_nominas.tipo', 'rendicion')
                                ->where('columna_nominas.key_cuadratura', 'si')
                                ->where('columna_nominas.rendicion_recaudador_id', $rendicionRecaudadorId)
                                ->where('columna_nominas.estado_id', 1)
                                ->get();
        return $sql;
    }  
    
    public static function getColumnasNominasRendicionRecaudador($rendicionRecaudadorId, $cobroId, $tipo, $origen = ['base', 'actualizar'], $modulo = 'deudas')
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.columna_id',
                                    'columna_nominas.titulo',
                                    'columna_nominas.editable',
                                    'columna_nominas.formateo_entrada',
                                    'columnas.nombre',
                                    'columnas.tipo_dato'
                                )
                                ->whereNotIn('columnas.nombre', ['fijo', 'omitir'])
                                ->where('columna_nominas.cobro_id', $cobroId)
                                ->where('columna_nominas.rendicion_recaudador_id', $rendicionRecaudadorId)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->where('columna_nominas.grilla', 'si')
                                ->whereIn('columna_nominas.origen', $origen)
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }

    public static function getColumnasNominasRendicionRecaudadorAll($rendicionRecaudadorId, $cobroId, $tipo, $origen = ['base', 'actualizar'], $modulo = 'deudas')
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.columna_id',
                                    'columna_nominas.titulo',
                                    'columna_nominas.editable',
                                    'columna_nominas.formateo_entrada',
                                    'columnas.nombre',
                                    'columnas.tipo_dato'
                                )
                                ->whereNotIn('columnas.nombre', ['fijo', 'omitir'])
                                ->where('columna_nominas.cobro_id', $cobroId)
                                ->where('columna_nominas.rendicion_recaudador_id', $rendicionRecaudadorId)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', $modulo)
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->whereIn('columna_nominas.origen', $origen)
                                ->orderBy('columna_nominas.estado_id', 'asc')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();
        return $sql;
    }    
}
