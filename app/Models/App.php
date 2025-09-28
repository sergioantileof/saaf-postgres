<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class App extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo',
        'key',
        'valor',
        'url',
        'appsable_id',
        'appsable_type',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function appsable()
    {
        return $this->morphTo();
    }

   
}
