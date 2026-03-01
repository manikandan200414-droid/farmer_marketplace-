@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #4fd1c5, #38b2ac); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>{{ $title }}</h1>
        <p>Manage and verify producers in the {{ strtolower($title) }} category.</p>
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
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Farmer</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Contact</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Status</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Joined</th>
                <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($farmers as $farmer)
            <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 15px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: #edf2f7; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--primary-teal);">
                            {{ substr($farmer->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 700;">{{ $farmer->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">ID: #FMR-{{ 1000 + $farmer->id }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding: 15px;">
                    <div style="font-size: 0.9rem;">{{ $farmer->email }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $farmer->phone }}</div>
                </td>
                <td style="padding: 15px;">
                    @php
                        $color = match($farmer->status) {
                            'approved' => ['bg' => '#f0fff4', 'text' => '#38a169'],
                            'pending' => ['bg' => '#fffaf0', 'text' => '#dd6b20'],
                            'blocked', 'rejected' => ['bg' => '#fff5f5', 'text' => '#e53e3e'],
                            default => ['bg' => '#f7fafc', 'text' => '#4a5568']
                        };
                    @endphp
                    <span style="font-size: 0.75rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: {{ $color['bg'] }}; color: {{ $color['text'] }}; text-transform: uppercase;">
                        {{ $farmer->status }}
                    </span>
                </td>
                <td style="padding: 15px; font-size: 0.9rem; color: var(--text-muted);">
                    {{ $farmer->created_at->format('M d, Y') }}
                </td>
                <td style="padding: 15px; text-align: right;">
                    <a href="{{ route('admin.farmers.show', $farmer->id) }}" style="display: inline-block; padding: 8px 18px; background: white; border: 1px solid #e2e8f0; border-radius: 10px; color: var(--text-dark); text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.2s;">
                        Manage
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 60px; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-user-slash" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.2;"></i>
                    <p>No farmers found in this category.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
