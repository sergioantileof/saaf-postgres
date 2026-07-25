<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EnvioEmailSeguimiento extends Model
{
    use HasFactory;

    protected $table = 'envio_email_seguimientos';

    protected $fillable = [
        'envio_email_id',
        'email',
        'mensaje_id',
        'evento',
        'ide',
        'fecha',
        'ts',
        'ts_evento',
        'ts_epoch',
        'asunto',
        'link',
        'tag',
        'tags',
        'ip_envio',
        'ip',
        'navegador',
        'dispositivo',
        'cobro_id',
        'subnomina_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('envio_email_seguimientos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function envioEmail(){
        return $this->hasMany(EnvioEmail::class, 'id', 'envio_email_id');
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }    
}
