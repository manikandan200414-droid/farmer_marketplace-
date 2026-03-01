@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
    <a href="javascript:history.back()" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Farmer Profile</h1>
</div>

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 25px;">
    <div style="display: flex; flex-direction: column; gap: 25px;">
        <!-- Profile Info Card -->
        <div style="background: white; border-radius: 24px; padding: 35px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <div style="display: flex; align-items: center; gap: 25px; margin-bottom: 35px;">
                <div style="width: 80px; height: 80px; background: #f0fff4; color: var(--primary-teal); border-radius: 25px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 900;">
                    {{ substr($farmer->name, 0, 1) }}
                </div>
                <div>
                    <h2 style="font-size: 1.8rem; font-weight: 800; margin: 0 0 5px;">{{ $farmer->name }}</h2>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 0.9rem; color: #38a169; font-weight: 800; text-transform: uppercase;">{{ $farmer->status }}</span>
                        <span style="color: #cbd5e0;">•</span>
                        <span style="font-size: 0.9rem; color: var(--text-muted); font-weight: 600;">Farmer ID: #FMR-{{ 1000 + $farmer->id }}</span>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">Contact Information</label>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                            <i class="fa-solid fa-envelope" style="color: var(--primary-teal); width: 20px;"></i>
                            {{ $farmer->email }}
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                            <i class="fa-solid fa-phone" style="color: var(--primary-teal); width: 20px;"></i>
                            {{ $farmer->phone }}
                        </div>
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">Farm Location</label>
                    <div style="display: flex; align-items: center; gap: 10px; font-weight: 600; line-height: 1.5;">
                        <i class="fa-solid fa-location-dot" style="color: #f56565; width: 20px;"></i>
                        {{ $farmer->address }}
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #f7fafc; margin: 30px 0;">

            <div>
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: #a0aec0; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Verification Documents</label>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                    <div style="padding: 20px; background: #f8fafc; border-radius: 15px; border: 1px solid #edf2f7; text-align: center;">
                        <i class="fa-solid fa-id-card" style="font-size: 1.5rem; color: #4a5568; margin-bottom: 10px; display: block;"></i>
                        <span style="font-size: 0.8rem; font-weight: 700;">Farmer ID Card</span>
                    </div>
                    <div style="padding: 20px; background: #f8fafc; border-radius: 15px; border: 1px solid #edf2f7; text-align: center;">
                        <i class="fa-solid fa-file-contract" style="font-size: 1.5rem; color: #4a5568; margin-bottom: 10px; display: block;"></i>
                        <span style="font-size: 0.8rem; font-weight: 700;">Land Registry</span>
                    </div>
                    <div style="padding: 20px; background: #f8fafc; border-radius: 15px; border: 1px solid #edf2f7; text-align: center;">
                        <i class="fa-solid fa-certificate" style="font-size: 1.5rem; color: #4a5568; margin-bottom: 10px; display: block;"></i>
                        <span style="font-size: 0.8rem; font-weight: 700;">Organic Cert</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Sidebar -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        @if($farmer->status == 'pending')
        <div style="background: #fffaf0; border-radius: 24px; padding: 25px; border: 1px solid #feebc8;">
            <h3 style="font-weight: 800; margin: 0 0 15px; color: #dd6b20;">Verify Farmer</h3>
            <form action="{{ route('admin.farmers.verify', $farmer->id) }}" method="POST">
                @csrf
                <textarea name="notes" placeholder="Verification notes (optional)..." style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #cbd5e0; background: white; margin-bottom: 15px; font-family: inherit; font-size: 0.85rem; height: 80px;"></textarea>
                <button type="submit" style="width: 100%; padding: 14px; background: #38a169; color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; border-bottom: 4px solid #2f855a;">Approve Farmer</button>
            </form>
            
            <form action="{{ route('admin.farmers.reject', $farmer->id) }}" method="POST" style="margin-top: 10px;" onsubmit="return confirm('Are you sure you want to reject this farmer?')">
                @csrf
                <button type="submit" style="width: 100%; padding: 12px; background: white; color: #e53e3e; border: 1px solid #feb2b2; border-radius: 12px; font-weight: 700; cursor: pointer;">Reject Application</button>
            </form>
        </div>
        @elseif($farmer->status == 'approved')
        <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h3 style="font-weight: 800; margin: 0 0 15px;">Account Control</h3>
            <div style="padding: 15px; background: #f0fff4; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #2f855a; font-weight: 700; font-size: 0.9rem;">
                <i class="fa-solid fa-circle-check"></i>
                Account is Active
            </div>
            <form action="{{ route('admin.farmers.block', $farmer->id) }}" method="POST" onsubmit="return confirm('Block this farmer? They will not be able to sell products.')">
                @csrf
                <button type="submit" style="width: 100%; padding: 14px; background: #e53e3e; color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; border-bottom: 4px solid #c53030;">Block / Suspend</button>
            </form>
        </div>
        @elseif($farmer->status == 'blocked' || $farmer->status == 'rejected')
        <div style="background: #fff5f5; border-radius: 24px; padding: 25px; border: 1px solid #fed7d7;">
            <h3 style="font-weight: 800; margin: 0 0 15px; color: #c53030;">Blocked Account</h3>
            <p style="font-size: 0.85rem; color: #9b2c2c; margin-bottom: 20px;">This producer is currently restricted from marketplace activities.</p>
            <form action="{{ route('admin.farmers.unblock', $farmer->id) }}" method="POST">
                @csrf
                <button type="submit" style="width: 100%; padding: 14px; background: #4fd1c5; color: #0d4a44; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; border-bottom: 4px solid #38b2ac;">Unblock / Re-activate</button>
            </form>
        </div>
        @endif

        <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h3 style="font-weight: 800; margin: 0 0 15px; font-size: 1rem;">System Logs</h3>
            <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Registered:</span>
                    <span style="font-weight: 700;">{{ $farmer->created_at->format('d M Y') }}</span>
                </div>
                @if($farmer->verified_at)
                <div style="display: flex; justify-content: space-between;">
                    <span>Verified:</span>
                    <span style="font-weight: 700;">{{ $farmer->verified_at->format('d M Y') }}</span>
                </div>
                @endif
                <div style="display: flex; justify-content: space-between;">
                    <span>Total Sales:</span>
                    <span style="font-weight: 700; color: var(--text-dark);">${{ number_format($farmer->total_spent, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
