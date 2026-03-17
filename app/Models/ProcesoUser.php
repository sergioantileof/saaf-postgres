<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcesoUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'proceso_id',
        'email_bandeja_id',
        'user_id',
        'procesousersable_id',
        'procesousersable_type',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function proceso(){
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }
    
    public function email_bandeja(){
        return $this->hasOne(EmailBandeja::class, "id", "email_bandeja_id");
    }    

    public function procesousersable()
    {
        return $this->morphTo();
    }
        
}
