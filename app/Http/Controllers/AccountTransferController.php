<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Services\AccountTransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountTransferController extends Controller
{
    protected AccountTransferService $transferService;

    public function __construct(AccountTransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    /**
     * Display a listing of account transfers
     */
    public function index()
    {
        $companyId = session('current_company_id') ?? Auth::user()->companies()->first()?->id;

        $transfers = \App\Models\AccountTransfer::where('company_id', $companyId)
            ->with(['fromAccount', 'toAccount', 'debitEntry', 'creditEntry'])
            ->orderBy('transfer_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('transfers.index', compact('transfers'));
    }

    /**
     * Show the form for creating a new account transfer
     */
    public function create()
    {
        $companyId = session('current_company_id') ?? Auth::user()->companies()->first()?->id;

        $accounts = Account::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return view('transfers.create', compact('accounts'));
    }

    /**
     * Store a newly created account transfer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => 'required|exists:accounts,id',
            'to_account_id' => 'required|exists:accounts,id|different:from_account_id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
            'transfer_date' => 'required|date',
        ]);

        $companyId = session('current_company_id') ?? Auth::user()->companies()->first()?->id;

        try {
            $transfer = $this->transferService->transfer(
                $companyId,
                $validated['from_account_id'],
                $validated['to_account_id'],
                $validated['amount'],
                $validated['description'] ?? null,
                Auth::id()
            );

            return redirect()->route('transfers.index')
                ->with('success', 'Account transfer completed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}
