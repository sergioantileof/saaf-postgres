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

class MandatoEnvioNotificacionSocioMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected $dominio = '@k-leu.com';
    
    protected $fromEmail = 'k-leuproc@k-leu.com';
    protected $fromNombre = 'MetLife WSM';

    protected $replyToEmail = 'metlifewsm@k-leu.com';
    protected $replyToNombre = 'MetLife WSM';

    public $asunto;

    /**
     * Create a new message instance.
     */
    public function __construct($asunto)
    {
        $this->asunto = $asunto;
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
            view: 'web.emails.mandato-envio-socio-notificacion',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    
    //public function attachments(): array
    //{
    //    return [
    //        Attachment::fromPath($this->archivo)
    //    ];
    //}

    //public function headers(): Headers
    //{
    //    return new Headers(
    //        messageId: $this->id_envio.'-'.$this->poliza.'-'.$this->periodo.$this->dominio,
    //        text: [
    //            'IdMensaje' => $this->id_envio.'-'.$this->poliza.'-'.$this->periodo.$this->dominio,
    //        ],
    //    );
    //}
}