<?php

namespace Tests\Feature;

use App\Mail\InvoiceMail;
use App\Mail\QuotationMail;
use App\Mail\ReceiptMail;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_are_protected(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_add_a_product_that_appears_in_the_shop(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Workshop Test Light',
            'sku' => 'TEST-LIGHT-01',
            'category' => 'Lighting',
            'description' => 'A bright rechargeable workshop light.',
            'price' => 42.50,
            'stock' => 12,
            'features_text' => "Rechargeable\nMagnetic base",
            'is_active' => '1',
        ])->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', ['sku' => 'TEST-LIGHT-01', 'is_active' => true]);
        $this->get('/shop')->assertOk()->assertSee('Workshop Test Light');
        $this->get('/admin')->assertOk()->assertSee('Business overview');
        $this->get('/admin/products/create')->assertOk()->assertSee('Create a new product');
    }

    public function test_admin_can_invoice_and_receipt_a_payment(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post('/admin/invoices', [
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@example.com',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'tax_rate' => 10,
            'items' => [
                ['description' => 'Repair labour', 'quantity' => 2, 'unit_price' => 50],
                ['description' => 'Materials', 'quantity' => 1, 'unit_price' => 20],
            ],
        ]);

        $invoice = Invoice::firstOrFail();
        $response->assertRedirect(route('admin.invoices.show', $invoice));
        $this->assertEquals(132.00, (float) $invoice->total);

        $this->post('/admin/receipts', [
            'invoice_id' => $invoice->id,
            'receipt_date' => now()->toDateString(),
            'amount' => 132,
            'payment_method' => 'bank_transfer',
            'reference' => 'BANK-TEST-01',
        ])->assertRedirect();

        $this->assertDatabaseHas('receipts', ['invoice_id' => $invoice->id, 'amount' => 132]);
        $this->assertSame('paid', $invoice->fresh()->status);

        $this->get(route('admin.invoices.show', $invoice))
            ->assertOk()
            ->assertSee('Test Customer')
            ->assertSee('drillpop-logo.svg')
            ->assertSee('info@drillpop.co.ke')
            ->assertSee('0797 339764');

        $this->get(route('invoice.share', $invoice->verification_code))
            ->assertOk()
            ->assertSee('drillpop-logo.svg')
            ->assertSee('info@drillpop.co.ke')
            ->assertSee('0797 339764');

        $receipt = $invoice->receipts()->firstOrFail();
        $this->get(route('admin.receipts.show', $receipt))
            ->assertOk()
            ->assertSee('Payment received')
            ->assertSee('drillpop-logo.svg')
            ->assertSee('info@drillpop.co.ke')
            ->assertSee('0797 339764');
    }

    public function test_admin_can_edit_and_update_an_invoice(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post('/admin/invoices', [
            'customer_name' => 'Original Customer',
            'customer_email' => 'original@example.com',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'tax_rate' => 0,
            'items' => [
                ['description' => 'Original labour', 'quantity' => 1, 'unit_price' => 100],
            ],
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();

        $this->get(route('admin.invoices.edit', $invoice))
            ->assertOk()
            ->assertSee('Original Customer')
            ->assertSee('Original labour');

        $this->put(route('admin.invoices.update', $invoice), [
            'customer_name' => 'Updated Customer',
            'customer_email' => 'updated@example.com',
            'customer_phone' => '0700000000',
            'customer_address' => 'Updated address',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(21)->toDateString(),
            'status' => 'overdue',
            'tax_rate' => 10,
            'notes' => 'Updated terms',
            'items' => [
                ['description' => 'Updated labour', 'quantity' => 2, 'unit_price' => 150],
                ['description' => 'Updated materials', 'quantity' => 1, 'unit_price' => 25],
            ],
        ])->assertRedirect(route('admin.invoices.show', $invoice));

        $invoice->refresh();

        $this->assertSame('Updated Customer', $invoice->customer_name);
        $this->assertSame('overdue', $invoice->status);
        $this->assertEquals(325.00, (float) $invoice->subtotal);
        $this->assertEquals(32.50, (float) $invoice->tax_amount);
        $this->assertEquals(357.50, (float) $invoice->total);
        $this->assertEquals(2, $invoice->items()->count());
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'description' => 'Updated materials',
            'total' => 25.00,
        ]);
    }

    public function test_admin_can_email_invoices_quotations_and_receipts(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $this->post('/admin/invoices', [
            'customer_name' => 'Billing Contact',
            'customer_email' => 'billing@example.com',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'tax_rate' => 0,
            'items' => [
                ['description' => 'Installation labour', 'quantity' => 1, 'unit_price' => 1500],
            ],
        ])->assertRedirect();

        $invoice = Invoice::firstOrFail();

        $this->post(route('admin.invoices.send', $invoice), [
            'recipient_email' => 'billing@example.com',
        ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Mail::assertSent(InvoiceMail::class, fn (InvoiceMail $mail) => $mail->hasTo('billing@example.com'));
        $this->get(route('admin.invoices.download', $invoice))->assertOk();

        $this->post('/admin/receipts', [
            'invoice_id' => $invoice->id,
            'receipt_date' => now()->toDateString(),
            'amount' => 1500,
            'payment_method' => 'mobile_money',
            'reference' => 'MPESA-TEST',
        ])->assertRedirect();

        $receipt = $invoice->receipts()->firstOrFail();

        $this->post(route('admin.receipts.send', $receipt), [
            'recipient_email' => 'billing@example.com',
        ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Mail::assertSent(ReceiptMail::class, fn (ReceiptMail $mail) => $mail->hasTo('billing@example.com'));
        $this->get(route('admin.receipts.download', $receipt))->assertOk();

        $this->post('/admin/quotations', [
            'customer_name' => 'Quote Contact',
            'customer_email' => 'quote@example.com',
            'issue_date' => now()->toDateString(),
            'expiry_date' => now()->addDays(30)->toDateString(),
            'tax_rate' => 0,
            'items' => [
                ['description' => 'Starlink mounting', 'quantity' => 1, 'unit_price' => 2500],
            ],
        ])->assertRedirect();

        $quotation = Quotation::firstOrFail();

        $this->get(route('admin.quotations.show', $quotation))
            ->assertOk()
            ->assertSee('drillpop-logo.svg')
            ->assertSee('info@drillpop.co.ke')
            ->assertSee('0797 339764');

        $this->post(route('admin.quotations.send', $quotation), [
            'recipient_email' => 'override@example.com',
        ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Mail::assertSent(QuotationMail::class, fn (QuotationMail $mail) => $mail->hasTo('override@example.com'));
        $this->get(route('admin.quotations.download', $quotation))->assertOk();
        $this->assertSame('sent', $quotation->fresh()->status);
    }

    public function test_missing_quotation_tables_do_not_crash_admin_requests(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');

        $this->actingAs($admin)->get('/admin/quotations/create')
            ->assertRedirect(route('admin.quotations.index'))
            ->assertSessionHasErrors('quotations');

        $this->post('/admin/quotations', [
            'customer_name' => 'Quote Contact',
            'customer_email' => 'quote@example.com',
            'issue_date' => now()->toDateString(),
            'expiry_date' => now()->addDays(30)->toDateString(),
            'tax_rate' => 0,
            'items' => [
                ['description' => 'Starlink mounting', 'quantity' => 1, 'unit_price' => 2500],
            ],
        ])->assertRedirect(route('admin.quotations.index'))
            ->assertSessionHasErrors('quotations');
    }
}
