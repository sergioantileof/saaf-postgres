<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoCca extends Model
{
    use HasFactory;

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
    ];
}
