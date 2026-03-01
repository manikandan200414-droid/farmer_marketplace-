@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #94a3b8, #64748b);">
    <div class="welcome-text">
        <h1>{{ $page }}</h1>
        <p>This module is currently under development.</p>
    </div>
</div>

<div class="data-card" style="text-align: center; padding: 60px;">
    <i class="fa-solid fa-screwdriver-wrench" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 25px;"></i>
    <h2 style="font-weight: 800; color: #475569;">Comming Soon</h2>
    <p style="color: #64748b; max-width: 400px; margin: 0 auto;">
        We are working hard to bring the <strong>{{ $page }}</strong> module to your dashboard. Stay tuned for updates!
    </p>
    <a href="{{ route('admin.dashboard') }}" style="display: inline-block; margin-top: 30px; text-decoration: none; color: #3b82f6; font-weight: 700;">
        <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
    </a>
</div>
@endsection
