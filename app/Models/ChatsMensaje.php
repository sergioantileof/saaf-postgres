<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatsMensaje extends Model
{

    protected $table = 'chats_mensajes';

    protected $fillable = [
        'texto',
        'leido',
        'chat_id',
        'user_id',
        'user_asigna_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    //Relaciones uno a uno
    public function chat(){
        return $this->hasOne(Chat::class, "id", "chat_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function userAsigna(){
        return $this->hasOne(User::class, "id", "user_asigna_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }    
}
