<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Receipt;

class FinancialDocumentPdf
{
    public static function invoice(Invoice $invoice): RenderedFinancialDocument
    {
        $invoice->loadMissing(['items', 'receipts', 'creator']);

        return new RenderedFinancialDocument('pdf.invoice', [
            'company' => CompanyProfile::forPdf(),
            'invoice' => $invoice,
            'currency' => $invoice->currency ?? 'KSH',
        ], $invoice->invoice_number);
    }

    public static function quotation(Quotation $quotation): RenderedFinancialDocument
    {
        $quotation->loadMissing(['items', 'creator']);

        return new RenderedFinancialDocument('pdf.quotation', [
            'company' => CompanyProfile::forPdf(),
            'quotation' => $quotation,
            'currency' => 'KSH',
        ], $quotation->quotation_number);
    }

    public static function receipt(Receipt $receipt): RenderedFinancialDocument
    {
        $receipt->loadMissing(['invoice.items', 'invoice.receipts', 'receiver']);

        return new RenderedFinancialDocument('pdf.receipt', [
            'company' => CompanyProfile::forPdf(),
            'receipt' => $receipt,
            'currency' => $receipt->invoice->currency ?? 'KSH',
        ], $receipt->receipt_number);
    }
}
