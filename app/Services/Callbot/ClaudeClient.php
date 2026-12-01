<?php

namespace App\Services\Callbot;

use App\Exceptions\Callbot\ClaudeException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use JsonException;
use Throwable;

/**
 * Integración con Claude (Anthropic Messages API) usando el cliente HTTP de Laravel.
 */
class ClaudeClient
{
    /**
     * Envía un mensaje a Claude y devuelve el texto de la respuesta.
     *
     * @param  string  $system    Instrucciones de sistema
     * @param  array   $messages  [['role' => 'user', 'content' => '...'], ...]
     * @return array{text: string, model: string, usage: array}
     *
     * @throws ClaudeException
     */
    public function message(string $model, string $system, array $messages, int $maxTokens, int $timeout): array
    {
        $apiKey = config('callbot.claude.api_key');

        if (blank($apiKey)) {
            throw new ClaudeException('Falta ANTHROPIC_API_KEY en el .env');
        }

        $payload = [
            'model' => $model,
            'max_tokens' => $maxTokens,
            'system' => $system,
            'messages' => $messages,
        ];

        try {
            $response = Http::withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => config('callbot.claude.version'),
            ])
                ->acceptJson()
                ->asJson()
                ->timeout($timeout)
                ->post(rtrim(config('callbot.claude.base_url'), '/').'/messages', $payload);
        } catch (ConnectionException $e) {
            Log::error('[Callbot][Claude] Error de conexión o timeout', ['model' => $model, 'error' => $e->getMessage()]);
            throw ClaudeException::withContext('No fue posible conectar con Claude: '.$e->getMessage(), [], $e);
        } catch (Throwable $e) {
            Log::error('[Callbot][Claude] Error inesperado', ['model' => $model, 'error' => $e->getMessage()]);
            throw ClaudeException::withContext('Error inesperado al llamar a Claude', [], $e);
        }

        if ($response->failed()) {
            $error = $response->json('error.message') ?? $response->body();
            Log::warning('[Callbot][Claude] Respuesta de error', ['status' => $response->status(), 'error' => $error]);

            throw ClaudeException::withContext(
                sprintf('Claude respondió %d: %s', $response->status(), $error),
                ['http_status' => $response->status()]
            );
        }

        // Une todos los bloques de texto de la respuesta
        $text = collect($response->json('content', []))
            ->where('type', 'text')
            ->pluck('text')
            ->implode('');

        if (trim($text) === '') {
            throw new ClaudeException('Claude devolvió una respuesta vacía');
        }

        return [
            'text' => $text,
            'model' => $response->json('model', $model),
            'usage' => $response->json('usage', []),
        ];
    }

    /**
     * Igual que message(), pero interpreta la respuesta como JSON.
     *
     * @throws ClaudeException
     */
    public function json(string $model, string $system, array $messages, int $maxTokens, int $timeout): array
    {
        $result = $this->message($model, $system, $messages, $maxTokens, $timeout);

        return [
            'data' => $this->decodeJson($result['text']),
            'model' => $result['model'],
            'usage' => $result['usage'],
            'raw' => $result['text'],
        ];
    }

    /**
     * Extrae el primer objeto JSON del texto (tolera bloques ```json ... ``` o texto alrededor).
     *
     * @throws ClaudeException
     */
    public function decodeJson(string $text): array
    {
        $start = strpos($text, '{');
        $end = strrpos($text, '}');

        if ($start === false || $end === false || $end < $start) {
            throw ClaudeException::withContext('La respuesta de Claude no contiene JSON', ['raw' => mb_substr($text, 0, 500)]);
        }

        try {
            $decoded = json_decode(substr($text, $start, $end - $start + 1), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw ClaudeException::withContext('JSON inválido en la respuesta de Claude', ['raw' => mb_substr($text, 0, 500)], $e);
        }

        if (! is_array($decoded)) {
            throw new ClaudeException('El JSON de Claude no es un objeto');
        }

        return $decoded;
    }
}
