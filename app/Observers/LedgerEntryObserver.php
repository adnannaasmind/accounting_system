<?php

namespace App\Observers;

use App\Models\LedgerEntry;

class LedgerEntryObserver
{
    /**
     * Handle the LedgerEntry "deleting" event - prevent hard deletion
     */
    public function deleting(LedgerEntry $ledgerEntry): bool
    {
        // If trying to force delete (hard delete), prevent it
        if ($ledgerEntry->isForceDeleting()) {
            abort(403, 'Ledger entries cannot be permanently deleted. Use reversal instead.');
        }

        // Allow soft delete
        return true;
    }

    /**
     * Handle the LedgerEntry "restoring" event
     */
    public function restoring(LedgerEntry $ledgerEntry): void
    {
        // Check if this entry has been reversed
        if ($ledgerEntry->isReversed()) {
            abort(403, 'Cannot restore a ledger entry that has been reversed.');
        }
    }
}
