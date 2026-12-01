<?php

namespace App\Services\FormReader;

use App\Models\FormDocument;
use App\Models\FormField;
use App\Models\FormImportFile;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Métricas del panel de control del lector de formularios.
 *
 * Todas las consultas son agregados (COUNT / SUM / AVG con CASE WHEN y DATE()),
 * compatibles con MySQL y Postgres. Los días sin datos se completan con 0 en PHP.
 *
 * Origen (filtro): '' = todos | 'web' (carga manual) | 'batch_import' (SFTP/S3 automático)
 *                  | 'folder_import' (comando manual de carpeta).
 */
class DashboardMetrics
{
    public const ESTADOS_CON_DATOS = ['transcrito', 'requiere_revision', 'en_revision', 'revisado'];

    private float $umbralAlto;
    private float $umbralBajo;

    public function __construct()
    {
        $this->umbralAlto = (float) config('form_reader.confidence.warning', 0.85);
        $this->umbralBajo = (float) config('form_reader.confidence.danger', 0.60);
    }

    /**
     * Calcula todas las métricas del período.
     */
    public function calcular(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen = ''): array
    {
        $desde = $desde->startOfDay();
        $hasta = $hasta->endOfDay();

        // Período anterior de igual duración (para las variaciones de los indicadores).
        $dias = (int) $desde->diffInDays($hasta) + 1;
        $prevDesde = $desde->subDays($dias);
        $prevHasta = $desde->subSecond();

        $kpis = $this->kpis($desde, $hasta, $origen);
        $kpisPrevios = $this->kpis($prevDesde, $prevHasta, $origen, soloBasicos: true);

        return [
            'desde'           => $desde->toDateString(),
            'hasta'           => $hasta->toDateString(),
            'dias'            => $dias,
            'kpis'            => $kpis,
            'variacion'       => $this->variaciones($kpis, $kpisPrevios),
            'porDia'          => $this->porDia($desde, $hasta, $origen),
            'estados'         => $this->estados($desde, $hasta, $origen),
            'paginas'         => $this->distribucionPaginas($desde, $hasta, $origen),
            'porFormulario'   => $this->porFormulario($desde, $hasta, $origen),
            'importaciones'   => $this->importaciones($desde, $hasta, $origen),
            'clavesCriticas'  => $this->clavesCriticas($desde, $hasta, $origen),
            'umbrales'        => ['alto' => $this->umbralAlto, 'bajo' => $this->umbralBajo],
            'generado'        => now()->format('d-m-Y H:i:s'),
        ];
    }

    /* ================================================================ */
    /* Indicadores                                                      */
    /* ================================================================ */

    private function kpis(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen, bool $soloBasicos = false): array
    {
        // Documentos cargados en el período (por fecha de carga).
        $cargados = $this->docs($origen)->whereBetween('created_at', [$desde, $hasta]);
        $c = (clone $cargados)->selectRaw('COUNT(*) AS total')
            ->selectRaw("SUM(CASE WHEN status = 'error' THEN 1 ELSE 0 END) AS con_error")
            ->first();

        // Documentos leídos en el período (por fecha de lectura).
        $l = $this->docsLeidos($desde, $hasta, $origen)
            ->selectRaw('COUNT(*) AS leidos')
            ->selectRaw('COALESCE(SUM(page_count), 0) AS paginas')
            ->selectRaw('COALESCE(SUM(fields_count), 0) AS campos')
            ->selectRaw("SUM(CASE WHEN status = 'revisado' THEN 1 ELSE 0 END) AS revisados")
            ->selectRaw('SUM(CASE WHEN low_confidence_count = 0 THEN 1 ELSE 0 END) AS sin_alertas')
            ->selectRaw('COALESCE(SUM(input_tokens), 0) AS tokens_in')
            ->selectRaw('COALESCE(SUM(output_tokens), 0) AS tokens_out')
            ->first();

        $f = $this->camposAgregados($desde, $hasta, $origen);

        $leidos = (int) $l->leidos;
        $conConfianza = $f['alta'] + $f['media'] + $f['baja'];

        $kpis = [
            'cargados'          => (int) $c->total,
            'con_error'         => (int) $c->con_error,
            'leidos'            => $leidos,
            'paginas'           => (int) $l->paginas,
            'campos'            => (int) $l->campos,
            'revisados'         => (int) $l->revisados,
            'sin_alertas'       => (int) $l->sin_alertas,
            'paginas_promedio'  => $leidos ? round($l->paginas / $leidos, 1) : 0,
            'campos_promedio'   => $leidos ? round($l->campos / $leidos, 1) : 0,
            'pct_revisados'     => $this->pct($l->revisados, $leidos),
            'pct_sin_alertas'   => $this->pct($l->sin_alertas, $leidos),
            'pct_error'         => $this->pct($c->con_error, $c->total),
            // Efectividad = campos con confianza alta sobre los campos con confianza informada.
            'efectividad'       => $this->pct($f['alta'], $conConfianza),
            'pct_editados'      => $this->pct($f['editados'], $f['total']),
            'pct_no_legibles'   => $this->pct($f['no_legibles'], $f['total']),
            'campos_detalle'    => $f,
            'tokens'            => (int) $l->tokens_in + (int) $l->tokens_out,
        ];

        if ($soloBasicos) {
            return $kpis;
        }

        // Estado actual de la cola (no depende del período).
        $kpis['en_proceso'] = $this->docs($origen)->whereIn('status', ['pendiente', 'procesando'])->count();
        $kpis['tiempo_medio'] = $this->tiempoMedioLectura($desde, $hasta, $origen);

        return $kpis;
    }

