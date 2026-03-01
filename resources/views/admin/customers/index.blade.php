@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #4fd1c5, #319795); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>{{ $title }}</h1>
        <p>Monitor buyer activity, order history, and manage platform access.</p>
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
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Customer</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Contact info</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Total Spent</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Status</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 15px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: #e6fffa; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #319795;">
                            {{ substr($customer->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 700;">{{ $customer->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">Joined {{ $customer->created_at->format('M Y') }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding: 15px;">
                    <div style="font-size: 0.9rem;">{{ $customer->email }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $customer->phone }}</div>
                </td>
                <td style="padding: 15px; font-weight: 700; color: var(--text-dark);">
                    ${{ number_format($customer->total_spent, 2) }}
                </td>
                <td style="padding: 15px;">
                    @php
                        $isBlocked = $customer->status == 'blocked';
                        $bg = $isBlocked ? '#fff5f5' : '#f0fff4';
                        $color = $isBlocked ? '#e53e3e' : '#38a169';
                        $label = $isBlocked ? 'Blocked' : 'Active';
                    @endphp
                    <span style="font-size: 0.75rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: {{ $bg }}; color: {{ $color }}; text-transform: uppercase;">
                        {{ $label }}
                    </span>
                </td>
                <td style="padding: 15px; text-align: right;">
                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                        <a href="{{ route('admin.customer.show', $customer->id) }}" style="padding: 8px 15px; background: white; border: 1px solid #e2e8f0; border-radius: 10px; color: var(--text-dark); text-decoration: none; font-weight: 700; font-size: 0.85rem;">
                            View Profile
                        </a>
                        <a href="{{ route('admin.customer.edit', $customer->id) }}" style="padding: 8px; background: #f7fafc; border-radius: 8px; color: #4a5568;">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 60px; text-align: center;">
                    <div style="font-size: 3rem; color: #cbd5e0; margin-bottom: 20px;">
                        <i class="fa-solid fa-users-slash"></i>
                    </div>
                    <h3 style="margin: 0; color: #4a5568;">No customers found</h3>
                    <p style="color: #718096; margin-top: 5px;">{{ $status ? 'No users matching the status "'.ucfirst($status).'"' : 'Your customer directory is currently empty.' }}</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
