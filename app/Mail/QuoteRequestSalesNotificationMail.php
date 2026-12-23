<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequestSalesNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuoteRequest $quoteRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Permintaan Penawaran Baru] '.$this->quoteRequest->company.' ('.$this->quoteRequest->reference_code.')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.quote-sales-notification',
        );
    }
}
