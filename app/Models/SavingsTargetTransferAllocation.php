<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsTargetTransferAllocation extends Model
{
    protected $fillable = [
        'savings_target_entry_id',
        'transaction_id',
        'allocated_amount',
    ];

    protected function casts(): array
    {
        return [
            'allocated_amount' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke entri Savings Target.
     */
    public function savingsTargetEntry(): BelongsTo
    {
        return $this->belongsTo(
            SavingsTargetEntry::class,
            'savings_target_entry_id'
        );
    }

    /**
     * Relasi ke transaksi transfer.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
