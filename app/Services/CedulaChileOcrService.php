<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;

class CedulaChileOcrService
{
    protected string $zxingBinary;

    public function __construct(?string $zxingBinary = null)
    {
        // Ruta por defecto del binario ZXingReader (lector de QR/PDF417)
        $this->zxingBinary = $zxingBinary ?? '/usr/bin/ZXingReader';
    }

    /**
     * Procesa una imagen de cédula chilena (anverso o reverso).
     */
    public function procesar(string $imagePath): array
    {
        $texto = $this->ocrTexto($imagePath);
        $pdf417Raw = $this->leerPdf417($imagePath);

        return [
            'raw_texto'  => $texto,
            'raw_pdf417' => $pdf417Raw,
            'campos'     => $this->parsearCampos($texto, $pdf417Raw),
        ];
    }

    /**
     * OCR de texto visible con Tesseract.
     */
    protected function ocrTexto(string $imagePath): string
    {
        return (new TesseractOCR($imagePath))
            ->lang('spa')   // español
            ->psm(6)        // bloque uniforme de texto
            ->run();
    }

    /**
     * Lectura de código de barras (PDF417/QR) con ZXingReader.
     */
    protected function leerPdf417(string $imagePath): ?string
    {
        if (
            !$this->zxingBinary
            || !is_file($this->zxingBinary)
            || !is_executable($this->zxingBinary)
        ) {
            return null;
        }

        $cmd = escapeshellcmd($this->zxingBinary) . ' ' . escapeshellarg($imagePath) . ' 2>&1';
        $output = shell_exec($cmd);

        if (!$output) {
            return null;
        }

        $output = trim($output);

        // ZXingReader escribe "No barcode found" cuando no encuentra nada
        if (stripos($output, 'no barcode found') !== false) {
            return null;
        }

        return $output;
    }

