<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    protected $fillable = [
        'reference',
        'member_id',
        'donor_name',
        'amount_minor',
        'currency',
        'payment_method',
        'category_id',
        'provider_reference',
        'payment_status',
        'verification_status',
        'received_at',
        'created_by',
        'approved_by',
        'journal_entry_id',
    ];

    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FinancialCategory::class, 'category_id');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class);
    }

    public function getAmountFormattedAttribute(): string
    {
        return $this->currency . ' ' . number_format($this->amount_minor / 100, 2);
    }
}
