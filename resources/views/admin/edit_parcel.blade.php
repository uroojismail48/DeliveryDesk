@extends('layouts.admin')
 
@section('title', 'Edit Parcel')
 
@push('styles')
<style>
    .page-heading { display:flex; align-items:center; gap:10px; margin-bottom:22px; }
    .page-heading-icon {
        width:36px; height:36px; background:rgba(249,115,22,0.12);
        border:1px solid rgba(249,115,22,0.22); border-radius:9px;
        display:flex; align-items:center; justify-content:center;
        color:#f97316; font-size:17px; flex-shrink:0;
    }
    .page-heading h5 { font-family:'Syne',sans-serif; font-size:16px; font-weight:700; color:#f0f0f0; margin:0; }
    .page-heading-sub { font-size:12px; color:#555; margin-top:2px; }
 
    /* Info panel */
    .info-grid {
        display:grid; grid-template-columns:1fr 1fr;
        gap:10px; margin-bottom:18px;
    }
    @media(max-width:600px){ .info-grid { grid-template-columns:1fr; } }
    .info-card {
        background:#161616; border:1px solid rgba(255,255,255,0.06);
        border-radius:12px; padding:14px 16px;
    }
    .info-card-label { font-size:10px; color:#555; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:5px; }
    .info-card-val { font-size:13px; color:#f0f0f0; font-weight:500; }
    .info-card-val.orange { color:#f97316; font-family:'Syne',sans-serif; font-weight:600; }
 
    /* Form panel */
    .form-panel {
        background:#161616; border:1px solid rgba(255,255,255,0.06);
        border-radius:16px; overflow:hidden; max-width:560px;
    }
    .form-panel-head {
        padding:13px 20px; border-bottom:1px solid rgba(255,255,255,0.06);
        display:flex; align-items:center; gap:10px;
    }
    .form-panel-head-icon {
        width:30px; height:30px; border-radius:8px;
        display:flex; align-items:center; justify-content:center;
        font-size:14px; background:rgba(249,115,22,0.1);
        color:#f97316; border:1px solid rgba(249,115,22,0.2);
    }
    .form-panel-title { font-family:'Syne',sans-serif; font-size:13px; font-weight:600; color:#f0f0f0; margin:0; }
    .form-panel-body { padding:20px; }
 
    .field-group { margin-bottom:16px; }
    .field-label {
        display:block; font-size:11px; font-weight:500; color:#555;
        text-transform:uppercase; letter-spacing:0.5px; margin-bottom:7px;
    }
    .field-select {
        width:100%; background:#1a1a1a;
        border:1px solid rgba(255,255,255,0.08); border-radius:8px;
        padding:10px 13px; color:#f0f0f0;
        font-family:'DM Sans',sans-serif; font-size:13.5px;
        transition:border-color .2s, box-shadow .2s;
        outline:none; appearance:none;
    }
    .field-select:focus {
        border-color:rgba(249,115,22,0.5);
        box-shadow:0 0 0 3px rgba(249,115,22,0.08);
    }
    .field-select-wrap { position:relative; }
    .field-select-wrap::after {
        content:'\F282'; font-family:'bootstrap-icons';
        position:absolute; right:13px; top:50%;
        transform:translateY(-50%); color:#555;
        pointer-events:none; font-size:13px;
    }
    .field-select option { background:#1a1a1a; color:#f0f0f0; }
 
    /* Status preview badge */
    .status-preview {
        display:inline-flex; align-items:center; gap:6px;
        font-size:11px; font-weight:500; border-radius:20px;
        padding:4px 12px; margin-top:8px;
        transition:all .2s;
    }
    .sp-pending   { color:#f59e0b; background:rgba(245,158,11,0.1);  border:1px solid rgba(245,158,11,0.2); }
    .sp-transit   { color:#60a5fa; background:rgba(96,165,250,0.1);  border:1px solid rgba(96,165,250,0.2); }
    .sp-out       { color:#c084fc; background:rgba(192,132,252,0.1); border:1px solid rgba(192,132,252,0.2); }
    .sp-delivered { color:#4ade80; background:rgba(74,222,128,0.1);  border:1px solid rgba(74,222,128,0.2); }
    .sp-cancelled { color:#f87171; background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.2); }
 
    .form-actions { display:flex; gap:10px; margin-top:22px; }
    .btn-update {
        background:#f97316; color:#fff; border:none; border-radius:8px;
        padding:10px 24px; font-size:13px; font-weight:500;
        font-family:'DM Sans',sans-serif; cursor:pointer;
        display:inline-flex; align-items:center; gap:7px;
        transition:background .2s, transform .15s;
    }
    .btn-update:hover { background:#ea580c; transform:translateY(-1px); }
    .btn-cancel {
        background:#1a1a1a; border:1px solid rgba(255,255,255,0.09);
        color:#888; border-radius:8px; padding:10px 20px; font-size:13px;
        font-family:'DM Sans',sans-serif; cursor:pointer; text-decoration:none;
        display:inline-flex; align-items:center; gap:7px;
        transition:border-color .2s, color .2s;
    }
    .btn-cancel:hover { border-color:rgba(255,255,255,0.18); color:#f0f0f0; }
</style>
@endpush
 
@section('content')
 
<div class="page-heading">
    <div class="page-heading-icon"><i class="bi bi-box-seam"></i></div>
    <div>
        <h5>Edit Parcel</h5>
        <div class="page-heading-sub">Update status for tracking ID: {{ $parcel->tracking_id }}</div>
    </div>
</div>
 
{{-- Parcel Info --}}
<div class="info-grid" style="max-width:560px">
    <div class="info-card">
        <div class="info-card-label">Tracking ID</div>
        <div class="info-card-val orange">{{ $parcel->tracking_id }}</div>
    </div>
    <div class="info-card">
        <div class="info-card-label">Total Charge</div>
        <div class="info-card-val">Rs. {{ number_format($parcel->total_charge, 0) }}</div>
    </div>
    <div class="info-card">
        <div class="info-card-label">Sender</div>
        <div class="info-card-val">{{ $parcel->sender_name }}</div>
    </div>
    <div class="info-card">
        <div class="info-card-label">Receiver</div>
        <div class="info-card-val">{{ $parcel->receiver_name }}</div>
    </div>
    <div class="info-card" style="grid-column:1/-1">
        <div class="info-card-label">Route</div>
        <div class="info-card-val">{{ $parcel->pickup_city }} &rarr; {{ $parcel->delivery_city }}</div>
    </div>
</div>
 
{{-- Update Status Form --}}
<div class="form-panel">
    <div class="form-panel-head">
        <div class="form-panel-head-icon"><i class="bi bi-arrow-repeat"></i></div>
        <div class="form-panel-title">Update Parcel Status</div>
    </div>
    <div class="form-panel-body">
        <form action="{{ route('admin.parcels.update', $parcel->id) }}" method="POST">
            @csrf
            @method('PUT')
 
            <div class="field-group">
                <label class="field-label">Current Status</label>
                <div class="field-select-wrap">
                    <select name="status" class="field-select" id="statusSelect" onchange="updatePreview(this.value)">
                        <option value="pending"          {{ $parcel->status == 'pending'          ? 'selected' : '' }}>Pending</option>
                        <option value="in_transit"       {{ $parcel->status == 'in_transit'       ? 'selected' : '' }}>In Transit</option>
                        <option value="out_for_delivery" {{ $parcel->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                        <option value="delivered"        {{ $parcel->status == 'delivered'        ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled"        {{ $parcel->status == 'cancelled'        ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div id="statusPreview" class="status-preview sp-{{ str_replace('_','-',$parcel->status) }}">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i>
                    <span id="statusText">{{ ucwords(str_replace('_',' ',$parcel->status)) }}</span>
                </div>
            </div>
 
            <div class="form-actions">
                <button type="submit" class="btn-update">
                    <i class="bi bi-check-lg"></i> Update Status
                </button>
<a href="{{ url('/admin/parcels') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
 
@endsection
 
@push('scripts')
<script>
const statusMap = {
    'pending':          { cls: 'sp-pending',   label: 'Pending' },
    'in_transit':       { cls: 'sp-transit',   label: 'In Transit' },
    'out_for_delivery': { cls: 'sp-out',       label: 'Out for Delivery' },
    'delivered':        { cls: 'sp-delivered', label: 'Delivered' },
    'cancelled':        { cls: 'sp-cancelled', label: 'Cancelled' },
};
 
function updatePreview(val) {
    const preview = document.getElementById('statusPreview');
    const text    = document.getElementById('statusText');
    const info    = statusMap[val] || { cls: 'sp-pending', label: val };
 
    preview.className = 'status-preview ' + info.cls;
    text.textContent  = info.label;
}
</script>
@endpush