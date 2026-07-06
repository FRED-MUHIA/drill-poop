<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceDownloadController extends Controller
{
    public function download(Invoice $invoice)
    {
        $invoice->load(['items', 'receipts', 'creator']);

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'currency' => 'KSH',
        ]);

        return $pdf->download("{$invoice->invoice_number}.pdf");
    }
}
