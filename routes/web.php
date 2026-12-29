<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContentBlockController as AdminContentBlockController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\QuotationController as AdminQuotationController;
use App\Http\Controllers\Admin\ReceiptController as AdminReceiptController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceDownloadController;
use App\Http\Controllers\InvoiceVerifyController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ServiceDetailController;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/storage/{path}', function (string $path) {
    abort_if($path === '' || str_contains($path, '..') || str_contains($path, "\0"), 404);

    $disk = Storage::disk('public');

    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path), [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.public');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', fn () => view('pages.about', [
    'services' => Service::orderByDesc('is_featured')->orderBy('sort_order')->get(),
]))->name('about');
Route::get('/services', fn () => view('pages.services', ['services' => Service::orderByDesc('is_featured')->orderBy('sort_order')->get()]))->name('services');
Route::get('/services/{service:slug}', [ServiceDetailController::class, 'show'])->name('services.show');
Route::get('/projects', fn () => view('pages.projects', ['projects' => Project::where('is_featured', true)->orderBy('sort_order')->get()]))->name('projects');
Route::get('/booking', [BookingController::class, 'create'])->name('booking');
Route::get('/contact', fn () => view('pages.contact'))->name('contact');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('products.show');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

Route::get('/invoice/{code}', [InvoiceVerifyController::class, 'verify'])->name('invoice.share');
Route::get('/invoice/{invoice}/download', [InvoiceDownloadController::class, 'download'])->name('invoice.download');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');

    Route::middleware('admin')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::post('/invoices/{invoice}/send', [AdminInvoiceController::class, 'send'])->name('invoices.send');
        Route::get('/invoices/{invoice}/download', [AdminInvoiceController::class, 'download'])->name('invoices.download');
        Route::resource('invoices', AdminInvoiceController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
        Route::post('/quotations/{quotation}/send', [AdminQuotationController::class, 'send'])->name('quotations.send');
        Route::get('/quotations/{quotation}/download', [AdminQuotationController::class, 'download'])->name('quotations.download');
        Route::resource('quotations', AdminQuotationController::class);
        Route::resource('customers', AdminCustomerController::class)->except('show');
        Route::post('/receipts/{receipt}/send', [AdminReceiptController::class, 'send'])->name('receipts.send');
        Route::get('/receipts/{receipt}/download', [AdminReceiptController::class, 'download'])->name('receipts.download');
        Route::resource('receipts', AdminReceiptController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('services', AdminServiceController::class)->except('show');
        Route::resource('projects', AdminProjectController::class)->except('show');
        Route::resource('testimonials', AdminTestimonialController::class)->except('show');
        Route::get('/content', [AdminContentBlockController::class, 'index'])->name('content.index');
        Route::get('/content/{page}', [AdminContentBlockController::class, 'edit'])->name('content.edit');
        Route::post('/content/{page}', [AdminContentBlockController::class, 'update'])->name('content.update');
    });
});
