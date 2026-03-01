@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #667eea, #764ba2); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>{{ $title }}</h1>
        <p>Monitor and manage customer orders for your premium marketplace.</p>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 2px solid #f7fafc;">
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Order #</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Customer</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Date</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Amount</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Status</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 15px; font-weight: 800; color: var(--text-dark);">
                    <a href="{{ route('admin.orders.show', $order->id) }}" style="text-decoration: none; color: inherit;">
                        #{{ $order->order_number }}
                    </a>
                </td>
                <td style="padding: 15px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 35px; height: 35px; background: #edf2f7; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #4a5568; font-weight: 800; font-size: 0.8rem;">
                            {{ substr($order->customer->name, 0, 1) }}
                        </div>
                        <span style="font-weight: 700; color: var(--text-dark);">{{ $order->customer->name }}</span>
                    </div>
                </td>
                <td style="padding: 15px; color: var(--text-muted); font-weight: 600; font-size: 0.9rem;">
                    {{ $order->created_at->format('M d, Y') }}
                </td>
                <td style="padding: 15px; font-weight: 800; color: var(--text-dark);">
                    ${{ number_format($order->total_price, 2) }}
                </td>
                <td style="padding: 15px;">
                    @php
                        $bg = ['new' => '#ebf8ff', 'processing' => '#fefcbf', 'delivered' => '#f0fff4', 'cancelled' => '#fff5f5'][$order->status];
                        $color = ['new' => '#3182ce', 'processing' => '#b7791f', 'delivered' => '#38a169', 'cancelled' => '#e53e3e'][$order->status];
                    @endphp
                    <span style="font-size: 0.7rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: {{ $bg }}; color: {{ $color }}; text-transform: uppercase;">
                        {{ $order->status }}
                    </span>
                </td>
                <td style="padding: 15px; text-align: right;">
                    <a href="{{ route('admin.orders.show', $order->id) }}" style="padding: 8px 15px; background: #f7fafc; color: var(--text-dark); border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 0.85rem;">View Order</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 60px; text-align: center;">
                    <div style="font-size: 3rem; color: #cbd5e0; margin-bottom: 20px;">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3 style="margin: 0; color: #4a5568;">No orders found</h3>
                    <p style="color: #718096; margin-top: 5px;">Orders with status "{{ $status }}" will appear here.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