    /** Totales de campos de los documentos leídos en el período. */
    private function camposAgregados(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        $r = $this->campos($desde, $hasta, $origen)
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? AND f.confidence >= ? THEN 1 ELSE 0 END) AS alta', [false, $this->umbralAlto])
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? AND f.confidence >= ? AND f.confidence < ? THEN 1 ELSE 0 END) AS media', [false, $this->umbralBajo, $this->umbralAlto])
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? AND f.confidence < ? THEN 1 ELSE 0 END) AS baja', [false, $this->umbralBajo])
            ->selectRaw('SUM(CASE WHEN f.legible = ? THEN 1 ELSE 0 END) AS no_legibles', [false])
            ->selectRaw('SUM(CASE WHEN f.is_edited = ? AND f.is_manual = ? THEN 1 ELSE 0 END) AS editados', [true, false])
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? THEN 1 ELSE 0 END) AS manuales', [true])
            ->first();

        $total = (int) $r->total;

        return [
            'total'       => $total,
            'alta'        => (int) $r->alta,
            'media'       => (int) $r->media,
            'baja'        => (int) $r->baja,
            'no_legibles' => (int) $r->no_legibles,
            'legibles'    => $total - (int) $r->no_legibles,
            'editados'    => (int) $r->editados,
            'manuales'    => (int) $r->manuales,
        ];
    }

    private function variaciones(array $actual, array $previo): array
    {
        $claves = ['leidos', 'cargados', 'paginas', 'campos', 'efectividad', 'pct_editados', 'pct_error', 'pct_revisados'];
        $v = [];
        foreach ($claves as $k) {
            $a = (float) ($actual[$k] ?? 0);
            $p = (float) ($previo[$k] ?? 0);
            // En porcentajes la variación es en puntos; en conteos, en % relativo.
            $esPct = str_starts_with($k, 'pct_') || $k === 'efectividad';
            $v[$k] = [
                'previo' => $p,
                'delta'  => $esPct ? round($a - $p, 1) : ($p > 0 ? round(($a - $p) / $p * 100, 1) : null),
                'unidad' => $esPct ? 'pts' : '%',
            ];
        }

        return $v;
    }

    /** Tiempo medio entre la carga y la lectura (en segundos), calculado en PHP sobre una muestra. */
    private function tiempoMedioLectura(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): ?int
    {
        $filas = $this->docsLeidos($desde, $hasta, $origen)
            ->orderByDesc('processed_at')
            ->limit(2000)
            ->get(['created_at', 'processed_at']);

        if ($filas->isEmpty()) {
            return null;
        }

        $segundos = $filas->map(fn ($r) => max(0, strtotime($r->processed_at) - strtotime($r->created_at)));

        return (int) round($segundos->avg());
    }

    /* ================================================================ */
    /* Series por día                                                   */
    /* ================================================================ */

    private function porDia(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        $cargados = $this->docs($origen)->whereBetween('created_at', [$desde, $hasta])
            ->selectRaw('DATE(created_at) AS dia, COUNT(*) AS total')
            ->selectRaw("SUM(CASE WHEN status = 'error' THEN 1 ELSE 0 END) AS con_error")
            ->groupByRaw('DATE(created_at)')->get()->keyBy(fn ($r) => substr((string) $r->dia, 0, 10));

        $leidos = $this->docsLeidos($desde, $hasta, $origen)
            ->selectRaw('DATE(processed_at) AS dia, COUNT(*) AS total')
            ->selectRaw('COALESCE(SUM(page_count), 0) AS paginas, COALESCE(SUM(fields_count), 0) AS campos')
            ->groupByRaw('DATE(processed_at)')->get()->keyBy(fn ($r) => substr((string) $r->dia, 0, 10));

        $campos = $this->campos($desde, $hasta, $origen)
            ->selectRaw('DATE(d.processed_at) AS dia, COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? AND f.confidence >= ? THEN 1 ELSE 0 END) AS alta', [false, $this->umbralAlto])
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? AND f.confidence >= ? AND f.confidence < ? THEN 1 ELSE 0 END) AS media', [false, $this->umbralBajo, $this->umbralAlto])
            ->selectRaw('SUM(CASE WHEN f.is_manual = ? AND f.confidence < ? THEN 1 ELSE 0 END) AS baja', [false, $this->umbralBajo])
            ->selectRaw('SUM(CASE WHEN f.is_edited = ? AND f.is_manual = ? THEN 1 ELSE 0 END) AS editados', [true, false])
            ->selectRaw('SUM(CASE WHEN f.legible = ? THEN 1 ELSE 0 END) AS no_legibles', [false])
            ->groupByRaw('DATE(d.processed_at)')->get()->keyBy(fn ($r) => substr((string) $r->dia, 0, 10));

        $serie = [];
        foreach (CarbonPeriod::create($desde->toDateString(), $hasta->toDateString()) as $dia) {
            $k = $dia->toDateString();
            $cf = $campos[$k] ?? null;
            $conConf = $cf ? $cf->alta + $cf->media + $cf->baja : 0;

            $serie[] = [
                'dia'           => $k,
                'etiqueta'      => $dia->format('d-m'),
                'cargados'      => (int) ($cargados[$k]->total ?? 0),
                'con_error'     => (int) ($cargados[$k]->con_error ?? 0),
                'leidos'        => (int) ($leidos[$k]->total ?? 0),
                'paginas'       => (int) ($leidos[$k]->paginas ?? 0),
                'campos'        => (int) ($cf->total ?? 0),
                'alta'          => (int) ($cf->alta ?? 0),
                'media'         => (int) ($cf->media ?? 0),
                'baja'          => (int) ($cf->baja ?? 0),
                'no_legibles'   => (int) ($cf->no_legibles ?? 0),
                'editados'      => (int) ($cf->editados ?? 0),
                // null = sin lecturas ese día (la línea se corta en vez de caer a 0)
                'efectividad'   => $conConf ? $this->pct($cf->alta, $conConf) : null,
                'pct_editados'  => ($cf->total ?? 0) ? $this->pct($cf->editados, $cf->total) : null,
            ];
        }

        return $serie;
    }

    /* ================================================================ */
    /* Distribuciones                                                   */
    /* ================================================================ */

    /** Documentos cargados en el período, por estado actual. */
    private function estados(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        return $this->docs($origen)->whereBetween('created_at', [$desde, $hasta])
            ->selectRaw('status, COUNT(*) AS total')->groupBy('status')
            ->pluck('total', 'status')->map(fn ($v) => (int) $v)->all();
    }

    /** Cuántos documentos tienen 1, 2, 3, 4 o 5+ páginas. */
    private function distribucionPaginas(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        $r = $this->docsLeidos($desde, $hasta, $origen)
            ->selectRaw('SUM(CASE WHEN page_count <= 1 THEN 1 ELSE 0 END) AS p1')
            ->selectRaw('SUM(CASE WHEN page_count = 2 THEN 1 ELSE 0 END) AS p2')
            ->selectRaw('SUM(CASE WHEN page_count = 3 THEN 1 ELSE 0 END) AS p3')
            ->selectRaw('SUM(CASE WHEN page_count = 4 THEN 1 ELSE 0 END) AS p4')
            ->selectRaw('SUM(CASE WHEN page_count >= 5 THEN 1 ELSE 0 END) AS p5')
            ->first();

        return [
            '1 página'   => (int) $r->p1,
            '2 páginas'  => (int) $r->p2,
            '3 páginas'  => (int) $r->p3,
            '4 páginas'  => (int) $r->p4,
            '5 o más'    => (int) $r->p5,
        ];
    }

    /** Campos y páginas por tipo de formulario (los 10 más frecuentes). */
    private function porFormulario(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        return $this->docsLeidos($desde, $hasta, $origen)
            ->selectRaw("COALESCE(form_title, 'Sin título') AS formulario")
            ->selectRaw('COUNT(*) AS documentos')
            ->selectRaw('COALESCE(SUM(fields_count), 0) AS campos')
            ->selectRaw('COALESCE(SUM(page_count), 0) AS paginas')
            ->selectRaw('AVG(fields_count) AS campos_prom')
            ->selectRaw('AVG(page_count) AS paginas_prom')
            ->selectRaw('SUM(CASE WHEN low_confidence_count > 0 THEN 1 ELSE 0 END) AS con_alertas')
            ->groupByRaw("COALESCE(form_title, 'Sin título')")
            ->orderByDesc('documentos')
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'formulario'   => (string) $r->formulario,
                'documentos'   => (int) $r->documentos,
                'campos'       => (int) $r->campos,
                'paginas'      => (int) $r->paginas,
                'campos_prom'  => round((float) $r->campos_prom, 1),
                'paginas_prom' => round((float) $r->paginas_prom, 1),
                'pct_alertas'  => $this->pct($r->con_alertas, $r->documentos),
            ])->all();
    }

    /** Importaciones desde SFTP/S3: totales por estado y evolución diaria. */
    private function importaciones(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        $estados = ['importado', 'pendiente', 'duplicado', 'invalido', 'error'];
        $vacio = ['totales' => array_fill_keys($estados, 0), 'porDia' => []];

        // La carga web no pasa por importaciones.
        if (in_array($origen, ['web', 'folder_import'], true)) {
            $vacio['porDia'] = $this->diasVacios($desde, $hasta, $estados);

            return $vacio;
        }

        $base = DB::table('form_import_files')->whereBetween('created_at', [$desde, $hasta]);

        $totales = (clone $base)->selectRaw('status, COUNT(*) AS total')->groupBy('status')
            ->pluck('total', 'status')->map(fn ($v) => (int) $v)->all();

        $diario = (clone $base)->selectRaw('DATE(created_at) AS dia, status, COUNT(*) AS total')
            ->groupByRaw('DATE(created_at), status')->get();

        $porDia = $this->diasVacios($desde, $hasta, $estados);
        foreach ($diario as $r) {
            $k = substr((string) $r->dia, 0, 10);
            if (isset($porDia[$k][$r->status])) {
                $porDia[$k][$r->status] = (int) $r->total;
            }
        }

        return ['totales' => array_merge($vacio['totales'], $totales), 'porDia' => $porDia];
    }

    /**
     * Claves con más problemas de lectura: mayor % de confianza media/baja o de correcciones.
     * Sirve para mejorar el formulario o el contexto que se entrega a Claude.
     */
    private function clavesCriticas(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): array
    {
        return $this->campos($desde, $hasta, $origen)
            ->where('f.is_manual', false)
            ->selectRaw('f.key AS clave, COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN f.confidence < ? THEN 1 ELSE 0 END) AS dudosos', [$this->umbralAlto])
            ->selectRaw('SUM(CASE WHEN f.is_edited = ? THEN 1 ELSE 0 END) AS editados', [true])
            ->selectRaw('AVG(f.confidence) AS confianza_prom')
            ->groupBy('f.key')
            ->havingRaw('COUNT(*) >= ?', [5])
            ->orderByRaw('SUM(CASE WHEN f.confidence < ? THEN 1 ELSE 0 END) * 1.0 / COUNT(*) DESC', [$this->umbralAlto])
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'clave'          => (string) $r->clave,
                'total'          => (int) $r->total,
                'pct_dudosos'    => $this->pct($r->dudosos, $r->total),
                'pct_editados'   => $this->pct($r->editados, $r->total),
                'confianza_prom' => round((float) $r->confianza_prom * 100, 1),
            ])->all();
    }

    /* ================================================================ */
    /* Consultas base                                                   */
    /* ================================================================ */

    private function docs(string $origen): Builder
    {
        return DB::table('form_documents')
            ->when($origen !== '', fn (Builder $q) => $q->whereIn(
                'form_batch_id',
                fn (Builder $s) => $s->select('id')->from('form_batches')->where('source', $origen)
            ));
    }

    private function docsLeidos(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): Builder
    {
        return $this->docs($origen)
            ->whereIn('status', self::ESTADOS_CON_DATOS)
            ->whereBetween('processed_at', [$desde, $hasta]);
    }

    /** Campos de los documentos leídos en el período (alias f = form_fields, d = form_documents). */
    private function campos(CarbonImmutable $desde, CarbonImmutable $hasta, string $origen): Builder
    {
        return DB::table('form_fields AS f')
            ->join('form_documents AS d', 'd.id', '=', 'f.form_document_id')
            ->whereIn('d.status', self::ESTADOS_CON_DATOS)
            ->whereBetween('d.processed_at', [$desde, $hasta])
            ->when($origen !== '', fn (Builder $q) => $q->whereIn(
                'd.form_batch_id',
                fn (Builder $s) => $s->select('id')->from('form_batches')->where('source', $origen)
            ));
    }

    private function diasVacios(CarbonImmutable $desde, CarbonImmutable $hasta, array $claves): array
    {
        $dias = [];
        foreach (CarbonPeriod::create($desde->toDateString(), $hasta->toDateString()) as $d) {
            $dias[$d->toDateString()] = array_fill_keys($claves, 0);
        }

        return $dias;
    }

    private function pct(mixed $parte, mixed $total): float
    {
        return (float) $total > 0 ? round((float) $parte / (float) $total * 100, 1) : 0.0;
    }
}
