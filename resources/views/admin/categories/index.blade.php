@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #4fd1c5, #319795); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>Product Categories</h1>
        <p>Organize your marketplace products into meaningful groups.</p>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 25px;">
    <div style="background: white; border-radius: 24px; padding: 30px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #f7fafc;">
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Icon</th>
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Category Name</th>
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Products</th>
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr style="border-bottom: 1px solid #f7fafc;">
                    <td style="padding: 15px;">
                        <div style="width: 40px; height: 40px; background: #ebf8ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #3182ce;">
                            <i class="fa-solid {{ $category->icon }}"></i>
                        </div>
                    </td>
                    <td style="padding: 15px; font-weight: 700; color: var(--text-dark);">{{ $category->name }}</td>
                    <td style="padding: 15px;">
                        <span style="font-size: 0.85rem; font-weight: 600; color: #718096;">{{ $category->products_count }} items</span>
                    </td>
                    <td style="padding: 15px; text-align: right;">
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <button onclick="editCategory({{ $category->id }}, '{{ $category->name }}', '{{ $category->icon }}')" style="padding: 8px; background: #f7fafc; border-radius: 8px; border: none; color: #4a5568; cursor: pointer;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="padding: 8px; background: #fff5f5; border-radius: 8px; border: none; color: #e53e3e; cursor: pointer;">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="background: white; border-radius: 24px; padding: 25px; border: 1px solid var(--border-soft); box-shadow: var(--shadow-pill); height: fit-content;">
        <h3 id="form-title" style="margin-top: 0; font-weight: 800;">Add New Category</h3>
        <form id="category-form" action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div id="method-container"></div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px;">Category Name</label>
                <input type="text" name="name" id="name" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px;">FontAwesome Icon Class</label>
                <input type="text" name="icon" id="icon" required placeholder="fa-leaf" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px;">
                <small style="color: #a0aec0; margin-top: 5px; display: block;">e.g., fa-leaf, fa-apple-whole, fa-carrot</small>
            </div>
            <button type="submit" style="width: 100%; padding: 12px; background: var(--primary-teal); color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer;">Save Category</button>
            <button type="button" id="cancel-btn" onclick="resetForm()" style="width: 100%; margin-top: 10px; padding: 12px; background: transparent; color: #718096; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 700; cursor: pointer; display: none;">Cancel Edit</button>
        </form>
    </div>
</div>

<script>
    function editCategory(id, name, icon) {
        document.getElementById('form-title').innerText = 'Edit Category';
        document.getElementById('category-form').action = '/admin/categories/' + id;
        document.getElementById('method-container').innerHTML = '@method("PUT")';
        document.getElementById('name').value = name;
        document.getElementById('icon').value = icon;
        document.getElementById('cancel-btn').style.display = 'block';
    }

    function resetForm() {
        document.getElementById('form-title').innerText = 'Add New Category';
        document.getElementById('category-form').action = "{{ route('admin.categories.store') }}";
        document.getElementById('method-container').innerHTML = '';
        document.getElementById('name').value = '';
        document.getElementById('icon').value = '';
        document.getElementById('cancel-btn').style.display = 'none';
    }
</script>
@endsection
