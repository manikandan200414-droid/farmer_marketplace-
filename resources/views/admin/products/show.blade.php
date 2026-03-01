@extends('layouts.farmer_admin')

@section('content')
<div style="margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
    <div style="display: flex; align-items: center; gap: 15px;">
        <a href="{{ url()->previous() }}" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--text-dark); border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); text-decoration: none;">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 style="font-weight: 800; font-size: 1.8rem; margin: 0;">Product Details</h1>
    </div>
    
    <div style="display: flex; gap: 12px;">
        @if($product->status == 'pending')
            <form action="{{ route('admin.products.approve', $product->id) }}" method="POST">
                @csrf
                <button type="submit" style="padding: 12px 25px; background: #38a169; color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(56, 161, 105, 0.2);">
                    <i class="fa-solid fa-check"></i> Approve Product
                </button>
            </form>
            <form action="{{ route('admin.products.reject', $product->id) }}" method="POST">
                @csrf
                <button type="submit" style="padding: 12px 25px; background: #e53e3e; color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(229, 62, 62, 0.2);">
                    <i class="fa-solid fa-xmark"></i> Reject Product
                </button>
            </form>
        @endif
        <a href="{{ route('admin.products.edit', $product->id) }}" style="padding: 12px 25px; background: white; color: var(--text-dark); border: 1px solid var(--border-soft); border-radius: 12px; font-weight: 800; text-decoration: none; display: flex; align-items: center; gap: 8px; box-shadow: var(--shadow-pill);">
            <i class="fa-solid fa-pen-to-square"></i> Edit Details
        </a>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 600;">
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 450px 1fr; gap: 30px; align-items: start;">
    <!-- Product Image & Quick Info -->
    <div style="display: flex; flex-direction: column; gap: 25px;">
        <div style="background: white; border-radius: 32px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <div style="width: 100%; height: 400px; background: #f7fafc; border-radius: 20px; background-image: url('{{ $product->image ? asset($product->image) : 'https://placehold.co/600x600?text='.$product->name }}'); background-size: cover; background-position: center; border: 1px solid #edf2f7; margin-bottom: 20px;"></div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <span style="font-size: 0.85rem; font-weight: 800; color: var(--primary-teal); text-transform: uppercase;">{{ $product->category->name ?? 'Uncategorized' }}</span>
                <span style="font-size: 0.75rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: {{ $product->status == 'active' ? '#f0fff4' : ($product->status == 'pending' ? '#fffaf0' : '#fff5f5') }}; color: {{ $product->status == 'active' ? '#38a169' : ($product->status == 'pending' ? '#d69e2e' : '#e53e3e') }}; text-transform: uppercase;">
                    {{ $product->status }}
                </span>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div style="background: #f7fafc; padding: 15px; border-radius: 15px; text-align: center;">
                    <div style="font-size: 0.7rem; font-weight: 700; color: #a0aec0; text-transform: uppercase; margin-bottom: 5px;">Price</div>
                    <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-dark);">${{ number_format($product->price, 2) }}</div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: #718096; margin-top: 2px;">PER {{ $product->unit->short_code ?? 'UNIT' }}</div>
                </div>
                <div style="background: #f7fafc; padding: 15px; border-radius: 15px; text-align: center;">
                    <div style="font-size: 0.7rem; font-weight: 700; color: #a0aec0; text-transform: uppercase; margin-bottom: 5px;">Available</div>
                    <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-dark);">{{ $product->stock }}</div>
                    <div style="font-size: 0.65rem; font-weight: 700; color: #718096; margin-top: 2px;">{{ $product->unit->name ?? 'Items' }}</div>
                </div>
            </div>
        </div>
        
        <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h3 style="margin: 0 0 15px; font-weight: 800; font-size: 1.1rem;">Listing Statistics</h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                    <span style="color: #718096; font-weight: 500;">Created At</span>
                    <span style="font-weight: 700; color: var(--text-dark);">{{ $product->created_at->format('M d, Y') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                    <span style="color: #718096; font-weight: 500;">Last Updated</span>
                    <span style="font-weight: 700; color: var(--text-dark);">{{ $product->updated_at->diffForHumans() }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                    <span style="color: #718096; font-weight: 500;">Slug</span>
                    <span style="font-family: monospace; font-size: 0.8rem; background: #edf2f7; padding: 2px 6px; border-radius: 4px;">{{ $product->slug }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div style="display: flex; flex-direction: column; gap: 25px;">
        <div style="background: white; border-radius: 32px; padding: 40px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
            <h2 style="font-weight: 800; font-size: 2.2rem; margin: 0 0 10px; color: var(--text-dark);">{{ $product->name }}</h2>
            <div style="width: 50px; height: 4px; background: var(--primary-teal); border-radius: 10px; margin-bottom: 25px;"></div>
            
            <h4 style="font-weight: 800; color: var(--text-dark); margin: 0 0 15px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">Product Description</h4>
            <div style="font-size: 1.1rem; line-height: 1.7; color: #4a5568; margin-bottom: 40px;">
                {!! nl2br(e($product->description)) !!}
            </div>
            
            <div style="background: #ebf8ff; border-radius: 20px; padding: 25px; border: 1px solid #bee3f8; display: flex; align-items: center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #3182ce; font-size: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; font-weight: 700; color: #2b6cb0; text-transform: uppercase;">Seller Information</div>
                    <div style="font-size: 1.1rem; font-weight: 800; color: #2c5282;">Local Farmer Marketplace</div>
                    <div style="font-size: 0.85rem; color: #4a5568;">Verified Marketplace Listing</div>
                </div>
            </div>
        </div>

        @if($product->status == 'pending')
        <div style="background: #fffaf0; border-radius: 24px; padding: 30px; border: 1px solid #feebc8;">
            <div style="display: flex; gap: 20px;">
                <div style="width: 50px; height: 50px; background: #fbd38d; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #975a16; font-size: 1.25rem;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 5px; font-weight: 800; color: #9c4221;">Awaiting Moderation</h4>
                    <p style="margin: 0; color: #c05621; font-size: 0.95rem; line-height: 1.5;">This product is currently in the moderation queue. Review the content, images, and description above to ensure it meets marketplace standards before approving.</p>
                </div>
            </div>
        </div>
        @endif
        
        <div style="background: #fff5f5; border-radius: 24px; padding: 25px; border: 1px solid #feb2b2;">
            <h4 style="margin: 0 0 10px; color: #c53030; font-weight: 800;">Danger Zone</h4>
            <p style="font-size: 0.9rem; color: #9b2c2c; margin-bottom: 20px;">If this product is fraudulent, low quality, or "fake", you can remove it permanently from the marketplace.</p>
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('ARE YOU SURE? This will permanently delete the product and its images.')">
                @csrf @method('DELETE')
                <button type="submit" style="background: #e53e3e; color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 800; cursor: pointer; transition: background 0.2s;">
                    <i class="fa-solid fa-trash-can" style="margin-right: 8px;"></i> Remove Fake Product
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
