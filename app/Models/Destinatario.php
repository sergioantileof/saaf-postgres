<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinatario extends Model
{
    use HasFactory;

    protected $fillable = [
        'proceso_id',
        'nombre',
        'email',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function proceso()
    {
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }

}
