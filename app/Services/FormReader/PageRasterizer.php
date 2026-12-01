<?php

namespace App\Services\FormReader;

use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\Exceptions\InvalidDocumentException;
use Imagick;
use ImagickException;
use ImagickPixel;
use Throwable;

/**
 * Convierte cualquier archivo soportado (PNG, JPG, TIFF, PDF) en una lista de
 * imágenes JPEG, una por página. Usa la extensión PHP Imagick; para PDF,
 * ImageMagick delega en Ghostscript.
 *
 * Las páginas se procesan de a una ("archivo.pdf[3]") para no cargar el
 * documento completo en memoria.
 */
class PageRasterizer
{
    public function __construct(private readonly FormStorage $storage)
    {
    }

    /**
     * @param  string  $localPath  ruta local del archivo original
     * @param  string  $extension  extensión normalizada (pdf, tif, tiff, png, jpg, jpeg)
     * @return array<int, array{path:string, width:int, height:int}>  indexado desde 1
     *
     * @throws InvalidDocumentException  archivo corrupto / sin páginas / demasiadas páginas
     * @throws FormReaderException       Imagick no instalado u otro error de infraestructura
     */
    public function rasterize(string $localPath, string $extension): array
    {
        $this->ensureImagickAvailable();

        $extension = strtolower($extension);
        $pageCount = $this->countPages($localPath, $extension);
        $maxPages  = (int) config('form_reader.max_pages', 50);

        if ($pageCount < 1) {
            throw new InvalidDocumentException('El archivo no contiene páginas legibles.');
        }
        if ($pageCount > $maxPages) {
            throw new InvalidDocumentException("El documento tiene {$pageCount} páginas; el máximo permitido es {$maxPages}.");
        }

        $pages = [];
        for ($i = 0; $i < $pageCount; $i++) {
            $pages[$i + 1] = $this->renderPage($localPath, $extension, $i);
        }

        return $pages;
    }

    /**
     * Cuenta las páginas sin decodificar las imágenes completas (pingImage).
     */
    public function countPages(string $localPath, string $extension): int
    {
        // PNG y JPG siempre son una sola página.
        if (in_array($extension, ['png', 'jpg', 'jpeg'], true)) {
            return 1;
        }

        $probe = new Imagick();

        try {
            $probe->pingImage($localPath);

            return $probe->getNumberImages();
        } catch (ImagickException $e) {
            throw new InvalidDocumentException(
                'No se pudo leer el archivo (¿está dañado o protegido con contraseña?): '.$e->getMessage(),
                previous: $e
            );
        } finally {
            $probe->clear();
        }
    }

    /**
     * Rasteriza una página y la guarda como JPEG temporal.
     *
     * @return array{path:string, width:int, height:int}
     */
    private function renderPage(string $localPath, string $extension, int $index): array
    {
        $cfg = config('form_reader.raster');
        $im  = new Imagick();

        try {
            if ($extension === 'pdf') {
                // La resolución debe fijarse ANTES de leer para que Ghostscript renderice nítido.
                $im->setResolution($cfg['pdf_dpi'], $cfg['pdf_dpi']);
            }

            $source = in_array($extension, ['pdf', 'tif', 'tiff'], true)
                ? "{$localPath}[{$index}]"
                : $localPath;

            $im->readImage($source);
            $im->setIteratorIndex(0);

            // Respeta la orientación EXIF de fotos tomadas con celular.
            if (method_exists($im, 'autoOrient')) {
                $im->autoOrient();
            }

            // CMYK / escala de grises -> sRGB, y fondo blanco en lugar de transparencia.
            $im->transformImageColorspace(Imagick::COLORSPACE_SRGB);
            $im->setImageBackgroundColor(new ImagickPixel('white'));
            $im->setImageAlphaChannel(Imagick::ALPHACHANNEL_REMOVE);
            $flat = $im->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);
            $im->clear();
            $im = $flat;

            $this->fitLongEdge($im, (int) $cfg['viewer_long_edge']);

            $im->setImageFormat('jpeg');
            $im->setImageCompressionQuality((int) $cfg['jpeg_quality']);
            $im->stripImage();

            $out = $this->storage->makeTempPath('jpg');
            $im->writeImage($out);

            return [
                'path'   => $out,
                'width'  => $im->getImageWidth(),
                'height' => $im->getImageHeight(),
            ];
        } catch (ImagickException $e) {
            throw new InvalidDocumentException(
                'No se pudo convertir la página '.($index + 1).': '.$e->getMessage(),
                previous: $e
            );
        } finally {
            $im->clear();
        }
    }

    /**
     * Reduce una imagen JPEG (en memoria) para enviarla a Claude.
     * Devuelve el binario JPEG.
     */
    public function downscaleForClaude(string $jpegBinary): string
    {
        $this->ensureImagickAvailable();
        $cfg = config('form_reader.raster');
        $im  = new Imagick();

        try {
            $im->readImageBlob($jpegBinary);
            $this->fitLongEdge($im, (int) $cfg['claude_long_edge']);
            $im->setImageFormat('jpeg');
            $im->setImageCompressionQuality((int) $cfg['jpeg_quality']);
            $im->stripImage();

            return $im->getImageBlob();
        } catch (Throwable $e) {
            throw new FormReaderException('No se pudo preparar la imagen para Claude: '.$e->getMessage(), previous: $e);
        } finally {
            $im->clear();
        }
    }

    private function fitLongEdge(Imagick $im, int $maxLongEdge): void
    {
        $w = $im->getImageWidth();
        $h = $im->getImageHeight();

        if ($maxLongEdge > 0 && max($w, $h) > $maxLongEdge) {
            // bestfit = true mantiene la proporción dentro del cuadro max x max.
            $im->resizeImage($maxLongEdge, $maxLongEdge, Imagick::FILTER_LANCZOS, 1, true);
        }
    }

    private function ensureImagickAvailable(): void
    {
        if (! extension_loaded('imagick') || ! class_exists(Imagick::class)) {
            throw new FormReaderException(
                'La extensión PHP Imagick no está instalada. Revise la sección "Requisitos" del README.'
            );
        }
    }
}
