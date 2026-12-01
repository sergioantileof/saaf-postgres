<?php

namespace App\Services\FormReader\Mapping;

use App\Models\FormDocument;
use App\Models\FormFieldMapping;
use App\Models\FormMappingProfile;
use App\Support\FormReader\Rut;
use App\Support\FormReader\Texto;
use DateTimeImmutable;
use Throwable;

/**
 * Valida los datos transcritos de un documento contra las relaciones y reglas
 * configuradas para la tabla Deuda.
 *
 * Además de validar, entrega el valor NORMALIZADO listo para la columna de Deuda
 * (fechas en Y-m-d, números sin separadores de miles, decimales con punto, RUT
 * separado en número y DV), que se puede usar después para insertar el registro.
 */
class FormDataValidator
{
    public function __construct(private readonly FieldRules $rules)
    {
    }

    /**
     * Valida un documento completo.
     *
     * @return array{
     *   perfil: ?FormMappingProfile, ok: bool, total_errores: int,
     *   resultados: array<int, array>, sin_mapeo: string[], registro: array<string, mixed>
     * }
     */
    public function validarDocumento(FormDocument $document, ?FormMappingProfile $perfil = null): array
    {
        $perfil ??= FormMappingProfile::paraDocumento($document);

        $base = ['perfil' => $perfil, 'ok' => false, 'total_errores' => 0, 'resultados' => [], 'sin_mapeo' => [], 'registro' => []];
        if (! $perfil) {
            return $base + ['mensaje' => 'No hay una plantilla de relación activa para este documento.'];
        }

        // Campos del documento por clave normalizada (si una clave se repite, se usa la primera).
        $campos = [];
        foreach ($document->fields()->get(['key', 'value', 'page_number']) as $f) {
            $campos[Texto::normalizar($f->key)] ??= $f;
        }

        $mapeadas = [];
        $resultados = [];
        $registro = [];

        foreach ($perfil->mappings()->with('campo')->get() as $m) {
            /** @var FormFieldMapping $m */
            $mapeadas[$m->form_key_normalizada] = true;
            $campoDoc = $campos[$m->form_key_normalizada] ?? null;

            if (! $campoDoc) {
                $resultados[] = $this->fila($m, null, null, [
                    'ok'      => ! $m->obligatorio,
                    'errores' => $m->obligatorio ? ['La clave no existe en el documento y es obligatoria.'] : [],
                    'avisos'  => $m->obligatorio ? [] : ['La clave no aparece en este documento.'],
                    'valor_normalizado' => null,
                ]);
                continue;
            }

            $r = $this->validarValor($campoDoc->value, $m->reglas ?? [], $m->obligatorio, $m->extraer);
            $resultados[] = $this->fila($m, $campoDoc->value, $campoDoc->page_number, $r);

            if ($r['ok'] && $m->campo && $r['valor_normalizado'] !== null && $r['valor_normalizado'] !== '') {
                $registro[$m->campo->nombre_campo] = $r['valor_normalizado'];
            }
        }

        $sinMapeo = [];
        foreach ($campos as $norm => $f) {
            if (! isset($mapeadas[$norm])) {
                $sinMapeo[] = $f->key;
            }
        }

        $errores = array_sum(array_map(fn ($r) => count($r['errores']), $resultados));

        return [
            'perfil'        => $perfil,
            'ok'            => $errores === 0,
            'total_errores' => $errores,
            'resultados'    => $resultados,
            'sin_mapeo'     => $sinMapeo,
            'registro'      => $registro,
        ];
    }

