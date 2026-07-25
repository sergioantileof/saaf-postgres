<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoCca extends Model
{
    use HasFactory;

    protected $table = 'saldo_ccas';

    protected $fillable = [
        'fechacomp',
        'horacomp',
        'tipotx',
        'fechagen',
        'horagen',
        'nsecuencia',
        'tipomsg',
        'codtrans',
        'monto',
        'timestampcca',
        'ntrace',
        'fechaifo',
        'horaifo',
        'codaut',
        'codrsp',
        'bcoori',
        'ctaori',
        'rutgirador',
        'dvgirador',
        'nomgirador',
        'bcodest',
        'ctadest',
        'rutdestina',
        'dvdestina',
        'nomdestina',
        'refer',
        'indtefmasiva',
        'noperacion',
        'fecha',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('saldo_ccas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
    
}
