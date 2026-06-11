
 
@php $b = $branch ?? null; @endphp
 
<style>
.dd-label { font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-2);display:block;margin-bottom:7px; }
.dd-input { width:100%;background:var(--bg-input);border:1px solid var(--border);color:#fff;border-radius:9px;padding:11px 14px;font-size:0.9rem;font-family:'DM Sans',sans-serif;transition:border-color .2s; }
.dd-input:focus { outline:none;border-color:var(--orange); }
.dd-input::placeholder { color:var(--text-3); }
.dd-error { font-size:0.78rem;color:#f87171;margin-top:4px; }
select.dd-input option { background:var(--bg-card); }
</style>
 
<div class="row g-3">
    <div class="col-md-6">
        <label class="dd-label">Branch Code *</label>
        <input type="text" name="branch_code" class="dd-input"
               placeholder="e.g. DD-KHI-001"
               value="{{ old('branch_code', $b?->branch_code) }}" required>
        @error('branch_code') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="dd-label">Branch Name *</label>
        <input type="text" name="name" class="dd-input"
               placeholder="e.g. Karachi South Branch"
               value="{{ old('name', $b?->name) }}" required>
        @error('name') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="dd-label">City *</label>
        <select name="city" class="dd-input" required>
            <option value="">Select City</option>
            @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Faisalabad','Multan','Peshawar','Quetta','Hyderabad','Sialkot','Gujranwala','Abbottabad'] as $city)
            <option value="{{ $city }}" {{ old('city', $b?->city) == $city ? 'selected' : '' }}>{{ $city }}</option>
            @endforeach
        </select>
        @error('city') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="dd-label">Phone *</label>
        <input type="text" name="phone" class="dd-input"
               placeholder="+92-21-0000000"
               value="{{ old('phone', $b?->phone) }}" required>
        @error('phone') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="dd-label">Address</label>
        <input type="text" name="address" class="dd-input"
               placeholder="Street address"
               value="{{ old('address', $b?->address) }}">
        @error('address') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="dd-label">Email</label>
        <input type="email" name="email" class="dd-input"
               placeholder="branch@deliverydesk.pk"
               value="{{ old('email', $b?->email) }}">
        @error('email') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="dd-label">Branch Manager</label>
        <input type="text" name="manager" class="dd-input"
               placeholder="Manager name"
               value="{{ old('manager', $b?->manager) }}">
        @error('manager') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="dd-label">Status *</label>
        <select name="status" class="dd-input" required>
            <option value="active"   {{ old('status', $b?->status ?? 'active') == 'active'   ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $b?->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status') <div class="dd-error">{{ $message }}</div> @enderror
    </div>
</div>