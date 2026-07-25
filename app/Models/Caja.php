<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Caja extends Model
{
    use HasFactory;

    protected $table = 'cajas';

    protected $fillable = [
        'fecha_apertura',
        'fecha_cierre',
        'total_caja',
        'total_debito',
        'total_credito',
        'total_diferencia',
        'cantidad_comprobante',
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
                $builder->where('cajas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
    
    public function user() {
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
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
