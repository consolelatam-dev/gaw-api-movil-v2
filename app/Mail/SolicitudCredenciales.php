<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SolicitudCredenciales extends Mailable
{
    use Queueable, SerializesModels;

    public $codigo_solicitud;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($codigo_solicitud)
    {
        $this->codigo_solicitud = $codigo_solicitud;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.solicitarcredenciales')
                    ->subject('Código generado desde GAW');
    }
}
