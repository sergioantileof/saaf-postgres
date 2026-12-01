<?php

namespace App\Services\FormReader\Exceptions;

use Throwable;

/**
 * Error al comunicarse con la API de Claude.
 *
 * $retryable indica si vale la pena reintentar (429 límite de tasa, 529 sobrecarga,
 * 5xx o problemas de red) o si el error es definitivo (400, 401, 403...).
 */
class ClaudeApiException extends FormReaderException
{
    public function __construct(
        string $message,
        public readonly bool $retryable = false,
        public readonly ?int $httpStatus = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $httpStatus ?? 0, $previous);
    }
}
