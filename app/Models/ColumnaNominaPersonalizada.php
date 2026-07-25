<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ColumnaNominaPersonalizada extends Model
{
    use HasFactory;

    protected $table = 'columna_nomina_personalizadas';

    public $fillable = [
        'id',
        'modulo',
        'tipo',
        'cobro_id',
        'columna_id',
        'indice',
        'titulo',
        'formato',
        'origen',
        'valor_fijo',
        'ancho',
        'user_id',
        'estado_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('columna_nomina_personalizadas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function nomina() {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function columna() {
        return $this->hasOne(Columna::class, "id", "columna_id");
    }
    
    public function user() {
        return $this->hasOne(User::class, "id", "user_id");
    }
    
    public function estado() {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }    

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
