@extends('layouts.agent')

@section('content')

<style>
    /* ── Stats Cards ── */
    .stat-card {
        background: rgba(255,255,255,0.045);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: border-color .2s, box-shadow .2s;
    }
    .stat-card:hover {
        border-color: rgba(249,115,22,0.3);
        box-shadow: 0 4px 24px rgba(0,0,0,0.35);
    }
    .stat-icon {
        width: 48px; height: 48px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .stat-icon-cod     { background: rgba(250,204,21,0.12); color: #facc15; border: 1px solid rgba(250,204,21,0.25); }
    .stat-icon-online  { background: rgba(96,165,250,0.1);  color: #60a5fa; border: 1px solid rgba(96,165,250,0.25); }
    .stat-icon-pending { background: rgba(248,113,113,0.1); color: #f87171; border: 1px solid rgba(248,113,113,0.25); }
    .stat-label {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 4px;
    }
    .stat-value {
        font-family: 'Syne', sans-serif;
        font-size: 1.7rem;
        font-weight: 800;
        color: #f0f0f0;
        line-height: 1;
    }

    /* ── Main Card ── */
    .main-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 14px;
        overflow: hidden;
    }
    .main-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .main-card-header .hdr-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.25);
        display: flex; align-items: center; justify-content: center;
        color: #f97316;
        font-size: .85rem;
        flex-shrink: 0;
    }
    .main-card-header .hdr-title {
        font-family: 'Syne', sans-serif;
        font-size: .95rem;
        font-weight: 700;
        color: #f0f0f0;
    }

    /* ── Custom Tabs ── */
    .custom-tabs {
        display: flex;
        gap: 4px;
        padding: 14px 22px 0;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .custom-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px 8px 0 0;
        border: 1px solid transparent;
        border-bottom: none;
        background: transparent;
        color: #888;
        font-family: 'DM Sans', sans-serif;
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s;
        white-space: nowrap;
        position: relative;
        bottom: -1px;
    }
    .custom-tab-btn:hover { color: #f0f0f0; background: rgba(255,255,255,0.04); }
    .custom-tab-btn.active {
        color: #f97316;
        background: rgba(249,115,22,0.08);
        border-color: rgba(255,255,255,0.07);
        border-bottom-color: rgba(255,255,255,0.04);
    }
    .tab-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 18px; height: 18px;
        border-radius: 100px;
        font-size: .65rem;
        font-weight: 800;
        padding: 0 5px;
    }
    .dot-cod     { background: rgba(250,204,21,0.15); color: #facc15; }
    .dot-online  { background: rgba(96,165,250,0.15); color: #60a5fa; }
    .dot-pending { background: rgba(248,113,113,0.15); color: #f87171; }

    /* ── Tab Content ── */
    .custom-tab-content { padding: 20px 22px; }
    .custom-tab-pane { display: none; }
    .custom-tab-pane.active { display: block; }

    /* ── Table ── */
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead tr {
        background: rgba(249,115,22,0.06);
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .data-table th {
        padding: 10px 14px;
        font-size: .67rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: #666;
        text-align: left;
        white-space: nowrap;
    }
    .data-table td {
        padding: 12px 14px;
        font-size: .83rem;
        color: #c0c0c0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        vertical-align: middle;
    }
    .data-table tbody tr:hover { background: rgba(255,255,255,0.025); }
    .data-table tbody tr:last-child td { border-bottom: none; }

    .tracking-id {
        font-family: 'Syne', sans-serif;
        font-size: .82rem;
        font-weight: 700;
        color: #f97316;
    }

    .amount-val {
        font-family: 'Syne', sans-serif;
        font-size: .88rem;
        font-weight: 700;
        color: #f0f0f0;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 100px;
        font-size: .67rem;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
    }
    .pill-cod     { background: rgba(250,204,21,0.1); color: #facc15; border: 1px solid rgba(250,204,21,0.25); }
    .pill-online  { background: rgba(34,197,94,0.1);  color: #4ade80; border: 1px solid rgba(34,197,94,0.25); }
    .pill-pending { background: rgba(248,113,113,0.1); color: #f87171; border: 1px solid rgba(248,113,113,0.25); }

    .empty-cell {
        text-align: center;
        padding: 40px !important;
        color: #444;
        font-size: .82rem;
    }
    .empty-cell i { font-size: 1.8rem; display: block; margin-bottom: 8px; color: #333; }

    /* page header */
    .page-hdr {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .page-hdr-icon {
        width: 40px; height: 40px;
        border-radius: 11px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.28);
        display: flex; align-items: center; justify-content: center;
        color: #f97316;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .page-hdr-title {
        font-family: 'Syne', sans-serif;
        font-size: 1.3rem;
        font-weight: 800;
        color: #f0f0f0;
        letter-spacing: -.3px;
        margin: 0;
    }
    .page-hdr-sub { font-size: .76rem; color: #888; margin-top: 2px; }
</style>

{{-- Page Header --}}
<div class="page-hdr">
    <div class="page-hdr-icon"><i class="bi bi-cash-stack"></i></div>
    <div>
        <div class="page-hdr-title">Payment Management</div>
        <div class="page-hdr-sub">Overview of all COD, online and pending payments.</div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon stat-icon-cod">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div>
                <div class="stat-label">COD Payments</div>
                <div class="stat-value">{{ $codPayments->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon stat-icon-online">
                <i class="bi bi-credit-card"></i>
            </div>
            <div>
                <div class="stat-label">Online Payments</div>
                <div class="stat-value">{{ $onlinePayments->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon stat-icon-pending">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <div class="stat-label">Pending Payments</div>
                <div class="stat-value">{{ $pendingPayments->count() }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Main Table Card --}}
<div class="main-card">

    <div class="main-card-header">
        <div class="hdr-icon"><i class="bi bi-receipt"></i></div>
        <div class="hdr-title">Payment Records</div>
    </div>

    {{-- Tabs --}}
    <div class="custom-tabs">
        <button class="custom-tab-btn active" onclick="switchTab('cod', this)">
            <i class="bi bi-cash"></i> COD Payments
            <span class="tab-dot dot-cod">{{ $codPayments->count() }}</span>
        </button>
        <button class="custom-tab-btn" onclick="switchTab('online', this)">
            <i class="bi bi-credit-card"></i> Online Payments
            <span class="tab-dot dot-online">{{ $onlinePayments->count() }}</span>
        </button>
        <button class="custom-tab-btn" onclick="switchTab('pending', this)">
            <i class="bi bi-hourglass"></i> Pending
            <span class="tab-dot dot-pending">{{ $pendingPayments->count() }}</span>
        </button>
    </div>

    <div class="custom-tab-content">

        {{-- COD --}}
        <div class="custom-tab-pane active" id="tab-cod">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($codPayments as $payment)
                    <tr>
                        <td><span class="tracking-id">{{ $payment->tracking_id }}</span></td>
                        <td>{{ $payment->sender_name }}</td>
                        <td>{{ $payment->receiver_name }}</td>
                        <td><span class="amount-val">Rs {{ $payment->amount ?? 0 }}</span></td>
                        <td><span class="status-pill pill-cod"><i class="bi bi-circle-fill" style="font-size:.4rem"></i> COD</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty-cell"><i class="bi bi-inbox"></i>No COD payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Online --}}
        <div class="custom-tab-pane" id="tab-online">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($onlinePayments as $payment)
                    <tr>
                        <td><span class="tracking-id">{{ $payment->tracking_id }}</span></td>
                        <td>{{ $payment->sender_name }}</td>
                        <td>{{ $payment->receiver_name }}</td>
                        <td><span class="amount-val">Rs {{ $payment->amount ?? 0 }}</span></td>
                        <td><span class="status-pill pill-online"><i class="bi bi-circle-fill" style="font-size:.4rem"></i> Paid</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty-cell"><i class="bi bi-inbox"></i>No online payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pending --}}
        <div class="custom-tab-pane" id="tab-pending">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tracking ID</th>
                        <th>Customer</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPayments as $payment)
                    <tr>
                        <td><span class="tracking-id">{{ $payment->tracking_id }}</span></td>
                        <td>{{ $payment->sender_name }}</td>
                        <td>{{ $payment->receiver_name }}</td>
                        <td><span class="amount-val">Rs {{ $payment->amount ?? 0 }}</span></td>
                        <td><span class="status-pill pill-pending"><i class="bi bi-circle-fill" style="font-size:.4rem"></i> Pending</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty-cell"><i class="bi bi-inbox"></i>No pending payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
function switchTab(id, btn) {
    document.querySelectorAll('.custom-tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.custom-tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + id).classList.add('active');
    btn.classList.add('active');
}
</script>

@endsection