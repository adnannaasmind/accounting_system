<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'from_account_id',
        'to_account_id',
        'debit_entry_id',
        'credit_entry_id',
        'amount',
        'description',
        'transfer_date',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'transfer_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /**
     * Company that owns this transfer
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Source account
     */
    public function fromAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'from_account_id');
    }

    /**
     * Destination account
     */
    public function toAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'to_account_id');
    }

    /**
     * Debit ledger entry
     */
    public function debitEntry(): BelongsTo
    {
        return $this->belongsTo(LedgerEntry::class, 'debit_entry_id');
    }

    /**
     * Credit ledger entry
     */
    public function creditEntry(): BelongsTo
    {
        return $this->belongsTo(LedgerEntry::class, 'credit_entry_id');
    }

    /**
     * User who created this transfer
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
