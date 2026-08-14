<?php

namespace App\Mail;

use App\Models\Receipt;
use App\Support\FinancialDocumentPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Receipt $receipt) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Receipt {$this->receipt->receipt_number} from Drillpop Solutions",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.receipt',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => FinancialDocumentPdf::receipt($this->receipt)->output(),
                "{$this->receipt->receipt_number}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}
