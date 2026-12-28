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

    // Tipo de error (columna tipo_error, punto 4.2).
    public const TIPO_TIMEOUT = 'timeout';
    public const TIPO_DNS = 'dns';
    public const TIPO_CONEXION = 'conexion';
    public const TIPO_SSL = 'ssl';
    public const TIPO_VALIDACION = 'validacion';
    public const TIPO_SERVIDOR = 'servidor';
    public const TIPO_CONFIGURACION = 'configuracion';
    public const TIPO_DATOS = 'datos';
    public const TIPO_INTERNO = 'interno';

    public const TIPOS_ERROR = [
        self::TIPO_TIMEOUT       => 'Tiempo de espera agotado',
        self::TIPO_DNS           => 'No se encontró el servidor (DNS)',
        self::TIPO_CONEXION      => 'Sin conexión con la API',
        self::TIPO_SSL           => 'Error de certificado / SSL',
        self::TIPO_VALIDACION    => 'Datos rechazados por la API (4xx)',
        self::TIPO_SERVIDOR      => 'Error interno de la API (5xx)',
        self::TIPO_CONFIGURACION => 'Configuración incompleta',
        self::TIPO_DATOS         => 'Errores bloqueantes en el formulario',
        self::TIPO_INTERNO       => 'Error interno de la plataforma',
    ];

    /** Columnas agregadas por la migración de trazabilidad (2026_12_26). */
    public const COLUMNAS_TRAZABILIDAD = ['intento', 'max_intentos', 'proximo_reintento_at', 'tipo_error', 'detalle_errores'];

    protected $fillable = [
        'form_document_id', 'identificador_externo', 'origen', 'estado', 'http_status', 'mensaje',
        'respuesta', 'payload', 'errores_json', 'duracion_ms', 'user_id',
        'intento', 'max_intentos', 'proximo_reintento_at', 'tipo_error', 'detalle_errores',
    ];

    /** El JSON enviado no se incluye al serializar el modelo (contiene datos personales). */
    protected $hidden = ['payload'];

    protected function casts(): array
    {
        return [
            'http_status'          => 'integer',
            'errores_json'         => 'integer',
            'duracion_ms'          => 'integer',
            'intento'              => 'integer',
            'max_intentos'         => 'integer',
            'proximo_reintento_at' => 'datetime',
            'detalle_errores'      => 'array',
        ];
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

    /**
     * true si con este envío como último se puede reabrir el formulario para corregir (punto 3.4):
     *  - la API respondió con error: cualquier HTTP 4xx o 5xx;
     *  - no se pudo enviar: sin conexión, timeout, errores bloqueantes, configuración incompleta,
     *    API deshabilitada (sin código HTTP).
     * Con HTTP 2xx (recibido por la API) NO se reabre, aunque el cuerpo de la respuesta traiga
     * un rechazo de negocio: por ahora no se interpreta (pendiente de ejemplos reales de la API).
     */
    public function permiteReabrir(): bool
    {
        $http = (int) ($this->http_status ?? 0);
        if ($this->exitoso() || ($http >= 200 && $http < 300)) {
            return false;
        }

        return $http >= 400 || in_array($this->estado, [self::RECHAZADO, self::ERROR, self::OMITIDO], true);
    }

    /** Motivo de la reapertura para la bitácora: "Rechazado (HTTP 400)", "No enviado: sin conexión"… */
    public function motivoReapertura(): string
    {
        $http = (int) ($this->http_status ?? 0);
        if ($http >= 400) {
            return $this->etiqueta().' (HTTP '.$http.($http >= 500 ? ', error de la API' : ', datos rechazados').')';
        }

        return 'No se pudo enviar'.($this->tipoErrorTexto() ? ': '.$this->tipoErrorTexto() : '');
    }

    /** true si hay un reintento automático programado y aún no se ejecuta. */
    public function reintentoPendiente(): bool
    {
        return $this->estado === self::ERROR
            && $this->proximo_reintento_at !== null
            && $this->proximo_reintento_at->isFuture();
    }

    /** "Intento 2 de 4" (o "Intento 2" si no se conoce el máximo). */
    public function textoIntento(): string
    {
        $n = max(1, (int) ($this->intento ?? 1));

        return 'Intento '.$n.($this->max_intentos ? ' de '.$this->max_intentos : '');
    }

    /** "Reintento automático: intento 3 de 4 a las 14:32" o null si no hay uno programado. */
    public function textoReintento(): ?string
    {
        if (! $this->reintentoPendiente()) {
            return null;
        }
        $siguiente = max(1, (int) ($this->intento ?? 1)) + 1;
        $hora = $this->proximo_reintento_at->isToday()
            ? $this->proximo_reintento_at->format('H:i')
            : $this->proximo_reintento_at->format('d-m-Y H:i');

        return 'Reintento automático: intento '.$siguiente.($this->max_intentos ? ' de '.$this->max_intentos : '').' a las '.$hora;
    }

    public function tipoErrorTexto(): ?string
    {
        return $this->tipo_error ? (self::TIPOS_ERROR[$this->tipo_error] ?? $this->tipo_error) : null;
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
