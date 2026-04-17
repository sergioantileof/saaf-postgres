<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ComprobanteConcepto extends Model
{
        
    public $timestamps = false;

    protected $fillable = 
    [
        'codigo',
        'titulo',
        'estado_id',
        'cuenta_contable',
        'cuenta_origen'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    protected static function booted()
    {
        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder->orderBy('cuenta_origen', 'asc')->orderBy('codigo', 'asc');
        });
    }    

}
