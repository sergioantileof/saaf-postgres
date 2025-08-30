<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionCargaDebitoFtpMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $periodo;
    public $archivo;
    public $nomina_titulo;
    public $msj;
    public $fechaActual;

    /**
     * Create a new message instance.
     */
    public function __construct($periodo, $archivo, $nomina_titulo, $msj, $fechaActual)
    {
        $this->periodo = $periodo;
        $this->archivo = $archivo;
        $this->nomina_titulo = $nomina_titulo;
        $this->msj = $msj;
        $this->fechaActual = $fechaActual;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
            subject: 'Carga debito: ' . ucwords($this->nomina_titulo) . ' ' . date("Y-m-d H:i"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'web.emails.notificacion-carga-debito-ftp',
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