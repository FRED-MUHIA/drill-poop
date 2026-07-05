<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Receipt;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'low_stock' => Product::where('stock', '<=', 5)->count(),
                'unpaid_invoices' => Invoice::whereIn('status', ['unpaid', 'partial', 'overdue'])->count(),
                'revenue' => Receipt::sum('amount'),
            ],
            'recentInvoices' => Invoice::latest()->take(6)->get(),
            'recentReceipts' => Receipt::with('invoice')->latest()->take(5)->get(),
        ]);
    }
}
