@extends('layouts.farmer_admin')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
    <div>
        <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Logistics Partners</h1>
        <p style="color: var(--text-muted); margin: 5px 0 0;">Manage your fleet of delivery personnel.</p>
    </div>
    <button onclick="document.getElementById('addPartnerModal').style.display='flex'" style="padding: 12px 25px; background: var(--primary-teal); color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-plus"></i> Add New Partner
    </button>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 600;">
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
    @foreach($partners as $partner)
    <div style="background: white; border-radius: 20px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); position: relative;">
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
            <div style="width: 50px; height: 50px; background: #e6fffa; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #319795; font-size: 1.2rem;">
                <i class="fa-solid fa-user-ninja"></i>
            </div>
            <div>
                <h4 style="margin: 0; font-weight: 800; font-size: 1.1rem;">{{ $partner->name }}</h4>
                <div style="font-size: 0.8rem; font-weight: 700; color: #a0aec0; text-transform: uppercase;">{{ $partner->vehicle_type ?? 'Standard' }}</div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <div style="font-size: 0.7rem; color: #a0aec0; font-weight: 800; text-transform: uppercase;">Phone</div>
                <div style="font-weight: 700; font-size: 0.9rem;">{{ $partner->phone }}</div>
            </div>
            <div>
                <div style="font-size: 0.7rem; color: #a0aec0; font-weight: 800; text-transform: uppercase;">License #</div>
                <div style="font-weight: 700; font-size: 0.9rem;">{{ $partner->vehicle_number ?? 'N/A' }}</div>
            </div>
        </div>

        <div style="padding-top: 15px; border-top: 1px solid #f7fafc; display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-muted);">
                Active Loads: <span style="color: var(--primary-teal);">{{ $partner->orders_count }}</span>
            </div>
            <span style="font-size: 0.65rem; font-weight: 800; padding: 4px 10px; border-radius: 20px; background: {{ $partner->status == 'active' ? '#f0fff4' : '#fff5f5' }}; color: {{ $partner->status == 'active' ? '#38a169' : '#e53e3e' }}; text-transform: uppercase;">
                {{ $partner->status }}
            </span>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal -->
<div id="addPartnerModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; width: 450px; border-radius: 24px; padding: 35px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h3 style="margin: 0; font-weight: 800; font-size: 1.4rem;">New Delivery Partner</h3>
            <button onclick="document.getElementById('addPartnerModal').style.display='none'" style="background: none; border: none; font-size: 1.5rem; color: #cbd5e0; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.delivery.partner.store') }}" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Full Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Phone Number</label>
                    <input type="text" name="phone" required style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Vehicle Type</label>
                        <select name="vehicle_type" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600; background: white;">
                            <option value="Bike">Bike</option>
                            <option value="Truck">Truck</option>
                            <option value="Van">Van</option>
                            <option value="Bicycle">Bicycle</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #4a5568; margin-bottom: 8px;">Vehicle Number</label>
                        <input type="text" name="vehicle_number" placeholder="ABC-1234" style="width: 100%; padding: 12px 15px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; font-weight: 600;">
                    </div>
                </div>
                <button type="submit" style="width: 100%; padding: 15px; background: var(--primary-teal); color: white; border: none; border-radius: 12px; font-weight: 800; font-size: 1rem; cursor: pointer; margin-top: 10px;">Register Partner</button>
            </div>
        </form>
    </div>
</div>
@endsection
