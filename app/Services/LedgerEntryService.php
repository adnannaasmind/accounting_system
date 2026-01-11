<?php

namespace App\Services;

use App\Models\Account;
use App\Models\LedgerEntry;
use Illuminate\Support\Facades\DB;
use Exception;

class LedgerEntryService
{
    /**
     * Reverse a ledger entry by creating an opposite entry
     *
     * @param LedgerEntry $entry
     * @param int|null $userId
     * @return LedgerEntry
     * @throws Exception
     */
    public function reverseEntry(LedgerEntry $entry, ?int $userId = null): LedgerEntry
    {
        DB::beginTransaction();

        try {
            // Get the account and lock it
            $account = Account::where('id', $entry->account_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Determine the opposite entry type
            $oppositeEntryType = $entry->entry_type === 'debit' ? 'credit' : 'debit';

            // Create reversal entry
            $reversalEntry = LedgerEntry::create([
                'company_id' => $entry->company_id,
                'account_id' => $entry->account_id,
                'reversed_entry_id' => $entry->id,
                'transaction_type' => 'reversal',
                'transaction_reference' => $entry->transaction_reference,
                'entry_type' => $oppositeEntryType,
                'amount' => $entry->amount,
                'description' => 'Reversal of: ' . ($entry->description ?? 'Entry #' . $entry->id),
                'entry_date' => now(),
                'created_by' => $userId,
            ]);

            // Update account balance (reverse the original entry)
            $this->updateAccountBalanceForReversal($account, $oppositeEntryType, $entry->amount);
            $account->save();

            // Soft delete the original entry
            $entry->delete();

            DB::commit();

            return $reversalEntry;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update account balance for reversal
     */
    protected function updateAccountBalanceForReversal(Account $account, string $entryType, float $amount): void
    {
        // Same logic as AccountTransferService
        if (in_array($account->type, ['asset', 'expense'])) {
            if ($entryType === 'debit') {
                $account->balance += $amount;
            } else {
                $account->balance -= $amount;
            }
        } else {
            // liability, equity, revenue
            if ($entryType === 'credit') {
                $account->balance += $amount;
            } else {
                $account->balance -= $amount;
            }
        }
    }
}
