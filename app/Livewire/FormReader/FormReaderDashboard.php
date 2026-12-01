<?php

namespace App\Livewire\FormReader;

use App\Services\FormReader\DashboardMetrics;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

/**
 * Panel de control del lector de formularios (importaciones y lecturas).
 *
 * Reactividad:
 *  - Al cambiar un filtro (período, fechas, origen) o al refrescar, se recalculan las
 *    métricas y se emite el evento "fr-dashboard" con los datos de todos los gráficos.
 *  - Cada gráfico (componente Alpine "frChart" en form-reader.js) escucha ese evento y
 *    actualiza su serie con ApexCharts.updateOptions(), sin volver a crearse.
 *  - Los indicadores (tarjetas) y tablas se actualizan con el render normal de Livewire.
 *  - Con "Actualizar automáticamente" se refresca cada 60 segundos (wire:poll).
 *
 * Las métricas se guardan en caché 60 s por combinación de filtros, para que varios
 * usuarios con el panel abierto no repitan las mismas consultas.
 */
class FormReaderDashboard extends Component
{
    public const CACHE_SEGUNDOS = 60;
    public const MAX_DIAS = 366;

    /** 7 | 30 | 90 | 365 | custom */
    #[Url(as: 'periodo', except: '30')]
    public string $periodo = '30';

    #[Url(except: '')]
    public string $desde = '';

    #[Url(except: '')]
    public string $hasta = '';

    /** '' | web | batch_import | folder_import */
    #[Url(except: '')]
    public string $origen = '';

    public bool $autoRefresco = false;

    public ?string $error = null;

    /** Métricas calculadas en esta petición (evita calcularlas dos veces). */
    private ?array $memo = null;

    public function mount(): void
    {
        $this->normalizarFechas();
    }

    /* ---------------------------------------------------------------- */
    /* Filtros                                                           */
    /* ---------------------------------------------------------------- */

    public function elegirPeriodo(string $periodo): void
    {
        $this->periodo = in_array($periodo, ['7', '30', '90', '365', 'custom'], true) ? $periodo : '30';
        $this->normalizarFechas();
        $this->emitir();
    }

    public function updatedDesde(): void
    {
        $this->periodo = 'custom';
        $this->normalizarFechas();
        $this->emitir();
    }

    public function updatedHasta(): void
    {
        $this->updatedDesde();
    }

    public function updatedOrigen(): void
    {
        $this->origen = in_array($this->origen, ['', 'web', 'batch_import', 'folder_import'], true) ? $this->origen : '';
        $this->emitir();
    }

    /** Refresco automático (wire:poll cada 60 s): usa la caché, que dura lo mismo. */
    public function refrescoAutomatico(): void
    {
        $this->emitir();
    }

    public bool $verTablaDias = false;

    public function alternarTablaDias(): void
    {
        $this->verTablaDias = ! $this->verTablaDias;
    }

    /** Botón "Actualizar": fuerza recálculo (sin caché). */
    public function refrescar(): void
    {
        Cache::forget($this->claveCache());
        $this->memo = null;
        $this->emitir();
    }

    /**
     * Ajusta desde/hasta según el período y corrige rangos inválidos
     * (fechas al revés, futuras o rangos mayores a un año).
     */
    private function normalizarFechas(): void
    {
        $hoy = CarbonImmutable::today();

        if ($this->periodo !== 'custom') {
            $this->hasta = $hoy->toDateString();
            $this->desde = $hoy->subDays(max(1, (int) $this->periodo) - 1)->toDateString();

            return;
        }

        try {
            $d = $this->desde ? CarbonImmutable::parse($this->desde) : $hoy->subDays(29);
            $h = $this->hasta ? CarbonImmutable::parse($this->hasta) : $hoy;
        } catch (Throwable) {
            [$d, $h] = [$hoy->subDays(29), $hoy];
        }

        if ($h->gt($hoy)) { $h = $hoy; }
        if ($d->gt($h)) { [$d, $h] = [$h, $d]; }
        if ($d->diffInDays($h) >= self::MAX_DIAS) { $d = $h->subDays(self::MAX_DIAS - 1); }

        $this->desde = $d->toDateString();
        $this->hasta = $h->toDateString();
    }

