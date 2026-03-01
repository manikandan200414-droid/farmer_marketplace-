@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
    <a href="{{ route('admin.customer') }}" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Customer Profile</h1>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 25px;">
    <div style="display: flex; flex-direction: column; gap: 25px;">
        <!-- Profile Sidebar -->
        <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-align: center;">
            <div style="width: 100px; height: 100px; background: #e6fffa; color: #319795; border-radius: 35px; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 900; margin: 0 auto 20px;">
                {{ substr($customer->name, 0, 1) }}
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 800; margin: 0 0 5px;">{{ $customer->name }}</h2>
            <div style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px;">Member since {{ $customer->created_at->format('M Y') }}</div>
            
            <div style="display: flex; flex-direction: column; gap: 15px; text-align: left; margin-bottom: 25px;">
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; margin-bottom: 5px;">Email</label>
                    <div style="font-weight: 600; font-size: 0.9rem;">{{ $customer->email }}</div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; margin-bottom: 5px;">Phone</label>
                    <div style="font-weight: 600; font-size: 0.9rem;">{{ $customer->phone ?? 'Not provided' }}</div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; margin-bottom: 5px;">Address</label>
                    <div style="font-weight: 600; font-size: 0.9rem; line-height: 1.4;">{{ $customer->address ?? 'No address found' }}</div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                @if($customer->status == 'blocked')
                    <form action="{{ route('admin.customer.unblock', $customer->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 12px; background: #4fd1c5; color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer;">Unblock Account</button>
                    </form>
                @else
                    <form action="{{ route('admin.customer.block', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to block this user?')">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 12px; background: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; border-radius: 12px; font-weight: 800; cursor: pointer;">Block Suspicious User</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Metric Cards -->
        <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); display: flex; flex-direction: column; gap: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-muted); font-weight: 600;">Total Orders</span>
                <span style="font-weight: 800; font-size: 1.2rem; color: var(--primary-teal);">{{ $customer->orders->count() }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-muted); font-weight: 600;">Total Value</span>
                <span style="font-weight: 800; font-size: 1.2rem; color: #2d3748;">${{ number_format($customer->total_spent, 2) }}</span>
            </div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 25px;">
        <!-- Order History -->
        <div style="background: white; border-radius: 24px; padding: 35px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h3 style="font-size: 1.4rem; font-weight: 800; margin: 0 0 25px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-teal);"></i>
                Order History
            </h3>

            @if($customer->orders->isNotEmpty())
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #f7fafc;">
                        <th style="padding: 15px; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Order #</th>
                        <th style="padding: 15px; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Date</th>
                        <th style="padding: 15px; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Amount</th>
                        <th style="padding: 15px; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Status</th>
                        <th style="padding: 15px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customer->orders as $order)
                    <tr style="border-bottom: 1px solid #f7fafc;">
                        <td style="padding: 15px; font-weight: 700;">#{{ $order->order_number }}</td>
                        <td style="padding: 15px; font-size: 0.9rem; color: var(--text-muted);">{{ $order->created_at->format('d M Y') }}</td>
                        <td style="padding: 15px; font-weight: 700;">${{ number_format($order->total_price, 2) }}</td>
                        <td style="padding: 15px;">
                            <span style="font-size: 0.7rem; font-weight: 800; padding: 4px 10px; border-radius: 20px; background: #ebf8ff; color: #3182ce; text-transform: uppercase;">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: right;">
                            <a href="{{ route('admin.orders.edit', $order->id) }}" style="color: var(--primary-teal); font-weight: 700; font-size: 0.85rem; text-decoration: none;">View Order</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div style="text-align: center; padding: 50px 0;">
                <i class="fa-solid fa-shopping-cart" style="font-size: 3rem; color: #edf2f7; margin-bottom: 15px; display: block;"></i>
                <p style="color: var(--text-muted); font-weight: 500;">This customer hasn't placed any orders yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
