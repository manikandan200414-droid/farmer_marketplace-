@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #319795, #2c7a7b); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>{{ $title }}</h1>
        <p>Monitor real-time logistics and dispatch operations.</p>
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
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Destination</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Partner</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Progress</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Action</th>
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
                    <div style="font-weight: 700;">{{ $order->customer->name }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $order->customer->address }}</div>
                </td>
                <td style="padding: 15px;">
                    @if($order->deliveryPartner)
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; background: #ebf8ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #3182ce; font-weight: 800; font-size: 0.75rem;">
                                <i class="fa-solid fa-user-ninja"></i>
                            </div>
                            <div>
                                <div style="font-weight: 700; font-size: 0.9rem;">{{ $order->deliveryPartner->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $order->deliveryPartner->phone }}</div>
                            </div>
                        </div>
                    @else
                        <span style="color: #cbd5e0; font-style: italic; font-size: 0.85rem;">None assigned</span>
                    @endif
                </td>
                <td style="padding: 15px;">
                    @php
                        $statusColors = [
                            'pending' => ['bg' => '#f7fafc', 'color' => '#a0aec0'],
                            'assigned' => ['bg' => '#ebf8ff', 'color' => '#3182ce'],
                            'in_transit' => ['bg' => '#fefcbf', 'color' => '#b7791f'],
                            'delivered' => ['bg' => '#f0fff4', 'color' => '#38a169'],
                            'delayed' => ['bg' => '#fff5f5', 'color' => '#e53e3e'],
                        ];
                        $colors = $statusColors[$order->delivery_status] ?? $statusColors['pending'];
                    @endphp
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 0.7rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: {{ $colors['bg'] }}; color: {{ $colors['color'] }}; text-transform: uppercase;">
                            {{ str_replace('_', ' ', $order->delivery_status) }}
                        </span>
                    </div>
                </td>
                <td style="padding: 15px; text-align: right;">
                    <form action="{{ route('admin.delivery.order.status', $order->id) }}" method="POST" style="display: flex; gap: 5px; justify-content: flex-end;">
                        @csrf
                        <select name="status" onchange="this.form.submit()" style="padding: 5px 10px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.8rem; font-weight: 600; outline: none; background: #f7fafc;">
                            <option value="assigned" {{ $order->delivery_status == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_transit" {{ $order->delivery_status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                            <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="delayed" {{ $order->delivery_status == 'delayed' ? 'selected' : '' }}>Delayed</option>
                        </select>
                        <input type="hidden" name="delivery_status" id="status_val_{{ $order->id }}">
                    </form>
                    <script>
                        document.querySelectorAll('select[name="status"]').forEach(select => {
                            select.addEventListener('change', function() {
                                this.nextElementSibling.value = this.value;
                            });
                            // Set initial hidden value
                            select.nextElementSibling.value = select.value;
                        });
                    </script>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 60px; text-align: center;">
                    <div style="font-size: 3rem; color: #cbd5e0; margin-bottom: 20px;">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <h3 style="margin: 0; color: #4a5568;">No active deliveries</h3>
                    <p style="color: #718096; margin-top: 5px;">{{ $type == 'delayed' ? 'Great! No orders are currently delayed.' : 'Dispatch some orders to start tracking.' }}</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
