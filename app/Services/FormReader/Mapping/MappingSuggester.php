<?php

namespace App\Services\FormReader\Mapping;

use App\Models\DeudaCampo;
use App\Models\FormField;
use App\Support\FormReader\Texto;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Ayudas para configurar las relaciones:
 *  - claves más frecuentes en los formularios ya transcritos (para autocompletar);
 *  - sugerencias automáticas clave -> campo de Deuda por similitud de nombres.
 */
class MappingSuggester
{
    /**
     * Claves distintas encontradas en los documentos, de la más a la menos frecuente.
     *
     * @return array<int, array{clave: string, total: int}>
     */
    public function clavesFrecuentes(int $limite = 400): array
    {
        return FormField::query()->toBase()
            ->select('key', DB::raw('count(*) as total'))
            ->groupBy('key')
            ->orderByDesc('total')
            ->limit($limite)
            ->get()
            ->map(fn ($r) => ['clave' => $r->key, 'total' => (int) $r->total])
            ->all();
    }

    /**
     * Sugiere el campo de Deuda más parecido para cada clave.
     *
     * Puntaje: 100 = mismo nombre (normalizado) que el título o la columna;
     *          80  = todas las palabras del título están en la clave;
     *          50+ = palabras en común (índice de Jaccard).
     * Una clave de RUT sugiere además su DV (columna "dv..." con extraer = rut_dv).
     *
     * @param  string[]  $claves
     * @param  Collection<int, DeudaCampo>  $campos  campos mapeables
     * @param  array<string, bool>  $yaMapeadas  claves normalizadas que ya tienen relación
     * @return array<int, array{clave: string, campo_id: int, campo: string, extraer: string, puntaje: int}>
     */
    public function sugerir(array $claves, Collection $campos, array $yaMapeadas = [], int $minimo = 60): array
    {
        $sugerencias = [];

        foreach ($claves as $clave) {
            $norm = Texto::normalizar($clave);
            if ($norm === '' || isset($yaMapeadas[$norm])) {
                continue;
            }
            $palabrasClave = Texto::palabras($clave);

            $mejor = null;
            foreach ($campos as $campo) {
                $puntaje = $this->puntaje($norm, $palabrasClave, $campo);
                if ($puntaje >= $minimo && (! $mejor || $puntaje > $mejor[1])) {
                    $mejor = [$campo, $puntaje];
                }
            }

            if (! $mejor) {
                continue;
            }

            [$campo, $puntaje] = $mejor;
            $esRut = $campo->tipo === 'rut';

            $sugerencias[] = [
                'clave'    => $clave,
                'campo_id' => $campo->id,
                'campo'    => $campo->etiqueta(),
                'extraer'  => $esRut ? 'rut_numero' : 'completo',
                'puntaje'  => $puntaje,
            ];

            // RUT -> también su DV ("rut" -> "dv", "rut_2" -> "dv_2", "intermediario_rut" -> "intermediario_dv").
            if ($esRut && ($dv = $this->campoDv($campo, $campos))) {
                $sugerencias[] = [
                    'clave'    => $clave,
                    'campo_id' => $dv->id,
                    'campo'    => $dv->etiqueta(),
                    'extraer'  => 'rut_dv',
                    'puntaje'  => $puntaje,
                ];
            }
        }

        usort($sugerencias, fn ($a, $b) => $b['puntaje'] <=> $a['puntaje']);

        return $sugerencias;
    }

    private function puntaje(string $norm, array $palabrasClave, DeudaCampo $campo): int
    {
        $titulo = Texto::normalizar($campo->titulo);
        $columna = Texto::normalizar(str_replace('_', ' ', $campo->nombre_campo));

        if ($norm === $titulo || $norm === $columna) {
            return 100;
        }

        $palabrasCampo = Texto::palabras($campo->titulo);
        if ($palabrasCampo === [] || $palabrasClave === []) {
            return 0;
        }

        if (array_diff($palabrasCampo, $palabrasClave) === []) {
            // Todas las palabras del campo están en la clave ("Rut del asegurado" contiene "Rut").
            // Se penaliza un poco cada palabra extra de la clave para preferir el campo más específico.
            return max(60, 90 - 5 * (count($palabrasClave) - count($palabrasCampo)));
        }

        $comunes = count(array_intersect($palabrasCampo, $palabrasClave));
        $union = count(array_unique(array_merge($palabrasCampo, $palabrasClave)));

        return (int) round(100 * $comunes / max(1, $union));
    }

    private function campoDv(DeudaCampo $rut, Collection $campos): ?DeudaCampo
    {
        $candidatos = [
            preg_replace('/^rut/', 'dv', $rut->nombre_campo),
            preg_replace('/_rut$/', '_dv', $rut->nombre_campo),
        ];

        return $campos->first(fn (DeudaCampo $c) => in_array($c->nombre_campo, $candidatos, true) && $c->nombre_campo !== $rut->nombre_campo);
    }
}
