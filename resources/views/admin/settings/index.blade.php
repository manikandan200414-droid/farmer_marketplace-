@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #1a202c, #2d3748); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>Global Site Settings</h1>
        <p>Configure marketplace commissions, site branding, and maintenance status.</p>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        
        <!-- General Branding -->
        <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h3 style="margin: 0 0 25px; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-palette" style="color: var(--primary-teal);"></i> Branding & Identity
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Site Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Farmer Marketplace' }}" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                </div>
                
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Site Logo URL</label>
                    <input type="text" name="site_logo" value="{{ $settings['site_logo'] ?? '' }}" placeholder="https://example.com/logo.png" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                </div>
                
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'support@farmer.com' }}" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+1 234 567 890' }}" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                </div>
            </div>
        </div>

        <!-- Marketplace Logic -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
                <h3 style="margin: 0 0 25px; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-coins" style="color: #ecc94b;"></i> Marketplace Fees
                </h3>
                
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Commission Percentage (%)</label>
                    <div style="position: relative;">
                        <input type="number" step="0.01" name="commission_percentage" value="{{ $settings['commission_percentage'] ?? '10.00' }}" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                        <span style="position: absolute; right: 15px; top: 12px; color: #a0aec0; font-weight: 800;">%</span>
                    </div>
                    <p style="font-size: 0.75rem; color: #718096; margin-top: 8px;">This percentage will be deducted from every sale made on the platform.</p>
                </div>
            </div>

            <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
                <h3 style="margin: 0 0 25px; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-power-off" style="color: #e53e3e;"></i> System Control
                </h3>
                
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px; background: #fff5f5; border-radius: 15px; border: 1px solid #feb2b2;">
                    <div>
                        <div style="font-weight: 800; color: #c53030;">Maintenance Mode</div>
                        <div style="font-size: 0.75rem; color: #f56565;">Take the marketplace offline for updates.</div>
                    </div>
                    <div>
                        <input type="hidden" name="maintenance_mode" value="0">
                        <label class="switch" style="position: relative; display: inline-block; width: 50px; height: 26px;">
                            <input type="checkbox" name="maintenance_mode" value="1" {{ ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }} style="opacity: 0; width: 0; height: 0;">
                            <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e0; transition: .4s; border-radius: 34px;"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 40px; display: flex; justify-content: flex-end;">
        <button type="submit" style="padding: 15px 40px; background: var(--primary-teal); color: white; border: none; border-radius: 15px; font-weight: 800; font-size: 1.1rem; cursor: pointer; box-shadow: 0 10px 15px -3px rgba(49, 151, 149, 0.3); display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-cloud-arrow-up"></i> Save Configuration
        </button>
    </div>
</form>

<style>
    .switch input:checked + span {
        background-color: #e53e3e;
    }
    .switch span:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    .switch input:checked + span:before {
        transform: translateX(24px);
    }
</style>
@endsection
