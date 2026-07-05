<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

        $this->get(route('admin.invoices.show', $invoice))->assertOk()->assertSee('Test Customer');
        $receipt = $invoice->receipts()->firstOrFail();
        $this->get(route('admin.receipts.show', $receipt))->assertOk()->assertSee('Payment received');
    }
}