    /**
     * Valida un valor con sus reglas.
     *
     * @param  string  $extraer  completo | rut_numero | rut_dv
     * @return array{ok: bool, errores: string[], avisos: string[], valor_normalizado: mixed}
     */
    public function validarValor(?string $valor, array $reglas, bool $obligatorio = false, string $extraer = 'completo'): array
    {
        $r = array_merge($this->rules->vacias(), $reglas);
        $v = trim((string) $valor);
        $errores = [];
        $avisos = [];

        // Valores que el lector usa para marcar contenido no textual.
        if (in_array($v, ['[Firma]', '—', '-'], true) && $r['tipo'] !== 'texto') {
            $v = '';
        }

        if ($v === '') {
            return $obligatorio
                ? $this->resultado(['Campo obligatorio sin valor.'], [], null, $r)
                : $this->resultado([], [], '', $r);
        }

        // 1) Extraer una parte del RUT (por ejemplo, la clave "RUT" va a las columnas rut y dv).
        if ($extraer !== 'completo') {
            $rut = Rut::normalize($v);
            if (! preg_match('/^\d{1,9}[0-9K]$/', $rut)) {
                return $this->resultado(['El valor no tiene formato de RUT (ej. 12.345.678-9).'], [], null, $r);
            }
            if ($r['rut_valido'] && ! Rut::isValid($rut)) {
                $errores[] = 'El dígito verificador del RUT '.Rut::format($rut).' no es válido.';
            }
            $v = $extraer === 'rut_dv' ? substr($rut, -1) : substr($rut, 0, -1);
        }

        // 2) Validación según el tipo.
        $normalizado = $v;

        try {
            switch ($r['tipo']) {
                case 'rut':
                    $rut = Rut::normalize($v);
                    if (! preg_match('/^\d{1,9}[0-9K]$/', $rut)) {
                        $errores[] = 'El RUT no tiene un formato válido (ej. 12.345.678-9).';
                        break;
                    }
                    if ($r['rut_valido'] && ! Rut::isValid($rut)) {
                        $errores[] = 'El dígito verificador del RUT '.Rut::format($rut).' no es válido.';
                    }
                    $normalizado = substr($rut, 0, -1).'-'.substr($rut, -1);
                    break;

                case 'dv':
                    $normalizado = strtoupper($v);
                    if (! preg_match('/^[0-9K]$/', $normalizado)) {
                        $errores[] = 'El dígito verificador debe ser un número del 0 al 9 o la letra K.';
                    }
                    break;

                case 'numero':
                    // Se aceptan espacios y puntos de miles: "1.234" => 1234
                    $limpio = str_replace([' ', '.'], '', $v);
                    if (! preg_match('/^-?\d+$/', $limpio)) {
                        $errores[] = 'Debe ser un número entero (sólo dígitos).';
                        break;
                    }
                    $normalizado = $limpio;
                    $this->rango((float) $limpio, $r, $errores);
                    break;

                case 'decimal':
                    $numero = $this->parseDecimal($v);
                    if ($numero === null) {
                        $errores[] = 'Debe ser un número (ej. 1.234,56).';
                        break;
                    }
                    $normalizado = rtrim(rtrim(number_format($numero, 6, '.', ''), '0'), '.');
                    $this->rango($numero, $r, $errores);
                    break;

                case 'fecha':
                    $fecha = $this->parseFecha($v, $r['formatos_fecha'] ?: FieldRules::FORMATOS_FECHA);
                    if (! $fecha) {
                        $errores[] = 'No es una fecha válida (formatos aceptados: '.implode(', ', $r['formatos_fecha'] ?: FieldRules::FORMATOS_FECHA).').';
                        break;
                    }
                    $normalizado = $fecha->format('Y-m-d');
                    break;

                case 'hora':
                    if (! preg_match('/^([01]?\d|2[0-3])[:.]([0-5]\d)(?:[:.]([0-5]\d))?$/', $v, $h)) {
                        $errores[] = 'No es una hora válida (ej. 14:30).';
                        break;
                    }
                    $normalizado = sprintf('%02d:%02d:%02d', $h[1], $h[2], $h[3] ?? 0);
                    break;

                case 'matriz':
                    if ($r['valores'] === []) {
                        $avisos[] = 'No hay valores permitidos configurados para este campo.';
                        break;
                    }
                    $encontrado = null;
                    foreach ($r['valores'] as $permitido) {
                        if (Texto::normalizar($permitido) === Texto::normalizar($v)) {
                            $encontrado = $permitido;
                            break;
                        }
                    }
                    if ($encontrado === null) {
                        $errores[] = 'Valor no permitido. Valores aceptados: '.implode(', ', array_slice($r['valores'], 0, 15)).(count($r['valores']) > 15 ? '…' : '').'.';
                    } else {
                        $normalizado = $encontrado; // se guarda el valor tal como está en la lista
                    }
                    break;

                case 'email':
                    if (! filter_var($v, FILTER_VALIDATE_EMAIL)) {
                        $errores[] = 'No es un correo electrónico válido.';
                    }
                    $normalizado = mb_strtolower($v);
                    break;
            }

            // 3) Largo (en "numero" cuenta dígitos; en el resto, caracteres).
            $largo = mb_strlen(ltrim((string) $normalizado, '-'));
            if ($r['min_largo'] !== null && $largo < $r['min_largo']) {
                $errores[] = "Debe tener al menos {$r['min_largo']} caracteres (tiene {$largo}).";
            }
            if ($r['max_largo'] !== null && $largo > $r['max_largo']) {
                $errores[] = "No puede superar {$r['max_largo']} caracteres (tiene {$largo}).";
            }

            // 4) Expresión regular adicional (sobre el valor original, sin espacios extremos).
            if ($r['regex']) {
                $coincide = @preg_match(FieldRules::delimitar($r['regex']), $v);
                if ($coincide === false) {
                    $errores[] = 'La regla de expresión regular está mal configurada.';
                } elseif ($coincide === 0) {
                    $errores[] = 'El valor no cumple el formato requerido.';
                }
            }
        } catch (Throwable $e) {
            $errores[] = 'No se pudo validar el valor: '.$e->getMessage();
        }

        if ($r['mayusculas'] && is_string($normalizado)) {
            $normalizado = mb_strtoupper($normalizado);
        }

        return $this->resultado($errores, $avisos, $normalizado, $r);
    }

