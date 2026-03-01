@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('admin.orders', $order->status) }}" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Order #{{ $order->order_number }}</h1>
    </div>
    
    <div style="display: flex; gap: 12px; align-items: center;">
        <span style="font-size: 0.85rem; font-weight: 700; color: #718096; margin-right: 10px;">Change Status:</span>
        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: flex; gap: 10px;">
            @csrf
            <select name="status" style="padding: 10px 15px; border-radius: 12px; border: 1px solid var(--border-soft); outline: none; font-weight: 700; background: white;">
                <option value="new" {{ $order->status == 'new' ? 'selected' : '' }}>New</option>
                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" style="padding: 10px 20px; background: var(--primary-teal); color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer;">Update Status</button>
        </form>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 600;">
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start;">
    <div style="display: flex; flex-direction: column; gap: 30px;">
        <!-- Order Items -->
        <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h3 style="margin: 0 0 20px; font-weight: 800; border-bottom: 2px solid #f7fafc; padding-bottom: 15px;">Order Items</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #f7fafc;">
                        <th style="padding: 12px 0; color: #a0aec0; font-size: 0.75rem; text-transform: uppercase;">Product</th>
                        <th style="padding: 12px 0; color: #a0aec0; font-size: 0.75rem; text-transform: uppercase;">Price</th>
                        <th style="padding: 12px 0; color: #a0aec0; font-size: 0.75rem; text-transform: uppercase; text-align: center;">Qty</th>
                        <th style="padding: 12px 0; color: #a0aec0; font-size: 0.75rem; text-transform: uppercase; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr style="border-bottom: 1px solid #f7fafc;">
                        <td style="padding: 20px 0;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 50px; height: 50px; background: #f7fafc; border-radius: 12px; background-image: url('{{ $item->product->image ? asset($item->product->image) : 'https://placehold.co/100x100?text='.$item->product->name }}'); background-size: cover; background-position: center; border: 1px solid #edf2f7;"></div>
                                <div>
                                    <div style="font-weight: 800; color: var(--text-dark);">{{ $item->product->name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--primary-teal); font-weight: 700; text-transform: uppercase;">{{ $item->product->category->name ?? 'Market item' }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 20px 0; font-weight: 700; color: var(--text-dark);">${{ number_format($item->price, 2) }}</td>
                        <td style="padding: 20px 0; font-weight: 700; color: var(--text-dark); text-align: center;">{{ $item->quantity }}</td>
                        <td style="padding: 20px 0; font-weight: 800; color: var(--text-dark); text-align: right;">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="margin-top: 30px; padding: 20px; background: #f7fafc; border-radius: 20px; display: flex; justify-content: flex-end;">
                <div style="text-align: right;">
                    <div style="font-size: 0.9rem; color: #718096; font-weight: 600; margin-bottom: 5px;">Grand Total</div>
                    <div style="font-size: 2rem; font-weight: 900; color: var(--text-dark);">${{ number_format($order->total_price, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 30px;">
        <!-- Customer Info -->
        <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="width: 50px; height: 50px; background: #edf2f7; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: var(--primary-teal); font-size: 1.25rem;">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <h4 style="margin: 0; font-weight: 800; font-size: 1.1rem;">Customer Details</h4>
                    <p style="margin: 0; font-size: 0.85rem; color: #718096; font-weight: 500;">Buyer Profile</p>
                </div>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div>
                    <div style="font-size: 0.75rem; font-weight: 700; color: #a0aec0; text-transform: uppercase;">Full Name</div>
                    <div style="font-weight: 800; color: var(--text-dark);">{{ $order->customer->name }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; font-weight: 700; color: #a0aec0; text-transform: uppercase;">Email Address</div>
                    <div style="font-weight: 800; color: var(--text-dark);">{{ $order->customer->email }}</div>
                </div>
                <div>
                    <div style="font-size: 0.75rem; font-weight: 700; color: #a0aec0; text-transform: uppercase;">Phone</div>
                    <div style="font-weight: 800; color: var(--text-dark);">{{ $order->customer->phone ?? 'Not provided' }}</div>
                </div>
            </div>
            
            <a href="{{ route('admin.customer.show', $order->customer_id) }}" style="display: block; width: 100%; margin-top: 25px; padding: 12px; background: #f7fafc; border-radius: 12px; border: 1px solid #edf2f7; color: var(--text-dark); text-align: center; text-decoration: none; font-weight: 800; font-size: 0.9rem;">
                View Profile History
            </a>
        </div>

        <!-- Order Info -->
        <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h4 style="margin: 0 0 15px; font-weight: 800;">Order Info</h4>
            <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.9rem; border-bottom: 2px solid #f7fafc; padding-bottom: 20px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #718096; font-weight: 500;">Placed On</span>
                    <span style="font-weight: 700; color: var(--text-dark);">{{ $order->created_at->format('M d, Y H:i') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #718096; font-weight: 500;">Method</span>
                    <span style="font-weight: 700; color: var(--text-dark);">Market Checkout</span>
                </div>
            </div>

            <h4 style="margin: 0 0 15px; font-weight: 800; font-size: 0.9rem; color: #718096; text-transform: uppercase;">Logistics</h4>
            @if($order->delivery_partner_id)
                <div style="padding: 15px; background: #ebf8ff; border-radius: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 35px; height: 35px; background: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #3182ce;">
                            <i class="fa-solid fa-truck"></i>
                        </div>
                        <div>
                            <div style="font-weight: 800; color: #2b6cb0; font-size: 0.85rem;">{{ $order->deliveryPartner->name }}</div>
                            <div style="font-size: 0.75rem; color: #4299e1; font-weight: 700;">{{ strtoupper($order->delivery_status) }}</div>
                        </div>
                    </div>
                    <form action="{{ route('admin.delivery.order.status', $order->id) }}" method="POST" style="margin-top: 15px; display: flex; gap: 5px;">
                        @csrf
                        <select name="delivery_status" style="flex: 1; padding: 8px; border-radius: 8px; border: 1px solid #bee3f8; font-size: 0.75rem; font-weight: 700; outline: none; background: white;">
                            <option value="assigned" {{ $order->delivery_status == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_transit" {{ $order->delivery_status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                            <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="delayed" {{ $order->delivery_status == 'delayed' ? 'selected' : '' }}>Delayed</option>
                        </select>
                        <button type="submit" style="padding: 8px; background: #3182ce; color: white; border: none; border-radius: 8px; cursor: pointer;"><i class="fa-solid fa-check"></i></button>
                    </form>
                </div>
            @elseif($order->status == 'processing' || $order->status == 'new')
                <div style="padding: 20px; border: 2px dashed #edf2f7; border-radius: 15px; text-align: center;">
                    <p style="margin: 0 0 15px; font-size: 0.8rem; color: #718096; font-weight: 600;">No partner assigned</p>
                    <a href="{{ route('admin.delivery.assign.view', $order->id) }}" style="display: block; width: 100%; padding: 10px; background: var(--primary-teal); color: white; border-radius: 10px; text-decoration: none; font-weight: 800; font-size: 0.85rem;">Assign Partner</a>
                </div>
            @else
                <div style="font-size: 0.8rem; color: #a0aec0; font-style: italic;">Logistics not available for this status</div>
            @endif
        </div>
    </div>
</div>
@endsection
