<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRendicion extends Model
{
    use HasFactory;

    protected $table = 'user_rendiciones';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'rendicion_id'
    ];

    
}
