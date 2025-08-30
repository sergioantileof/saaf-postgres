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

class RequerimientoRespuestaMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $asunto;
    public $idReq;
    public $mensaje;


    /**
     * Create a new message instance.
     */
//    public function __construct($poliza, $periodo)
    public function __construct($asunto, $idReq, $mensaje)
    {
        $this->asunto = $asunto;
        $this->idReq = $idReq;
        $this->mensaje = $mensaje;

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
            replyTo: [
                new Address('k-leuproc@k-leu.com', 'Procesos Plataforma K-Leu'),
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
            view: 'web.emails.requerimiento-respuesta',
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
    //        messageId: $this->id_envio.'-'.$this->poliza.'-'.$this->periodo.'@serviex.cl',
    //        text: [
    //            'IdMensaje' => $this->id_envio.'-'.$this->poliza.'-'.$this->periodo.'@serviex.cl',
    //        ],
    //    );
    //}
}
