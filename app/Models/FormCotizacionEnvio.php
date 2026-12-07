<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Un intento de envío del JSON Cotización a la API Emisión Póliza.
 */
class FormCotizacionEnvio extends Model
{
    protected $table = 'form_cotizacion_envios';

    /** 2xx: la API recibió y procesó la cotización. */
    public const ENVIADO = 'enviado';

    /** 4xx: la API rechazó el contrato o los datos (corregir antes de reintentar). */
    public const RECHAZADO = 'rechazado';

    /** 5xx, sin conexión o error interno: se puede reintentar. */
    public const ERROR = 'error';

    /** No se envió (API deshabilitada, sin credenciales o JSON con datos faltantes). */
    public const OMITIDO = 'omitido';

    // Origen del envío.
    public const ORIGEN_REVISION = 'revision';
    public const ORIGEN_REINTENTO = 'reintento';
    public const ORIGEN_MANUAL = 'manual';
    public const ORIGEN_COMANDO = 'comando';

    protected $fillable = [
        'form_document_id', 'identificador_externo', 'origen', 'estado', 'http_status', 'mensaje',
        'respuesta', 'payload', 'errores_json', 'duracion_ms', 'user_id',
    ];

    /** El JSON enviado no se incluye al serializar el modelo (contiene datos personales). */
    protected $hidden = ['payload'];

    protected function casts(): array
    {
        return ['http_status' => 'integer', 'errores_json' => 'integer', 'duracion_ms' => 'integer'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(FormDocument::class, 'form_document_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Último envío de un documento (null si nunca se envió). */
    public static function ultimoDe(int $documentId): ?self
    {
        return static::where('form_document_id', $documentId)->orderByDesc('id')->first();
    }

    public function exitoso(): bool
    {
        return $this->estado === self::ENVIADO;
    }

    /** Errores que vale la pena reintentar (5xx o sin conexión). Los 4xx requieren corregir datos. */
    public function reintentable(): bool
    {
        return $this->estado === self::ERROR;
    }

    /** Clase del badge en la cabecera del documento. */
    public function badgeClass(): string
    {
        return match ($this->estado) {
            self::ENVIADO   => 'fr-badge fr-badge-success',
            self::RECHAZADO => 'fr-badge fr-badge-danger',
            self::ERROR     => 'fr-badge fr-badge-warning',
            default         => 'fr-badge fr-badge-secondary',
        };
    }

    public function etiqueta(): string
    {
        $http = $this->http_status ? " (HTTP {$this->http_status})" : '';

        return match ($this->estado) {
            self::ENVIADO   => 'Enviado a Emisión Póliza'.$http,
            self::RECHAZADO => 'Rechazado por Emisión Póliza'.$http,
            self::ERROR     => 'Error de envío'.$http,
            default         => 'No enviado',
        };
    }
}
