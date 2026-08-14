<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Support\FinancialDocumentPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $invoices = Invoice::withSum('receipts', 'amount')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('issue_date')->paginate(15)->withQueryString();

        return view('admin.invoices.index', compact('invoices', 'status'));
    }

    public function create(): View
    {
        return view('admin.invoices.create', [
            'customers' => Schema::hasTable('customers') ? Customer::orderBy('name')->get() : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['nullable', 'email', 'max:160'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'tax_rate' => ['required', 'numeric', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = DB::transaction(function () use ($data, $request) {
            $items = collect($data['items'])->map(function ($item) {
                $item['total'] = round((float) $item['quantity'] * (float) $item['unit_price'], 2);

                return $item;
            });
            $subtotal = round($items->sum('total'), 2);
            $taxAmount = round($subtotal * ((float) $data['tax_rate'] / 100), 2);

            $invoice = Invoice::create([
                ...collect($data)->except('items')->all(),
                'invoice_number' => $this->nextNumber(),
                'status' => 'unpaid',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $subtotal + $taxAmount,
                'created_by' => $request->user()->id,
            ]);
            $invoice->items()->createMany($items->all());

            return $invoice;
        });

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['items', 'receipts.receiver', 'creator'])->loadSum('receipts', 'amount');

        return view('admin.invoices.show', compact('invoice'));
    }

    public function send(Invoice $invoice): RedirectResponse
    {
        if (! $invoice->customer_email) {
            return back()->withErrors(['email' => 'Add a customer email before sending this invoice.']);
        }

        $invoice->load(['items', 'receipts', 'creator']);

        try {
            Mail::to($invoice->customer_email, $invoice->customer_name)->send(new InvoiceMail($invoice));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['email' => 'Invoice email could not be sent. Check the SMTP password and mail settings, then try again.']);
        }

        return back()->with('success', "Invoice {$invoice->invoice_number} sent to {$invoice->customer_email}.");
    }

    public function download(Invoice $invoice)
    {
        return FinancialDocumentPdf::invoice($invoice)->download("{$invoice->invoice_number}.pdf");
    }

    private function nextNumber(): string
    {
        $sequence = (Invoice::max('id') ?? 0) + 1;

        return 'INV-'.now()->format('Y').'-'.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
    }
}
