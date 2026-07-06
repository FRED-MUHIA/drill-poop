<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\View\View;

class InvoiceVerifyController extends Controller
{
    public function verify(string $code): View
    {
        $invoice = Invoice::where('verification_code', $code)
            ->orWhere('public_token', $code)
            ->with(['items', 'receipts'])
            ->firstOrFail();

        return view('public.invoice-verify', compact('invoice'));
    }
}
