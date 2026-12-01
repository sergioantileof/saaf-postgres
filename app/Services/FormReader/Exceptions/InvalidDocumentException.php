<?php

namespace App\Services\FormReader\Exceptions;

/**
 * El archivo no es procesable (formato no soportado, corrupto, demasiadas páginas...).
 * Reintentar no sirve: el job falla de inmediato.
 */
class InvalidDocumentException extends FormReaderException
{
}
