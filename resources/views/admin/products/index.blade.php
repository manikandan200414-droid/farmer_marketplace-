@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, var(--primary-teal), #38b2ac); margin-bottom: 25px; padding: 40px; border-radius: 24px; color: white; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-weight: 800; font-size: 2.2rem; margin: 0;">{{ $title ?? 'Store Products' }}</h1>
        <p style="margin: 5px 0 0; opacity: 0.9; font-weight: 500;">Manage your marketplace inventory, moderation, and pricing.</p>
    </div>
    <div style="display: flex; gap: 15px;">
        <a href="{{ route('admin.products.create') }}" style="background: white; color: var(--primary-teal); border: none; padding: 12px 24px; border-radius: 12px; font-weight: 800; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); text-decoration: none;">
            <i class="fa-solid fa-plus"></i> Add Product
        </a>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px;">
    @forelse($products as $product)
    <div class="product-card" style="background: white; border-radius: 24px; padding: 20px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative;">
        <!-- Status Badge -->
        <div style="position: absolute; top: 15px; right: 15px; z-index: 10;">
            <span style="font-size: 0.65rem; font-weight: 800; padding: 4px 10px; border-radius: 20px; background: {{ $product->status == 'active' ? '#f0fff4' : ($product->status == 'pending' ? '#fffaf0' : '#fff5f5') }}; color: {{ $product->status == 'active' ? '#38a169' : ($product->status == 'pending' ? '#d69e2e' : '#e53e3e') }}; text-transform: uppercase; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                {{ $product->status }}
            </span>
        </div>

        <a href="{{ route('admin.products.show', $product->id) }}" style="text-decoration: none; display: block; margin-bottom: 20px;">
            <div class="product-image" style="width: 100%; height: 210px; background: #f7fafc; border-radius: 18px; background-image: url('{{ $product->image ? asset($product->image) : 'https://placehold.co/400x300?text='.$product->name }}'); background-size: cover; background-position: center; border: 1px solid #edf2f7;"></div>
        </a>
        
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
            <span style="font-size: 0.75rem; font-weight: 800; color: var(--primary-teal); text-transform: uppercase; letter-spacing: 0.5px;">{{ $product->category->name ?? 'Uncategorized' }}</span>
            <div style="text-align: right;">
                <div style="font-weight: 800; color: var(--text-dark); font-size: 1.2rem;">${{ number_format($product->price, 2) }}</div>
                <div style="font-size: 0.75rem; color: #a0aec0; font-weight: 700; text-transform: uppercase;">Per {{ $product->unit->short_code ?? 'Unit' }}</div>
            </div>
        </div>

        <a href="{{ route('admin.products.show', $product->id) }}" style="text-decoration: none; display: block; margin-bottom: 15px;">
            <h3 style="margin: 0; font-weight: 800; color: var(--text-dark); font-size: 1.15rem; line-height: 1.3;">{{ $product->name }}</h3>
        </a>

        @if($product->status == 'pending')
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
            <form action="{{ route('admin.products.approve', $product->id) }}" method="POST">
                @csrf
                <button type="submit" style="width: 100%; padding: 8px; background: #38a169; color: white; border: none; border-radius: 10px; font-weight: 800; font-size: 0.8rem; cursor: pointer;">APPROVE</button>
            </form>
            <form action="{{ route('admin.products.reject', $product->id) }}" method="POST">
                @csrf
                <button type="submit" style="width: 100%; padding: 8px; background: #e53e3e; color: white; border: none; border-radius: 10px; font-weight: 800; font-size: 0.8rem; cursor: pointer;">REJECT</button>
            </form>
        </div>
        @endif
        
        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid #f7fafc;">
            <div style="font-size: 0.85rem; color: #718096; font-weight: 600;">
                <i class="fa-solid fa-layer-group" style="margin-right: 5px; opacity: 0.5;"></i> {{ $product->stock }} in stock
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('admin.products.edit', $product->id) }}" style="padding: 10px 18px; background: #f7fafc; color: var(--text-dark); border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 0.85rem; border: 1px solid #edf2f7; display: flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-gear"></i> Manage
                </a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Archive this product?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding: 10px; border: none; background: #fff5f5; color: #e53e3e; border-radius: 12px; cursor: pointer;"><i class="fa-solid fa-trash-can"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column: 1 / -1; background: white; border-radius: 24px; padding: 100px 30px; text-align: center; border: 2px dashed #edf2f7; box-shadow: var(--shadow-pill);">
        <div style="width: 80px; height: 80px; background: #f7fafc; border-radius: 25px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <i class="fa-solid fa-boxes-packing" style="font-size: 2.5rem; color: #cbd5e0;"></i>
        </div>
        <h2 style="font-weight: 800; color: var(--text-dark); margin-bottom: 10px;">No products found</h2>
        <p style="color: var(--text-muted); font-weight: 500; max-width: 400px; margin: 0 auto 25px;">Start listing your marketplace items to see them here. You can manage inventory, pricing, and units.</p>
        <a href="{{ route('admin.products.create') }}" style="display: inline-block; background: var(--primary-teal); color: white; padding: 14px 30px; border-radius: 14px; font-weight: 800; text-decoration: none; box-shadow: 0 10px 15px -3px rgba(79, 209, 197, 0.4);">+ Add First Product</a>
    </div>
    @endforelse
</div>
@endsection
