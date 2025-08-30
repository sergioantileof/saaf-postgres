<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CobroComunicacion extends Model
{
    use HasFactory;

    protected $table = 'cobro_comunicaciones';

    protected $fillable = [
        'cobro_id',
        'template_id',
        'tipo',
        'evento',
        'secuencia',
        'tiempo',
        'observacion',
        'texto',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function template(){
        return $this->hasOne(Template::class, "id", "template_id");
    }

}
