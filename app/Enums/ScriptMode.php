<?php

namespace App\Enums;

/**
 * Modo de conversación del bot.
 *  - Script (A): lee el guion y hace preguntas fijas. Claude solo genera la conclusión.
 *  - Conversational (B): Claude responde en tiempo real a lo que dice el cliente.
 */
enum ScriptMode: string
{
    case Script = 'script';
    case Conversational = 'conversational';

    public function label(): string
    {
        return match ($this) {
            self::Script => 'Guion fijo (A)',
            self::Conversational => 'Conversacional con IA (B)',
        };
    }
}
