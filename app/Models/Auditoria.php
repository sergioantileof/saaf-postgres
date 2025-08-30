<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo',
        'estado_id',
        'cobro_id',
        'user_id',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }
}
