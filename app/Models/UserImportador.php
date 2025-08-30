<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserImportador extends Model
{
    use HasFactory;

    protected $table = 'user_importadores';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'importador_id'
    ];

    public function user(){
        return $this->belongsTo(User::class, "id", "user_id");
    }

    public function importador(){
        return $this->hasMany(Importador::class, "id", "importador_id");
    }    
}
