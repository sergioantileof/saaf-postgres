<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserBandeja extends Model
{
    use HasFactory;

    protected $table = 'user_bandejas';

    protected $fillable = [
        'user_id',
        'bandeja_id',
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

    public function bandeja(){
        return $this->hasOne(EmailBandeja::class, "id", "bandeja_id");
    }
}
