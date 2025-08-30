<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    use HasFactory;

    // uno a muchos intervo
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deuda()
    {
        return $this->belongsTo(Deuda::class);
    }
    
}
