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

class EnvioInscripcionVentaTerminoMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected $dominio = '@k-leu.com';
    
    protected $fromEmail = 'k-leuproc@k-leu.com';
    protected $fromNombre = 'MetLife WSM';

    protected $replyToEmail = 'k-leuproc@k-leu.com';
    protected $replyToNombre = 'MetLife WSM';

    public $datos = [];
    public $asunto;
    protected $vista;

    /**
     * Create a new message instance.
     */
    public function __construct($datos, $asunto)
    {
        $this->datos = $datos;
        $this->asunto = $asunto;
        $this->vista = 'web.emails.envio-inscripcion-venta-termino';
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