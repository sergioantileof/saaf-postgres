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

class EnvioCampanaDinamicaMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected $dominio = '@k-leu.com';
    
    protected $fromEmail = 'k-leuproc@k-leu.com';
    protected $fromNombre = 'MetLife WSM';

    protected $replyToEmail = 'k-leuproc@k-leu.com';
    protected $replyToNombre = 'MetLife WSM';

    public $datos = [];
    public $asunto;
    public $idMensaje;
    public $email;
    public $template_id;

    protected $vista;

    /**
     * Create a new message instance.
     */
    public function __construct($datos, $asunto, $idMensaje, $email, $template_id)
    {
        $this->datos = $datos;
        $this->asunto = $asunto;
        $this->idMensaje = $idMensaje;
        $this->email = $email;
        $this->template_id = $template_id;
        $this->vista = 'web.emails.templates.id_'.$template_id;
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
        return new Headers(
            messageId: $this->idMensaje,
            text: [
                'IdMensaje' => $this->idMensaje,
            ],
        );
    }
}