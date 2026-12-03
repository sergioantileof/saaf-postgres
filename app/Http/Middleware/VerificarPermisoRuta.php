<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Verifica en el servidor el permiso Spatie de cada ruta (config/permisos_rutas.php).
 *
 * Antes los permisos solo ocultaban opciones del menú (@can): quien conocía la URL
 * entraba igual. Este middleware se agrega al grupo "web" y además se registra como
 * middleware persistente de Livewire, así que también se aplica a las acciones de los
 * componentes (/livewire/update) según la página donde viven.
 *
 * Modos (SEGURIDAD_PERMISOS_MODO):
 *  - registrar (por defecto): no bloquea; deja en el log cada acceso que se habría negado.
 *  - bloquear: responde 403.
 *  - desactivado: no verifica.
 */
class VerificarPermisoRuta
{
    /** @var array<string, array<int, string>|null> caché por solicitud: ruta => permisos */
    private static array $cache = [];

    public function handle(Request $request, Closure $next): Response
    {
        $modo = (string) config('seguridad.permisos.modo', 'registrar');
        $usuario = $request->user();
        $ruta = $request->route();
        $nombre = $ruta?->getName();

        // Sin usuario: lo resuelve el middleware de autenticación de la ruta.
        if ($modo === 'desactivado' || $usuario === null || $nombre === null) {
            return $next($request);
        }

        try {
            $permisos = $this->permisosDeRuta($nombre);

            if ($permisos === null) {
                if (config('seguridad.permisos.registrar_sin_mapa', false)) {
                    Log::info('Permisos: ruta sin permiso asignado', ['ruta' => $nombre, 'usuario_id' => $usuario->id]);
                }

                return $next($request);
            }

            foreach ($permisos as $permiso) {
                if ($usuario->can($permiso)) {
                    return $next($request);
                }
            }

            Log::warning('Permisos: acceso '.($modo === 'bloquear' ? 'denegado' : 'que se denegaría (modo registrar)'), [
                'ruta' => $nombre,
                'url' => $request->path(),
                'permisos' => $permisos,
                'usuario_id' => $usuario->id,
                'livewire' => $request->hasHeader('X-Livewire'),
            ]);
        } catch (\Throwable $e) {
            // Un error al leer la configuración o los permisos no debe dejar la plataforma caída.
            Log::error('VerificarPermisoRuta: '.$e->getMessage(), ['ruta' => $nombre]);

            return $next($request);
        }

        if ($modo === 'bloquear') {
            abort(403, 'No tiene permiso para acceder a esta opción.');
        }

        return $next($request);
    }

    /**
     * Permisos requeridos por la ruta, o null si la ruta no tiene permiso asignado.
     *
     * @return array<int, string>|null
     */
    private function permisosDeRuta(string $nombre): ?array
    {
        if (array_key_exists($nombre, self::$cache)) {
            return self::$cache[$nombre];
        }

        $config = (array) config('permisos_rutas', []);
        $rutas = (array) ($config['rutas'] ?? []);

        foreach ((array) ($config['libres'] ?? []) as $patron) {
            if (Str::is($patron, $nombre)) {
                return self::$cache[$nombre] = null;
            }
        }

        if (isset($rutas[$nombre])) {
            return self::$cache[$nombre] = array_values((array) $rutas[$nombre]);
        }

        if (in_array($nombre, (array) ($config['sin_herencia'] ?? []), true)) {
            return self::$cache[$nombre] = null;
        }

        // Ruta padre más larga: "cobros.configuracion.hoja" -> "cobros.configuracion" -> "cobros".
        $partes = explode('.', $nombre);
        while (count($partes) > 1) {
            array_pop($partes);
            $padre = implode('.', $partes);
            if (isset($rutas[$padre])) {
                return self::$cache[$nombre] = array_values((array) $rutas[$padre]);
            }
        }

        return self::$cache[$nombre] = null;
    }
}
