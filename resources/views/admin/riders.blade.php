@extends('layouts.admin')
@section('title', 'Rider Management')

@section('breadcrumb')
    <li class="breadcrumb-item active">Rider Management</li>
@endsection

@section('content')
<style>
    .data-table { width:100%; border-collapse:collapse; }
    .data-table thead tr {
        background: rgba(249,115,22,0.08);
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .data-table th {
        padding: 11px 16px;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: #888;
        text-align: left;
        white-space: nowrap;
    }
    .data-table td {
        padding: 13px 16px;
        font-size: .84rem;
        color: #d0d0d0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        vertical-align: middle;
    }
    .data-table tbody tr:hover { background: rgba(255,255,255,0.03); }
    .data-table tbody tr:last-child td { border-bottom: none; }

    .tbl-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 14px;
        overflow: hidden;
    }

    .tbl-header {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .tbl-title {
        font-family: 'Syne', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #f0f0f0;
    }

    .count-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 100px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.25);
        color: #f97316;
        font-size: .7rem;
        font-weight: 700;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 100px;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .3px;
        text-transform: uppercase;
    }
    .status-active   { background:rgba(34,197,94,0.1); color:#4ade80; border:1px solid rgba(34,197,94,0.25); }
    .status-inactive { background:rgba(248,113,113,0.1); color:#f87171; border:1px solid rgba(248,113,113,0.25); }
    .status-pending  { background:rgba(250,204,21,0.1); color:#facc15; border:1px solid rgba(250,204,21,0.25); }

    .avatar-circle {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.25);
        display: inline-flex; align-items: center; justify-content: center;
        color: #f97316;
        font-family: 'Syne', sans-serif;
        font-size: .72rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .rider-name-cell { display: flex; align-items: center; gap: 10px; }

    .btn-act {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 7px;
        font-size: .72rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid;
        transition: all .18s;
        white-space: nowrap;
    }
    .btn-act-blue   { border-color:rgba(96,165,250,0.3); color:#60a5fa; background:rgba(96,165,250,0.07); }
    .btn-act-orange { border-color:rgba(249,115,22,0.3); color:#f97316; background:rgba(249,115,22,0.07); }
    .btn-act-green  { border-color:rgba(34,197,94,0.3); color:#4ade80; background:rgba(34,197,94,0.07); }
    .btn-act:hover  { filter: brightness(1.2); transform: translateY(-1px); }

    .empty-row td {
        text-align: center;
        padding: 48px;
        color: #555;
        font-size: .85rem;
    }
</style>

{{-- Page Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
    <div>
        <h5 style="font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:800;color:#f0f0f0;margin:0;">Rider Management</h5>
        <div style="font-size:.78rem;color:#888;margin-top:3px;">Manage and monitor all registered riders.</div>
    </div>
</div>

<div class="tbl-card">
    <div class="tbl-header">
        <div class="tbl-title">
            All Riders
            <span class="count-pill ms-2">{{ count($riders) }}</span>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Rider</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Vehicle</th>
                <th>Status</th>
                <th>Deliveries</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riders as $rider)
            <tr>
                <td>
                    <div class="rider-name-cell">
                        <div class="avatar-circle">
                            {{ strtoupper(substr($rider->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;color:#f0f0f0;font-size:.85rem;">{{ $rider->name }}</div>
                            <div style="font-size:.7rem;color:#555;">#{{ $rider->id }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $rider->phone }}</td>
                <td>{{ $rider->email ?? '—' }}</td>
                <td>{{ $rider->vehicle_type ?? '—' }}</td>
                <td>
                    @php $s = strtolower($rider->status ?? 'pending'); @endphp
                    <span class="status-pill {{ $s === 'active' ? 'status-active' : ($s === 'inactive' ? 'status-inactive' : 'status-pending') }}">
                        {{ ucfirst($rider->status ?? 'Pending') }}
                    </span>
                </td>
                <td>
                    <span style="font-family:'Syne',sans-serif;font-size:.9rem;font-weight:700;color:#f97316;">
                        {{ $rider->total_deliveries ?? 0 }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a href="{{ route('admin.rider.details', $rider->id) }}" class="btn-act btn-act-blue">
                            <i class="bi bi-eye"></i> Details
                        </a>
                        <a href="{{ route('admin.rider.assign', $rider->id) }}" class="btn-act btn-act-orange">
                            <i class="bi bi-box-arrow-in-right"></i> Assign
                        </a>
                        <a href="{{ route('admin.rider.salary', $rider->id) }}" class="btn-act btn-act-green">
                            <i class="bi bi-cash"></i> Salary
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="7">
                    <i class="bi bi-bicycle d-block fs-1 mb-2" style="color:#333;"></i>
                    No riders found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection