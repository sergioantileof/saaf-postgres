<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Nombres seguros para archivos subidos por usuarios.
 *
 * El nombre que envía el navegador (getClientOriginalName) lo controla el usuario:
 * puede traer rutas ("../"), caracteres especiales o una extensión ejecutable
 * (por ejemplo "respuesta.php"). Si el archivo se guarda en una carpeta pública,
 * eso permite ejecutar código en el servidor o publicar HTML malicioso.
 *
 * Esta clase conserva un nombre legible pero:
 *  - elimina cualquier ruta y caracteres fuera de [A-Za-z0-9 _-] en el nombre base;
 *  - neutraliza extensiones ejecutables o interpretables por el navegador
 *    ("informe.php" pasa a "informe_php.txt");
 *  - permite forzar la extensión cuando el tipo es conocido (plantillas .html).
 */
class ArchivoSeguro
{
    /** Extensiones que no deben quedar con su extensión original en carpetas públicas. */
    public const PELIGROSAS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'pht', 'phar', 'phps', 'inc',
        'cgi', 'pl', 'py', 'sh', 'bash', 'asp', 'aspx', 'jsp', 'exe', 'bat', 'cmd', 'com', 'dll',
        'htaccess', 'htpasswd', 'ini', 'shtml', 'html', 'htm', 'xhtml', 'svg', 'js', 'mjs',
    ];

    public static function nombre(UploadedFile $archivo, ?string $extensionForzada = null): string
    {
        return self::sanitizar((string) $archivo->getClientOriginalName(), $extensionForzada);
    }

    public static function sanitizar(string $nombreOriginal, ?string $extensionForzada = null): string
    {
        $nombre = basename(str_replace('\\', '/', $nombreOriginal));
        $extension = strtolower((string) pathinfo($nombre, PATHINFO_EXTENSION));
        $base = (string) pathinfo($nombre, PATHINFO_FILENAME);

        // ".htaccess" no tiene nombre base: la "extensión" es todo el nombre.
        if ($base === '' && $extension !== '') {
            $base = 'archivo_'.$extension;
            $extension = 'txt';
        }

        // Los puntos del nombre base también se reemplazan ("x.php.jpg" -> "x_php.jpg").
        $base = preg_replace('/[^A-Za-z0-9 _-]+/', '_', Str::ascii($base)) ?? 'archivo';
        $base = trim($base, " ._-");
        $base = $base === '' ? 'archivo' : mb_substr($base, 0, 150);
        $extension = preg_replace('/[^a-z0-9]/', '', $extension) ?? '';

        if ($extensionForzada !== null) {
            $extension = strtolower($extensionForzada);
        } elseif (in_array($extension, self::PELIGROSAS, true)) {
            $base .= '_'.$extension;
            $extension = 'txt';
        }

        return $extension === '' ? $base : $base.'.'.$extension;
    }
}
