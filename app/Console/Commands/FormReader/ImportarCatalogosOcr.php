<?php

namespace App\Console\Commands\FormReader;

use App\Services\FormReader\Catalogos\CatalogoRepositorio;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Carga los catálogos del OCR en la tabla "auxiliares".
 *
 *   php artisan form-reader:catalogos-importar                     # todos los CSV del directorio configurado
 *   php artisan form-reader:catalogos-importar --solo=sexo,comunas
 *   php artisan form-reader:catalogos-importar --reemplazar        # además elimina filas que ya no están en el CSV
 *   php artisan form-reader:catalogos-importar --dir=/ruta/csv --empresa=1 --estado=1
 *
 * Formato del CSV (separador ";", UTF-8, con encabezado): key;valor_1;valor_2;valor_3;valor_4
 * Cada fila se identifica por empresa + titulo + valor_1 (el ID del catálogo): si ya existe se
 * actualiza, si no se inserta. Así se puede volver a ejecutar sin duplicar.
 */
class ImportarCatalogosOcr extends Command
{
    protected $signature = 'form-reader:catalogos-importar
        {--dir= : Directorio con los CSV (por defecto form_reader_catalogos.directorio)}
        {--solo= : Catálogos a importar, separados por coma (nombre del archivo sin .csv)}
        {--empresa= : empresa_id (por defecto FORM_READER_AUX_EMPRESA_ID)}
        {--estado= : estado_id (por defecto FORM_READER_AUX_ESTADO_ID)}
        {--reemplazar : Eliminar del catálogo las filas que no están en el CSV}';

    protected $description = 'Importa los catálogos del OCR (Zurich PF) a la tabla auxiliares';

    public function handle(CatalogoRepositorio $repo): int
    {
        $cfg = config('form_reader_catalogos');
        $dir = rtrim($this->option('dir') ?: $cfg['directorio'], '/');
        $empresa = $this->option('empresa') ?: $cfg['empresa_id'];
        $estado = $this->option('estado') ?: $cfg['estado_id'];

        if (! $empresa || ! $estado) {
            $this->error('Faltan empresa_id y/o estado_id. Configure FORM_READER_AUX_EMPRESA_ID y FORM_READER_AUX_ESTADO_ID en .env o use --empresa y --estado.');

            return self::FAILURE;
        }
        if (! is_dir($dir)) {
            $this->error("No existe el directorio {$dir}");

            return self::FAILURE;
        }

        $solo = array_filter(array_map('trim', explode(',', (string) $this->option('solo'))));
        $archivos = glob($dir.'/*.csv') ?: [];
        $hayError = false;

        foreach ($archivos as $archivo) {
            $nombre = pathinfo($archivo, PATHINFO_FILENAME);
            if ($solo && ! in_array($nombre, $solo, true)) {
                continue;
            }

            try {
                $filas = $this->leerCsv($archivo);
                $r = $this->importar($repo->titulo($nombre), $filas, (int) $empresa, (int) $estado, (string) $cfg['grupo']);
                $repo->limpiarCache($nombre);
                $this->info(sprintf('%-24s %6d filas · %d nuevas · %d actualizadas · %d eliminadas', $nombre, count($filas), $r['nuevas'], $r['actualizadas'], $r['eliminadas']));
            } catch (Throwable $e) {
                $hayError = true;
                $this->error("{$nombre}: {$e->getMessage()}");
            }
        }

        return $hayError ? self::FAILURE : self::SUCCESS;
    }

    /** @return array<int, array{key:string, valor_1:string, valor_2:?string, valor_3:?string, valor_4:?string}> */
    private function leerCsv(string $archivo): array
    {
        $fh = fopen($archivo, 'rb');
        if (! $fh) {
            throw new \RuntimeException('No se pudo abrir el archivo.');
        }

        $filas = [];
        try {
            $encabezado = fgetcsv($fh, 0, ';', '"', '\\');
            if (! $encabezado) {
                return [];
            }
            $encabezado = array_map(fn ($h) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)), $encabezado);

            while (($linea = fgetcsv($fh, 0, ';', '"', '\\')) !== false) {
                if ($linea === [null] || count(array_filter($linea, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }
                $f = array_combine($encabezado, array_pad(array_slice($linea, 0, count($encabezado)), count($encabezado), ''));
                $fila = [];
                foreach (['key', 'valor_1', 'valor_2', 'valor_3', 'valor_4'] as $col) {
                    $v = trim((string) ($f[$col] ?? ''));
                    $fila[$col] = $v === '' ? null : mb_substr($v, 0, 60); // columnas VARCHAR(60)
                }
                if ($fila['key'] !== null && $fila['valor_1'] !== null) {
                    $filas[] = $fila;
                }
            }
        } finally {
            fclose($fh);
        }

        return $filas;
    }

    private function importar(string $titulo, array $filas, int $empresa, int $estado, string $grupo): array
    {
        return DB::transaction(function () use ($titulo, $filas, $empresa, $estado, $grupo) {
            $existentes = DB::table('auxiliares')
                ->where('empresa_id', $empresa)->where('titulo', $titulo)
                ->pluck('id', 'valor_1');

            $ahora = now();
            $nuevas = [];
            $actualizadas = 0;
            $vistos = [];

            foreach ($filas as $f) {
                $vistos[$f['valor_1']] = true;
                $datos = $f + ['grupo' => $grupo, 'titulo' => $titulo, 'estado_id' => $estado, 'empresa_id' => $empresa, 'updated_at' => $ahora];

                if ($id = $existentes[$f['valor_1']] ?? null) {
                    DB::table('auxiliares')->where('id', $id)->update($datos);
                    $actualizadas++;
                } else {
                    $nuevas[] = $datos + ['created_at' => $ahora];
                }
            }

            foreach (array_chunk($nuevas, 500) as $bloque) {
                DB::table('auxiliares')->insert($bloque);
            }

            $eliminadas = 0;
            if ($this->option('reemplazar')) {
                $sobran = $existentes->filter(fn ($id, $valor1) => ! isset($vistos[$valor1]))->values();
                foreach ($sobran->chunk(500) as $ids) {
                    $eliminadas += DB::table('auxiliares')->whereIn('id', $ids->all())->delete();
                }
            }

            return ['nuevas' => count($nuevas), 'actualizadas' => $actualizadas, 'eliminadas' => $eliminadas];
        });
    }
}
