@extends('layouts.admin')

@section('title', 'Customer List')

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

    .customer-cell { display: flex; align-items: center; gap: 10px; }
    .cust-avatar {
        width: 34px; height: 34px; border-radius: 50%;
        background: rgba(249,115,22,0.1);
        border: 1px solid rgba(249,115,22,0.2);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Syne', sans-serif; font-size: 12px;
        font-weight: 700; color: #f97316; flex-shrink: 0;
        overflow: hidden;
    }
    .cust-avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
    .cust-name { font-size: 13px; font-weight: 500; color: #f0f0f0; }
    .cust-id   { font-size: 10px; color: #555; margin-top: 1px; }
    .cust-email { font-size: 12px; color: #888; }

    .action-wrap { display: flex; gap: 7px; }
    .btn-details {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(96,165,250,0.08);
        border: 1px solid rgba(96,165,250,0.2);
        color: #60a5fa; border-radius: 7px;
        padding: 6px 12px; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .2s;
        white-space: nowrap;
    }
    .btn-details:hover { background: rgba(96,165,250,0.15); color: #60a5fa; }

    .btn-history {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(74,222,128,0.07);
        border: 1px solid rgba(74,222,128,0.18);
        color: #4ade80; border-radius: 7px;
        padding: 6px 12px; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .2s;
        white-space: nowrap;
    }
    .btn-history:hover { background: rgba(74,222,128,0.13); color: #4ade80; }

    .empty-state { padding: 52px 20px; text-align: center; color: #555; }
    .empty-state i { font-size: 38px; display: block; margin-bottom: 10px; color: #2a2a2a; }
    .empty-state p { font-size: 13px; margin: 0; }
    #noResults { display: none; }
</style>
@endpush

@section('content')

<div class="page-heading">
    <div class="page-heading-left">
        <div class="page-heading-icon"><i class="bi bi-people"></i></div>
        <div>
            <h5>Customer List</h5>
            <div class="page-heading-sub">All registered customers</div>
        </div>
    </div>
</div>

<div class="table-panel">
    <div class="table-panel-head">
        <div>
            <div class="table-panel-title">Customers</div>
            <div class="table-count">{{ count($customers) }} total</div>
        </div>
        <div class="search-wrap">
            <i class="bi bi-search"></i>
            <input type="text" class="search-input" id="custSearch" placeholder="Search customers...">
        </div>
    </div>

    <div class="table-scroll">
        <table class="dd-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="custBody">
                @forelse($customers as $customer)
                <tr class="cust-row">
                    <td style="color:#555;font-size:12px">#{{ $customer->id }}</td>
                    <td>
                        <div class="customer-cell">
                            <div class="cust-avatar">
                                @if(!empty($customer->profile_photo))
                                    <img src="{{ asset('storage/'.$customer->profile_photo) }}" alt="">
                                @else
                                    {{ strtoupper(substr($customer->name,0,1)) }}{{ strtoupper(substr(explode(' ',$customer->name)[1] ?? 'U',0,1)) }}
                                @endif
                            </div>
                            <div>
                                <div class="cust-name">{{ $customer->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="cust-email">{{ $customer->email }}</span></td>
                    <td>
                        <div class="action-wrap">
                            <a href="{{ route('admin.customer.details', $customer->id) }}" class="btn-details">
                                <i class="bi bi-person-lines-fill"></i> Details
                            </a>
                            <a href="{{ route('admin.customer.history', $customer->id) }}" class="btn-history">
                                <i class="bi bi-clock-history"></i> History
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p>No customers found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div id="noResults">
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <p>No customers match your search.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('custSearch')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    const rows = document.querySelectorAll('.cust-row');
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