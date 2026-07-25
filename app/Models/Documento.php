<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documentos';

    protected $fillable = [
        'storage',
        'titulo',
        'extension',
        'ruta',
        'tamano',
        'cantidad',
        'parametro1',
        'parametro2',
        'parametro3',
        'parametro4',
        'rut',
        'modulo',
        'modulo_id',
        'modulo_type',
        'user_id',
        'cobro_id',
        'empresa_id',
        'deuda_id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('documentos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function cobro(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public static function createDocumento(array $datos)
    {

        $documento = Documento::where("titulo", "=", $datos['titulo'])
                                ->where("rut", "=", $datos['rut'])
                                ->where("modulo", "=", $datos['modulo'])
                                ->where("empresa_id", "=", $datos['empresa_id'])
                                ->first();

            if(empty($documento))
            {
                $docto = Documento::create([
                    'titulo' => $datos['titulo'],
                    'extension' => $datos['extension'],
                    'ruta' => $datos['ruta'],
                    'tamano' => $datos['tamano'],
                    'cantidad' => $datos['cantidad'],
                    'parametro1' => $datos['parametro1'],
                    'parametro2' => $datos['parametro2'],
                    'parametro3' => $datos['parametro3'],
                    'parametro4' => $datos['parametro4'],
                    'rut' => $datos['rut'],
                    'modulo' => $datos['modulo'],
                    'modulo_id' => $datos['modulo_id'],
                    'modulo_type' => $datos['modulo_type'],
                    'user_id' => $datos['user_id'],
                    'cobro_id' => $datos['cobro_id'],
                    'empresa_id' => $datos['empresa_id'],
                    'deuda_id' => NULL,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);

                $id = $docto->id;
            }else{
                $id = $documento->id;
            }

        return $id;
    }
}
