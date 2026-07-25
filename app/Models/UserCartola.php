<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCartola extends Model
{
    use HasFactory;

    protected $table = 'user_cartolas';

    protected $fillable = [
        'user_id',
        'cartola_id',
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

    public function cartola(){
        return $this->hasOne(Cartola::class, "id", "cartola_id");
    }
}
