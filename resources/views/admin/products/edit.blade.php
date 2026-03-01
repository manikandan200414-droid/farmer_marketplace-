@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
    <a href="{{ route('admin.products') }}" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Edit Product</h1>
</div>

<div style="background: white; border-radius: 24px; padding: 40px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        @csrf
        @method('PUT')
        
        <div style="display: flex; flex-direction: column; gap: 25px;">
            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Name</label>
                <input type="text" name="name" value="{{ $product->name }}" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Price ($)</label>
                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Unit</label>
                    <select name="unit_id" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; background: white;">
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ $product->unit_id == $unit->id ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->short_code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Stock Quantity</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none;">
                </div>
                <div>
                    <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; background: white;">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Status (Moderation)</label>
                <select name="status" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; background: white;">
                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active (Visible on Store)</option>
                    <option value="pending" {{ $product->status == 'pending' ? 'selected' : '' }}>Pending (Needs Review)</option>
                    <option value="rejected" {{ $product->status == 'rejected' ? 'selected' : '' }}>Rejected (Hidden)</option>
                </select>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 25px;">
            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Description</label>
                <textarea name="description" rows="5" required style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; resize: none;">{{ $product->description }}</textarea>
            </div>

            <div class="form-group">
                <label style="display: block; font-weight: 700; color: var(--text-dark); margin-bottom: 10px;">Product Image</label>
                <div style="border: 2px dashed #e2e8f0; padding: 25px; border-radius: 12px; text-align: center;">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="Current Product Image" style="max-width: 150px; border-radius: 10px; margin-bottom: 15px; display: block; margin: 0 auto 15px;">
                    @endif
                    <input type="file" name="image" style="width: 100%; color: #718096; font-size: 0.9rem;">
                    <p style="font-size: 0.8rem; color: #a0aec0; margin-top: 10px;">Leave blank to keep current image. PNG, JPG max 2MB.</p>
                </div>
            </div>
            
            <button type="submit" style="margin-top: 20px; background: var(--primary-teal); color: white; padding: 16px; border-radius: 12px; border: none; font-weight: 800; font-size: 1rem; cursor: pointer; box-shadow: 0 10px 15px -3px rgba(79, 209, 197, 0.4);">
                Update Marketplace Product
            </button>
        </div>
    </form>
</div>
@endsection
