<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id', 'invoice_number', 'customer_name', 'customer_email', 'customer_phone',
        'customer_address', 'issue_date', 'due_date', 'status', 'subtotal',
        'tax_rate', 'tax_amount', 'total', 'notes', 'created_by',
        'verification_code', 'public_token', 'currency',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $invoice) {
            $invoice->verification_code ??= (string) Str::uuid();
            $invoice->public_token ??= Str::random(48);
            $invoice->currency ??= 'KSH';
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) ($this->receipts_sum_amount ?? $this->receipts()->sum('amount'));
    }

    public function getBalanceAttribute(): float
    {
        return max(0, (float) $this->total - $this->paid_amount);
    }
}
