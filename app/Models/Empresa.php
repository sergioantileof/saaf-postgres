<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'razon_social',
        'rut',
        'dv',
        'persona',
        'email',
        'telefono',
        'created_at',
        'updated_at'
    ];

    //Relación uno a muchos
    public function cobros(){
        return $this->hasMany(Cobro::class);
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
}
