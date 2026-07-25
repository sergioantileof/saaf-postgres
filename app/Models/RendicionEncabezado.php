<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RendicionEncabezado extends Model
{
    use HasFactory;

	protected $table = 'rendicion_encabezados';

    protected $fillable = [
        'rendicion_recaudador_id',
        'archivo',
        'proceso',
        'categoria',
        'fecha',
        'total',
        'cantidad',
        'comentario',
        'fecha_carga',
        'fecha_cierre',
        'sla',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('rendicion_encabezados.empresa_id', '=', $empresaId);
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

    public static function createRendicionEncabezado(array $matriz)
    {
        $encab = RendicionEncabezado::create($matriz);
        return $encab;
    }

    public static function updateRendicionEncabezado(int $idRendicion, array $matriz)
    {
        $est = RendicionEncabezado::where('id', $idRendicion)->update($matriz);
        return $est;
    }
}
