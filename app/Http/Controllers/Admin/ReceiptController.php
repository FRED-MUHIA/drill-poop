<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReceiptMail;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Support\FinancialDocumentPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ReceiptController extends Controller
{
    public function index(): View
    {
        $receipts = Receipt::with('invoice')->latest('receipt_date')->paginate(15);

        return view('admin.receipts.index', compact('receipts'));
    }

    public function create(Request $request): View
    {
        $invoices = Invoice::withSum('receipts', 'amount')
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->latest()->get();

        return view('admin.receipts.create', [
            'invoices' => $invoices,
            'selectedInvoice' => $request->integer('invoice'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'invoice_id' => ['required', 'exists:invoices,id'],
            'receipt_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'in:cash,card,bank_transfer,mobile_money,cheque,other'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $receipt = DB::transaction(function () use ($data, $request) {
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($data['invoice_id']);
            $balance = max(0, (float) $invoice->total - (float) $invoice->receipts()->sum('amount'));

            if ((float) $data['amount'] > $balance + 0.001) {
                throw ValidationException::withMessages(['amount' => 'Payment cannot exceed the outstanding balance of $'.number_format($balance, 2).'.']);
            }

            $receipt = Receipt::create([
                ...$data,
                'receipt_number' => $this->nextNumber(),
                'received_by' => $request->user()->id,
            ]);

            $remaining = $balance - (float) $data['amount'];
            $invoice->update(['status' => $remaining <= 0.001 ? 'paid' : 'partial']);

            return $receipt;
        });

        return redirect()->route('admin.receipts.show', $receipt)->with('success', 'Payment received and receipt created.');
    }

    public function show(Receipt $receipt): View
    {
        $receipt->load(['invoice.items', 'receiver']);

        return view('admin.receipts.show', compact('receipt'));
    }

    public function send(Receipt $receipt): RedirectResponse
    {
        $receipt->load(['invoice.items', 'invoice.receipts', 'receiver']);

        if (! $receipt->invoice->customer_email) {
            return back()->withErrors(['email' => 'Add a customer email to the invoice before sending this receipt.']);
        }

        try {
            Mail::to($receipt->invoice->customer_email, $receipt->invoice->customer_name)->send(new ReceiptMail($receipt));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['email' => 'Receipt email could not be sent. Check the SMTP password and mail settings, then try again.']);
        }

        return back()->with('success', "Receipt {$receipt->receipt_number} sent to {$receipt->invoice->customer_email}.");
    }

    public function download(Receipt $receipt)
    {
        return FinancialDocumentPdf::receipt($receipt)->download("{$receipt->receipt_number}.pdf");
    }

    private function nextNumber(): string
    {
        $sequence = (Receipt::max('id') ?? 0) + 1;

        return 'RCT-'.now()->format('Y').'-'.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
    }
}
