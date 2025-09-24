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
        if (!preg_match('/=\?[^?]+\?[BQbq]\?[^?]+\?=/', $str)) {
            return self::cleanup(self::ensureUtf8($str));
        }
        if (function_exists('mb_decode_mimeheader')) {
            $decoded = @mb_decode_mimeheader($str);
            if ($decoded !== false && $decoded !== '') {
                return self::cleanup(self::ensureUtf8($decoded));
            }
        }
        if (function_exists('iconv_mime_decode')) {
            $decoded = @iconv_mime_decode($str, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');
            if ($decoded !== false && $decoded !== '') {
                return self::cleanup($decoded);
            }
        }
        if (function_exists('imap_mime_header_decode')) {
            $elements = @imap_mime_header_decode($str);
            if (is_array($elements)) {
                $out = '';
                foreach ($elements as $el) {
                    $charset = isset($el->charset) ? strtolower($el->charset) : 'utf-8';
                    $text = $el->text ?? '';
                    if ($charset === 'default' || $charset === 'utf-8') {
                        $out .= $text;
                    } else {
                        $conv = @iconv($charset, 'UTF-8//TRANSLIT', $text);
                        $out .= $conv !== false ? $conv : $text;
                    }
                }
                return self::cleanup($out);
            }
        }
        return self::cleanup(self::ensureUtf8($str));
    }

    protected static function ensureUtf8(string $s): string
    {
        if (function_exists('mb_check_encoding') && @mb_check_encoding($s, 'UTF-8')) {
            return $s;
        }
        if (function_exists('mb_convert_encoding')) {
            return @mb_convert_encoding($s, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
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
