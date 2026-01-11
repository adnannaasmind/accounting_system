<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AccountTransfer;
use App\Models\LedgerEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class AccountTransferService
{
    /**
     * Transfer money between two accounts with database transaction
     * Both debit and credit must succeed or fail together
     *
     * @param int $companyId
     * @param int $fromAccountId
     * @param int $toAccountId
     * @param float $amount
     * @param string|null $description
     * @param int|null $userId
     * @return AccountTransfer
     * @throws Exception
     */
    public function transfer(
        int $companyId,
        int $fromAccountId,
        int $toAccountId,
        float $amount,
        ?string $description = null,
        ?int $userId = null
    ): AccountTransfer {
        if ($amount <= 0) {
            throw new Exception('Transfer amount must be greater than zero.');
        }

        if ($fromAccountId === $toAccountId) {
            throw new Exception('Source and destination accounts cannot be the same.');
        }

        // Start database transaction
        DB::beginTransaction();

        try {
            // Lock both accounts to prevent concurrent modifications
            $fromAccount = Account::where('company_id', $companyId)
                ->where('id', $fromAccountId)
                ->lockForUpdate()
                ->firstOrFail();

            $toAccount = Account::where('company_id', $companyId)
                ->where('id', $toAccountId)
                ->lockForUpdate()
                ->firstOrFail();

            // Check if accounts are active
            if (!$fromAccount->is_active) {
                throw new Exception('Source account is not active.');
            }

            if (!$toAccount->is_active) {
                throw new Exception('Destination account is not active.');
            }

            // Check if source account has sufficient balance (for asset accounts)
            if ($fromAccount->type === 'asset' && $fromAccount->balance < $amount) {
                throw new Exception('Insufficient balance in source account.');
            }

            // Create transfer record
            $transfer = AccountTransfer::create([
                'company_id' => $companyId,
                'from_account_id' => $fromAccountId,
                'to_account_id' => $toAccountId,
                'amount' => $amount,
                'description' => $description,
                'transfer_date' => now(),
                'status' => 'pending',
                'created_by' => $userId,
            ]);

            // Create debit entry (from account)
            $debitEntry = LedgerEntry::create([
                'company_id' => $companyId,
                'account_id' => $fromAccountId,
                'transaction_type' => 'transfer',
                'transaction_reference' => 'TRANSFER-' . $transfer->id,
                'entry_type' => 'debit',
                'amount' => $amount,
                'description' => $description ?? "Transfer to {$toAccount->name}",
                'entry_date' => now(),
                'created_by' => $userId,
            ]);

            // Create credit entry (to account)
            $creditEntry = LedgerEntry::create([
                'company_id' => $companyId,
                'account_id' => $toAccountId,
                'transaction_type' => 'transfer',
                'transaction_reference' => 'TRANSFER-' . $transfer->id,
                'entry_type' => 'credit',
                'amount' => $amount,
                'description' => $description ?? "Transfer from {$fromAccount->name}",
                'entry_date' => now(),
                'created_by' => $userId,
            ]);

            // Update account balances based on account type and entry type
            $this->updateAccountBalance($fromAccount, 'debit', $amount);
            $this->updateAccountBalance($toAccount, 'credit', $amount);

            // Save account balances
            $fromAccount->save();
            $toAccount->save();

            // Update transfer with ledger entry IDs and mark as completed
            $transfer->update([
                'debit_entry_id' => $debitEntry->id,
                'credit_entry_id' => $creditEntry->id,
                'status' => 'completed',
            ]);

            // Commit transaction - both debit and credit succeed together
            DB::commit();

            Log::info('Account transfer completed', [
                'transfer_id' => $transfer->id,
                'from_account' => $fromAccount->name,
                'to_account' => $toAccount->name,
                'amount' => $amount,
            ]);

            return $transfer;

        } catch (Exception $e) {
            // Rollback transaction on any error - both debit and credit fail together
            DB::rollBack();

            Log::error('Account transfer failed', [
                'error' => $e->getMessage(),
                'from_account_id' => $fromAccountId,
                'to_account_id' => $toAccountId,
                'amount' => $amount,
            ]);

            throw $e;
        }
    }

    /**
     * Update account balance based on entry type and account type
     */
    protected function updateAccountBalance(Account $account, string $entryType, float $amount): void
    {
        // For asset and expense accounts: debit increases, credit decreases
        // For liability, equity, and revenue accounts: debit decreases, credit increases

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
