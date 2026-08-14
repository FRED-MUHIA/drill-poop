<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Support\FinancialDocumentPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Invoice $invoice) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice {$this->invoice->invoice_number} from Drillpop Solutions",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
        );
    }

    public function attachments(): array
    {
        $document = FinancialDocumentPdf::invoice($this->invoice);

        return [
            Attachment::fromData(
                fn () => $document->output(),
                $document->filename()
            )->withMime($document->mime()),
        ];
    }
}
