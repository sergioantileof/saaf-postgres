<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequerimientoCategoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'estado_id',
        'bandeja_email_id'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function bandeja(){
        return $this->hasOne(EmailBandeja::class, "id", "bandeja_email_id");
    }

}
