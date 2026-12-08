<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SavingsTargetEntry extends Model
{
    protected $fillable = [
        'savings_target_id',
        'entry_date',
        'entry_type',
        'direction',
        'amount',
        'source_type',
        'description',
        'reverses_entry_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke Savings Target.
     */
    public function savingsTarget(): BelongsTo
    {
        return $this->belongsTo(SavingsTarget::class);
    }

    /**
     * Relasi ke User pembuat entri.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke entri yang dibalik.
     */
    public function reversedEntry(): BelongsTo
    {
        return $this->belongsTo(
            SavingsTargetEntry::class,
            'reverses_entry_id'
        );
    }

    /**
     * Relasi ke entri pembalik.
     */
    public function reversalEntry(): HasOne
    {
        return $this->hasOne(
            SavingsTargetEntry::class,
            'reverses_entry_id'
        );
    }

    /**
     * Relasi alokasi transfer.
     */
    public function transferAllocation(): HasOne
    {
        return $this->hasOne(
            SavingsTargetTransferAllocation::class,
            'savings_target_entry_id'
        );
    }
}
