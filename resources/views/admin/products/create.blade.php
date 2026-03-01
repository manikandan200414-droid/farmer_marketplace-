@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
    <a href="{{ route('admin.products') }}" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Add New Product</h1>
</div>

<div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        @csrf
        <div style="display: flex; flex-direction: column; gap: 25px;">
            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Name</label>
                <input type="text" name="name" placeholder="e.g. Organic Red Fuji Apples" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: border 0.3s ease;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Price ($)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required style="width: 100%; padding: 14px 18px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Unit</label>
                    <select name="unit_id" required style="width: 100%; padding: 14px 18px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; background: white;">
                        <option value="">Select Unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->short_code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Initial Stock Quantity</label>
                    <input type="number" name="stock" placeholder="0" required style="width: 100%; padding: 14px 18px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 14px 18px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; background: white;">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 25px;">
            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Description</label>
                <textarea name="description" rows="5" required placeholder="Describe the quality and source of your product..." style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; resize: none;"></textarea>
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Image</label>
                <div style="border: 2px dashed #e2e8f0; padding: 30px; border-radius: 12px; text-align: center;">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2rem; color: #cbd5e0; margin-bottom: 10px;"></i>
                    <input type="file" name="image" style="width: 100%; color: #718096; font-size: 0.9rem;">
                    <p style="font-size: 0.8rem; color: #a0aec0; margin-top: 10px;">PNG, JPG max 2MB</p>
                </div>
            </div>
            
            <button type="submit" style="margin-top: 20px; background: var(--primary-teal); color: white; padding: 16px; border-radius: 12px; border: none; font-weight: 800; font-size: 1rem; cursor: pointer; box-shadow: 0 10px 15px -3px rgba(79, 209, 197, 0.4);">
                List Product in Marketplace
            </button>
        </div>
    </form>
</div>
@endsection
