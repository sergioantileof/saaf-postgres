<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnvioNotificacionProcesoMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $proceso;
    public $creditos;
    public $inicio;
    public $fin;
    public $estado;

    /**
     * Create a new message instance.
     */
    public function __construct($inicio, $fin, $estado, $proceso, $creditos)
    {
        $this->proceso = $proceso;
        $this->creditos = $creditos;
        $this->inicio = $inicio;
        $this->fin = $fin;
        $this->estado = $estado;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
            subject: $this->proceso 
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'web.emails.envio-notificacion-procesos',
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
