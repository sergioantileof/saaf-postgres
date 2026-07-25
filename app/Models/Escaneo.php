<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Escaneo extends Model
{
    use HasFactory;

    protected $table = 'escaneos';

    protected $fillable = [
        'clasificacion',
        'fila',
        'tipo',
        'texto',
        'ruta',
        'archivo',
        'extension',
        'estado_id',
        'empresa_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('escaneos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public static function createEscaneo($clasificacion, $fila, $tipo, $texto, $ruta, $archivo, $extension, $empresaId, $cobroId)
    {
        $nuevoId = 0;
        $estadoId = 1;//Activo
        $escaneo = Escaneo::where("escaneos.clasificacion", "=", $clasificacion)
                                    ->where("escaneos.fila", "=", $fila)
                                    ->where("escaneos.texto", "=", $texto)
                                    ->where("escaneos.archivo", "=", $archivo)
                                    ->where("escaneos.cobro_id", "=", $cobroId)
                                    ->first();

            if( empty($escaneo) )
            {
                $nuevoEscaneo = Escaneo::create([
                    'clasificacion' => $clasificacion,
                    'fila' => $fila,
                    'tipo' => $tipo,
                    'texto' => $texto,
                    'ruta' => $ruta,
                    'archivo' => $archivo,
                    'extension' => $extension,
                    'estado_id' => $estadoId,
                    'empresa_id' => $empresaId,
                    'cobro_id' => $cobroId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $nuevoId = $nuevoEscaneo->id;
            }
            
        return $nuevoId;
    }
}
