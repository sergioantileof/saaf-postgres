<?php

namespace App\Services\FormReader\Cotizacion;

use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Support\FormReader\Texto;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sistema de salud (previsión) y tramo Fonasa del titular, a partir de los campos del documento.
 *
 * Lo usan el editor (para pedir el tramo cuando la previsión es Fonasa y el formulario no lo
 * trae) y el armado del JSON Cotización. Los títulos se reconocen con los patrones de
 * configuraciones (form_reader_cotizacion, datos.prevision y datos.tramo_fonasa). Los campos
 * de dependientes y beneficiarios (grupos) no se consideran: su previsión no es la del titular.
 *
 * Funciona con los campos en pantalla: [['key' => ..., 'value' => ..., 'page' => ...], ...].
 */
class PrevisionSalud
{
    public const FONASA = 'fonasa';

    public const ISAPRE = 'isapre';

    /** Tramos Fonasa que acepta la API. */
    public const TRAMOS = ['A', 'B', 'C', 'D'];

    /** Título del campo que se agrega cuando el formulario no trae el tramo (calza con "%tramo%"). */
    public const KEY_TRAMO = 'Previsión › Tramo Fonasa';

    private ?array $cfg = null;

    public function __construct(private readonly CotizacionConfiguracion $configuracion)
    {
    }

    /**
     * Estado de la previsión del titular.
     *
     * @return array{
     *   indice_prevision: int|string|null, prevision: ?string, valor: ?string,
     *   indice_tramo: int|string|null, tramo: ?string,
     *   falta_tramo: bool, tramo_no_aplica: bool
     * }
     */
    public function estado(array $campos): array
    {
        $estado = [
            'indice_prevision' => null, 'prevision' => null, 'valor' => null,
            'indice_tramo' => null, 'tramo' => null,
            'falta_tramo' => false, 'tramo_no_aplica' => false,
        ];

        try {
            [$iPrev, $prevision, $valor] = $this->prevision($campos);
            [$iTramo, $tramo] = $this->tramo($campos);
        } catch (Throwable $e) {
            Log::warning('[FormReader] No se pudo revisar la previsión de salud', ['error' => $e->getMessage()]);

            return $estado;
        }

        return [
            'indice_prevision' => $iPrev,
            'prevision'        => $prevision,
            'valor'            => $valor,
            'indice_tramo'     => $iTramo,
            'tramo'            => $tramo,
            'falta_tramo'      => $prevision === self::FONASA && $tramo === null,
            'tramo_no_aplica'  => $prevision === self::ISAPRE && $tramo !== null,
        ];
    }

    /** Letra del tramo escrita ("C", "Tramo C", "c.") o null. */
    public static function letra(?string $valor): ?string
    {
        return preg_match('/^\s*(?:tramo\s*)?([A-D])\s*\.?\s*$/i', (string) $valor, $m) ? strtoupper($m[1]) : null;
    }

    /** true si el campo es el del tramo Fonasa (título que calza con datos.tramo_fonasa). */
    public function esCampoTramo(?string $key): bool
    {
        $norm = Texto::normalizar($key);

        return $norm !== '' && $this->calzaAlguno($norm, (array) ($this->datos('tramo_fonasa')['patrones'] ?? ['%tramo%']));
    }

    /* ---------------------------------------------------------------- */

    /** @return array{0: int|string|null, 1: ?string, 2: ?string} [índice, fonasa|isapre|null, valor] */
    private function prevision(array $campos): array
    {
        $def = $this->datos('prevision');
        $patrones = (array) ($def['patrones'] ?? ['%prevision%', '%sistema%salud%']);
        $excluir = array_merge((array) ($def['excluir'] ?? ['%tramo%']), $this->patronesGrupos());
        $marcado = $this->marcado();

        foreach ($patrones as $patron) {
            foreach ($campos as $i => $c) {
                $valor = trim((string) ($c['value'] ?? ''));
                $norm = Texto::normalizar((string) ($c['key'] ?? ''));
                if ($valor === '' || ! FormCatalogResolver::calza($norm, (string) $patron) || $this->calzaAlguno($norm, $excluir)) {
                    continue;
                }
                $v = Texto::normalizar($valor);
                if (in_array($v, ['no', 'n'], true)) {
                    continue;   // casilla sin marcar
                }
                // Casilla marcada: el sistema está en el título ("Previsión › Fonasa" = "X").
                $texto = in_array($v, $marcado, true) ? Texto::normalizar(FormCatalogResolver::ultimaParte((string) $c['key'])) : $v;
                if ($texto === '') {
                    continue;
                }

                return [$i, str_contains($texto, 'fonasa') ? self::FONASA : self::ISAPRE, $valor];
            }
        }

        return [null, null, null];
    }

    /** @return array{0: int|string|null, 1: ?string} [índice del primer campo de tramo, letra] */
    private function tramo(array $campos): array
    {
        $patrones = (array) ($this->datos('tramo_fonasa')['patrones'] ?? ['%tramo%']);
        $marcado = $this->marcado();
        $primero = null;

        foreach ($campos as $i => $c) {
            $norm = Texto::normalizar((string) ($c['key'] ?? ''));
            if ($norm === '' || ! $this->calzaAlguno($norm, $patrones) || $this->calzaAlguno($norm, $this->patronesGrupos())) {
                continue;
            }
            $primero ??= $i;
            $valor = (string) ($c['value'] ?? '');
            if (($letra = self::letra($valor)) !== null) {
                return [$i, $letra];
            }
            // Casilla marcada cuyo título termina en la letra ("Tramo Fonasa › D" = "X").
            $titulo = FormCatalogResolver::ultimaParte((string) $c['key']);
            if (in_array(Texto::normalizar($valor), $marcado, true)
                && preg_match('/(?:^|\s)(?:tramo\s*)?([A-D])\s*\.?\s*$/i', $titulo, $m)) {
                return [$i, strtoupper($m[1])];
            }
        }

        return [$primero, null];
    }

    private function patronesGrupos(): array
    {
        $grupos = (array) ($this->cfg()['grupos'] ?? []);

        return array_merge((array) ($grupos['dependientes'] ?? []), (array) ($grupos['beneficiarios'] ?? []));
    }

    private function marcado(): array
    {
        return array_map(fn ($v) => Texto::normalizar((string) $v),
            (array) ($this->cfg()['coberturas']['marcado'] ?? ['marcado', 'x', 'si', 'selected']));
    }

    private function datos(string $dato): array
    {
        return (array) ($this->cfg()['datos'][$dato] ?? []);
    }

    private function cfg(): array
    {
        return $this->cfg ??= $this->configuracion->cargar();
    }

    private function calzaAlguno(string $norm, array $patrones): bool
    {
        foreach ($patrones as $p) {
            if (FormCatalogResolver::calza($norm, (string) $p)) {
                return true;
            }
        }

        return false;
    }
}
