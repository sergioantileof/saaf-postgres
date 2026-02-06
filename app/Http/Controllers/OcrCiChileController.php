<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Storage\StorageClient;

class OcrCiChileController extends Controller
{
    public function showForm()
    {
        return view('ocr_ci.form');
    }

    public function analyze(Request $request)
    {
        // 1) Validar archivos
        $request->validate([
            'front_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'back_image'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $frontFile = $request->file('front_image');
        $backFile  = $request->file('back_image');

        $bucketName  = config('services.gcp.ocr_bucket');
        $projectId   = config('services.gcp.project_id');
        $credentials = config('services.gcp.credentials');

        // 2) Clientes de Vision y Storage
        $vision = new ImageAnnotatorClient([
            'credentials' => $credentials,
        ]);

        $storage = new StorageClient([
            'projectId'   => $projectId,
            'keyFilePath' => $credentials,
        ]);

        $bucket = $storage->bucket($bucketName);

        // 3) Procesar anverso y reverso
        $frontResult = $this->processSide($vision, $bucket, $frontFile, 'front');
        $backResult  = $this->processSide($vision, $bucket, $backFile, 'back');

        $vision->close();

        // 4) Enviar a la vista
        return view('ocr_ci.result', [
            'front' => $frontResult,
            'back'  => $backResult,
        ]);
    }

    /**
     * Ejecuta OCR para un lado de la cédula y guarda imagen + JSON en GCS.
     */
    protected function processSide(ImageAnnotatorClient $vision, $bucket, $file, string $side): array
    {
        $localPath = $file->getRealPath();
        $extension = $file->getClientOriginalExtension();
        $mimeType  = $file->getClientMimeType();

        $baseName = sprintf(
            'ci-%s-%s-%s',
            $side,
            now()->format('Ymd-His'),
            Str::random(6)
        );

        // === Preparar request para batchAnnotateImages ===
        $imageData = file_get_contents($localPath);

        $image = (new Image())->setContent($imageData);
        $feature = (new Feature())->setType(Type::TEXT_DETECTION);

        $annotateRequest = (new AnnotateImageRequest())
            ->setImage($image)
            ->setFeatures([$feature]);

        $batchRequest = (new BatchAnnotateImagesRequest())
            ->setRequests([$annotateRequest]);

        $batchResponse = $vision->batchAnnotateImages($batchRequest);
        $responses     = $batchResponse->getResponses();

        if ($responses->count() === 0) {
            return [
                'side'       => $side,
                'error'      => 'Vision API no devolvió respuestas',
                'text'       => null,
                'json_array' => null,
                'parsed'     => null,
                'gcs_image'  => null,
                'gcs_json'   => null,
            ];
        }

        $response = $responses[0];

        if ($response->hasError()) {
            return [
                'side'       => $side,
                'error'      => $response->getError()->getMessage(),
                'text'       => null,
                'json_array' => null,
                'parsed'     => null,
                'gcs_image'  => null,
                'gcs_json'   => null,
            ];
        }

        // TextAnnotations: el índice 0 suele ser el texto completo
        $texts = $response->getTextAnnotations();
        $fullText = '';
        if ($texts->count() > 0) {
            $fullText = $texts[0]->getDescription();
        }

        // Datos crudos + parseados
        $parsed      = $this->parseChileIdFromText($side, $fullText);
        $resultArray = [
            'side'               => $side,
            'text'               => $fullText,
            'parsed'             => $parsed,
            'file_original_name' => $file->getClientOriginalName(),
            'mime_type'          => $mimeType,
            'created_at'         => now()->toIso8601String(),
        ];

        $resultJson = json_encode($resultArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // Subir imagen al bucket
        $imageObject = $bucket->upload(
            fopen($localPath, 'r'),
            [
                'name' => "inputs/{$side}/{$baseName}.{$extension}",
                'metadata' => [
                    'contentType' => $mimeType,
                ],
            ]
        );

        // Subir JSON al bucket
        $jsonObject = $bucket->upload(
            $resultJson,
            [
                'name' => "results/{$side}/{$baseName}.json",
                'metadata' => [
                    'contentType' => 'application/json',
                ],
            ]
        );

        return [
            'side'       => $side,
            'error'      => null,
            'text'       => $fullText,
            'json_array' => $resultArray,
            'parsed'     => $parsed,
            'gcs_image'  => $imageObject->name(),
            'gcs_json'   => $jsonObject->name(),
        ];
    }

    /**
     * Intenta extraer campos de la cédula chilena desde el texto OCR.
     * Es best-effort para la PoC (no perfecto pero útil).
     */
    protected function parseChileIdFromText(string $side, string $text): array
    {
        $parsed = [
            'rut'               => null,
            'nombres'           => null,
            'apellido_paterno'  => null,
            'apellido_materno'  => null,
            'fecha_nacimiento'  => null,
            'fecha_emision'     => null,
            'fecha_vencimiento' => null,
            'sexo'              => null,
            'nacionalidad'      => null,
            'numero_documento'  => null,
            'raw_side'          => $side,
        ];

        // Normalizar a mayúsculas
        $clean = strtoupper($text);
        $lines = preg_split('/\R+/', $clean);

        // --- RUT (con o sin puntos) ---
        if (preg_match('/(\d{1,2}\.\d{3}\.\d{3}-[0-9K])/u', $clean, $m)) {
            $parsed['rut'] = $m[1];
        } elseif (preg_match('/(\d{7,8}-[0-9K])/u', $clean, $m)) {
            $parsed['rut'] = $m[1];
        }

        // Solo el anverso suele traer datos personales bien estructurados
        if ($side === 'front') {
            $count = count($lines);

            // Regex de fechas tipo "18 OCT 1964"
            $dateRegex = '/\d{1,2}\s+(ENE|FEB|MAR|ABR|MAY|JUN|JUL|AGO|SEP|OCT|NOV|DIC)\s+\d{4}/u';

            for ($i = 0; $i < $count; $i++) {
                $line = trim($lines[$i]);

                // APELLIDOS -> dos líneas siguientes
                if ($line === 'APELLIDOS' && $i + 2 < $count) {
                    $parsed['apellido_paterno'] = trim($lines[$i + 1]);
                    $parsed['apellido_materno'] = trim($lines[$i + 2]);
                }

                // NOMBRES -> línea siguiente
                if ($line === 'NOMBRES' && $i + 1 < $count) {
                    $parsed['nombres'] = trim($lines[$i + 1]);
                }

                // NACIONALIDAD -> línea siguiente
                if (stripos($line, 'NACIONALIDAD') !== false && $i + 1 < $count) {
                    $parsed['nacionalidad'] = trim($lines[$i + 1]);
                }

                // FECHA DE NACIMIENTO -> buscar fecha en la siguiente línea
                if (stripos($line, 'FECHA DE NACIMIENTO') !== false && $i + 1 < $count) {
                    $candidate = trim($lines[$i + 1]);
                    if (preg_match($dateRegex, $candidate, $m)) {
                        $parsed['fecha_nacimiento'] = $m[0];
                    } else {
                        $parsed['fecha_nacimiento'] = $candidate;
                    }
                }

                // FECHA DE EMISION / EMISIÓN -> buscamos fecha en 2 líneas siguientes
                if ((stripos($line, 'FECHA DE EMISION') !== false || stripos($line, 'FECHA DE EMISIÓN') !== false)) {
                    for ($k = 1; $k <= 2; $k++) {
                        if ($i + $k < $count) {
                            $candidate = trim($lines[$i + $k]);
                            if (preg_match($dateRegex, $candidate, $m)) {
                                $parsed['fecha_emision'] = $m[0];
                                break;
                            }
                        }
                    }
                }

                // SEXO: "SEXO M" o línea siguiente "M" / "F"
                if (stripos($line, 'SEXO') !== false) {
                    if (preg_match('/SEXO\s+([MF])/', $line, $m)) {
                        $parsed['sexo'] = $m[1];
                    } elseif ($i + 1 < $count) {
                        $candidate = trim($lines[$i + 1]);
                        if (in_array($candidate, ['M', 'F'])) {
                            $parsed['sexo'] = $candidate;
                        }
                    }
                }

                // NÚMERO DOCUMENTO
                if (stripos($line, 'NUMERO DOCUMENTO') !== false || stripos($line, 'NÚMERO DOCUMENTO') !== false) {
                    if ($i + 1 < $count) {
                        $parsed['numero_documento'] = trim($lines[$i + 1]);
                    }
                }

                // FECHA DE VENCIMIENTO
                if (stripos($line, 'FECHA DE VENCIMIENTO') !== false) {
                    // Buscamos fecha(s) en las 2 líneas siguientes
                    for ($k = 1; $k <= 2; $k++) {
                        if ($i + $k < $count) {
                            $candidate = trim($lines[$i + $k]);
                            if (preg_match_all($dateRegex, $candidate, $matches)) {
                                $dates = $matches[0];
                                $countDates = count($dates);

                                if ($countDates >= 2) {
                                    // Primera fecha = emisión (si no está ya), segunda = vencimiento
                                    if ($parsed['fecha_emision'] === null) {
                                        $parsed['fecha_emision'] = $dates[0];
                                    }
                                    $parsed['fecha_vencimiento'] = $dates[1];
                                } elseif ($countDates === 1) {
                                    // Solo una fecha: usar como vencimiento
                                    $parsed['fecha_vencimiento'] = $dates[0];
                                }

                                break;
                            }
                        }
                    }
                }
            }
        }

        return $parsed;
    }
}
