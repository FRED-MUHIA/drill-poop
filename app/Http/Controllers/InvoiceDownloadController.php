<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Support\FinancialDocumentPdf;

class InvoiceDownloadController extends Controller
{
    public function download(Invoice $invoice)
    {
        return FinancialDocumentPdf::invoice($invoice)->download("{$invoice->invoice_number}.pdf");
    }
}
