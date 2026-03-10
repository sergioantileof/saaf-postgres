<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Importador extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'frecuencia',
        'ejecucion',
        'formato',
        'modulo',
        'descripcion',
        'campo_cuenta',
        'disco_id',
        'estado_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];

    public function disco()
    {
        return $this->hasOne(Disco::class, "id", "disco_id");
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user()
    {
        return $this->hasOne(User::class, "id", "user_id");
    }
}