<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCobro extends Model
{
    use HasFactory;

    protected $table = 'user_cobros';

    protected $fillable = [
        'user_id',
        'cobro_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function cobro(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
}
