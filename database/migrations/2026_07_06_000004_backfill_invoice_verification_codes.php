<?php

use App\Models\Invoice;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Invoice::whereNull('verification_code')->each(function (Invoice $invoice) {
            $invoice->updateQuietly([
                'verification_code' => (string) Str::uuid(),
                'public_token' => Str::random(48),
                'currency' => 'KSH',
            ]);
        });
    }

    public function down(): void
    {
        Invoice::whereNotNull('verification_code')->whereNull('customer_id')->each(function (Invoice $invoice) {
            $invoice->updateQuietly([
                'verification_code' => null,
                'public_token' => null,
                'currency' => 'KSH',
            ]);
        });
    }
};
