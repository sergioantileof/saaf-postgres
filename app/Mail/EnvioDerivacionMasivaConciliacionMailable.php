<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnvioDerivacionMasivaConciliacionMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $usuarioEnvia;
    public $usuarioDeriva;
    public $creditosDerivados;
    public $observacion;
    public $cantidad;

    /**
     * Create a new message instance.
     */
    public function __construct($usuarioEnvia, $usuarioDeriva, $creditosDerivados, $observacion, $cantidad)
    {
        $this->usuarioEnvia = $usuarioEnvia;
        $this->usuarioDeriva = $usuarioDeriva;
        $this->creditosDerivados = $creditosDerivados;
        $this->observacion = $observacion;
        $this->cantidad = $cantidad;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
            subject: 'Derivación masiva de conciliacion: ' . date("Y-m-d H:i"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'web.emails.envio-derivacion-masiva-conciliacion',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}