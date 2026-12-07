<?php

namespace App\Console\Commands\FormReader;

use App\Models\Configuracion;
use App\Services\FormReader\Cotizacion\CotizacionConfiguracion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Crea en la tabla configuraciones los parámetros del JSON "Cotización" del OCR para las
 * nóminas asociadas al proceso 50 ("proceso para aplicar lectura de ocr") en
 * proceso_seleccionados. Cada fila queda con proceso_id = 50, cobro_id = la nómina y
 * empresa_id = la empresa de la asociación.
 *
 *   php artisan form-reader:cotizacion-configurar                 # todas las nóminas asociadas al proceso 50
 *   php artisan form-reader:cotizacion-configurar --nomina=12     # sólo esa nómina (cobro_id); se puede repetir
 *   php artisan form-reader:cotizacion-configurar --actualizar    # además sobrescribe los valores existentes
 *   php artisan form-reader:cotizacion-configurar --simular       # muestra lo que haría, sin grabar
 *
 * Valores iniciales: si todavía existe config/form_reader_cotizacion.php se copian sus valores
 * (incluidas las variables FORM_READER_COT_* del .env); si no, los valores por defecto de
 * CotizacionConfiguracion::defaults(). Se puede ejecutar varias veces: sólo agrega lo que falta.
 *
 * Si existen filas creadas por la versión anterior (grupo form_reader_cotizacion sin proceso
 * ni nómina) en la misma empresa, se asignan a la primera nómina procesada en vez de duplicarlas,
 * conservando los valores que ya se hayan editado.
 */
class ConfigurarCotizacion extends Command
{
    protected $signature = 'form-reader:cotizacion-configurar
        {--nomina=* : cobro_id de la nómina (se puede repetir). Por defecto, todas las asociadas al proceso 50}
        {--actualizar : Sobrescribir el valor de los parámetros que ya existen}
        {--simular : Mostrar los cambios sin grabarlos}';

    protected $description = 'Crea los parámetros del JSON Cotización (OCR, proceso 50) en la tabla configuraciones';

    public function handle(): int
    {
        $proceso = CotizacionConfiguracion::PROCESO_ID;

        if (! DB::table('procesos')->where('id', $proceso)->exists()) {
            $this->error("No existe el proceso {$proceso} en la tabla procesos.");

            return self::FAILURE;
        }

        $nominas = CotizacionConfiguracion::nominasAsociadas();   // [[cobro_id, empresa_id], ...]
        $pedidas = array_values(array_filter(array_map('intval', (array) $this->option('nomina'))));
        if ($pedidas !== []) {
            $noAsociadas = array_diff($pedidas, array_column($nominas, 0));
            if ($noAsociadas !== []) {
                $this->error('Estas nóminas no tienen el proceso '.$proceso.' activo en proceso_seleccionados: '.implode(', ', $noAsociadas));

                return self::FAILURE;
            }
            $nominas = array_values(array_filter($nominas, fn ($n) => in_array($n[0], $pedidas, true)));
        }
        if ($nominas === []) {
            $this->error("El proceso {$proceso} no está asociado a ninguna nómina activa (proceso_seleccionados, estado_id = 1).");

            return self::FAILURE;
        }

        $origen = config('form_reader_cotizacion');
        $usaArchivo = is_array($origen) && $origen !== [];
        $this->line($usaArchivo
            ? 'Valores iniciales: config/form_reader_cotizacion.php (valores actuales).'
            : 'Valores iniciales: valores por defecto de CotizacionConfiguracion.');

        try {
            $filas = CotizacionConfiguracion::filas($usaArchivo ? $origen : null);
            $this->validar($filas);
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $simular = (bool) $this->option('simular');
        $actualizar = (bool) $this->option('actualizar');

        foreach ($nominas as [$cobroId, $empresaId]) {
            $creadas = $actualizadas = $sinCambio = $adoptadas = 0;

            try {
                DB::beginTransaction();

                // Filas de la versión anterior (sin proceso ni nómina) de la misma empresa.
                $adoptadas = Configuracion::withoutGlobalScopes()
                    ->where('grupo', CotizacionConfiguracion::GRUPO)
                    ->where('empresa_id', $empresaId)
                    ->whereNull('proceso_id')
                    ->whereNull('cobro_id')
                    ->update(['proceso_id' => $proceso, 'cobro_id' => $cobroId]);

                foreach ($filas as $fila) {
                    $existente = Configuracion::withoutGlobalScopes()
                        ->where('grupo', CotizacionConfiguracion::GRUPO)
                        ->where('proceso_id', $proceso)
                        ->where('cobro_id', $cobroId)
                        ->where('empresa_id', $empresaId)
                        ->where('subgrupo', $fila['subgrupo'])
                        ->where('atributo', $fila['atributo'])
                        ->first();

                    if ($existente === null) {
                        $creadas++;
                        Configuracion::withoutGlobalScopes()->insert($fila + [
                            'grupo' => CotizacionConfiguracion::GRUPO,
                            'proceso_id' => $proceso,
                            'cobro_id' => $cobroId,
                            'nomina_id' => null,
                            'empresa_id' => $empresaId,
                        ]);
                    } elseif ($actualizar && $existente->valor !== $fila['valor']) {
                        $actualizadas++;
                        $existente->forceFill([
                            'valor' => $fila['valor'],
                            'tipo_dato' => $fila['tipo_dato'],
                            'titulo' => $fila['titulo'],
                            'valor_posible' => $fila['valor_posible'],
                        ])->save();
                    } else {
                        $sinCambio++;
                    }
                }

                $simular ? DB::rollBack() : DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                $this->error("Nómina {$cobroId}: ".$e->getMessage());

                return self::FAILURE;
            }

            $this->info(sprintf('Nómina %d (empresa %d): %d creados, %d actualizados, %d sin cambios%s%s.',
                $cobroId, $empresaId, $creadas, $actualizadas, $sinCambio,
                $adoptadas ? ", {$adoptadas} tomados de la versión anterior" : '',
                $simular ? ' (simulación, no se grabó)' : ''));
        }

        CotizacionConfiguracion::olvidar();
        if ($usaArchivo && ! $simular) {
            $this->warn('Listo. Ya puede eliminar config/form_reader_cotizacion.php y las variables FORM_READER_COT_* del .env.');
        }

        return self::SUCCESS;
    }

    /** Verifica que cada fila quepa en las columnas de la tabla configuraciones. */
    private function validar(array $filas): void
    {
        foreach ($filas as $f) {
            $id = $f['subgrupo'].'.'.$f['atributo'];
            if (mb_strlen($f['atributo']) > 30 || mb_strlen($f['subgrupo']) > 30) {
                throw new \RuntimeException("{$id}: el atributo o subgrupo supera 30 caracteres.");
            }
            if ($f['valor'] !== null && mb_strlen($f['valor']) > 255) {
                throw new \RuntimeException("{$id}: el valor supera 255 caracteres; divida la lista de patrones.");
            }
        }
    }
}
