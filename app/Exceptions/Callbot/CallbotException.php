<?php

namespace App\Exceptions\Callbot;

use RuntimeException;

/**
 * Error controlado del módulo de llamados (Callbot).
 * Permite distinguir fallas de integración de errores inesperados en los logs.
 */
class CallbotException extends RuntimeException
{
    /** Contexto adicional para el log (respuesta HTTP, ids, etc.) */
    public array $context = [];

    public static function withContext(string $message, array $context = [], ?\Throwable $previous = null): static
    {
        $e = new static($message, 0, $previous);
        $e->context = $context;

        return $e;
    }
}
