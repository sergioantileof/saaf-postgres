<?php

namespace App\Enums;

/**
 * Estados de un lote de carga.
 */
enum FormBatchStatus: string
{
    case Borrador             = 'borrador';               // el usuario está subiendo archivos
    case EnCola               = 'en_cola';                // enviado a procesar
    case Procesando           = 'procesando';
    case Completado           = 'completado';
    case CompletadoConErrores = 'completado_con_errores';

    public function label(): string
    {
        return match ($this) {
            self::Borrador             => 'Borrador',
            self::EnCola               => 'En cola',
            self::Procesando           => 'Procesando',
            self::Completado           => 'Completado',
            self::CompletadoConErrores => 'Completado con errores',
        };
    }
}
