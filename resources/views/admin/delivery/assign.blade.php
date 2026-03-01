@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
    <a href="{{ route('admin.orders.show', $order->id) }}" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Assign Delivery Partner</h1>
</div>

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start;">
    <div style="background: white; border-radius: 24px; padding: 35px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
        <h3 style="margin: 0 0 25px; font-weight: 800;">Available Partners</h3>
        
        <form action="{{ route('admin.delivery.assign', $order->id) }}" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 15px;">
                @forelse($partners as $partner)
                <label style="display: flex; align-items: center; gap: 20px; padding: 20px; border: 1px solid #edf2f7; border-radius: 15px; cursor: pointer; transition: all 0.2s; background: #fdfdfd;">
                    <input type="radio" name="delivery_partner_id" value="{{ $partner->id }}" required style="width: 20px; height: 20px; accent-color: var(--primary-teal);">
                    <div style="display: flex; align-items: center; gap: 15px; flex: 1;">
                        <div style="width: 45px; height: 45px; background: #e6fffa; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #319795; font-size: 1.1rem;">
                            <i class="fa-solid fa-motorcycle"></i>
                        </div>
                        <div>
                            <div style="font-weight: 800; color: var(--text-dark);">{{ $partner->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $partner->vehicle_type }} • {{ $partner->phone }}</div>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.7rem; font-weight: 800; padding: 4px 10px; border-radius: 20px; background: #f0fff4; color: #38a169; text-transform: uppercase;">Active</span>
                    </div>
                </label>
                @empty
                <div style="text-align: center; padding: 40px; border: 2px dashed #edf2f7; border-radius: 20px;">
                    <p style="color: var(--text-muted); font-weight: 600;">No active partners available.</p>
                    <a href="{{ route('admin.delivery', 'partners') }}" style="color: var(--primary-teal); font-weight: 800; text-decoration: none;">Register a partner first</a>
                </div>
                @endforelse
            </div>

            @if($partners->isNotEmpty())
            <button type="submit" style="margin-top: 30px; width: 100%; padding: 18px; background: var(--primary-teal); color: white; border: none; border-radius: 15px; font-weight: 800; font-size: 1.1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 10px 15px -3px rgba(49, 151, 149, 0.3);">
                <i class="fa-solid fa-truck-dispatch"></i> Assign and Notify Partner
            </button>
            @endif
        </form>
    </div>

    <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
        <h4 style="margin: 0 0 15px; font-weight: 800;">Order Summary</h4>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <div style="padding: 15px; background: #f7fafc; border-radius: 12px;">
                <div style="font-size: 0.75rem; color: #a0aec0; font-weight: 800; text-transform: uppercase;">Order Number</div>
                <div style="font-weight: 800; font-size: 1.1rem; color: var(--text-dark);">#{{ $order->order_number }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #a0aec0; font-weight: 800; text-transform: uppercase;">Customer</div>
                <div style="font-weight: 700;">{{ $order->customer->name }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #a0aec0; font-weight: 800; text-transform: uppercase;">Delivery Address</div>
                <div style="font-size: 0.9rem; line-height: 1.4; font-weight: 600;">{{ $order->customer->address }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
