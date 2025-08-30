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

class EnvioEmpleadorMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected $dominio = '@k-leu.com';
    
    protected $fromEmail = 'metlifewsm@k-leu.com';
    protected $fromNombre = 'MetLife WSM';

    protected $replyToEmail = 'cobranzas_wsm@metlife.cl';
    protected $replyToNombre = 'Cobranzas WSM';

    public $poliza;
    public $periodo;
    public $archivo;
    public $tituloArchivo;
    public $id_envio;
    public $email;

    /**
     * Create a new message instance.
     */
    public function __construct($poliza, $periodo, $archivo, $tituloArchivo, $id_envio, $email)
    {
        $this->poliza = $poliza;
        $this->periodo = $periodo;
        $this->archivo = $archivo;
        $this->tituloArchivo = $tituloArchivo;
        $this->id_envio = $id_envio;
        $this->email = $email;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            //from: new Address('metlife@serviex.cl', 'MetLife'),
            from: new Address($this->fromEmail, $this->fromNombre),
            replyTo: [
                new Address($this->replyToEmail, $this->replyToNombre)
            ],
            subject: 'Nómina MetLife Seguro Póliza ' . $this->poliza . ' periodo ' . $this->periodo,
            tags: ['Nómina: '.$this->periodo],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'web.emails.envio-empleador',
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
            Attachment::fromPath($this->archivo)
        ];
    }

    public function headers(): Headers
    {
        return new Headers(
            messageId: $this->id_envio.'-'.$this->poliza.'-'.$this->periodo.$this->dominio,
            text: [
                'IdMensaje' => $this->id_envio.'-'.$this->poliza.'-'.$this->periodo.$this->dominio,
            ],
        );
    }
}