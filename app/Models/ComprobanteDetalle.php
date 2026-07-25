<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ComprobanteDetalle extends Model
{
    use HasFactory;

    protected $table = 'comprobante_detalles';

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
        'concepto_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('comprobante_detalles.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function debito(){
        return $this->hasOne(Debito::class, "id", "debito_id");
    }

    public function credito(){
        return $this->hasOne(Credito::class, "id", "credito_id");
    }

    public function rendicion(){
        return $this->hasOne(Rendicion::class, "id", "rendicion_id");
    }

    public function caja(){
        return $this->hasOne(Caja::class, "id", "caja_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estadoTable(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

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
        $concepto_id = ( !isset($matriz['concepto_id']) ) ? NULL : $matriz['concepto_id'];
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
            'debito_id' => $debito_id,
            'credito_id' => $credito_id,
            'rendicion_id' => $rendicion_id,
            'fecha' => $fecha,
            'total_debito' => $total_debito,
            'total_credito' => $total_credito,
            'total_diferencia' => $total_diferencia,
            'documento' => $documento,
            'tipo_documento' => $tipo_documento,
            'encabezado_id' => $encabezado_id,
            'caja_id' => $caja_id,
            'user_id' => $user_id,
            'empresa_id' => $empresa_id,
            'estado_id' => 11,
            'created_at' => now(),
            'updated_at' => now(),
            'concepto_id' => $concepto_id,
        ]);

        return $comprobanteDetalle->id;

    }

    public static function updateDetalle(int $caja_id, int $user_id)
    {

        $encabezados = ComprobanteEncabezado::select("id")->where("user_id", $user_id)->where("caja_id", $caja_id)->where("activo", 1)->get();
        $detalles = ComprobanteDetalle::select("id")->whereIn("id", $encabezados)->get();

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
