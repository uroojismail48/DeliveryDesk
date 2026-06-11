@extends('layouts.admin')

@section('title', 'Parcel Management')

@push('styles')
<style>
    .page-heading {
        display: flex; align-items: center;
        justify-content: space-between;
        margin-bottom: 22px; flex-wrap: wrap; gap: 12px;
    }
    .page-heading-left { display: flex; align-items: center; gap: 10px; }
    .page-heading-icon {
        width: 36px; height: 36px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.22);
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        color: #f97316; font-size: 17px; flex-shrink: 0;
    }
    .page-heading h5 {
        font-family: 'Syne', sans-serif; font-size: 16px;
        font-weight: 700; color: #f0f0f0; margin: 0;
    }
    .page-heading-sub { font-size: 12px; color: #555; margin-top: 2px; }

    .table-panel {
        background: #161616;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px; overflow: hidden;
    }
    .table-panel-head {
        padding: 13px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex; align-items: center;
        justify-content: space-between;
        gap: 12px; flex-wrap: wrap;
    }
    .table-panel-title {
        font-family: 'Syne', sans-serif; font-size: 13px;
        font-weight: 600; color: #f0f0f0;
    }
    .table-count { font-size: 11px; color: #555; }

    .search-wrap { position: relative; }
    .search-wrap i {
        position: absolute; left: 10px; top: 50%;
        transform: translateY(-50%); color: #444;
        font-size: 13px; pointer-events: none;
    }
    .search-input {
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 8px; padding: 7px 12px 7px 32px;
        color: #f0f0f0; font-family: 'DM Sans', sans-serif;
        font-size: 13px; outline: none; width: 200px;
        transition: border-color .2s;
    }
    .search-input:focus { border-color: rgba(249,115,22,0.4); }
    .search-input::placeholder { color: #3a3a3a; }

    .table-scroll { overflow-x: auto; }
    .table-scroll::-webkit-scrollbar { height: 3px; }
    .table-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.07); border-radius: 3px; }

    .dd-table { width: 100%; border-collapse: collapse; }
    .dd-table thead tr { border-bottom: 1px solid rgba(255,255,255,0.07); }
    .dd-table thead th {
        padding: 11px 18px; font-size: 10px; font-weight: 600;
        color: #555; text-transform: uppercase; letter-spacing: 0.6px;
        font-family: 'Syne', sans-serif; background: #111; white-space: nowrap;
    }
    .dd-table tbody tr {
        border-bottom: 1px solid rgba(255,255,255,0.04);
        transition: background .15s;
    }
    .dd-table tbody tr:last-child { border-bottom: none; }
    .dd-table tbody tr:hover { background: #1c1c1c; }
    .dd-table tbody td {
        padding: 13px 18px; font-size: 13px;
        color: #ccc; vertical-align: middle; white-space: nowrap;
    }

    .parcel-id { font-size: 11px; color: #555; }

    .tracking-id {
        font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 600;
        color: #f97316; background: rgba(249,115,22,0.1);
        border: 1px solid rgba(249,115,22,0.2);
        border-radius: 6px; padding: 3px 9px; display: inline-block;
    }

    .sender-name  { font-size: 13px; font-weight: 500; color: #f0f0f0; }
    .sender-label { font-size: 10px; color: #555; margin-top: 1px; }

    .type-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 11px; font-weight: 500;
        border-radius: 20px; padding: 3px 9px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.09);
        color: #888; text-transform: capitalize;
    }

    .status-pill {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 500;
        border-radius: 20px; padding: 3px 10px; white-space: nowrap;
    }
    .sp-pending       { color:#f59e0b; background:rgba(245,158,11,0.1);  border:1px solid rgba(245,158,11,0.2); }
    .sp-in_transit    { color:#60a5fa; background:rgba(96,165,250,0.1);  border:1px solid rgba(96,165,250,0.2); }
    .sp-out_for_delivery { color:#c084fc; background:rgba(192,132,252,0.1); border:1px solid rgba(192,132,252,0.2); }
    .sp-delivered     { color:#4ade80; background:rgba(74,222,128,0.1);  border:1px solid rgba(74,222,128,0.2); }
    .sp-cancelled     { color:#f87171; background:rgba(248,113,113,0.1); border:1px solid rgba(248,113,113,0.2); }
    .sp-dot { width:5px; height:5px; border-radius:50%; flex-shrink:0; }
    .sp-pending .sp-dot        { background:#f59e0b; }
    .sp-in_transit .sp-dot     { background:#60a5fa; }
    .sp-out_for_delivery .sp-dot { background:#c084fc; }
    .sp-delivered .sp-dot      { background:#4ade80; }
    .sp-cancelled .sp-dot      { background:#f87171; }

    .btn-edit {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(249,115,22,0.08);
        border: 1px solid rgba(249,115,22,0.2);
        color: #f97316; border-radius: 7px;
        padding: 6px 12px; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .2s, border-color .2s;
    }
    .btn-edit:hover { background: rgba(249,115,22,0.15); border-color: rgba(249,115,22,0.4); color: #f97316; }

    .empty-state { padding: 52px 20px; text-align: center; color: #555; }
    .empty-state i { font-size: 38px; display: block; margin-bottom: 10px; color: #2a2a2a; }
    .empty-state p { font-size: 13px; margin: 0; }
    #noResults { display: none; }
</style>
@endpush

@section('content')

<div class="page-heading">
    <div class="page-heading-left">
        <div class="page-heading-icon"><i class="bi bi-boxes"></i></div>
        <div>
            <h5>Parcel Management</h5>
            <div class="page-heading-sub">View and update all parcels</div>
        </div>
    </div>
</div>

<div class="table-panel">
    <div class="table-panel-head">
        <div>
            <div class="table-panel-title">All Parcels</div>
            <div class="table-count">{{ count($parcels) }} total</div>
        </div>
        <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="search-input" id="parcelSearch" placeholder="Search parcels...">
        </div>
    </div>

    <div class="table-scroll">
        <table class="dd-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tracking ID</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>Parcel Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="parcelBody">
                @forelse($parcels as $parcel)
                <tr class="parcel-row">
                    <td><span class="parcel-id">#{{ $parcel->id }}</span></td>
                    <td><span class="tracking-id">{{ $parcel->tracking_id }}</span></td>
                    <td>
                        <div class="sender-name">{{ $parcel->sender_name }}</div>
                    </td>
                    <td>
                        <div class="sender-name">{{ $parcel->receiver_name }}</div>
                    </td>
                    <td>
                        <span class="type-badge">
                            <i class="bi bi-box2" style="font-size:11px"></i>
                            {{ ucfirst($parcel->parcel_type) }}
                        </span>
                    </td>
                    <td>
                        @php $st = strtolower(str_replace(' ','_',$parcel->status)); @endphp
                        @if($st == 'pending')
                            <span class="status-pill sp-pending"><span class="sp-dot"></span>Pending</span>
                        @elseif($st == 'in_transit')
                            <span class="status-pill sp-in_transit"><span class="sp-dot"></span>In Transit</span>
                        @elseif($st == 'out_for_delivery')
                            <span class="status-pill sp-out_for_delivery"><span class="sp-dot"></span>Out for Delivery</span>
                        @elseif($st == 'delivered')
                            <span class="status-pill sp-delivered"><span class="sp-dot"></span>Delivered</span>
                        @elseif($st == 'cancelled')
                            <span class="status-pill sp-cancelled"><span class="sp-dot"></span>Cancelled</span>
                        @else
                            <span class="status-pill sp-pending"><span class="sp-dot"></span>{{ ucfirst($parcel->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.parcels.edit', $parcel->id) }}" class="btn-edit">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No parcels found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div id="noResults">
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <p>No parcels match your search.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('parcelSearch')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    const rows = document.querySelectorAll('.parcel-row');
    let visible = 0;
    rows.forEach(r => {
        const match = r.textContent.toLowerCase().includes(q);
        r.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('noResults').style.display = (visible === 0 && rows.length > 0) ? 'block' : 'none';
});
</script>
@endpush