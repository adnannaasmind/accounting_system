@extends('layouts.app')

@section('title', 'Ledger Entries')

@section('content')
    <h2>Ledger Entries</h2>
    <p><strong>Note:</strong> Ledger entries cannot be deleted. They can only be reversed to maintain audit trail.</p>

    <div class="card">
        @if($entries->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Account</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                        <tr>
                            <td>{{ $entry->entry_date->format('M d, Y') }}</td>
                            <td>{{ $entry->account->code }} - {{ $entry->account->name }}</td>
                            <td>
                                <span style="padding: 0.25rem 0.5rem; border-radius: 4px; 
                                    background-color: {{ $entry->entry_type === 'debit' ? '#d1ecf1' : '#d4edda' }};
                                    color: {{ $entry->entry_type === 'debit' ? '#0c5460' : '#155724' }};
                                ">
                                    {{ strtoupper($entry->entry_type) }}
                                </span>
                            </td>
                            <td>${{ number_format($entry->amount, 2) }}</td>
                            <td>{{ $entry->description ?? '-' }}</td>
                            <td>
                                @if($entry->trashed())
                                    <span style="color: #e74c3c;">Deleted</span>
                                @elseif($entry->isReversed())
                                    <span style="color: #f39c12;">Reversed</span>
                                @else
                                    <span style="color: #27ae60;">Active</span>
                                @endif
                            </td>
                            <td>
                                @if(!$entry->trashed() && !$entry->isReversed())
                                    <form method="POST" action="{{ route('ledger.reverse', $entry->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Are you sure you want to reverse this entry?')">
                                            Reverse
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #7f8c8d;">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $entries->links() }}
            </div>
        @else
            <p>No ledger entries found.</p>
        @endif
    </div>
@endsection
