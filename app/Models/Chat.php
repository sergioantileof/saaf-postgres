<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{

    protected $table = 'chats';

    protected $fillable = [
        'origen',
        'user_id',
        'user_asigna_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    //Relaciones uno a uno
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function userAsigna(){
        return $this->hasOne(User::class, "id", "user_asigna_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    //Relación uno a muchos
    public function mensajes()
    {
        return $this->hasMany(ChatsMensaje::class, "id", "chat_id");
    }
}
