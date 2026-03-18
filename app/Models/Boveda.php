<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boveda extends Model
{

    public $timestamps = false;

    protected $fillable = [
	    'titulo',
        'subtitulo',
	    'tipo',
	    'cliente_key',
	    'secret_key',
        'expira_en',
        'expira_fecha',
        'limit',
	    'user_id',
    ];

    public function user()
    {
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function createBoveda($titulo, $subtitulo, $tipo, $cliente_key, $secret_key, $expira_en, $expira_fecha, $limit, $user_id)
    {
        $boveda = Boveda::create([
            'titulo' => $titulo,
            'subtitulo' => $subtitulo,
            'tipo' => $tipo,
            'cliente_key' => $cliente_key,
            'secret_key' => $secret_key,
            'expira_en' => $expira_en,
            'expira_fecha' => $expira_fecha,
            'limit' => $limit,
            'user_id' => $user_id   
        ]); 

        return $boveda;
    }

}
