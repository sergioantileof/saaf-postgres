<?php

namespace App\Support;

use finfo;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

/**
 * Validación de imágenes subidas por el navegador (fotos de cédula del ePAC y similares).
 *
 * SEGURIDAD (H-01 del informe de ethical hacking): la extensión del archivo guardado se decide por
 * el CONTENIDO real (firma del archivo, finfo + getimagesize), nunca por lo que declara el
 * navegador ("data:image/php;base64,…" o "foto.php"). Así no se puede dejar un .php ejecutable
 * en una carpeta pública.
 *
 *   [$contenido, $extension] = ImagenSubida::desdeDataUrl($dataUrl);   // captura de la cámara
 *   $extension = ImagenSubida::extensionDeArchivo($uploadedFile);       // archivo elegido
 *
 * Lanza InvalidArgumentException con un mensaje para el usuario si no es una imagen válida.
 */
final class ImagenSubida
{
    /** Tipos aceptados (MIME real → extensión que se guarda). */
    public const TIPOS = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /** Tamaño máximo por defecto: 10 MB. */
    public const MAX_BYTES = 10 * 1024 * 1024;

    /** Lado máximo en píxeles (evita "bombas" de descompresión). */
    public const MAX_LADO = 12000;

    /**
     * Imagen enviada como data URL ("data:image/jpeg;base64,…").
     *
     * @return array{0: string, 1: string}  [contenido binario, extensión]
     */
    public static function desdeDataUrl(?string $dataUrl, int $maxBytes = self::MAX_BYTES): array
    {
        $dataUrl = trim((string) $dataUrl);
        if (! preg_match('#^data:image/[a-z0-9.+-]+;base64,([A-Za-z0-9+/=\r\n]+)$#i', $dataUrl, $m)) {
            throw new InvalidArgumentException('La imagen capturada no tiene un formato válido.');
        }
        // Límite antes de decodificar (base64 ocupa ~4/3 del binario).
        if (strlen($m[1]) > (int) ceil($maxBytes * 4 / 3) + 4) {
            throw new InvalidArgumentException('La imagen supera el tamaño máximo permitido.');
        }

        $contenido = base64_decode($m[1], true);
        if ($contenido === false || $contenido === '') {
            throw new InvalidArgumentException('No se pudo leer la imagen capturada.');
        }

        return [$contenido, self::extensionDeContenido($contenido, $maxBytes)];
    }

    /** Extensión segura de un archivo subido (según su contenido, no su nombre). */
    public static function extensionDeArchivo(UploadedFile $archivo, int $maxBytes = self::MAX_BYTES): string
    {
        if (! $archivo->isValid()) {
            throw new InvalidArgumentException('No se pudo recibir la imagen.');
        }
        $contenido = @file_get_contents($archivo->getRealPath());
        if ($contenido === false) {
            throw new InvalidArgumentException('No se pudo leer la imagen.');
        }

        return self::extensionDeContenido($contenido, $maxBytes);
    }

    /** Valida tamaño, tipo real y dimensiones; devuelve la extensión a usar. */
    public static function extensionDeContenido(string $contenido, int $maxBytes = self::MAX_BYTES): string
    {
        if (strlen($contenido) > $maxBytes) {
            throw new InvalidArgumentException('La imagen supera el tamaño máximo permitido.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($contenido) ?: '';
        if (! isset(self::TIPOS[$mime])) {
            throw new InvalidArgumentException('Sólo se aceptan imágenes JPG, PNG o WEBP.');
        }

        $info = @getimagesizefromstring($contenido);
        if ($info === false || (int) $info[0] < 1 || (int) $info[1] < 1
            || (int) $info[0] > self::MAX_LADO || (int) $info[1] > self::MAX_LADO) {
            throw new InvalidArgumentException('La imagen no es válida o sus dimensiones no están permitidas.');
        }

        return self::TIPOS[$mime];
    }
}
