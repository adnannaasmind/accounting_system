@extends('layouts.app')

@section('title', 'Create Account Transfer')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2>Create Account Transfer</h2>
        <a href="{{ route('transfers.index') }}" class="btn">Back to Transfers</a>
    </div>

    <div class="card">
        <p><strong>Note:</strong> This transfer uses database transactions to ensure both debit and credit succeed or fail together.</p>
        
        <form method="POST" action="{{ route('transfers.store') }}" style="max-width: 600px;">
            @csrf

            <div class="form-group">
                <label for="from_account_id">From Account *</label>
                <select name="from_account_id" id="from_account_id" required>
                    <option value="">Select Account</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ old('from_account_id') == $account->id ? 'selected' : '' }}>
                            {{ $account->code }} - {{ $account->name }} (Balance: ${{ number_format($account->balance, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="to_account_id">To Account *</label>
                <select name="to_account_id" id="to_account_id" required>
                    <option value="">Select Account</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ old('to_account_id') == $account->id ? 'selected' : '' }}>
                            {{ $account->code }} - {{ $account->name }} (Balance: ${{ number_format($account->balance, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="amount">Amount *</label>
                <input type="number" name="amount" id="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required>
            </div>

            <div class="form-group">
                <label for="transfer_date">Transfer Date *</label>
                <input type="date" name="transfer_date" id="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn">Create Transfer</button>
        </form>
    </div>
@endsection
