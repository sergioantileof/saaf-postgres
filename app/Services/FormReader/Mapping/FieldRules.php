<?php

namespace App\Services\FormReader\Mapping;

use App\Models\DeudaCampo;

/**
 * Reglas de validación de una relación clave -> campo de Deuda.
 *
 * Estructura (se guarda como JSON en form_field_mappings.reglas):
 * [
 *   'tipo'           => 'texto'|'rut'|'dv'|'numero'|'decimal'|'fecha'|'hora'|'matriz'|'email',
 *   'min_largo'      => ?int,     // caracteres (en "numero": cantidad de dígitos)
 *   'max_largo'      => ?int,
 *   'min'            => ?float,   // valor mínimo (numero / decimal)
 *   'max'            => ?float,   // valor máximo (numero / decimal)
 *   'rut_valido'     => bool,     // valida el dígito verificador (módulo 11)
 *   'formatos_fecha' => string[], // formatos PHP aceptados, ej. ['d/m/Y', 'Y-m-d']
 *   'valores'        => string[], // valores permitidos (tipo "matriz")
 *   'regex'          => ?string,  // expresión regular adicional (sin delimitadores)
 *   'mayusculas'     => bool,     // el valor normalizado se pasa a mayúsculas
 *   'mensaje'        => ?string,  // mensaje personalizado si la validación falla
 * ]
 */
class FieldRules
{
    public const TIPOS = [
        'texto'   => 'Texto',
        'rut'     => 'RUT (con dígito verificador)',
        'dv'      => 'Dígito verificador',
        'numero'  => 'Número entero',
        'decimal' => 'Número decimal',
        'fecha'   => 'Fecha',
        'hora'    => 'Hora',
        'matriz'  => 'Lista de valores permitidos',
        'email'   => 'Correo electrónico',
    ];

    public const FORMATOS_FECHA = ['d/m/Y', 'd-m-Y', 'd.m.Y', 'Y-m-d', 'd/m/y'];
    public const FORMATOS_PERIODO = ['m/Y', 'm-Y', 'Y-m', 'd/m/Y', 'Y-m-d'];

    /**
     * Reglas sugeridas según el tipo y largo del campo de Deuda.
     */
    public function defaultsFor(DeudaCampo $campo, string $extraer = 'completo'): array
    {
        $tipo = match (true) {
            $extraer === 'rut_dv' || $campo->esDv()  => 'dv',
            $extraer === 'rut_numero'                => 'numero',
            $campo->nombre_campo === 'email'         => 'email',
            array_key_exists($campo->tipo, self::TIPOS) => $campo->tipo,
            default                                  => 'texto',
        };

        $reglas = $this->vacias();
        $reglas['tipo'] = $tipo;

        // El largo del catálogo es el máximo permitido por la columna.
        if ($campo->largo > 0 && in_array($tipo, ['texto', 'rut', 'numero', 'email', 'dv'], true)) {
            $reglas['max_largo'] = $tipo === 'dv' ? 1 : $campo->largo;
        }

        if ($tipo === 'rut' || $extraer !== 'completo') {
            $reglas['rut_valido'] = true; // se valida el RUT completo aunque se guarde sólo una parte
        }
        if ($tipo === 'fecha') {
            $reglas['formatos_fecha'] = $campo->nombre_campo === 'periodo' ? self::FORMATOS_PERIODO : self::FORMATOS_FECHA;
        }
        if (in_array($tipo, ['dv', 'rut'], true)) {
            $reglas['mayusculas'] = true;
        }

        return $reglas;
    }

    public function vacias(): array
    {
        return [
            'tipo' => 'texto', 'min_largo' => null, 'max_largo' => null, 'min' => null, 'max' => null,
            'rut_valido' => false, 'formatos_fecha' => [], 'valores' => [], 'regex' => null,
            'mayusculas' => false, 'mensaje' => null,
        ];
    }

