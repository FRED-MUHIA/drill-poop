<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\View\View;

class InvoiceDownloadController extends Controller
{
    public function download(Invoice $invoice): View
    {
        $invoice->load(['items', 'receipts', 'creator']);

        return view('pdf.invoice', [
            'invoice' => $invoice,
            'currency' => 'KSH',
        ]);
    }
}
