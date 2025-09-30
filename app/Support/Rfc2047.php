<?php
namespace App\Support;

/**
 * Robust decoder for RFC 2047 "encoded-word" headers (Subjects, etc.).
 * Safe for strings already in UTF-8 (no re-encoding).
 */
class Rfc2047
{


    public static function decode(string $str): string
    {
    	// Si no luce como "encoded-word", devuelve limpio en UTF-8
    	if (!preg_match('/=\?[^?]+\?[BQbq]\?[^?]+\?=/', $str)) {
        	return self::cleanup(self::ensureUtf8($str));
    	}

    	// 1) Intento con extensiones nativas (si existen)
    	if (function_exists('mb_decode_mimeheader')) {
        	$d = @mb_decode_mimeheader($str);
        	if (is_string($d) && $d !== '' && $d !== $str) {
            		return self::cleanup($d);
        	}
    	}
    	if (function_exists('iconv_mime_decode')) {
        	$d = @iconv_mime_decode($str, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');
        	if (is_string($d) && $d !== '' && $d !== $str) {
            		return self::cleanup($d);
    		}
    	}
   	if (function_exists('imap_mime_header_decode')) {
        	$parts = @imap_mime_header_decode($str);
        	if (is_array($parts) && $parts) {
            		$out = '';
            		foreach ($parts as $p) {
                		$cs = $p->charset ?: 'UTF-8';
                		$txt = $p->text ?? '';
                		if (!preg_match('/^utf-?8$/i', $cs)) {
                    			if (function_exists('mb_convert_encoding')) {
                        			$txt = @mb_convert_encoding($txt, 'UTF-8', $cs);
                    			} elseif (function_exists('iconv')) {
                        			$tmp = @iconv($cs, 'UTF-8//IGNORE', $txt);
                        			if ($tmp !== false) $txt = $tmp;
                    			}
                		}
                		$out .= $txt;
            		}
            		if ($out !== '') return self::cleanup($out);
        	}
    	}

    	// 2) Fallback PURO-PHP (Q/B) por cada "encoded-word"
    	$decoded = preg_replace_callback(
        '/=\?([^?]+)\?([BQbq])\?([^?]+)\?=/',
        function ($m) {
            $charset = $m[1];
            $enc     = strtoupper($m[2]);
            $data    = $m[3];

            if ($enc === 'B') {            // Base64
                $bin = base64_decode($data, true);
            } else {                        // Quoted-Printable "Q"
                $data = str_replace('_', ' ', $data);
                $bin  = quoted_printable_decode($data);
            }
            if ($bin === false || $bin === null) $bin = '';

            // A UTF-8
            if (!preg_match('/^utf-?8$/i', $charset)) {
                if (function_exists('mb_convert_encoding')) {
                    $utf = @mb_convert_encoding($bin, 'UTF-8', $charset);
                } elseif (function_exists('iconv')) {
                    $utf = @iconv($charset, 'UTF-8//IGNORE', $bin);
                } else {
                    $utf = $bin; // sin conversión posible
                }
            } else {
                $utf = $bin;
            }
            return $utf === false ? '' : $utf;
        },
        $str
    );

    return self::cleanup(self::ensureUtf8($decoded));
    }

    protected static function ensureUtf8(string $s): string
    {
        if (function_exists('mb_check_encoding') && @mb_check_encoding($s, 'UTF-8')) {
            return $s;
        }
        if (function_exists('mb_convert_encoding')) {
            return @mb_convert_encoding($s, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252, Windows-1258');
        }
        if (function_exists('iconv')) {
            $conv = @iconv('UTF-8', 'UTF-8//IGNORE', $s);
            return $conv !== false ? $conv : $s;
        }
        return $s;
    }

    protected static function cleanup(string $s): string
    {
        $s = preg_replace("/\r\n|\r|\n/", ' ', $s) ?? $s;
        $s = preg_replace('/\s+/u', ' ', $s) ?? $s;
        return trim($s);
    }
}
