<?php

namespace App\Mail;

use App\Models\AppointmentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the patient when the clinic cannot accept their request. */
class RequestDeclinedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AppointmentRequest $request)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre demande de rendez-vous');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.declined');
    }
}
