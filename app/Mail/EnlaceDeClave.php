<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

/** El correo con el enlace para elegir una contraseña nueva. Lleva el nombre del colegio, no el de Xecasoft. */
class EnlaceDeClave extends Mailable
{
    public $enlace;
    public $colegio;

    public function __construct($enlace, $colegio)
    {
        $this->enlace = $enlace;
        $this->colegio = $colegio;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), $this->colegio)
            ->subject('Elige tu contraseña')
            ->view('emails.enlacedeclave');
    }
}
