<?php

namespace App\Services\FormReader\Catalogos;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Lee los catálogos del OCR desde la tabla "auxiliares" (con caché).
 */
class CatalogoRepositorio
{
    /** Filas cargadas en esta petición (además de la caché). */
    private array $memoria = [];

    /** Nombre guardado en auxiliares.titulo (con el prefijo configurado). */
    public function titulo(string $catalogo): string
    {
        return mb_substr((string) config('form_reader_catalogos.prefijo', '').$catalogo, 0, 60);
    }

    /** Definición del catálogo en config/form_reader_catalogos.php (o null si no existe). */
    public function definicion(string $catalogo): ?array
    {
        $def = config("form_reader_catalogos.catalogos.{$catalogo}");

        return is_array($def) ? $def + ['buscar_en' => ['key'], 'tipo_key' => 'texto', 'difuso' => true, 'reemplazos' => []] : null;
    }

    /**
     * Filas del catálogo: [['key' => ..., 'valor_1' => ..., ...], ...]
     */
    public function filas(string $catalogo): array
    {
        if (isset($this->memoria[$catalogo])) {
            return $this->memoria[$catalogo];
        }

        $empresa = config('form_reader_catalogos.empresa_id');
        $minutos = (int) config('form_reader_catalogos.cache_minutos', 60);

        return $this->memoria[$catalogo] = Cache::remember(
            $this->claveCache($catalogo),
            now()->addMinutes($minutos),
            fn () => DB::table('auxiliares')
                ->where('titulo', $this->titulo($catalogo))
                ->when($empresa, fn ($q) => $q->where('empresa_id', $empresa))
                ->orderBy('id')
                ->get(['key', 'valor_1', 'valor_2', 'valor_3', 'valor_4'])
                ->map(fn ($r) => (array) $r)
                ->all()
        );
    }

    /** Fila del catálogo con ese ID (valor_1), o null. */
    public function porId(string $catalogo, ?string $id): ?array
    {
        if ($id === null || $id === '') {
            return null;
        }
        foreach ($this->filas($catalogo) as $fila) {
            if ((string) $fila['valor_1'] === (string) $id) {
                return $fila;
            }
        }

        return null;
    }

    /**
     * Opciones para el select manual: [ID => "Glosa (detalle)"].
     * Catálogos grandes: sólo las que contienen el filtro (mín. 2 caracteres), hasta $limite.
     */
    public function opciones(string $catalogo, ?string $filtro = null, ?int $limite = null): array
    {
        $filtro = \App\Support\FormReader\Texto::normalizar($filtro);
        $opciones = [];

        foreach ($this->filas($catalogo) as $f) {
            $texto = $this->etiqueta($catalogo, $f);
            if ($filtro !== '' && ! str_contains(\App\Support\FormReader\Texto::normalizar($texto.' '.$f['valor_1']), $filtro)) {
                continue;
            }
            $opciones[(string) $f['valor_1']] = $texto;
            if ($limite && count($opciones) >= $limite) {
                break;
            }
        }

        if ($filtro === '' || $limite === null) {
            asort($opciones, SORT_NATURAL | SORT_FLAG_CASE);
        }

        return $opciones;
    }

    /** Texto que se muestra para una fila: glosa y, en catálogos con datos extra, el detalle. */
    public function etiqueta(string $catalogo, array $f): string
    {
        return match ($catalogo) {
            'via_cobro' => trim($f['key'].'-'.$f['valor_3'].' · '.$f['valor_4'].' (índice '.$f['valor_2'].')'),
            'agentes'   => trim($f['key'].' · RUT '.$f['valor_2'].'-'.$f['valor_3']),
            default     => (string) $f['key'],
        };
    }

    public function limpiarCache(string $catalogo): void
    {
        Cache::forget($this->claveCache($catalogo));
        unset($this->memoria[$catalogo]);
    }

    private function claveCache(string $catalogo): string
    {
        return 'form-reader:catalogo:'.config('form_reader_catalogos.empresa_id').':'.$this->titulo($catalogo);
    }
}
