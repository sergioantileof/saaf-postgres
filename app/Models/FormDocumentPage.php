<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Página rasterizada (JPEG) de un documento. Un PNG/JPG tiene 1 página;
 * un PDF o TIFF puede tener varias.
 */
class FormDocumentPage extends Model
{
    protected $fillable = [
        'form_document_id', 'page_number', 'disk', 'path', 'width', 'height',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(FormDocument::class, 'form_document_id');
    }
}
