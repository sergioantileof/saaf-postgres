<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parentesco extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'titulo',
        'categoria',
        'estado_id',
        'created_at',
        'updated_at'
    ];
    
    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
