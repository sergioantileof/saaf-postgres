<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ComunicacionesCiclo extends Model
{
    public $timestamps = false;

    protected $table = 'comunicaciones_ciclos';

    protected $fillable = [
	    'comunicacion_id',
        'metodo',
        'accion',
        'secuencia',
	    'ciclo',
        'estados',
        'espera_tipo',
 	    'espera_tiempo',
        'template_id',
	    'asunto',
        'envio_titulo',
	    'envio_nombre',
        'respuesta_titulo',
	    'respuesta_nombre',
        'proveedor',
        'estado_id',
        'variables',
        'variables_origen',
        'variables_matriz',
        'archivos_adjuntos',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('comunicaciones_ciclos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    // uno a muchos intervo
    public function comunicacion()
    {
        return $this->hasOne(Comunicacion::class, "id", "comunicacion_id");
    } 
    
    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function template()
    {
        return $this->hasOne(Template::class, "id", "template_id");
    }
    
    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
}
