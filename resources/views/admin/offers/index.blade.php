@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #f56565, #e53e3e); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>Promotional Offers</h1>
        <p>Active discounts and seasonal farm promotions for your buyers.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
    @foreach($offers as $offer)
    <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -10px; right: -10px; width: 80px; height: 80px; background: #fff5f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; transform: rotate(15deg);">
            <i class="fa-solid fa-percent" style="font-size: 1.5rem; color: #e53e3e; opacity: 0.2;"></i>
        </div>
        <div style="font-size: 0.75rem; font-weight: 800; color: #e53e3e; text-transform: uppercase; margin-bottom: 10px;">{{ $offer->status }}</div>
        <h3 style="font-size: 1.2rem; font-weight: 800; margin: 0 0 15px; color: var(--text-dark);">{{ $offer->title }}</h3>
        <div style="font-size: 2.5rem; font-weight: 900; color: #2d3748; margin-bottom: 20px;">
            {{ number_format($offer->discount_percentage, 0) }}% <span style="font-size: 1rem; color: var(--text-muted); font-weight: 600;">OFF</span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: var(--text-muted);">
            <i class="fa-regular fa-calendar-check"></i> 
            Expires: {{ \Carbon\Carbon::parse($offer->expiry_date)->format('M d, Y') }}
        </div>
    </div>
    @endforeach
</div>
@endsection