    /* ---------------------------------------------------------------- */

    private function resultado(array $errores, array $avisos, mixed $normalizado, array $r): array
    {
        // Mensaje personalizado: reemplaza los mensajes técnicos.
        if ($errores !== [] && ! empty($r['mensaje'])) {
            $errores = [$r['mensaje']];
        }

        return [
            'ok'                => $errores === [],
            'errores'           => array_values(array_unique($errores)),
            'avisos'            => $avisos,
            'valor_normalizado' => $errores === [] ? $normalizado : null,
        ];
    }

    private function fila(FormFieldMapping $m, ?string $valor, ?int $pagina, array $r): array
    {
        return [
            'mapping_id'        => $m->id,
            'clave'             => $m->form_key,
            'valor'             => $valor,
            'pagina'            => $pagina,
            'campo'             => $m->campo?->nombre_campo,
            'campo_titulo'      => $m->campo?->titulo,
            'extraer'           => $m->extraer,
            'obligatorio'       => $m->obligatorio,
        ] + $r;
    }

    private function rango(float $numero, array $r, array &$errores): void
    {
        if ($r['min'] !== null && $numero < $r['min']) {
            $errores[] = "Debe ser mayor o igual a {$r['min']}.";
        }
        if ($r['max'] !== null && $numero > $r['max']) {
            $errores[] = "Debe ser menor o igual a {$r['max']}.";
        }
    }

    /** "1.234,56" / "1234,56" / "1234.56" / "$ 45.900" => float */
    private function parseDecimal(string $v): ?float
    {
        $s = str_replace([' ', '$'], '', $v);
        if (str_contains($s, ',')) {
            $s = str_replace('.', '', $s);   // puntos = miles
            $s = str_replace(',', '.', $s);  // coma = decimal
        } elseif (substr_count($s, '.') > 1 || preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) {
            $s = str_replace('.', '', $s);   // "45.900" o "1.234.567" = miles
        }

        return is_numeric($s) ? (float) $s : null;
    }

    private function parseFecha(string $v, array $formatos): ?DateTimeImmutable
    {
        foreach ($formatos as $formato) {
            $d = DateTimeImmutable::createFromFormat('!'.$formato, $v);
            $err = DateTimeImmutable::getLastErrors();
            $sinErrores = $err === false || ($err['warning_count'] === 0 && $err['error_count'] === 0);
            if ($d && $sinErrores) {
                return $d;
            }
        }

        return null;
    }
}
