<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnvioDerivacionConciliacionMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $usuarioEnvia;
    public $usuarioDeriva;
    public $creditoDerivado;
    public $poliza;
    public $contrato;
    public $observacion;

    /**
     * Create a new message instance.
     */
    public function __construct($usuarioEnvia, $usuarioDeriva, $creditoDerivado, $poliza, $contrato, $observacion)
    {
        $this->usuarioEnvia = $usuarioEnvia;
        $this->usuarioDeriva = $usuarioDeriva;
        $this->creditoDerivado = $creditoDerivado;
        $this->poliza = $poliza;
        $this->contrato = $contrato;
        $this->observacion = $observacion;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
            subject: 'Derivación de conciliacion ID: ' .$this->creditoDerivado->id,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'web.emails.envio-derivacion-conciliacion',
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