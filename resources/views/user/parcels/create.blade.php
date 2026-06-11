@extends('layouts.user')
 
@section('title', 'Book a Parcel')
 
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.parcels.index') }}">My Parcels</a></li>
    <li class="breadcrumb-item active">Book Parcel</li>
@endsection
 
@push('styles')
<style>

    .page-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
    }
    .page-heading-icon {
        width: 36px; height: 36px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.22);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        color: #f97316;
        font-size: 17px;
        flex-shrink: 0;
    }
    .page-heading h5 {
        font-family: 'Syne', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #f0f0f0;
        margin: 0;
    }
 
   
    .bk-panel {
        background: #161616;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
    }
    .bk-panel-head {
        padding: 13px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .bk-panel-head-icon {
        width: 30px; height: 30px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .icon-blue   { background: rgba(96,165,250,0.1);  color: #60a5fa; border: 1px solid rgba(96,165,250,0.2); }
    .icon-green  { background: rgba(74,222,128,0.1);  color: #4ade80; border: 1px solid rgba(74,222,128,0.2); }
    .icon-amber  { background: rgba(251,191,36,0.1);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
    .icon-orange { background: rgba(249,115,22,0.1);  color: #f97316; border: 1px solid rgba(249,115,22,0.2); }
 
    .bk-panel-title {
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #f0f0f0;
        margin: 0;
    }
    .bk-panel-body { padding: 18px; }
 
   
    .field-group { margin-bottom: 15px; }
    .field-group:last-child { margin-bottom: 0; }
 
    .field-label {
        display: block;
        font-size: 11px;
        font-weight: 500;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 7px;
    }
    .field-label .req { color: #f87171; margin-left: 2px; }
 
    .field-input,
    .field-select,
    .field-textarea {
        width: 100%;
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 8px;
        padding: 10px 13px;
        color: #f0f0f0;
        font-family: 'DM Sans', sans-serif;
        font-size: 13.5px;
        transition: border-color .2s, box-shadow .2s;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
    }
    .field-input:focus,
    .field-select:focus,
    .field-textarea:focus {
        border-color: rgba(249,115,22,0.5);
        box-shadow: 0 0 0 3px rgba(249,115,22,0.08);
    }
    .field-input::placeholder,
    .field-textarea::placeholder { color: #3a3a3a; }
    .field-textarea { resize: vertical; min-height: 88px; }
 
    /* Select arrow */
    .field-select-wrap { position: relative; }
    .field-select-wrap::after {
        content: '\F282';
        font-family: 'bootstrap-icons';
        position: absolute;
        right: 13px; top: 50%;
        transform: translateY(-50%);
        color: #555;
        pointer-events: none;
        font-size: 13px;
    }
    .field-select option { background: #1a1a1a; color: #f0f0f0; }
 
  
    .field-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .field-row-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 10px;
    }
 
    .type-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 15px;
    }
    .type-radio { display: none; }
    .type-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 12px 8px;
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 10px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        text-align: center;
    }
    .type-label i { font-size: 20px; color: #555; transition: color .2s; }
    .type-label span { font-size: 12px; color: #666; transition: color .2s; }
    .type-label:hover { border-color: rgba(255,255,255,0.14); background: #1e1e1e; }
    .type-radio:checked + .type-label {
        border-color: rgba(249,115,22,0.45);
        background: rgba(249,115,22,0.06);
    }
    .type-radio:checked + .type-label i  { color: #f97316; }
    .type-radio:checked + .type-label span { color: #f0f0f0; }
 
  
    .delivery-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 8px;
        margin-bottom: 15px;
    }
    .dt-radio { display: none; }
    .dt-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 12px 6px;
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 10px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        text-align: center;
    }
    .dt-label .dt-icon { font-size: 20px; }
    .dt-label .dt-name { font-size: 12px; color: #888; font-weight: 500; transition: color .2s; }
    .dt-label .dt-eta  { font-size: 10px; color: #444; transition: color .2s; }
    .dt-label:hover { border-color: rgba(255,255,255,0.14); background: #1e1e1e; }
    .dt-radio:checked + .dt-label {
        border-color: rgba(249,115,22,0.45);
        background: rgba(249,115,22,0.06);
    }
    .dt-radio:checked + .dt-label .dt-name { color: #f97316; }
    .dt-radio:checked + .dt-label .dt-eta  { color: #888; }
 
   
    .pm-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .pm-radio { display: none; }
    .pm-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 14px 10px;
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 10px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        text-align: center;
    }
    .pm-label i    { font-size: 20px; color: #555; transition: color .2s; }
    .pm-label span { font-size: 12px; color: #666; transition: color .2s; }
    .pm-label:hover { border-color: rgba(255,255,255,0.14); background: #1e1e1e; }
    .pm-radio:checked + .pm-label {
        border-color: rgba(249,115,22,0.45);
        background: rgba(249,115,22,0.06);
    }
    .pm-radio:checked + .pm-label i    { color: #f97316; }
    .pm-radio:checked + .pm-label span { color: #f0f0f0; }
 
 
    .fragile-check {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        background: rgba(248,113,113,0.05);
        border: 1px solid rgba(248,113,113,0.12);
        border-radius: 9px;
        cursor: pointer;
        margin-top: 14px;
    }
    .fragile-check input[type="checkbox"] {
        width: 16px; height: 16px;
        accent-color: #f97316;
        cursor: pointer;
        flex-shrink: 0;
    }
    .fragile-check label {
        font-size: 12px;
        color: #888;
        cursor: pointer;
        margin: 0;
        line-height: 1.4;
    }
    .fragile-check label i { color: #f87171; }
 
    
    .charges-box {
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 16px;
    }
    .charge-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        color: #666;
        padding: 5px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }
    .charge-row:last-of-type { border-bottom: none; }
    .charge-row .charge-val { color: #888; font-family: 'Syne', sans-serif; }
    .charge-divider { border: none; border-top: 1px solid rgba(255,255,255,0.08); margin: 8px 0; }
    .charge-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 4px;
    }
    .charge-total-label { font-size: 13px; font-weight: 500; color: #f0f0f0; }
    .charge-total-val {
        font-family: 'Syne', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: #f97316;
    }
    .charges-note { font-size: 11px; color: #444; margin-top: 8px; }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 6px;
    }
    .btn-cancel {
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.09);
        color: #888;
        border-radius: 8px;
        padding: 10px 22px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 7px;
        transition: border-color .2s, color .2s;
    }
    .btn-cancel:hover { border-color: rgba(255,255,255,0.18); color: #f0f0f0; }
    .btn-confirm {
        background: #f97316;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 10px 28px;
        font-size: 13px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        display: inline-flex; align-items: center; gap: 7px;
        transition: background .2s, transform .15s;
    }
    .btn-confirm:hover { background: #ea580c; transform: translateY(-1px); }
    .btn-confirm:active { transform: scale(0.98); }
 

    .field-error { font-size: 11px; color: #f87171; margin-top: 5px; }
</style>
@endpush
 
@section('content')
 
<div class="page-heading">
    <div class="page-heading-icon"><i class="bi bi-plus-circle"></i></div>
    <h5>Book a New Parcel</h5>
</div>
 
<form action="{{ route('user.parcels.store') }}" method="POST" id="bookingForm">
@csrf
 
<div class="row g-3">
 
    <div class="col-md-6">
        <div class="bk-panel">
            <div class="bk-panel-head">
                <div class="bk-panel-head-icon icon-blue"><i class="bi bi-person-fill"></i></div>
                <div class="bk-panel-title">Sender Details</div>
            </div>
            <div class="bk-panel-body">
                <div class="field-group">
                    <label class="field-label">Sender Name <span class="req">*</span></label>
                    <input type="text" name="sender_name" class="field-input"
                           value="{{ old('sender_name', auth()->user()->name) }}" required>
                    @error('sender_name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Sender Phone <span class="req">*</span></label>
                    <input type="text" name="sender_phone" class="field-input"
                           value="{{ old('sender_phone', auth()->user()->phone) }}" placeholder="+92 xxx xxxxxxx" required>
                    @error('sender_phone')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Pickup City <span class="req">*</span></label>
                    <div class="field-select-wrap">
                        <select name="pickup_city" id="pickupCity" class="field-select" required>
                            <option value="">Select City</option>
                            @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Faisalabad','Multan','Peshawar','Quetta','Hyderabad','Sialkot'] as $city)
                                <option value="{{ $city }}" {{ old('pickup_city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('pickup_city')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Pickup Address <span class="req">*</span></label>
                    <textarea name="pickup_address" class="field-textarea" required>{{ old('pickup_address') }}</textarea>
                    @error('pickup_address')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
 
    
    <div class="col-md-6">
        <div class="bk-panel">
            <div class="bk-panel-head">
                <div class="bk-panel-head-icon icon-green"><i class="bi bi-person"></i></div>
                <div class="bk-panel-title">Receiver Details</div>
            </div>
            <div class="bk-panel-body">
                <div class="field-group">
                    <label class="field-label">Receiver Name <span class="req">*</span></label>
                    <input type="text" name="receiver_name" class="field-input"
                           value="{{ old('receiver_name') }}" required>
                    @error('receiver_name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Receiver Phone <span class="req">*</span></label>
                    <input type="text" name="receiver_phone" class="field-input"
                           value="{{ old('receiver_phone') }}" placeholder="+92 xxx xxxxxxx" required>
                    @error('receiver_phone')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Delivery City <span class="req">*</span></label>
                    <div class="field-select-wrap">
                        <select name="delivery_city" id="deliveryCity" class="field-select" required>
                            <option value="">Select City</option>
                            @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Faisalabad','Multan','Peshawar','Quetta','Hyderabad','Sialkot'] as $city)
                                <option value="{{ $city }}" {{ old('delivery_city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('delivery_city')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="field-group">
                    <label class="field-label">Delivery Address <span class="req">*</span></label>
                    <textarea name="delivery_address" class="field-textarea" required>{{ old('delivery_address') }}</textarea>
                    @error('delivery_address')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
 
    
    <div class="col-md-6">
        <div class="bk-panel">
            <div class="bk-panel-head">
                <div class="bk-panel-head-icon icon-amber"><i class="bi bi-box2"></i></div>
                <div class="bk-panel-title">Parcel Details</div>
            </div>
            <div class="bk-panel-body">
 
                <label class="field-label">Parcel Type <span class="req">*</span></label>
                <div class="type-grid">
                    @foreach([
                        ['document',    'bi-file-earmark-text', 'Document'],
                        ['electronics', 'bi-phone',             'Electronics'],
                        ['clothes',     'bi-bag',               'Clothes'],
                        ['fragile',     'bi-exclamation-triangle','Fragile'],
                    ] as [$val, $icon, $label])
                    <div>
                        <input type="radio" name="parcel_type" id="type_{{ $val }}"
                               value="{{ $val }}" class="type-radio"
                               {{ old('parcel_type', 'document') == $val ? 'checked' : '' }} required>
                        <label for="type_{{ $val }}" class="type-label">
                            <i class="bi {{ $icon }}"></i>
                            <span>{{ $label }}</span>
                        </label>
                    </div>
                    @endforeach
                </div>
 
                <div class="field-row-2" style="margin-bottom:15px">
                    <div class="field-group" style="margin-bottom:0">
                        <label class="field-label">Weight (KG) <span class="req">*</span></label>
                        <input type="number" name="weight" id="weight" class="field-input"
                               step="0.1" min="0.1" value="{{ old('weight') }}" placeholder="0.0" required>
                        @error('weight')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field-group" style="margin-bottom:0">
                        <label class="field-label">Description</label>
                        <input type="text" name="description" class="field-input"
                               placeholder="Optional" value="{{ old('description') }}">
                    </div>
                </div>
 
                <label class="field-label">Dimensions (cm) <span style="color:#333;font-size:10px;text-transform:none;letter-spacing:0">— Optional</span></label>
                <div class="field-row-3">
                    <input type="number" name="length" class="field-input" placeholder="Length" step="0.1" value="{{ old('length') }}">
                    <input type="number" name="width"  class="field-input" placeholder="Width"  step="0.1" value="{{ old('width') }}">
                    <input type="number" name="height" class="field-input" placeholder="Height" step="0.1" value="{{ old('height') }}">
                </div>
 
                <div class="fragile-check">
                    <input type="checkbox" name="is_fragile" id="is_fragile" value="1"
                           {{ old('is_fragile') ? 'checked' : '' }}>
                    <label for="is_fragile">
                        <i class="bi bi-exclamation-triangle"></i>
                        Handle with care — Fragile item (extra Rs. 100 surcharge)
                    </label>
                </div>
 
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="bk-panel">
            <div class="bk-panel-head">
                <div class="bk-panel-head-icon icon-orange"><i class="bi bi-truck"></i></div>
                <div class="bk-panel-title">Delivery Type & Payment</div>
            </div>
            <div class="bk-panel-body">
 
                <label class="field-label">Delivery Type <span class="req">*</span></label>
                <div class="delivery-grid">
                    @foreach([
                        ['normal',   '3–5 Days',  'bi-truck'],
                        ['express',  '1–2 Days',  'bi-lightning'],
                        ['same_day', 'Same Day',  'bi-fire'],
                    ] as [$val, $eta, $icon])
                    <div>
                        <input type="radio" name="delivery_type" id="dt_{{ $val }}"
                               value="{{ $val }}" class="dt-radio delivery-type-radio"
                               {{ old('delivery_type', 'normal') == $val ? 'checked' : '' }} required>
                        <label for="dt_{{ $val }}" class="dt-label">
                            <i class="bi {{ $icon }} dt-icon"></i>
                            <span class="dt-name">{{ ucfirst(str_replace('_', ' ', $val)) }}</span>
                            <span class="dt-eta">{{ $eta }}</span>
                        </label>
                    </div>
                    @endforeach
                </div>
 
            
                <div class="charges-box" id="chargesBox">
                    <div class="charge-row">
                        <span>Base Charge</span>
                        <span class="charge-val" id="base_charge">Rs. —</span>
                    </div>
                    <div class="charge-row">
                        <span>Weight Charge</span>
                        <span class="charge-val" id="weight_charge">Rs. —</span>
                    </div>
                    <div class="charge-row">
                        <span>Surcharge</span>
                        <span class="charge-val" id="type_surcharge">Rs. —</span>
                    </div>
                    <hr class="charge-divider">
                    <div class="charge-total-row">
                        <span class="charge-total-label">Total</span>
                        <span class="charge-total-val" id="total_charge">Rs. —</span>
                    </div>
                    <div class="charges-note" id="chargesNote">Fill city, weight & delivery type to calculate.</div>
                </div>
 
                
                <label class="field-label">Payment Method <span class="req">*</span></label>
                <div class="pm-grid">
                    <div>
                        <input type="radio" name="payment_method" id="pm_cod" value="cod"
                               class="pm-radio" {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }} required>
                        <label for="pm_cod" class="pm-label">
                            <i class="bi bi-cash-stack"></i>
                            <span>Cash on Delivery</span>
                        </label>
                    </div>
                    <div>
                        <input type="radio" name="payment_method" id="pm_online" value="online"
                               class="pm-radio" {{ old('payment_method') == 'online' ? 'checked' : '' }} required>
                        <label for="pm_online" class="pm-label">
                            <i class="bi bi-credit-card"></i>
                            <span>Pay Online</span>
                        </label>
                    </div>
                </div>
 
            </div>
        </div>
    </div>
 

    <div class="col-12">
        <div class="form-actions">
            <a href="{{ route('user.parcels.index') }}" class="btn-cancel">
                <i class="bi bi-x-lg"></i> Cancel
            </a>
            <button type="submit" class="btn-confirm">
                <i class="bi bi-check-lg"></i> Confirm Booking
            </button>
        </div>
    </div>
 
</div>
</form>
 
@endsection
 
@push('scripts')
<script>
const calcEndpoint = "{{ route('user.calculate.charges') }}";
const csrfToken    = document.querySelector('meta[name="csrf-token"]').content;
 
function calculateCharges() {
    const fromCity  = document.getElementById('pickupCity').value;
    const toCity    = document.getElementById('deliveryCity').value;
    const weight    = document.getElementById('weight').value;
    const delivType = document.querySelector('input[name="delivery_type"]:checked')?.value;
    const isFragile = document.getElementById('is_fragile').checked ? 1 : 0;
 
    if (!fromCity || !toCity || !weight || !delivType) {
        document.getElementById('chargesNote').textContent = 'Fill city, weight & delivery type to calculate.';
        return;
    }
 
    document.getElementById('chargesNote').textContent = 'Calculating...';
 
    fetch(calcEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ from_city: fromCity, to_city: toCity, delivery_type: delivType, weight, is_fragile: isFragile })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('base_charge').textContent    = 'Rs. ' + data.base_charge;
        document.getElementById('weight_charge').textContent  = 'Rs. ' + data.weight_charge;
        document.getElementById('type_surcharge').textContent = 'Rs. ' + data.type_surcharge;
        document.getElementById('total_charge').textContent   = 'Rs. ' + data.total_charge;
        document.getElementById('chargesNote').textContent    = '';
    })
    .catch(() => {
        document.getElementById('chargesNote').textContent = 'Could not calculate. Try again.';
    });
}
 
['pickupCity', 'deliveryCity', 'weight'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', calculateCharges);
    document.getElementById(id)?.addEventListener('input',  calculateCharges);
});
document.querySelectorAll('.delivery-type-radio').forEach(r => r.addEventListener('change', calculateCharges));
document.getElementById('is_fragile').addEventListener('change', calculateCharges);
</script>
@endpush