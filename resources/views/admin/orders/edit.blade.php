@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #ed8936, #dd6b20); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>Order #{{ $order->order_number }}</h1>
        <p>Manage shipment status for <strong>{{ $order->customer->name }}</strong>.</p>
    </div>
</div>

<div class="form-container" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" style="background: white; padding: 40px; border-radius: 24px; box-shadow: var(--shadow-pill); border: 1px solid var(--border-soft);">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 25px;">
            <div style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 5px;">Order Total</div>
            <div style="font-size: 2rem; font-weight: 900; color: var(--text-dark);">${{ number_format($order->total_price, 2) }}</div>
        </div>

        <div class="form-group">
            <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 12px;">Marketplace Shipment Status</label>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach(['pending', 'processing', 'dispatched', 'delivered'] as $status)
                <label style="display: flex; align-items: center; gap: 12px; padding: 15px; border: 1px solid #e2e8f0; border-radius: 12px; cursor: pointer; transition: 0.2s; @if($order->status == $status) border-color: #ed8936; background: #fffaf0; @endif">
                    <input type="radio" name="status" value="{{ $status }}" {{ $order->status == $status ? 'checked' : '' }} style="accent-color: #ed8936; width: 18px; height: 18px;">
                    <span style="font-weight: 700; text-transform: uppercase; font-size: 0.85rem; color: #2d3748;">{{ $status }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div style="margin-top: 35px; display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('admin.orders') }}" style="padding: 12px 25px; border-radius: 10px; text-decoration: none; color: #718096; font-weight: 700;">Cancel</a>
            <button type="submit" style="background: #dd6b20; color: white; padding: 12px 35px; border-radius: 10px; border: none; font-weight: 800; cursor: pointer;">Update Status</button>
        </div>
    </form>
</div>
@endsection
