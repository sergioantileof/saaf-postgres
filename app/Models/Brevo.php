<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Brevo extends Model
{
    use HasFactory;

    protected $table = 'brevos';

    protected $fillable = [
        'id_webhook',
        'email',
        'mensaje_id',
        'date',
        'tag',
        'evento',
        'asunto',
        'ip_envio',
        'ts',
        'ts_epoch',
        'ts_event',
        'link',
        'mirror_link',
        'reason',
        'email_envio',
        'navegador',
        'dispositivo',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('brevos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    //Relación uno a uno
    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }

}
