<?php

namespace App\Services\Callbot;

use DOMDocument;
use DOMElement;
use Illuminate\Http\Response;

/**
 * Constructor fluido de respuestas TwiML (XML) sin depender del SDK de Twilio.
 * Usa DOMDocument, por lo que todo el texto queda correctamente escapado.
 *
 * Ejemplo:
 *   (new TwimlBuilder)->say('Hola')->gather($url, fn ($g) => $g->say('¿Puede pagar?'))->toResponse();
 */
class TwimlBuilder
{
    protected DOMDocument $doc;

    protected DOMElement $root;

    /** Nodo donde se agregan los verbos (Response o un Gather anidado) */
    protected DOMElement $cursor;

    public function __construct(
        protected ?string $voice = null,
        protected ?string $language = null,
    ) {
        $this->voice ??= config('callbot.twilio.voice');
        $this->language ??= config('callbot.twilio.say_language');

        $this->doc = new DOMDocument('1.0', 'UTF-8');
        $this->root = $this->doc->createElement('Response');
        $this->doc->appendChild($this->root);
        $this->cursor = $this->root;
    }

    /** Lee un texto con la voz configurada */
    public function say(string $text): static
    {
        $text = trim($text);

        if ($text === '') {
            return $this;
        }

        $say = $this->doc->createElement('Say');
        $say->appendChild($this->doc->createTextNode($text));

        if ($this->voice) {
            $say->setAttribute('voice', $this->voice);
        }
        if ($this->language) {
            $say->setAttribute('language', $this->language);
        }

        $this->cursor->appendChild($say);

        return $this;
    }

    public function pause(int $seconds = 1): static
    {
        $pause = $this->doc->createElement('Pause');
        $pause->setAttribute('length', (string) $seconds);
        $this->cursor->appendChild($pause);

        return $this;
    }

    /**
     * Escucha la respuesta hablada del cliente. Twilio la transcribe y la envía a $actionUrl
     * en el parámetro SpeechResult (junto con Confidence).
     *
     * @param  callable|null  $inner  Verbos que se ejecutan mientras se escucha (normalmente la pregunta)
     */
    public function gather(string $actionUrl, ?callable $inner = null, array $overrides = []): static
    {
        $gather = $this->doc->createElement('Gather');

        $attributes = array_merge([
            'input' => 'speech',
            'action' => $actionUrl,
            'method' => 'POST',
            'language' => config('callbot.twilio.speech_language', 'es-CL'),
            'speechTimeout' => 'auto',
            'timeout' => (string) config('callbot.twilio.gather_timeout', 6),
            'speechModel' => config('callbot.twilio.speech_model', 'phone_call'),
            'actionOnEmptyResult' => 'true', // Llama al action aunque el cliente no diga nada
        ], $overrides);

        foreach ($attributes as $name => $value) {
            if ($value !== null && $value !== '') {
                $gather->setAttribute($name, (string) $value);
            }
        }

        $this->root->appendChild($gather);

        if ($inner) {
            $previous = $this->cursor;
            $this->cursor = $gather;
            $inner($this);
            $this->cursor = $previous;
        }

        return $this;
    }

    public function hangup(): static
    {
        $this->root->appendChild($this->doc->createElement('Hangup'));

        return $this;
    }

    public function toXml(): string
    {
        return $this->doc->saveXML();
    }

    public function toResponse(): Response
    {
        return response($this->toXml(), 200, ['Content-Type' => 'text/xml; charset=UTF-8']);
    }

    /** Respuesta mínima para cortar con un mensaje (usada en errores) */
    public static function goodbye(?string $message = null): Response
    {
        return (new static)
            ->say($message ?? config('callbot.bot.fallback_goodbye'))
            ->hangup()
            ->toResponse();
    }
}
