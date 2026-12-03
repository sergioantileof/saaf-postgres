<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Facades\Log;

/**
 * Limpia HTML guardado en la base de datos antes de mostrarlo con {!! !!}.
 *
 * Conserva el formato habitual (negrita, saltos de línea, listas, tablas, enlaces)
 * y elimina lo que puede ejecutar código en el navegador: <script>, <iframe>,
 * <style>, formularios, atributos on* (onclick, onerror…), enlaces "javascript:" y
 * estilos con url() o expression(). Usa la extensión DOM de PHP (incluida por defecto),
 * sin librerías adicionales.
 *
 * Uso en Blade:  {!! \App\Support\HtmlSeguro::limpiar($bitacora->texto) !!}
 *
 * Para el HTML completo de un correo use el componente <x-web.email-html>, que lo
 * aísla en un iframe.
 */
class HtmlSeguro
{
    /** Etiquetas permitidas. Las no listadas se reemplazan por su contenido de texto. */
    private const ETIQUETAS = [
        'a', 'b', 'strong', 'i', 'em', 'u', 's', 'small', 'sub', 'sup', 'mark', 'br', 'hr', 'p', 'div', 'span',
        'blockquote', 'pre', 'code', 'ul', 'ol', 'li', 'dl', 'dt', 'dd', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'img', 'font', 'center',
    ];

    /** Etiquetas que se eliminan junto con todo su contenido. */
    private const ELIMINAR = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input', 'button',
        'select', 'textarea', 'option', 'link', 'meta', 'base', 'svg', 'math', 'template', 'noscript', 'title', 'head',
    ];

    /** Atributos permitidos en cualquier etiqueta permitida. */
    private const ATRIBUTOS = [
        'href', 'src', 'alt', 'title', 'class', 'style', 'colspan', 'rowspan', 'align', 'width', 'height',
        'border', 'cellpadding', 'cellspacing', 'color', 'size', 'target',
    ];

    public static function limpiar(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Texto sin etiquetas: basta con escaparlo.
        if (! str_contains($html, '<')) {
            return e($html);
        }

        try {
            $doc = new DOMDocument('1.0', 'UTF-8');
            $previo = libxml_use_internal_errors(true);
            $doc->loadHTML(
                '<?xml encoding="UTF-8"><div id="__html_seguro__">'.$html.'</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
            );
            libxml_clear_errors();
            libxml_use_internal_errors($previo);

            $raiz = $doc->getElementById('__html_seguro__');
            if (! $raiz instanceof DOMElement) {
                return e(strip_tags($html));
            }

            self::limpiarNodo($raiz);

            $salida = '';
            foreach (iterator_to_array($raiz->childNodes) as $hijo) {
                $salida .= $doc->saveHTML($hijo);
            }

            return $salida;
        } catch (\Throwable $e) {
            // Ante cualquier problema se muestra el texto plano escapado (nunca HTML sin limpiar).
            Log::warning('HtmlSeguro: '.$e->getMessage());

            return e(strip_tags($html));
        }
    }

    private static function limpiarNodo(DOMNode $nodo): void
    {
        // Se recorre una copia porque los hijos se modifican durante el recorrido.
        foreach (iterator_to_array($nodo->childNodes) as $hijo) {
            if ($hijo->nodeType === XML_COMMENT_NODE || $hijo->nodeType === XML_PI_NODE) {
                $nodo->removeChild($hijo);
                continue;
            }

            if (! $hijo instanceof DOMElement) {
                continue;
            }

            $etiqueta = strtolower($hijo->nodeName);

            if (in_array($etiqueta, self::ELIMINAR, true)) {
                $nodo->removeChild($hijo);
                continue;
            }

            self::limpiarNodo($hijo);

            if (! in_array($etiqueta, self::ETIQUETAS, true)) {
                // Etiqueta desconocida: se conserva su contenido ya limpio, sin la etiqueta.
                while ($hijo->firstChild) {
                    $nodo->insertBefore($hijo->firstChild, $hijo);
                }
                $nodo->removeChild($hijo);
                continue;
            }

            self::limpiarAtributos($hijo, $etiqueta);
        }
    }

    private static function limpiarAtributos(DOMElement $elemento, string $etiqueta): void
    {
        foreach (iterator_to_array($elemento->attributes) as $atributo) {
            $nombre = strtolower($atributo->nodeName);
            $valor = trim((string) $atributo->nodeValue);

            $permitido = in_array($nombre, self::ATRIBUTOS, true);

            if ($permitido && $nombre === 'href') {
                $permitido = (bool) preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $valor);
            } elseif ($permitido && $nombre === 'src') {
                $permitido = $etiqueta === 'img'
                    && (bool) preg_match('#^(https?://|/|data:image/(png|jpe?g|gif|webp);base64,)#i', $valor);
            } elseif ($permitido && $nombre === 'style') {
                $permitido = ! preg_match('/url\s*\(|expression\s*\(|javascript:|@import|behavior\s*:/i', $valor);
            }

            if (! $permitido) {
                $elemento->removeAttribute($atributo->nodeName);
            }
        }

        // Enlaces externos en pestaña nueva y sin acceso a la ventana de origen.
        if ($etiqueta === 'a' && $elemento->hasAttribute('href')) {
            $elemento->setAttribute('rel', 'noopener noreferrer nofollow');
            if ($elemento->getAttribute('target') !== '') {
                $elemento->setAttribute('target', '_blank');
            }
        }
    }
}
