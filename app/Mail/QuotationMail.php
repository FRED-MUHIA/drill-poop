<?php

namespace App\Mail;

use App\Models\Quotation;
use App\Support\FinancialDocumentPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quotation $quotation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Quotation {$this->quotation->quotation_number} from Drillpop Solutions",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quotation',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => FinancialDocumentPdf::quotation($this->quotation)->output(),
                "{$this->quotation->quotation_number}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}
