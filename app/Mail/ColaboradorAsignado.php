<?php

namespace App\Mail;

use App\Models\Obra;
use App\Models\Colaborador;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ColaboradorAsignado extends Mailable
{
    use Queueable, SerializesModels;

    public $obra;
    public $colaborador;

    public function __construct(Obra $obra, Colaborador $colaborador)
    {
        $this->obra = $obra;
        $this->colaborador = $colaborador;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Has sido asignado a una nueva obra: ' . $this->obra->nombre,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.asignado',
        );
    }
}
