@extends('layouts.agent')

@section('title', 'Customers')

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

    /* ── Stats ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px,1fr));
        gap: 10px; margin-bottom: 18px;
    }
    .stat-card {
        background: #161616; border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px; padding: 14px 16px;
        display: flex; align-items: center; gap: 12px;
    }
    .stat-icon {
        width: 34px; height: 34px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
    }
    .stat-label { font-size: 11px; color: #555; margin-bottom: 3px; }
    .stat-val {
        font-family: 'Syne', sans-serif; font-size: 20px;
        font-weight: 700; color: #f0f0f0; line-height: 1;
    }

    /* ── Search form ── */
    .search-form {
        display: flex; gap: 8px; flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .search-field-wrap { position: relative; flex: 1; min-width: 200px; }
    .search-field-wrap i {
        position: absolute; left: 11px; top: 50%;
        transform: translateY(-50%); color: #444;
        font-size: 14px; pointer-events: none;
    }
    .search-field {
        width: 100%; background: #161616;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 8px; padding: 9px 13px 9px 34px;
        color: #f0f0f0; font-family: 'DM Sans', sans-serif;
        font-size: 13px; outline: none;
        transition: border-color .2s;
    }
    .search-field:focus { border-color: rgba(249,115,22,0.4); }
    .search-field::placeholder { color: #3a3a3a; }
    .btn-search {
        background: #f97316; color: #fff; border: none;
        border-radius: 8px; padding: 9px 20px; font-size: 13px;
        font-weight: 500; font-family: 'DM Sans', sans-serif;
        display: inline-flex; align-items: center; gap: 6px;
        cursor: pointer; transition: background .2s;
        white-space: nowrap;
    }
    .btn-search:hover { background: #ea580c; }
    .btn-clear {
        background: #1a1a1a; border: 1px solid rgba(255,255,255,0.09);
        color: #888; border-radius: 8px; padding: 9px 16px;
        font-size: 13px; font-family: 'DM Sans', sans-serif;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        transition: border-color .2s, color .2s; white-space: nowrap;
    }
    .btn-clear:hover { border-color: rgba(255,255,255,0.2); color: #f0f0f0; }

    /* ── Table panel ── */
    .table-panel {
        background: #161616; border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px; overflow: hidden;
    }
    .table-panel-head {
        padding: 13px 18px; border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; flex-wrap: wrap;
    }
    .table-panel-title {
        font-family: 'Syne', sans-serif; font-size: 13px;
        font-weight: 600; color: #f0f0f0;
    }
    .table-count { font-size: 11px; color: #555; }

    /* Table */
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

    /* Customer cell */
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
    .cust-phone { font-size: 12px; color: #888; }

    /* Joined date */
    .date-val { font-size: 12px; color: #777; }
    .date-ago  { font-size: 10px; color: #444; margin-top: 2px; }

    /* Action */
    .action-wrap { display: flex; gap: 7px; }
    .btn-view {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(249,115,22,0.08);
        border: 1px solid rgba(249,115,22,0.2);
        color: #f97316; border-radius: 7px;
        padding: 6px 12px; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .2s, border-color .2s;
        white-space: nowrap;
    }
    .btn-view:hover { background: rgba(249,115,22,0.15); border-color: rgba(249,115,22,0.4); color: #f97316; }
    .btn-excel {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(74,222,128,0.07);
        border: 1px solid rgba(74,222,128,0.18);
        color: #4ade80; border-radius: 7px;
        padding: 6px 12px; font-size: 12px; font-weight: 500;
        text-decoration: none; transition: background .2s;
        white-space: nowrap;
    }
    .btn-excel:hover { background: rgba(74,222,128,0.13); color: #4ade80; }

    /* Empty */
    .empty-state { padding: 52px 20px; text-align: center; color: #555; }
    .empty-state i { font-size: 38px; display: block; margin-bottom: 10px; color: #2a2a2a; }
    .empty-state p { font-size: 13px; margin: 0; }

    /* Search highlight */
    .search-tag {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(249,115,22,0.08);
        border: 1px solid rgba(249,115,22,0.2);
        color: #f97316; border-radius: 20px;
        padding: 3px 12px; font-size: 12px;
    }

    /* Pagination */
    .pagination-wrap {
        padding: 14px 18px;
        border-top: 1px solid rgba(255,255,255,0.06);
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 10px;
    }
    .pagination-wrap .pagination { margin: 0; }
    .pagination .page-link {
        background: #1a1a1a !important;
        border-color: rgba(255,255,255,0.08) !important;
        color: #888 !important;
        font-size: 12px; border-radius: 6px !important;
        margin: 0 2px;
        transition: all .2s;
    }
    .pagination .page-link:hover { border-color: var(--orange) !important; color: #f97316 !important; }
    .pagination .page-item.active .page-link {
        background: #f97316 !important;
        border-color: #f97316 !important;
        color: #fff !important;
    }
    .pagination .page-item.disabled .page-link { opacity: 0.35; }
    .pagination-info { font-size: 12px; color: #555; }
</style>
@endpush

@section('content')

{{-- ── Header ── --}}
<div class="page-heading">
    <div class="page-heading-left">
        <div class="page-heading-icon"><i class="bi bi-people"></i></div>
        <div>
            <h5>Customers</h5>
            <div class="page-heading-sub">Manage and view all customer accounts</div>
        </div>
    </div>
</div>

{{-- ── Stats ── --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(249,115,22,0.1);color:#f97316;border:1px solid rgba(249,115,22,0.2)">
            <i class="bi bi-people"></i>
        </div>
        <div>
            <div class="stat-label">Total Customers</div>
            <div class="stat-val">{{ $customers->total() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(74,222,128,0.08);color:#4ade80;border:1px solid rgba(74,222,128,0.15)">
            <i class="bi bi-person-check"></i>
        </div>
        <div>
            <div class="stat-label">This Page</div>
            <div class="stat-val">{{ $customers->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(96,165,250,0.08);color:#60a5fa;border:1px solid rgba(96,165,250,0.15)">
            <i class="bi bi-journals"></i>
        </div>
        <div>
            <div class="stat-label">Total Pages</div>
          <div class="stat-val">{{ ceil($customers->count() / 10) }}</div>
        </div>
    </div>
</div>

{{-- ── Search ── --}}
<form action="" method="GET" class="search-form">
    <div class="search-field-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="search" class="search-field"
               placeholder="Search by name, email or phone..."
               value="{{ request('search') }}">
    </div>
    <button type="submit" class="btn-search">
        <i class="bi bi-search"></i> Search
    </button>
    @if(request('search'))
        <a href="{{ url()->current() }}" class="btn-clear">
            <i class="bi bi-x-lg"></i> Clear
        </a>
    @endif
</form>

@if(request('search'))
    <div style="margin-bottom:14px">
        <span class="search-tag">
            <i class="bi bi-funnel"></i>
            Results for: "{{ request('search') }}"
            &nbsp;·&nbsp; {{ $customers->total() }} found
        </span>
    </div>
@endif

{{-- ── Table ── --}}
<div class="table-panel">
    <div class="table-panel-head">
        <div>
            <div class="table-panel-title">All Customers</div>
            <div class="table-count">
                Showing {{ $customers->firstItem() }}–{{ $customers->lastItem() }} of {{ $customers->total() }}
            </div>
        </div>
    </div>

    <div class="table-scroll">
        <table class="dd-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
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
                                <div class="cust-id">#{{ str_pad($customer->id,5,'0',STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="cust-email">{{ $customer->email }}</span></td>
                    <td><span class="cust-phone">{{ $customer->phone ?? '—' }}</span></td>
                    <td style="color:#777;font-size:12px">{{ $customer->city ?? '—' }}</td>
                    <td>
                        <div class="date-val">{{ $customer->created_at->format('d M Y') }}</div>
                        <div class="date-ago">{{ $customer->created_at->diffForHumans() }}</div>
                    </td>
                    <td>
                        <div class="action-wrap">
                            <a href="{{ route('agent.customer.details', $customer->id) }}" class="btn-view">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <a href="{{ route('agent.customer.excel', $customer->id) }}" class="btn-excel">
                                <i class="bi bi-file-earmark-spreadsheet"></i> CSV
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p>
                                @if(request('search'))
                                    No customers found for "{{ request('search') }}".
                                @else
                                    No customers found.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($customers->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">
            Page {{ $customers->currentPage() }} of {{ $customers->lastPage() }}
        </div>
        {{ $customers->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection