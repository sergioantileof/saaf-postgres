<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcrResultado extends Model
{

    protected $table = 'ocr_resultados';

    protected $fillable = [
        'tipo',
        'imagen',
	    'block_type',
	    'confidence',
	    'text',
        'geometry_width',
        'geometry_height',
        'geometry_left',
        'geometry_top',
        'id_block_type',
	    'created_at',
	    'updated_at',
    ];
}
