<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleHasPermission extends Model
{
    use HasFactory;

    protected $table = 'role_has_permissions';

    public $incrementing = false;

    protected $primaryKey = NULL;

    protected $fillable = [
        'permission_id',
        'role_id',
    ];

}