    /**
     * Limpia y tipa las reglas que llegan del formulario de configuración.
     *
     * @return array{0: array, 1: array<string,string>}  [reglas, errores por clave]
     */
    public function sanitizar(array $entrada): array
    {
        $r = array_merge($this->vacias(), array_intersect_key($entrada, $this->vacias()));
        $errores = [];

        $r['tipo'] = array_key_exists($r['tipo'], self::TIPOS) ? $r['tipo'] : 'texto';

        foreach (['min_largo', 'max_largo'] as $k) {
            $r[$k] = ($r[$k] === '' || $r[$k] === null) ? null : max(0, (int) $r[$k]);
        }
        foreach (['min', 'max'] as $k) {
            $r[$k] = ($r[$k] === '' || $r[$k] === null || ! is_numeric(str_replace(',', '.', (string) $r[$k])))
                ? null : (float) str_replace(',', '.', (string) $r[$k]);
        }
        if ($r['min_largo'] !== null && $r['max_largo'] !== null && $r['min_largo'] > $r['max_largo']) {
            $errores['max_largo'] = 'El largo máximo debe ser mayor o igual al mínimo.';
        }
        if ($r['min'] !== null && $r['max'] !== null && $r['min'] > $r['max']) {
            $errores['max'] = 'El valor máximo debe ser mayor o igual al mínimo.';
        }

        $r['rut_valido'] = (bool) $r['rut_valido'];
        $r['mayusculas'] = (bool) $r['mayusculas'];

        // Listas: aceptan arreglo o texto separado por líneas / punto y coma.
        foreach (['formatos_fecha', 'valores'] as $k) {
            $lista = is_array($r[$k]) ? $r[$k] : preg_split('/[\r\n;]+/', (string) $r[$k]);
            $r[$k] = array_values(array_unique(array_filter(array_map('trim', $lista), fn ($v) => $v !== '')));
        }
        if ($r['tipo'] === 'fecha' && $r['formatos_fecha'] === []) {
            $r['formatos_fecha'] = self::FORMATOS_FECHA;
        }

        $r['regex'] = trim((string) $r['regex']) ?: null;
        if ($r['regex'] !== null && @preg_match(self::delimitar($r['regex']), '') === false) {
            $errores['regex'] = 'La expresión regular no es válida.';
        }

        $r['mensaje'] = trim((string) $r['mensaje']) ?: null;

        return [$r, $errores];
    }

    /** Agrega delimitadores y modo UTF-8 a una expresión regular escrita por el usuario. */
    public static function delimitar(string $regex): string
    {
        return '~'.str_replace('~', '\~', $regex).'~u';
    }

    /**
     * Resumen legible de las reglas (se muestra como etiquetas en la tabla de relaciones).
     *
     * @return string[]
     */
    public function describir(array $r, bool $obligatorio = false): array
    {
        $r = array_merge($this->vacias(), $r);
        $t = [];

        if ($obligatorio) { $t[] = 'Obligatorio'; }
        $t[] = self::TIPOS[$r['tipo']] ?? $r['tipo'];
        if ($r['rut_valido']) { $t[] = 'DV válido'; }
        if ($r['min_largo'] !== null && $r['max_largo'] !== null) {
            $t[] = "Largo {$r['min_largo']}–{$r['max_largo']}";
        } elseif ($r['max_largo'] !== null) {
            $t[] = "Máx. {$r['max_largo']} car.";
        } elseif ($r['min_largo'] !== null) {
            $t[] = "Mín. {$r['min_largo']} car.";
        }
        if ($r['min'] !== null) { $t[] = '≥ '.$r['min']; }
        if ($r['max'] !== null) { $t[] = '≤ '.$r['max']; }
        if ($r['tipo'] === 'matriz') { $t[] = count($r['valores']).' valor(es)'; }
        if ($r['regex']) { $t[] = 'Regex'; }
        if ($r['mayusculas']) { $t[] = 'MAYÚSCULAS'; }

        return $t;
    }
}
