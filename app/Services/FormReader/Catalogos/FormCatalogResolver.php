<?php

namespace App\Services\FormReader\Catalogos;

use App\Support\FormReader\Texto;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Decide a qué catálogo corresponde un campo transcrito (según su título) y
 * calcula las columnas catalogo_* de form_fields.
 */
class FormCatalogResolver
{
    /** catalogo_metodo cuando el usuario eligió el dato en el select. */
    public const MANUAL = 'manual';

    /** Columnas vacías (campo sin catálogo). */
    public const VACIO = [
        'catalogo' => null, 'catalogo_id' => null, 'catalogo_glosa' => null,
        'catalogo_metodo' => null, 'catalogo_score' => null,
    ];

    public function __construct(private readonly CatalogoMatcher $matcher)
    {
    }

    /** Catálogo que corresponde al título del campo, o null. */
    public function catalogoPara(?string $key): ?string
    {
        $titulo = Texto::normalizar($key);
        if ($titulo === '') {
            return null;
        }
        if (IndiceEmpresa::esCampo($key)) {
            return IndiceEmpresa::CATALOGO;
        }

        foreach ((array) config('form_reader_catalogos.reglas', []) as $regla) {
            foreach ((array) ($regla['patrones'] ?? []) as $patron) {
                if (self::calza($titulo, (string) $patron)) {
                    return $regla['catalogo'] ?? null;
                }
            }
        }

        return null;
    }

    /**
     * Columnas catalogo_* para un campo. Nunca lanza excepción: si algo falla
     * (por ejemplo, la tabla auxiliares no está disponible) devuelve el campo sin catálogo.
     */
    public function columnas(?string $key, ?string $value): array
    {
        try {
            $catalogo = $this->catalogoPara($key);
            if (! $catalogo) {
                return self::VACIO;
            }
            // "Indice Empresa" necesita el RUT de la empresa (otro campo): lo resuelve IndiceEmpresa.
            if (IndiceEmpresa::esCampo($key)) {
                return ['catalogo' => $catalogo] + self::VACIO;
            }

            $m = $this->buscarEn($catalogo, $key, $value);
            if ($m === false) {
                return ['catalogo' => $catalogo] + self::VACIO; // casilla no marcada
            }

            return [
                'catalogo'        => $catalogo,
                'catalogo_id'     => $m['id'] ?? null,
                'catalogo_glosa'  => isset($m['glosa']) ? mb_substr($m['glosa'], 0, 60) : null,
                'catalogo_metodo' => $m['metodo'] ?? (trim((string) $value) === '' ? null : 'sin_coincidencia'),
                'catalogo_score'  => $m['puntaje'] ?? null,
            ];
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo asociar el campo a un catálogo', ['key' => $key, 'error' => $e->getMessage()]);

            return self::VACIO;
        }
    }

    /**
     * Busca un campo en un catálogo concreto.
     * Casillas: si el valor es "Marcado"/"X"/"Sí", se busca la última parte del título
     * ("Sexo › Masculino" = "Marcado" → busca "Masculino"); si es "No marcado" devuelve false.
     *
     * @return array|null|false  coincidencia, null si no la hay, false si la casilla no está marcada
     */
    public function buscarEn(string $catalogo, ?string $key, ?string $value): array|null|false
    {
        $v = Texto::normalizar($value);
        if (in_array($v, ['no marcado', 'no', 'sin marcar'], true)) {
            return false;
        }
        if (in_array($v, ['marcado', 'x', 'si', 'selected', 'seleccionado', 'true'], true) || $v === '' && trim((string) $value) === '✓') {
            $value = self::ultimaParte($key);
        }

        return $this->matcher->buscar($catalogo, $value);
    }

    /** "Sección › Campo (fila 2)" → "Campo". */
    public static function ultimaParte(?string $key): string
    {
        $partes = preg_split('/\s*(?:›|>|»|\|)\s*/u', (string) $key);
        $ultima = trim((string) end($partes));

        return trim(preg_replace('/\(\s*fila\s*\d+\s*\)/iu', '', $ultima) ?? $ultima);
    }

    /**
     * Patrón con % (cualquier texto), comparado contra el título normalizado.
     * Cada palabra del patrón debe aparecer completa (admite plural: "cobertura" calza
     * con "coberturas", pero "plan" no calza con "planilla").
     */
    public static function calza(string $titulo, string $patron): bool
    {
        $partes = explode('%', $patron);
        $regex = '';
        foreach ($partes as $i => $parte) {
            $parte = Texto::normalizar($parte);
            if ($parte !== '') {
                $regex .= '\\b'.preg_quote($parte, '/').'(?:s|es)?\\b';
            }
            if ($i < count($partes) - 1) {
                $regex .= '.*';
            }
        }

        return (bool) preg_match('/^'.$regex.'$/u', $titulo);
    }
}
