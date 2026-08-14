<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\QuotationMail;
use App\Models\Quotation;
use App\Support\FinancialDocumentPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        if (! $this->quotationsTableIsReady()) {
            return view('admin.quotations.index', [
                'quotations' => new LengthAwarePaginator([], 0, 15),
                'status' => '',
            ]);
        }

        $status = $request->string('status')->toString();
        $quotations = Quotation::withCount('items')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('issue_date')->paginate(15)->withQueryString();

        return view('admin.quotations.index', compact('quotations', 'status'));
    }

    public function create(): View|RedirectResponse
    {
        if (! $this->quotationsTableIsReady()) {
            return redirect()->route('admin.quotations.index')
                ->withErrors(['quotations' => 'Quotation tables are missing. Please run the latest database migrations before creating quotations.']);
        }

        return view('admin.quotations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $this->quotationsTableIsReady()) {
            return redirect()->route('admin.quotations.index')
                ->withErrors(['quotations' => 'Quotation tables are missing. Please run the latest database migrations before creating quotations.']);
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['nullable', 'email', 'max:160'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'tax_rate' => ['required', 'numeric', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $quotation = DB::transaction(function () use ($data, $request) {
            $items = collect($data['items'])->map(function ($item) {
                $item['total'] = round((float) $item['quantity'] * (float) $item['unit_price'], 2);

                return $item;
            });
            $subtotal = round($items->sum('total'), 2);
            $taxAmount = round($subtotal * ((float) $data['tax_rate'] / 100), 2);

            $quotation = Quotation::create([
                ...collect($data)->except('items')->all(),
                'quotation_number' => $this->nextNumber(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $subtotal + $taxAmount,
                'created_by' => $request->user()->id,
            ]);
            $quotation->items()->createMany($items->all());

            return $quotation;
        });

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation created successfully.');
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['items', 'creator']);

        return view('admin.quotations.show', compact('quotation'));
    }

    public function send(Quotation $quotation): RedirectResponse
    {
        if (! $quotation->customer_email) {
            return back()->withErrors(['email' => 'Add a customer email before sending this quotation.']);
        }

        $quotation->load(['items', 'creator']);

        try {
            Mail::to($quotation->customer_email, $quotation->customer_name)->send(new QuotationMail($quotation));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['email' => 'Quotation email could not be sent. Check the SMTP password and mail settings, then try again.']);
        }

        if ($quotation->status === 'draft') {
            $quotation->update(['status' => 'sent']);
        }

        return back()->with('success', "Quotation {$quotation->quotation_number} sent to {$quotation->customer_email}.");
    }

    public function download(Quotation $quotation)
    {
        return FinancialDocumentPdf::quotation($quotation)->download("{$quotation->quotation_number}.pdf");
    }

    public function edit(Quotation $quotation): View
    {
        $quotation->load('items');

        return view('admin.quotations.edit', compact('quotation'));
    }

    public function update(Request $request, Quotation $quotation): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['nullable', 'email', 'max:160'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'status' => ['required', 'string', 'in:draft,sent,accepted,rejected,expired'],
            'tax_rate' => ['required', 'numeric', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $quotation) {
            $items = collect($data['items'])->map(function ($item) {
                $item['total'] = round((float) $item['quantity'] * (float) $item['unit_price'], 2);

                return $item;
            });
            $subtotal = round($items->sum('total'), 2);
            $taxAmount = round($subtotal * ((float) $data['tax_rate'] / 100), 2);

            $quotation->update([
                ...collect($data)->except('items')->all(),
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $subtotal + $taxAmount,
            ]);
            $quotation->items()->delete();
            $quotation->items()->createMany($items->all());
        });

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', 'Quotation updated.');
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        $number = $quotation->quotation_number;
        $quotation->delete();

        return redirect()->route('admin.quotations.index')
            ->with('success', "{$number} deleted.");
    }

    private function nextNumber(): string
    {
        $sequence = (Quotation::max('id') ?? 0) + 1;

        return 'QTN-'.now()->format('Y').'-'.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
    }

    private function quotationsTableIsReady(): bool
    {
        return Schema::hasTable('quotations') && Schema::hasTable('quotation_items');
    }
}
