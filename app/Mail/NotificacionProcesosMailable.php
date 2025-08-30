<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionProcesosMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $asunto;
    public $fecha;
    public $mensaje;

    public $proceso;
    public $estado;

    /**
     * Create a new message instance.
     */
    public function __construct($asunto, $proceso, $fecha, $mensaje, $estado)
    {
        $this->asunto = $asunto;
        $this->proceso = $proceso;
        $this->fecha = $fecha;
        $this->mensaje = $mensaje;
        $this->estado = $estado;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
            subject: $this->asunto 
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'web.emails.notificacion-procesos',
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
