<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Caja extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha_apertura', //DATE NOT NULL,
        'fecha_cierre', //DATE NULL DEFAULT NULL,
        'total_caja', //BIGINT(20) NULL DEFAULT NULL,
        'total_debito', //BIGINT(20) NULL DEFAULT NULL,
        'total_credito', //BIGINT(20) NULL DEFAULT NULL,
        'total_diferencia', //BIGINT(20) NULL DEFAULT NULL,
        'cantidad_comprobante', //BIGINT(20) NULL DEFAULT NULL,
        'user_id', //BIGINT(20) UNSIGNED NOT NULL,
        'empresa_id', //BIGINT(20) UNSIGNED NOT NULL,
        'estado_id', //BIGINT(20) UNSIGNED NOT NULL,
        'created_at', //TIMESTAMP NULL DEFAULT NULL,
        'updated_at', //TIMESTAMP NULL DEFAULT NULL,
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public static function cierreCaja($caja_id, $total_debito, $total_credito, $cantidad, $forzarCierre, $user_id)
    {

        $est = 0;
        $estado_id = 10;//cerrada

        if( (($total_debito == $total_credito)) || (($total_debito <> $total_credito) && ($forzarCierre == true) )  )
        {

            $est = Caja::where('id', $caja_id)
                        ->update([
                            'fecha_cierre' => now(),
                            'total_caja' => $total_credito,
                            'total_debito' => $total_debito,
                            'total_credito' => $total_credito,
                            'total_diferencia' => $total_credito - $total_debito,
                            'cantidad_comprobante' => $cantidad,
                            'estado_id' => $estado_id,
                            'updated_at' => now()
            ]);

            if( $est )
            {

                ComprobanteEncabezado::updateEncabezado($caja_id, $user_id);
                ComprobanteDetalle::updateDetalle($caja_id, $user_id);
                Credito::updateCreditoCierreCaja($caja_id);
                Debito::updateDebitoCierreCaja($caja_id);
    
            }

        }

        return $est;

    }

    public static function aperturarCaja()
    {
        $user = Auth::user();
        $caja_id = 0;
        $fecha_apertura = now();
        $user_id = $user->id;
        $empresa_id = $user->empresa_id;
        $estado_id = 8;//aperturada
        $created_at = now();
        $updated_at = now();

        $caja = Caja::create([
            'fecha_apertura' => $fecha_apertura,
            'user_id' => $user_id,
            'empresa_id' => $empresa_id,
            'estado_id' => $estado_id,
            'created_at' => $created_at,
            'updated_at' => $updated_at
        ]);
        $caja_id = $caja->id;

        return $caja_id;

    }

    public static function aperturarCajaUser($user_id)
    {
        $user = User::find($user_id);
        $caja_id = 0;
        $fecha_apertura = now();
        $user_id = $user->id;
        $empresa_id = $user->empresa_id;
        $estado_id = 8;//aperturada
        $created_at = now();
        $updated_at = now();

        $caja = Caja::create([
            'fecha_apertura' => $fecha_apertura,
            'user_id' => $user_id,
            'empresa_id' => $empresa_id,
            'estado_id' => $estado_id,
            'created_at' => $created_at,
            'updated_at' => $updated_at
        ]);
        $caja_id = $caja->id;

        return $caja_id;

    }
}
