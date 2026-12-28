<?php

namespace App\Support\FormReader;

/**
 * Relaciona los errores bloqueantes y avisos del JSON Cotización con los campos de la pantalla
 * (validación en vivo, punto 3.5), para marcar cada campo en rojo (bloqueante) o ámbar (aviso)
 * y mostrar el mensaje bajo él.
 *
 * Los mensajes del armado citan entre comillas el valor o el nombre del campo que los produjo:
 *   Titular.Email: "juan@@correo" no es un correo válido…
 *   "1. Asegurable Titular › Ocupación": el valor "Ingeniera" no se encontró en el catálogo ocupaciones.
 * Se busca cada texto entre comillas entre los nombres y valores de los campos. Los valores muy
 * cortos o genéricos ("SI", "NO", "X") no se usan para relacionar: aparecen en muchos campos.
 */
final class MensajesPorCampo
{
    /** Valores que no identifican a un campo. */
    private const GENERICOS = ['si', 'no', 'x', 'marcado', 'selected', 'true', 'false', 'n a', 'na', 'no aplica'];

    /**
     * @param  array<int|string, array{key?: ?string, value?: ?string}>  $campos
     * @return array<int|string, array{nivel: string, mensajes: array<int, string>}>  nivel: error | aviso
     */
    public static function relacionar(array $campos, array $bloqueantes, array $avisos): array
    {
        // Índices por nombre normalizado y por valor normalizado.
        $porKey = [];
        $porValor = [];
        foreach ($campos as $i => $c) {
            $k = Texto::normalizar((string) ($c['key'] ?? ''));
            if ($k !== '') {
                $porKey[$k][] = $i;
            }
            $valor = (string) ($c['value'] ?? '');
            // RUT con índice ("61.981.240-9/01"): el mensaje cita sólo el RUT.
            foreach (array_unique([$valor, explode('/', $valor)[0]]) as $texto) {
                $v = Texto::normalizar($texto);
                if (mb_strlen($v) >= 3 && ! in_array($v, self::GENERICOS, true)) {
                    $porValor[$v][] = $i;
                }
            }
        }

        $resultado = [];
        foreach (['error' => $bloqueantes, 'aviso' => $avisos] as $nivel => $mensajes) {
            foreach ($mensajes as $mensaje) {
                $mensaje = (string) $mensaje;
                if (! preg_match_all('/"([^"]{2,200})"/u', $mensaje, $m)) {
                    continue;
                }
                $indices = [];
                foreach ($m[1] as $citado) {
                    $n = Texto::normalizar($citado);
                    // Por nombre primero (el mensaje cita el campo); si no, por valor.
                    $indices = array_merge($indices, $porKey[$n] ?? ($porValor[$n] ?? []));
                }
                foreach (array_unique($indices, SORT_REGULAR) as $i) {
                    $resultado[$i] ??= ['nivel' => $nivel, 'mensajes' => []];
                    if ($nivel === 'error') {
                        $resultado[$i]['nivel'] = 'error';   // un bloqueante manda sobre un aviso
                    }
                    if (count($resultado[$i]['mensajes']) < 3 && ! in_array($mensaje, $resultado[$i]['mensajes'], true)) {
                        $resultado[$i]['mensajes'][] = $mensaje;
                    }
                }
            }
        }

        return $resultado;
    }
}
