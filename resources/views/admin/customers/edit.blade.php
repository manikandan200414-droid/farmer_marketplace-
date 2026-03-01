@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #4299e1, #3182ce); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>Edit Farmer Profile</h1>
        <p>Update information for <strong>{{ $customer->name }}</strong>.</p>
    </div>
</div>

<div class="form-container" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('admin.customer.update', $customer->id) }}" method="POST" style="background: white; padding: 40px; border-radius: 24px; box-shadow: var(--shadow-pill); border: 1px solid var(--border-soft);">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Full Name</label>
                <input type="text" name="name" value="{{ $customer->name }}" required style="width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Email Address</label>
                <input type="email" name="email" value="{{ $customer->email }}" required style="width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none;">
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Phone Number</label>
                <input type="text" name="phone" value="{{ $customer->phone }}" style="width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none;">
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">Physical Address</label>
                <textarea name="address" rows="3" style="width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; font-family: inherit;">{{ $customer->address }}</textarea>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 10px;">
            <a href="{{ route('admin.customer') }}" style="padding: 12px 25px; border-radius: 10px; text-decoration: none; color: #718096; font-weight: 700;">Cancel</a>
            <button type="submit" style="background: #3182ce; color: white; padding: 12px 35px; border-radius: 10px; border: none; font-weight: 800; cursor: pointer;">Save Changes</button>
        </div>
    </form>
</div>
@endsection
