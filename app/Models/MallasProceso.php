<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MallasProceso extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'estado_id',
	    'created_at',
	    'updated_at',
    ];

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
