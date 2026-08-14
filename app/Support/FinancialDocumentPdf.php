<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialDocumentPdf
{
    public static function invoice(Invoice $invoice)
    {
        $invoice->loadMissing(['items', 'receipts', 'creator']);

        return Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'currency' => $invoice->currency ?? 'KSH',
        ])->setPaper('a4');
    }

    public static function quotation(Quotation $quotation)
    {
        $quotation->loadMissing(['items', 'creator']);

        return Pdf::loadView('pdf.quotation', [
            'quotation' => $quotation,
            'currency' => 'KSH',
        ])->setPaper('a4');
    }

    public static function receipt(Receipt $receipt)
    {
        $receipt->loadMissing(['invoice.items', 'invoice.receipts', 'receiver']);

        return Pdf::loadView('pdf.receipt', [
            'receipt' => $receipt,
            'currency' => $receipt->invoice->currency ?? 'KSH',
        ])->setPaper('a4');
    }
}
