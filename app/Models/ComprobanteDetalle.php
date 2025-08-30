<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ComprobanteDetalle extends Model
{
    use HasFactory;

    protected $fillable = [
        'debito_id',
        'credito_id',
        'rendicion_id',
        'fecha',
        'total_debito',
        'total_credito',
        'total_diferencia',
        'documento',
        'tipo_documento',
        'encabezado_id',
        'caja_id',
        'user_id',
        'empresa_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    public static function createComprobanteDetalle(array $matriz)
    {

        $user = Auth::user();
        $debito_id = ( !isset($matriz['debito_id']) ) ? NULL : $matriz['debito_id'];
        $credito_id = ( !isset($matriz['credito_id']) ) ? NULL : $matriz['credito_id'];
        $rendicion_id = ( !isset($matriz['rendicion_id']) ) ? NULL : $matriz['rendicion_id'];
        $fecha = ( !isset($matriz['fecha']) ) ? now() : $matriz['fecha'];
        $total_debito = ( !isset($matriz['total_debito']) ) ? 0 : $matriz['total_debito'];
        $total_credito = ( !isset($matriz['total_credito']) ) ? 0 : $matriz['total_credito'];
        $total_diferencia = ( !isset($matriz['total_diferencia']) ) ? 0 : $matriz['total_diferencia'];
        $documento = $matriz['documento'];
        $tipo_documento = ( !isset($matriz['tipo_documento']) ) ? 'genérico' : $matriz['tipo_documento'];;
        $encabezado_id = $matriz['encabezado_id'];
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

        $comprobanteDetalle = ComprobanteDetalle::create([
            'debito_id' => $debito_id,// BIGINT(20) UNSIGNED NULL DEFAULT NULL COMMENT 'tabla cobros corresponde a débitos',
            'credito_id' => $credito_id,// BIGINT(20) UNSIGNED NULL DEFAULT NULL,
            'rendicion_id' => $rendicion_id,// BIGINT(20) UNSIGNED NULL DEFAULT NULL,
            'fecha' => $fecha,// DATE NOT NULL,
            'total_debito' => $total_debito,// BIGINT(20) NULL DEFAULT '0',
            'total_credito' => $total_credito,// BIGINT(20) NULL DEFAULT '0',
            'total_diferencia' => $total_diferencia,// BIGINT(20) NULL DEFAULT '0',
            'documento' => $documento,// ENUM('factura','boleta','nota cobro','transferencia','depósito','vale vista','génerico') NOT NULL COLLATE 'utf8mb4_unicode_ci',
            'tipo_documento' => $tipo_documento,// ENUM('factura','boleta','nota cobro','transferencia','depósito','vale vista','génerico') NOT NULL COLLATE 'utf8mb4_unicode_ci',
            'encabezado_id' => $encabezado_id,// BIGINT(20) UNSIGNED NOT NULL,
            'caja_id' => $caja_id,// BIGINT(20) UNSIGNED NOT NULL,
            'user_id' => $user_id,// BIGINT(20) UNSIGNED NOT NULL,
            'empresa_id' => $empresa_id,// BIGINT(20) UNSIGNED NOT NULL,
            'estado_id' => 11,//por defecto se crea con estado Ingresado NO NULL
            'created_at' => now(),//NULL
            'updated_at' => now()//NULL
        ]);

        return $comprobanteDetalle->id;

    }

    public static function updateDetalle(int $caja_id, int $user_id)
    {

        $encabezados = ComprobanteEncabezado::select("id")->where("user_id", $user_id)->where("caja_id", $caja_id)->where("activo", 1)->get();
        $detalles = ComprobanteDetalle::select("id")->whereIn("id", $encabezados);

        $estado_id = 13;

        foreach($detalles as $detalle)
        {
        $id = $detalle->id;
        ComprobanteDetalle::where('id', $id)
                    ->update([
                            'estado_id' => $estado_id,
                            'updated_at' => now()
                        
                        ]);
        }

        return $detalles->count();
    }

}
