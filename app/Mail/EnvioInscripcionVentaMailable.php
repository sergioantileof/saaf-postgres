<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class EnvioInscripcionVentaMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected $dominio = '@k-leu.cl';
    
    protected $fromEmail = 'notificacion@k-leu.cl';
    protected $fromNombre = 'Notificaciones K-Leu';

    protected $replyToEmail = 'notificacion@k-leu.cl';
    protected $replyToNombre = 'Notificaciones K-Leu';

    public array $datos;
    public string $asunto;
    protected string $vista;

    /**
     * Create a new message instance.
     */
    public function __construct($datos, $asunto)
    {
        $this->datos = $datos;
        $this->asunto = $asunto;
        $this->vista = 'web.emails.envio-inscripcion-venta';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->fromEmail, $this->fromNombre),
            replyTo: [
                new Address($this->replyToEmail, $this->replyToNombre)
            ],
            subject: $this->asunto
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: $this->vista,
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    
    public function attachments(): array
    {
        return [
            //Attachment::fromPath($this->archivo)
        ];
    }

    public function headers(): Headers
    {
        return new Headers();
    }
}