    /* ---------------------------------------------------------------- */
    /* Datos                                                             */
    /* ---------------------------------------------------------------- */

    private function claveCache(): string
    {
        return 'form-reader:dashboard:'.md5("{$this->desde}|{$this->hasta}|{$this->origen}");
    }

    private function metricas(): ?array
    {
        if ($this->memo !== null) {
            return $this->memo;
        }

        try {
            $this->error = null;

            return $this->memo = Cache::remember($this->claveCache(), self::CACHE_SEGUNDOS, fn () => app(DashboardMetrics::class)->calcular(
                CarbonImmutable::parse($this->desde),
                CarbonImmutable::parse($this->hasta),
                $this->origen,
            ));
        } catch (Throwable $e) {
            Log::error('[FormReader] Error calculando el panel de control', ['error' => $e->getMessage()]);
            $this->error = 'No se pudieron calcular los indicadores. Revise el log o intente nuevamente.';

            return null;
        }
    }

    /** Envía los datos nuevos a los gráficos (evento de navegador "fr-dashboard"). */
    private function emitir(): void
    {
        if ($m = $this->metricas()) {
            $this->dispatch('fr-dashboard', graficos: $this->graficos($m));
        }
    }

    /**
     * Especificación compacta de cada gráfico. form-reader.js la convierte en
     * opciones de ApexCharts (estilos, ejes, tooltips y formatos comunes).
     *
     * Colores: categóricos en orden fijo (validados para daltonismo) y colores de
     * estado (bueno / advertencia / crítico) sólo cuando el dato ES un estado.
     */
    public function graficos(array $m): array
    {
        $cat = ['#7b68dd', '#c7791a', '#2f86c9'];                // categóricos (orden fijo)
        $ok = '#3fb68b'; $warn = '#e8a33d'; $crit = '#e5616b';   // estado
        $neutro = '#9aa0b4'; $info = '#2f86c9';

        $dias = collect($m['porDia']);
        $etiquetas = $dias->pluck('etiqueta')->all();

        $estadosDoc = [
            'pendiente' => ['Pendiente', $neutro], 'procesando' => ['Procesando', $info],
            'transcrito' => ['Transcrito', $cat[0]], 'requiere_revision' => ['Requiere revisión', $warn],
            'en_revision' => ['En revisión', $cat[1]], 'revisado' => ['Revisado', $ok], 'error' => ['Error', $crit],
        ];
        $estadosImp = [
            'importado' => ['Importado', $ok], 'pendiente' => ['Pendiente', $neutro],
            'duplicado' => ['Duplicado', $info], 'invalido' => ['Inválido', $warn], 'error' => ['Error', $crit],
        ];
        $imp = collect($m['importaciones']['porDia']);

        return [
            'documentosDia' => [
                'tipo' => 'area', 'alto' => 300, 'formato' => 'entero',
                'categorias' => $etiquetas,
                'series' => [
                    ['name' => 'Leídos', 'data' => $dias->pluck('leidos')->all()],
                    ['name' => 'Cargados', 'data' => $dias->pluck('cargados')->all()],
                    ['name' => 'Con error', 'data' => $dias->pluck('con_error')->all()],
                ],
                'colores' => [$cat[0], $cat[1], $crit],
            ],
            'estados' => [
                'tipo' => 'donut', 'alto' => 300, 'formato' => 'entero',
                'labels' => array_column($estadosDoc, 0),
                'series' => array_map(fn ($k) => (int) ($m['estados'][$k] ?? 0), array_keys($estadosDoc)),
                'colores' => array_column($estadosDoc, 1),
            ],
            'confianzaDia' => [
                'tipo' => 'bar', 'apilado' => true, 'alto' => 300, 'formato' => 'entero',
                'categorias' => $etiquetas,
                'series' => [
                    ['name' => 'Alta', 'data' => $dias->pluck('alta')->all()],
                    ['name' => 'Media', 'data' => $dias->pluck('media')->all()],
                    ['name' => 'Baja', 'data' => $dias->pluck('baja')->all()],
                ],
                'colores' => [$ok, $warn, $crit],
            ],
            'confianza' => [
                'tipo' => 'donut', 'alto' => 300, 'formato' => 'entero',
                'labels' => ['Alta', 'Media', 'Baja'],
                'series' => [$m['kpis']['campos_detalle']['alta'], $m['kpis']['campos_detalle']['media'], $m['kpis']['campos_detalle']['baja']],
                'colores' => [$ok, $warn, $crit],
            ],
            'efectividadDia' => [
                'tipo' => 'line', 'alto' => 300, 'formato' => 'porcentaje',
                'categorias' => $etiquetas,
                'series' => [
                    ['name' => 'Efectividad (confianza alta)', 'data' => $dias->pluck('efectividad')->all()],
                    ['name' => 'Campos editados', 'data' => $dias->pluck('pct_editados')->all()],
                ],
                'colores' => [$cat[0], $cat[1]],
            ],
            'legibilidad' => [
                'tipo' => 'donut', 'alto' => 300, 'formato' => 'entero',
                'labels' => ['Legibles', 'No legibles'],
                'series' => [$m['kpis']['campos_detalle']['legibles'], $m['kpis']['campos_detalle']['no_legibles']],
                'colores' => [$ok, $crit],
            ],
            'paginas' => [
                'tipo' => 'bar', 'alto' => 280, 'formato' => 'entero',
                'categorias' => array_keys($m['paginas']),
                'series' => [['name' => 'Documentos', 'data' => array_values($m['paginas'])]],
                'colores' => [$cat[0]],
            ],
            'camposFormulario' => [
                'tipo' => 'bar', 'horizontal' => true, 'alto' => 280, 'formato' => 'decimal',
                'categorias' => array_map(fn ($f) => mb_strimwidth($f['formulario'], 0, 40, '…'), $m['porFormulario']),
                'series' => [['name' => 'Campos promedio por documento', 'data' => array_column($m['porFormulario'], 'campos_prom')]],
                'colores' => [$cat[2]],
            ],
            'importacionesDia' => [
                'tipo' => 'bar', 'apilado' => true, 'alto' => 300, 'formato' => 'entero',
                'categorias' => $etiquetas,
                'series' => array_map(fn ($k) => ['name' => $estadosImp[$k][0], 'data' => $imp->pluck($k)->values()->all()], array_keys($estadosImp)),
                'colores' => array_column($estadosImp, 1),
            ],
            'importaciones' => [
                'tipo' => 'donut', 'alto' => 300, 'formato' => 'entero',
                'labels' => array_column($estadosImp, 0),
                'series' => array_map(fn ($k) => (int) ($m['importaciones']['totales'][$k] ?? 0), array_keys($estadosImp)),
                'colores' => array_column($estadosImp, 1),
            ],
        ];
    }

    /**
     * URL del script de ApexCharts configurada (relativa al sitio o absoluta), o null.
     */
    private function urlApexCharts(): ?string
    {
        $url = trim((string) config('form_reader.ui.apexcharts_url', ''));
        if ($url === '') {
            return null;
        }

        return preg_match('#^(https?:)?//#i', $url) ? $url : asset(ltrim($url, '/'));
    }

    public function render()
    {
        $m = $this->metricas();

        return view('livewire.form-reader.form-reader-dashboard', [
            'm'        => $m,
            'graficos' => $m ? $this->graficos($m) : [],
            'periodos' => ['7' => '7 días', '30' => '30 días', '90' => '90 días', '365' => '12 meses', 'custom' => 'Personalizado'],
            'origenes' => ['' => 'Todos los orígenes', 'web' => 'Carga web', 'batch_import' => 'Importación SFTP/S3', 'folder_import' => 'Importación manual de carpeta'],
            'nonce'    => \Illuminate\Support\Facades\Vite::cspNonce(),
            'apexUrl'  => $this->urlApexCharts(),
        ])
            ->layout(config('form_reader.ui.layout'))
            ->title('Panel de control · Lectura de formularios');
    }
}
