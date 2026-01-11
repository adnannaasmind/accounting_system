<?php

namespace App\Http\Controllers;

use App\Models\LedgerEntry;
use App\Services\LedgerEntryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LedgerEntryController extends Controller
{
    protected LedgerEntryService $ledgerService;

    public function __construct(LedgerEntryService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }

    /**
     * Display a listing of ledger entries
     */
    public function index()
    {
        $companyId = session('current_company_id') ?? Auth::user()->companies()->first()?->id;

        $entries = LedgerEntry::where('company_id', $companyId)
            ->with(['account', 'creator', 'reversalEntry'])
            ->orderBy('entry_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(50);

        return view('ledger.index', compact('entries'));
    }

    /**
     * Prevent hard deletion - only allow soft delete or reversal
     */
    public function destroy(int $id)
    {
        $entry = LedgerEntry::where('company_id', session('current_company_id'))
            ->findOrFail($id);

        // Prevent hard deletion - throw exception
        abort(403, 'Ledger entries cannot be deleted. Use reversal instead.');
    }

    /**
     * Reverse a ledger entry
     */
    public function reverse(Request $request, int $id)
    {
        $entry = LedgerEntry::where('company_id', session('current_company_id'))
            ->findOrFail($id);

        if ($entry->isReversed()) {
            return back()->withErrors(['error' => 'This entry has already been reversed.']);
        }

        try {
            $reversal = $this->ledgerService->reverseEntry($entry, Auth::id());
            
            return back()->with('success', 'Ledger entry reversed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
