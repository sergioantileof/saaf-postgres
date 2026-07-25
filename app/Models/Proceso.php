<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    use HasFactory;

    protected $table = 'procesos';

    protected $fillable = [
        'modulo',
        'titulo',
        'indice',
        'nombre',
        'ruta',
        'reejecucion'
    ];

    public $timestamps = false;

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

}
