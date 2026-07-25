<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;


class ComprobanteEncabezado extends Model
{
    use HasFactory;

    protected $table = 'comprobante_encabezados';

    protected $fillable = [
            'fecha',
            'total_comprobante',
            'total_debito',
            'total_credito',
            'total_diferencia',
            'rut_pagador',
            'dv_pagador',
            'nombre_pagador',
            'medio_pago',
            'clasificacion',
            'caja_id',
            'user_id',
            'empresa_id',
            'estado_id',
            'created_at',
            'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('comprobante_encabezados.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
    
    public static function createComprobanteEncabezado(array $matriz)
    {

        $user = Auth::user();
        $empresa = Empresa::where("empresas.id", "=", $user->empresa_id)->first();

        if( !isset($matriz['rut_pagador']) )
        {
            $rut_pagador = $empresa->rut;
            $dv_pagador = $empresa->dv;
            $nombre_pagador = $empresa->razon_social;
        }else{
            $rut_pagador = $matriz['rut_pagador'];
            $dv_pagador = $matriz['dv_pagador'];
            $nombre_pagador = $matriz['nombre_pagador'];            
        }

        $total_comprobante = ( !isset($matriz['total_comprobante']) ) ? NULL : $matriz['total_comprobante'];
        $total_debito = ( !isset($matriz['total_debito']) ) ? NULL : $matriz['total_debito'];
        $total_credito = ( !isset($matriz['total_credito']) ) ? NULL : $matriz['total_credito'];
        $total_diferencia = ( !isset($matriz['total_diferencia']) ) ? NULL : $matriz['total_diferencia'];
        $medio_pago = ( !isset($matriz['medio_pago']) ) ? NULL : $matriz['medio_pago'];
        $clasificacion = ( !isset($matriz['clasificacion']) ) ? NULL : $matriz['clasificacion'];
        $caja_id = $matriz['caja_id'];
        if( !empty($matriz['user_id']) )
        {
            $user_id = $matriz['user_id'];
        }elseif( !empty($user) ){
            $user_id = $user->id;
        }

        if( !empty($matriz['empresa_id']) )
        {
            $empresa_id = $matriz['empresa_id'];
        }elseif( !empty($user) ){
            $empresa_id = $user->empresa_id;
        }

        $comprobanteEncabezado = ComprobanteEncabezado::create([
            'fecha' => now(),//NO NULL
            'total_comprobante' => $total_comprobante,//NULL
            'total_debito' => $total_debito,//NULL
            'total_credito' => $total_credito,//NULL
            'total_diferencia' => $total_diferencia,//NULL
            'rut_pagador' => $rut_pagador,//NO NULL
            'dv_pagador' => $dv_pagador,//NULL
            'nombre_pagador' => $nombre_pagador,//NULL
            'medio_pago' => $medio_pago,//NO NULL
            'clasificacion' => $clasificacion,
            'caja_id' => $caja_id,//NO NULL
            'user_id' => $user_id,//NO NULL
            'empresa_id' => $empresa_id,//NO NULL
            'estado_id' => 11,//por defecto se crea con estado Ingresado NO NULL
            'created_at' => now(),//NULL
            'updated_at' => now()//NULL
        ]);

        return $comprobanteEncabezado->id;

    }

    public static function updateComprobanteEncabezado(int $id, int $total_debito, int $total_credito)
    {

        $est = ComprobanteEncabezado::where('id', $id)
                    ->update([		
                        'total_comprobante' => $total_credito,
                        'total_debito' => $total_debito,
                        'total_credito' => $total_credito,
                        'total_diferencia' => ($total_debito - $total_credito),
                        'updated_at' => now()
                    ]);

        return $est;
    }

    public static function updateActivo(int $id, int $activo)
    {
        $activoEst = ($activo == 1) ? 0 : 1;

        $est = ComprobanteEncabezado::where('id', $id)
                    ->update(['activo' => $activoEst]);

        return $est;
    }

    public static function updateEncabezado(int $caja_id, int $user_id)
    {

        $encabezados = ComprobanteEncabezado::select("id")->where("user_id", $user_id)->where("caja_id", $caja_id)->where("activo", 1)->get();
        $estado_id = 13;

        foreach($encabezados as $encabezado)
        {
        $id = $encabezado->id;
        ComprobanteEncabezado::where('id', $id)
                    ->update([
                            'estado_id' => $estado_id,
                            'updated_at' => now()
                        
                        ]);
        }

        return $encabezados->count();
    }

}
