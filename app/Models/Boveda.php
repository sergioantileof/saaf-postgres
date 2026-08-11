<?php

namespace App\Models;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Boveda extends Model
{

    protected $table = 'bovedas';

    public $timestamps = false;

    protected $fillable = [
	    'titulo',
        'subtitulo',
	    'tipo',
        'url_externa',
	    'cliente_key',
	    'secret_key',
        'expira_en',
        'expira_fecha',
        'limit',
	    'user_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            $tipoPersonaId = Auth::user()->tipo_persona_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId, $tipoPersonaId) {
                if($tipoPersonaId !== 1)
                {
                    $builder->where('bovedas.empresa_id', '=', $empresaId);
                }
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }

        static::addGlobalScope('orderById', function (Builder $query) {
            $query->orderBy('bovedas.id', 'asc');
        });
    }

    public function user() {
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }

    public static function createBoveda($titulo, $subtitulo, $tipo, $url_externa, $cliente_key, $secret_key, $expira_en, $expira_fecha, $limit, $user_id)
    {
        $boveda = Boveda::create([
            'titulo' => $titulo,
            'subtitulo' => $subtitulo,
            'tipo' => $tipo,
            'url_externa' => $url_externa,
            'cliente_key' => $cliente_key,
            'secret_key' => $secret_key,
            'expira_en' => $expira_en,
            'expira_fecha' => $expira_fecha,
            'limit' => $limit,
            'user_id' => $user_id   
        ]); 

        return $boveda;
    }

    public static function getBovedaById(int $id)
    {
        $matrizBoveda = [];

        $boveda = Boveda::find($id);

        if(!empty($boveda))
        {
            $matrizBoveda['cliente_key'] = $boveda->cliente_key;
            $matrizBoveda['secret_key'] = Crypt::decryptString($boveda->secret_key);
            $matrizBoveda['url_externa'] = $boveda->url_externa;
            $matrizBoveda['limit'] = $boveda->limit;
            $matrizBoveda['expira_en'] = $boveda->expira_en;
            $matrizBoveda['fecha_expira'] = $boveda->fecha_expira;
        }

        return $matrizBoveda;
          
    }

    public static function getBovedaByIdSecret(int $id)
    {

        $secret_key = NULL;
        $boveda = Boveda::find($id);

        if(!empty($boveda))
        {
           $secret_key = Crypt::decryptString($boveda->secret_key);
        }

        return $secret_key;
          
    }    

}
