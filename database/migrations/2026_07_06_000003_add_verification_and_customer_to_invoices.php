<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete()->after('id');
            $table->string('verification_code', 36)->unique()->nullable()->after('notes');
            $table->string('public_token', 64)->unique()->nullable()->after('verification_code');
            $table->string('currency', 3)->default('KSH')->after('public_token');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['customer_id', 'verification_code', 'public_token', 'currency']);
        });
    }
};
