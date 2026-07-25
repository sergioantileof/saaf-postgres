<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banco extends Model
{
    use HasFactory;

    //protected $connection = '';
    protected $table = 'bancos';

    protected $fillable = [
        'codigo',
        'titulo',
        'abreviado'
    ];

    //Relación uno a muchos
    public function cartola(){
        return $this->hasOne(Cartola::class, 'banco_id');
    }

    public function clienteMedioPago()
    {
        return $this->morphOne(ClienteMedioPago::class, 'pagable', 'pagable_id');
    }    
    
}
