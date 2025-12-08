<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmarCorreoMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $token; // token para restablecer contraseña

    /**
     * Crear una nueva instancia del Mailable.
     *
     * @param string $token
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Construir el correo.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Restablecer contraseña')
                    ->view('emails.reset-password'); 
        // Si tu carpeta es distinta, cambia a 'emails.reset-password'
    }
}