    /**
     * Extracción de campos desde el texto OCR + (opcional) PDF417/QR.
     */
    protected function parsearCampos(string $texto, ?string $pdf417Raw): array
    {
        $campos = [];

        // Normalizar texto a mayúsculas
        $upper = mb_strtoupper($texto, 'UTF-8');
        $lines = preg_split("/\r\n|\r|\n/", $upper);

        // Helper: obtiene las líneas entre dos etiquetas (inclusive start, exclusive end)
        $getBlockBetween = function (array $lines, string $startLabel, string $endLabel): ?string {
            $startIndex = null;
            $buffer = [];
            $count = count($lines);

            for ($i = 0; $i < $count; $i++) {
                $line = $lines[$i];

                if ($startIndex === null) {
                    if (mb_strpos($line, $startLabel) !== false) {
                        $startIndex = $i + 1; // empezamos en la siguiente línea
                    }
                    continue;
                }

                if (mb_strpos($line, $endLabel) !== false) {
                    break;
                }

                $lineTrim = trim($line);
                if ($lineTrim === '') {
                    continue;
                }

                $buffer[] = $lineTrim;
            }

            if (!$buffer) {
                return null;
            }

            $joined = implode(' ', $buffer);
            // Dejar sólo letras mayúsculas y espacios
            $joined = preg_replace('/[^A-ZÁÉÍÓÚÑ ]+/u', ' ', $joined);
            $joined = preg_replace('/\s+/', ' ', $joined);
            $joined = trim($joined);

            return $joined !== '' ? $joined : null;
        };

        // ------------------------------------------------------------------
        // 1) RUN: 9.807.933-5  (siempre con guion)
        // ------------------------------------------------------------------
        if (preg_match('/\b(\d{1,2}\.?\d{3}\.?\d{3}-[\dK])\b/u', $upper, $m)) {
            $campos['run'] = $m[1];
        }

        // ------------------------------------------------------------------
        // 2) Fechas tipo "18 OCT 1964", "30 ENE 2014", "18 OCT 2024"
        //    Soportamos deformaciones tipo "18.0CT 2024"
        // ------------------------------------------------------------------
        $meses = 'ENE|FEB|MAR|ABR|MAY|JUN|JUL|AGO|SEP|OCT|NOV|DIC';

        // Arreglo OCR común: "0CT" -> "OCT"
        $upperDates = str_replace('0CT', 'OCT', $upper);

        $fechas = [];
        if (preg_match_all('/(\d{1,2})\s*\.?\s*(' . $meses . ')\s+(\d{4})/u', $upperDates, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $fechas[] = sprintf('%02d-%s-%04d', $match[1], $match[2], $match[3]);
            }
        }

        $countFechas = count($fechas);

        // Lógica base:
        // - 3 o más: nacimiento, emisión, vencimiento
        // - 2: emisión, vencimiento
        // - 1: asumimos emisión
        if ($countFechas >= 3) {
            $campos['fecha_nacimiento']  = $fechas[0];
            $campos['fecha_emision']     = $fechas[1];
            $campos['fecha_vencimiento'] = $fechas[2];
        } elseif ($countFechas === 2) {
            $campos['fecha_emision']     = $fechas[0];
            $campos['fecha_vencimiento'] = $fechas[1];
        } elseif ($countFechas === 1) {
            $campos['fecha_emision']     = $fechas[0];
        }

        // ------------------------------------------------------------------
        // 2.bis) Extra: intentar sacar FECHA DE NACIMIENTO específicamente
        //      desde el bloque "FECHA DE NACIMIENTO ...".
        //      Sirve para casos como "1S0CT 1964" (OCR de "18 OCT 1964").
        // ------------------------------------------------------------------
        if (!isset($campos['fecha_nacimiento'])) {
            $pos = mb_stripos($upper, 'FECHA DE NACIMIENTO');
            if ($pos !== false) {
                // Tomamos ~120 caracteres desde esa posición para buscar la fecha
                $segment = mb_substr($upper, $pos, 120);

                // Primero intentamos con el regex normal dentro del segmento
                if (preg_match('/(\d{1,2})\s*\.?\s*(' . $meses . ')\s+(\d{4})/u', $segment, $mm)) {
                    $campos['fecha_nacimiento'] = sprintf('%02d-%s-%04d', $mm[1], $mm[2], $mm[3]);
                } else {
                    // Caso OCR típico: "1S0CT 1964" (por "18 OCT 1964")
                    if (preg_match('/([0-9S]{2})[0O]CT\s+(\d{4})/u', $segment, $mm2)) {
                        $diaStr = strtr($mm2[1], ['S' => '8']); // 1S -> 18
                        $diaNum = (int)$diaStr;
                        if ($diaNum >= 1 && $diaNum <= 31) {
                            $campos['fecha_nacimiento'] = sprintf('%02d-%s-%04d', $diaNum, 'OCT', $mm2[2]);
                        }
                    }
                }
            }
        }

        // ------------------------------------------------------------------
        // 3) Nacionalidad (idealmente "CHILENA")
        // ------------------------------------------------------------------
        if (preg_match('/\bCHILENA\b/u', $upper)) {
            $campos['nacionalidad'] = 'CHILENA';
        } else {
            $nacBlock = $getBlockBetween($lines, 'NACIONALIDAD', 'SEXO');

            if ($nacBlock !== null) {
                if (
                    mb_strlen($nacBlock) <= 20 &&
                    !preg_match('/FECHA|NUMERO|DOCUMENTO|RUN|FIRMA|NACIMIENTO/u', $nacBlock)
                ) {
                    $campos['nacionalidad'] = $nacBlock;
                }
            }

            // Respaldo: "NACIONALIDAD CHILENA"
            if (!isset($campos['nacionalidad'])) {
                if (preg_match('/NACIONALIDAD\s+([A-ZÁÉÍÓÚÑ ]{3,})/u', $upper, $m)) {
                    $candidate = preg_replace('/\s+/', ' ', $m[1]);
                    $candidate = preg_split('/\s+SEXO\b/u', $candidate)[0];
                    $candidate = trim($candidate);

                    if (
                        $candidate !== '' &&
                        mb_strlen($candidate) <= 20 &&
                        !preg_match('/FECHA|NUMERO|DOCUMENTO|RUN|FIRMA|NACIMIENTO/u', $candidate)
                    ) {
                        $campos['nacionalidad'] = $candidate;
                    }
                }
            }
        }

        // ------------------------------------------------------------------
        // 4) Sexo: primero intentamos "CHILENA ... M", luego "SEXO M"
        // ------------------------------------------------------------------
        if (preg_match('/\bCHILENA[^\n]*\b([MF])\b/u', $upper, $m)) {
            $campos['sexo'] = $m[1];
        } elseif (preg_match('/SEXO\s+([MF])\b/u', $upper, $m)) {
            $campos['sexo'] = $m[1];
        }

        // ------------------------------------------------------------------
        // 5) Número de documento del anverso: "101.127.143"
        // ------------------------------------------------------------------
        if (!isset($campos['numero_documento'])) {
            if (preg_match('/\b(\d{1,3}\.?\d{3}\.?\d{3})\b/u', $upper, $m)) {
                $numero = $m[1];

                $runSinGuion = isset($campos['run'])
                    ? str_replace(['.', '-'], '', $campos['run'])
                    : null;

                $numeroSoloDigitos = str_replace('.', '', $numero);

                if (!$runSinGuion || $numeroSoloDigitos !== $runSinGuion) {
                    $campos['numero_documento'] = $numero;
                }
            }
        }

        // ------------------------------------------------------------------
        // 6) Apellidos desde el anverso (entre APELLIDOS y NOMBRES)
        //    Limpiamos tokens cortos (como "Ó") y nos quedamos con los ≥3 letras.
        // ------------------------------------------------------------------
        $apellidosBlock = $getBlockBetween($lines, 'APELLIDOS', 'NOMBRES');
        if ($apellidosBlock !== null) {
            $parts = preg_split('/\s+/', $apellidosBlock);
            $tokens = [];
            foreach ($parts as $p) {
                $p = trim($p);
                if ($p === '') {
                    continue;
                }
                if (mb_strlen($p) < 3) { // saltar tokens tipo "Ó"
                    continue;
                }
                $tokens[] = $p;
            }

            if (count($tokens) >= 1) {
                $campos['apellido_paterno'] = $tokens[0];
            }
            if (count($tokens) >= 2) {
                $campos['apellido_materno'] = $tokens[1];
            }
        }

        // ------------------------------------------------------------------
        // 7) Nombres desde el anverso (entre NOMBRES y NACIONALIDAD)
        // ------------------------------------------------------------------
        $nombresBlock = $getBlockBetween($lines, 'NOMBRES', 'NACIONALIDAD');
        if ($nombresBlock !== null) {
            $parts = preg_split('/\s+/', $nombresBlock);
            $clean = [];
            $ruido = ['DANNA', 'DE', 'SS', 'WO']; // palabras basura vistas

            foreach ($parts as $p) {
                if (mb_strlen($p) < 3) {
                    continue;
                }
                if (in_array($p, $ruido, true)) {
                    continue;
                }
                $clean[] = $p;
            }

            if ($clean) {
                $campos['nombres'] = implode(' ', $clean);
            }
        }

        // ------------------------------------------------------------------
        // 8) Fallback MRZ del reverso (ROMERO<GELCICH<RAMON<ANDRES<)
        // ------------------------------------------------------------------
        if (
            $pdf417Raw
            && (!isset($campos['apellido_paterno']) || !isset($campos['apellido_materno']) || !isset($campos['nombres']))
            && preg_match_all('/([A-ZÁÉÍÓÚÑ]+)<([A-ZÁÉÍÓÚÑ]+)<([A-ZÁÉÍÓÚÑ<]+)</u', $upper, $matchesMrz, PREG_SET_ORDER)
        ) {
            // Usamos el ÚLTIMO match -> normalmente "ROMERO<GELCICH<RAMON<ANDRES<"
            $m = end($matchesMrz);

            $campos['apellido_paterno'] = $m[1];
            $campos['apellido_materno'] = $m[2];

            $nombreBruto = str_replace('<', ' ', $m[3]);
            $nombreBruto = preg_replace('/\s+/', ' ', $nombreBruto);
            $campos['nombres'] = trim($nombreBruto);
        }

        // ------------------------------------------------------------------
        // 9) QR/PDF417: número de documento desde "serial=101127143"
        // ------------------------------------------------------------------
        if ($pdf417Raw && !isset($campos['numero_documento'])) {
            if (preg_match('/serial=([0-9]+)/', $pdf417Raw, $m)) {
                $campos['numero_documento'] = $m[1];
            }
        }

        return $campos;
    }
    
}
