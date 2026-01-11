@extends('layouts.app')

@section('title', 'Account Transfers')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2>Account Transfers</h2>
        <a href="{{ route('transfers.create') }}" class="btn">Create Transfer</a>
    </div>

    <div class="card">
        @if($transfers->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From Account</th>
                        <th>To Account</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transfers as $transfer)
                        <tr>
                            <td>{{ $transfer->transfer_date->format('M d, Y') }}</td>
                            <td>{{ $transfer->fromAccount->code }} - {{ $transfer->fromAccount->name }}</td>
                            <td>{{ $transfer->toAccount->code }} - {{ $transfer->toAccount->name }}</td>
                            <td>${{ number_format($transfer->amount, 2) }}</td>
                            <td>
                                <span style="padding: 0.25rem 0.5rem; border-radius: 4px; 
                                    background-color: {{ $transfer->status === 'completed' ? '#d4edda' : '#f8d7da' }};
                                    color: {{ $transfer->status === 'completed' ? '#155724' : '#721c24' }};
                                ">
                                    {{ ucfirst($transfer->status) }}
                                </span>
                            </td>
                            <td>{{ $transfer->description ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $transfers->links() }}
            </div>
        @else
            <p>No transfers found. <a href="{{ route('transfers.create') }}">Create your first transfer</a></p>
        @endif
    </div>
@endsection
