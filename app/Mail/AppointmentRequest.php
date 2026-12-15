<?php

namespace App\Mail;

use App\Models\AppointmentRequest as AppointmentRequestModel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Alert sent to the clinic when a patient submits the appointment form. */
class AppointmentRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AppointmentRequestModel $request)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle demande de rendez-vous — '.$this->request->name,
            replyTo: [$this->request->email],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.appointment_request');
    }
}
