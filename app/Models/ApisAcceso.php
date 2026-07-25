<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApisAcceso extends Model
{

    protected $table = 'apis_accesos';

    public $timestamps = false;

    protected $fillable = [
        'cliente',
        'nombre',
        'token_type',
        'expires_in',
        'ext_expires_in',
        'access_token',
        'expired_at'
    ];
}
