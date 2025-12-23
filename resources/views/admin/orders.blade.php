@extends('admin.layout')

@section('title', 'Orders')
@section('page-title', 'Orders Management')

@section('content')
<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
        </div>
        <div class="stat-info">
            <h3>Total Orders</h3>
            <div class="value">{{ $orders->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
            </svg>
        </div>
        <div class="stat-info">
            <h3>Total Revenue</h3>
            <div class="value">₹{{ number_format($orders->sum('total'), 2) }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
            </svg>
        </div>
        <div class="stat-info">
            <h3>Items Sold</h3>
            <div class="value">{{ $orders->sum(function($order) { return $order->orderItems->sum('quantity'); }) }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
            </svg>
        </div>
        <div class="stat-info">
            <h3>Recent Orders</h3>
            <div class="value">{{ $orders->where('created_at', '>=', now()->subDays(7))->count() }}</div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
            All Orders
        </h2>
    </div>
    <div class="card-body">
        @if($orders->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Payment</th>
                        <th>Subtotal</th>
                        <th>Total</th>
                        <th>Products</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>
                            <strong>#{{ $order->id }}</strong>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $order->name }}</div>
                        </td>
                        <td>
                            <div style="font-size: 0.85rem;">{{ $order->email }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $order->phone }}</div>
                        </td>
                        <td style="max-width: 200px;">
                            <div style="font-size: 0.85rem; line-height: 1.4;">{{ $order->address }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $order->payment_method === 'cod' ? 'badge-warning' : 'badge-success' }}">
                                {{ strtoupper($order->payment_method) }}
                            </span>
                        </td>
                        <td style="font-weight: 500;">₹{{ number_format($order->subtotal, 2) }}</td>
                        <td style="font-weight: 600; color: var(--success);">₹{{ number_format($order->total, 2) }}</td>
                        <td style="max-width: 250px;">
                            <div style="font-size: 0.85rem;">
                                @foreach($order->orderItems as $item)
                                    <div style="padding: 4px 0; border-bottom: 1px dashed var(--gray-200);">
                                        {{ $item->product->name ?? 'N/A' }} 
                                        <span style="color: var(--gray-500);">(×{{ $item->quantity }})</span>
                                        <span style="color: var(--primary);">₹{{ number_format($item->price, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td style="white-space: nowrap;">
                            <div style="font-size: 0.85rem;">{{ $order->created_at->format('d M Y') }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray-500);">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
            <h3>No Orders Yet</h3>
            <p>Orders will appear here once customers start placing them.</p>
        </div>
        @endif
    </div>
</div>
@endsection
