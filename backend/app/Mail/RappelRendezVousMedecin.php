<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RappelRendezVousMedecin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RendezVous $rdv)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Rappel : rendez-vous avec ' . $this->rdv->patient->user->name
                . ' le ' . $this->rdv->date_heure->format('d/m/Y'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.rappel-medecin');
    }
}
