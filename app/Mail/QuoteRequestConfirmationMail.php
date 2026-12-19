<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequestConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuoteRequest $quoteRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Permintaan Penawaran ['.$this->quoteRequest->reference_code.'] — PT. Phalosari Unggul Jaya',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.quote-confirmation',
        );
    }
}
