<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Bitacora extends Model
{
    use HasFactory;

    protected $table = 'bitacoras';

    protected $fillable = [
        'bitacora_tipo_id',
        'categoria',
        'fecha',
        'glosa',
        'parametro1',
        'parametro2',
        'parametro3',
        'parametro4',
        'rut',
        'texto',
        'seguimiento_accion',
        'seguimiento_fecha',
        'seguimiento_estado',
        'clasificacion',
        'modulo',
        'modulo_id',
        'modulo_type',
        'user_id',
        'cobro_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];
    
    protected $casts = [
        'fecha' => 'datetime',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('bitacoras.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function bitacora_tipo(){
        return $this->hasOne(BitacoraTipo::class, "id", "bitacora_tipo_id");
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }
        
    public function deuda()
    {
        return $this->belongsTo(Deuda::class, "id", "deuda_id");
    }

    public static function createBitacora(array $matrizBitacora)
    {

        $user_id = ( !isset(Auth::user()->id) ) ? 1 : Auth::user()->id;
        $empresa_id = ( !isset($matrizBitacora['empresa_id']) ) ? Auth::user()->empresa_id : $matrizBitacora['empresa_id'];
        $cobro_id = ( !isset($matrizBitacora['cobro_id']) ) ? 1 : $matrizBitacora['cobro_id'];
        $seguimiento_accion = ( !isset($matrizBitacora['seguimiento_accion']) ) ? NULL : $matrizBitacora['seguimiento_accion'];
        $seguimiento_fecha = ( !isset($matrizBitacora['seguimiento_fecha']) ) ? NULL : $matrizBitacora['seguimiento_fecha'];
        $seguimiento_estado = ( !isset($matrizBitacora['seguimiento_estado']) ) ? NULL : $matrizBitacora['seguimiento_estado'];
        $clasificacion = ( !isset($matrizBitacora['clasificacion']) ) ? 'observación' : $matrizBitacora['clasificacion'];

        $bitacora = Bitacora::create([
                'bitacora_tipo_id' => $matrizBitacora['bitacora_tipo_id'],
                'categoria' => $matrizBitacora['categoria'],
                'fecha' => $matrizBitacora['fecha'],
                'glosa' => $matrizBitacora['glosa'],
                'parametro1' => $matrizBitacora['parametro1'],
                'parametro2' => $matrizBitacora['parametro2'],
                'parametro3' => $matrizBitacora['parametro3'],
                'parametro4' => $matrizBitacora['parametro4'],
                'rut' => $matrizBitacora['rut'],
                'texto' => $matrizBitacora['texto'],
                'seguimiento_accion' => $seguimiento_accion,
                'seguimiento_fecha' => $seguimiento_fecha,
                'seguimiento_estado' => $seguimiento_estado,
                'clasificacion' => $clasificacion,
                'modulo' => $matrizBitacora['modulo'],
                'modulo_id' =>  $matrizBitacora['modulo_id'],
                'modulo_type' => $matrizBitacora['modulo_type'],
                'user_id' => $user_id,
                'empresa_id' => $empresa_id,
                'cobro_id' => $cobro_id,
                'created_at' => now(),
                'updated_at' => now()
        ]);

        return $bitacora->id;

    }
}
