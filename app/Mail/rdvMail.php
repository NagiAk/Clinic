<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Confirmation sent to the patient when the clinic accepts their request. */
class rdvMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $fullname,
        public string $date,
        public string $time,
        public string $doctor,
        public string $specialite,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre rendez-vous est confirmé');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reponse');
    }
}
