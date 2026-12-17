<?php

namespace App\Services\FormReader\Despachos;

use App\Models\CobroComprobante;
use App\Models\Configuracion;
use App\Models\FormDespacho;
use App\Models\User;
use App\Support\FormReader\CodigoBarras128;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Despacho de documentos: registro en form_despacho y PDF con logos y código de barras.
 *
 * Parámetros en la tabla configuraciones (grupo form_reader_despacho, subgrupo pdf).
 * Una fila con cobro_id vacío vale para toda la empresa; una con cobro_id vale sólo para esa
 * nómina y tiene prioridad. Si un parámetro no existe se usa el valor por defecto.
 *   - titulo          Título del PDF.
 *   - logo_cliente    Archivo en public/assets/images/brand-logos. Si está vacío se usa el
 *                     logo del comprobante de la nómina (cobro_comprobantes.logo).
 *   - logo_proveedor  Archivo en public/assets/images/brand-logos.
 *   - digitos_codigo  Largo del número del código de barras (8 a 18, par recomendado).
 */
class DespachoDocumentos
{
    public const GRUPO = 'form_reader_despacho';

    /** Máximo de documentos por despacho (columna integer unsigned). */
    public const CANTIDAD_MAXIMA = 100000;

    private const DIR_LOGOS = 'assets/images/brand-logos';

    private const DEFAULTS = [
        'titulo' => 'Despacho de Documentos',
        'logo_cliente' => null,
        'logo_proveedor' => 'logo-k-leu1-1.png',
        'digitos_codigo' => 12,
    ];

    /** Intentos para obtener un código de barras que no exista. */
    private const INTENTOS_CODIGO = 10;

    /**
     * Registra el despacho con un código de barras único.
     *
     * @throws RuntimeException si no se pudo grabar.
     */
    public function crear(int $cobroId, int $empresaId, int $cantidad, User $usuario): FormDespacho
    {
        if ($cantidad < 1 || $cantidad > self::CANTIDAD_MAXIMA) {
            throw new RuntimeException('La cantidad de documentos debe estar entre 1 y '.number_format(self::CANTIDAD_MAXIMA, 0, ',', '.').'.');
        }

        $digitos = $this->digitos($this->configuracion($cobroId, $empresaId)['digitos_codigo']);

        for ($intento = 1; $intento <= self::INTENTOS_CODIGO; $intento++) {
            $codigo = $this->codigoAleatorio($digitos);

            // Descarta de inmediato los códigos ya usados; el índice único cubre la carrera entre dos usuarios.
            if (FormDespacho::where('codigo_barra', $codigo)->exists()) {
                continue;
            }

            try {
                return FormDespacho::create([
                    'uuid' => (string) Str::uuid(),
                    'user_id' => $usuario->id,
                    'cobro_id' => $cobroId,
                    'cantidad_documentos' => $cantidad,
                    'codigo_barra' => $codigo,
                ]);
            } catch (UniqueConstraintViolationException $e) {
                Log::notice('Despacho: código de barras repetido al grabar; se genera otro.', ['intento' => $intento]);
            } catch (Throwable $e) {
                Log::error('Despacho: error al grabar en form_despacho. '.$e->getMessage(), ['cobro_id' => $cobroId, 'user_id' => $usuario->id]);

                throw new RuntimeException('No se pudo registrar el despacho. Inténtelo nuevamente.', 0, $e);
            }
        }

        Log::error('Despacho: no se obtuvo un código de barras libre.', ['digitos' => $digitos, 'intentos' => self::INTENTOS_CODIGO]);

        throw new RuntimeException('No se pudo generar un código de barras único. Inténtelo nuevamente.');
    }

