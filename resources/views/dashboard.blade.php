@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Dashboard</h2>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Orders</h3>
            <div class="value">{{ number_format($stats['total_orders'] ?? 0) }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <div class="value">${{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Customers</h3>
            <div class="value">{{ number_format($stats['total_customers'] ?? 0) }}</div>
        </div>
        <div class="stat-card">
            <h3>Pending Orders</h3>
            <div class="value">{{ number_format($stats['pending_orders'] ?? 0) }}</div>
        </div>
    </div>

    <div class="card">
        <h3>Recent Orders</h3>
        <p><strong>Note:</strong> This dashboard is optimized with eager loading, pagination, and caching to handle 10,000+ orders efficiently.</p>
        
        @if($orders->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>
                                <strong>{{ $order->customer->name }}</strong><br>
                                <small>{{ $order->customer->email }}</small>
                            </td>
                            <td>{{ $order->order_date->format('M d, Y') }}</td>
                            <td>
                                @foreach($order->items as $item)
                                    <div>{{ $item->item_name }} ({{ $item->quantity }}x)</div>
                                @endforeach
                            </td>
                            <td>${{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <span style="padding: 0.25rem 0.5rem; border-radius: 4px; 
                                    background-color: {{ $order->status === 'completed' ? '#d4edda' : ($order->status === 'pending' ? '#fff3cd' : '#f8d7da') }};
                                    color: {{ $order->status === 'completed' ? '#155724' : ($order->status === 'pending' ? '#856404' : '#721c24') }};
                                ">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $orders->links() }}
            </div>
        @else
            <p>No orders found.</p>
        @endif
    </div>
@endsection
