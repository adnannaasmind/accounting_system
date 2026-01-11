<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class LedgerEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'account_id',
        'reversed_entry_id',
        'transaction_type',
        'transaction_reference',
        'entry_type',
        'amount',
        'description',
        'entry_date',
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
     * Company that owns this ledger entry
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Account for this ledger entry
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * User who created this entry
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Entry that was reversed by this entry
     */
    public function reversedEntry(): BelongsTo
    {
        return $this->belongsTo(LedgerEntry::class, 'reversed_entry_id');
    }

    /**
     * Entry that reverses this entry
     */
    public function reversalEntry(): HasOne
    {
        return $this->hasOne(LedgerEntry::class, 'reversed_entry_id');
    }

    /**
     * Check if this entry has been reversed
     */
    public function isReversed(): bool
    {
        return $this->reversalEntry()->exists();
    }

    /**
     * Check if this entry can be deleted (hard deletion prevention)
     */
    public function canBeDeleted(): bool
    {
        // Ledger entries should never be hard deleted
        return false;
    }
}