    /**
     * Contenido binario del PDF del despacho.
     *
     * @throws RuntimeException si no se pudo generar.
     */
    public function pdf(FormDespacho $despacho): string
    {
        try {
            $despacho->loadMissing(['user', 'nomina']);
            $nomina = $despacho->nomina;
            $empresaId = (int) ($nomina->empresa_id ?? 0);
            $cfg = $this->configuracion((int) $despacho->cobro_id, $empresaId);

            $logoCliente = $cfg['logo_cliente'] ?: $this->logoComprobante((int) $despacho->cobro_id, $empresaId);
            $usuario = $despacho->user;

            $datos = [
                'titulo' => (string) $cfg['titulo'],
                'logoCliente' => $this->imagen($logoCliente),
                'logoProveedor' => $this->imagen($cfg['logo_proveedor']),
                'numero' => $despacho->id,
                'fecha' => $despacho->created_at?->timezone(config('app.timezone'))->format('d-m-Y H:i'),
                'nomina' => $nomina ? ucwords(mb_strtolower((string) $nomina->titulo)) : 'Sin nómina',
                'cantidad' => number_format((int) $despacho->cantidad_documentos, 0, ',', '.'),
                'usuario' => $usuario ? trim($usuario->name.' '.$usuario->lastname) : 'Usuario '.$despacho->user_id,
                'usuarioEmail' => $usuario->email ?? null,
                'codigo' => (string) $despacho->codigo_barra,
                'codigoBarras' => $despacho->codigo_barra ? CodigoBarras128::dataUri((string) $despacho->codigo_barra, 2, 60) : null,
            ];

            $pdf = Pdf::loadView('web.pdf.despacho_documentos_pdf', $datos)->setPaper('A4', 'portrait');

            // Los logos y el código de barras van incrustados como data URI. DomPDF 3 sólo carga
            // imágenes de los protocolos permitidos, y config/dompdf.php no incluye data://
            // (sin esto las imágenes no se dibujan y aparece su texto alternativo).
            // Se agrega sólo para este PDF, sin cambiar la configuración del resto de la plataforma.
            $protocolos = (array) config('dompdf.options.allowed_protocols', []);
            $protocolos['data://'] = ['rules' => []];
            $pdf->setOption('allowed_protocols', $protocolos);

            return $pdf->output();
        } catch (Throwable $e) {
            Log::error('Despacho: error al generar el PDF. '.$e->getMessage(), ['form_despacho_id' => $despacho->id]);

            throw new RuntimeException('No se pudo generar el PDF del despacho.', 0, $e);
        }
    }

    /** Nombre de archivo del PDF. */
    public function nombreArchivo(FormDespacho $despacho): string
    {
        return 'despacho_'.$despacho->id.'_'.($despacho->codigo_barra ?: $despacho->uuid).'.pdf';
    }

    /**
     * Parámetros del despacho: valores por defecto, luego los de la empresa y luego los de la nómina.
     *
     * @return array{titulo:string, logo_cliente:?string, logo_proveedor:?string, digitos_codigo:int|string}
     */
    public function configuracion(int $cobroId, int $empresaId): array
    {
        $cfg = self::DEFAULTS;

        try {
            $filas = Configuracion::withoutGlobalScopes()
                ->where('grupo', self::GRUPO)
                ->where('empresa_id', $empresaId)
                ->where(fn ($q) => $q->whereNull('cobro_id')->orWhere('cobro_id', $cobroId))
                ->orderByRaw('CASE WHEN cobro_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('id')
                ->get(['atributo', 'valor']);

            foreach ($filas as $fila) {
                $valor = trim((string) $fila->valor);
                if (array_key_exists($fila->atributo, $cfg) && $valor !== '') {
                    $cfg[$fila->atributo] = $valor;
                }
            }
        } catch (Throwable $e) {
            Log::warning('Despacho: no se pudo leer la configuración; se usan los valores por defecto. '.$e->getMessage());
        }

        return $cfg;
    }

    /** Número aleatorio de $digitos cifras que no empieza con 0. */
    private function codigoAleatorio(int $digitos): string
    {
        $codigo = (string) random_int(1, 9);
        for ($i = 1; $i < $digitos; $i++) {
            $codigo .= random_int(0, 9);
        }

        return $codigo;
    }

    private function digitos(mixed $valor): int
    {
        $n = (int) $valor;

        return ($n >= 8 && $n <= 18) ? $n : self::DEFAULTS['digitos_codigo'];
    }

    /** Logo del comprobante de la nómina (cobro_comprobantes.logo), si existe. */
    private function logoComprobante(int $cobroId, int $empresaId): ?string
    {
        try {
            return CobroComprobante::withoutGlobalScopes()
                ->where('cobro_id', $cobroId)
                ->where('empresa_id', $empresaId)
                ->whereNotNull('logo')
                ->where('logo', '!=', '')
                ->orderByDesc('id')
                ->value('logo');
        } catch (Throwable $e) {
            Log::warning('Despacho: no se pudo leer el logo del comprobante. '.$e->getMessage(), ['cobro_id' => $cobroId]);

            return null;
        }
    }

    /**
     * Imagen de public/assets/images/brand-logos como data URI (DomPDF no necesita pedirla por HTTP).
     * Devuelve null si el archivo no existe o no es una imagen admitida.
     */
    private function imagen(?string $archivo): ?string
    {
        if ($archivo === null || trim($archivo) === '') {
            return null;
        }

        $tipos = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'svg' => 'image/svg+xml'];

        // basename(): impide salir de la carpeta de logos con rutas como ../../.env
        $nombre = basename(trim($archivo));
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
        $ruta = public_path(self::DIR_LOGOS.'/'.$nombre);

        if (! isset($tipos[$extension]) || ! is_file($ruta)) {
            Log::warning('Despacho: no se encontró el logo o el formato no es válido.', ['archivo' => $nombre]);

            return null;
        }

        $contenido = @file_get_contents($ruta);
        if ($contenido === false) {
            Log::warning('Despacho: no se pudo leer el logo.', ['archivo' => $nombre]);

            return null;
        }

        return 'data:'.$tipos[$extension].';base64,'.base64_encode($contenido);
    }
}
