@extends('layouts.farmer_admin')

@section('content')
<div class="welcome-banner" style="background: linear-gradient(135deg, #4fd1c5, #319795); margin-bottom: 25px;">
    <div class="welcome-text">
        <h1>Measurement Units</h1>
        <p>Define standard units of measure for your marketplace (Kg, Bundle, etc.)</p>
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
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Unit Name</th>
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Short Code</th>
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase;">Status</th>
                    <th style="padding: 15px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($units as $unit)
                <tr style="border-bottom: 1px solid #f7fafc;">
                    <td style="padding: 15px; font-weight: 700; color: var(--text-dark);">{{ $unit->name }}</td>
                    <td style="padding: 15px;">
                        <span style="font-weight: 800; color: #319795; padding: 4px 10px; background: #e6fffa; border-radius: 8px;">{{ $unit->short_code }}</span>
                    </td>
                    <td style="padding: 15px;">
                        <span style="font-size: 0.75rem; font-weight: 800; padding: 5px 12px; border-radius: 20px; background: {{ $unit->status == 'active' ? '#f0fff4' : '#fff5f5' }}; color: {{ $unit->status == 'active' ? '#38a169' : '#e53e3e' }};">
                            {{ strtoupper($unit->status) }}
                        </span>
                    </td>
                    <td style="padding: 15px; text-align: right;">
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <button onclick="editUnit({{ $unit->id }}, '{{ $unit->name }}', '{{ $unit->short_code }}', '{{ $unit->status }}')" style="padding: 8px; background: #f7fafc; border-radius: 8px; border: none; color: #4a5568; cursor: pointer;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form action="{{ route('admin.units.destroy', $unit->id) }}" method="POST" onsubmit="return confirm('Delete this unit?')">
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
        <h3 id="form-title" style="margin-top: 0; font-weight: 800;">Add New Unit</h3>
        <form id="unit-form" action="{{ route('admin.units.store') }}" method="POST">
            @csrf
            <div id="method-container"></div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px;">Unit Name</label>
                <input type="text" name="name" id="name" required placeholder="e.g. Kilogram" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px;">Short Code</label>
                <input type="text" name="short_code" id="short_code" required placeholder="e.g. KG" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px;">Status</label>
                <select name="status" id="status" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px;">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" style="width: 100%; padding: 12px; background: var(--primary-teal); color: white; border: none; border-radius: 12px; font-weight: 800; cursor: pointer;">Save Unit</button>
            <button type="button" id="cancel-btn" onclick="resetForm()" style="width: 100%; margin-top: 10px; padding: 12px; background: transparent; color: #718096; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 700; cursor: pointer; display: none;">Cancel Edit</button>
        </form>
    </div>
</div>

<script>
    function editUnit(id, name, code, status) {
        document.getElementById('form-title').innerText = 'Edit Unit';
        document.getElementById('unit-form').action = '/admin/units/' + id;
        document.getElementById('method-container').innerHTML = '@method("PUT")';
        document.getElementById('name').value = name;
        document.getElementById('short_code').value = code;
        document.getElementById('status').value = status;
        document.getElementById('cancel-btn').style.display = 'block';
    }

    function resetForm() {
        document.getElementById('form-title').innerText = 'Add New Unit';
        document.getElementById('unit-form').action = "{{ route('admin.units.store') }}";
        document.getElementById('method-container').innerHTML = '';
        document.getElementById('name').value = '';
        document.getElementById('short_code').value = '';
        document.getElementById('status').value = 'active';
        document.getElementById('cancel-btn').style.display = 'none';
    }
</script>
@endsection
