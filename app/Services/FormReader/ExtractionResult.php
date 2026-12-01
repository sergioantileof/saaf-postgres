<?php

namespace App\Services\FormReader;

/**
 * Resultado normalizado de la lectura de un documento completo.
 */
final class ExtractionResult
{
    /**
     * @param  array<int, array{
     *     key:string, value:string, page_number:int, position:int,
     *     confidence:float, legible:bool, notes:?string
     * }>  $fields
     */
    public function __construct(
        public readonly ?string $title,
        public readonly array $fields,
        public readonly ?string $notes,
        public readonly string $model,
        public readonly int $inputTokens,
        public readonly int $outputTokens,
    ) {
    }
}
