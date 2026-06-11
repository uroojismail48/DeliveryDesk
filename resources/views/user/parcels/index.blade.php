
@extends('layouts.user')
 
@section('title', 'My Parcels')
 
@section('breadcrumb')
    <li class="breadcrumb-item active">My Parcels</li>
@endsection
 
@section('content')
 
<style>
    @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');
 
    :root {
        --bg-base:       #0d0f14;
        --bg-card:       rgba(255,255,255,0.045);
        --bg-card-hover: rgba(255,255,255,0.07);
        --border:        rgba(255,255,255,0.08);
        --border-accent: rgba(255,140,0,0.35);
        --orange:        #ff8c00;
        --orange-light:  #ffb347;
        --orange-glow:   rgba(255,140,0,0.14);
        --text-primary:  #f0f2f5;
        --text-muted:    #7b8494;
        --text-dim:      #3e4455;
        --success:       #22c55e;
        --info:          #38bdf8;
        --warning:       #facc15;
        --danger:        #f87171;
        --radius-card:   16px;
        --radius-sm:     8px;
        --radius-pill:   100px;
        --shadow-card:   0 4px 32px rgba(0,0,0,0.45);
        --shadow-glow:   0 0 40px rgba(255,140,0,0.07);
    }
 
    .parcels-page {
        font-family: 'DM Sans', sans-serif;
        color: var(--text-primary);
        min-height: 100vh;
        padding-bottom: 60px;
        position: relative;
    }
 
    .parcels-page::before,
    .parcels-page::after {
        content: '';
        position: fixed;
        border-radius: 50%;
        filter: blur(130px);
        pointer-events: none;
        z-index: 0;
    }
    .parcels-page::before {
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,140,0,0.11) 0%, transparent 70%);
        top: -100px; right: -60px;
    }
    .parcels-page::after {
        width: 340px; height: 340px;
        background: radial-gradient(circle, rgba(255,140,0,0.06) 0%, transparent 70%);
        bottom: 60px; left: -40px;
    }
 
    .parcels-page > * { position: relative; z-index: 1; }
 
  
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 28px;
        padding-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }
 
    .page-title {
        font-family: 'Syne', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -.5px;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }
 
    .page-title .title-icon {
        width: 38px; height: 38px;
        background: var(--orange-glow);
        border: 1px solid var(--border-accent);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--orange);
        font-size: 1rem;
        flex-shrink: 0;
    }
 
   
    .btn-glass {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 18px;
        border-radius: var(--radius-sm);
        font-family: 'DM Sans', sans-serif;
        font-size: .8rem;
        font-weight: 600;
        letter-spacing: .3px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-primary);
        text-decoration: none;
        cursor: pointer;
        transition: all .2s ease;
        white-space: nowrap;
    }
 
    .btn-glass:hover {
        background: var(--bg-card-hover);
        border-color: rgba(255,255,255,0.15);
        color: var(--text-primary);
        transform: translateY(-1px);
    }
 
    .btn-glass-orange {
        background: linear-gradient(135deg, var(--orange), #d97000);
        border-color: var(--orange);
        color: #000 !important;
        font-weight: 700;
        box-shadow: 0 4px 18px rgba(255,140,0,0.28);
    }
 
    .btn-glass-orange:hover {
        background: linear-gradient(135deg, var(--orange-light), var(--orange));
        box-shadow: 0 6px 24px rgba(255,140,0,0.4);
        transform: translateY(-2px);
        color: #000 !important;
    }
 
    .btn-glass-danger {
        border-color: rgba(239,68,68,0.3);
        color: var(--danger);
        background: transparent;
        padding: 6px 10px;
    }
    .btn-glass-danger:hover {
        background: rgba(239,68,68,0.1);
        border-color: rgba(239,68,68,0.5);
        color: #fca5a5;
        transform: translateY(-1px);
    }
 
    .btn-glass-icon {
        padding: 6px 10px;
        font-size: .8rem;
    }
 
    
    .glass-card {
        background: var(--bg-card);
        backdrop-filter: blur(18px) saturate(1.4);
        -webkit-backdrop-filter: blur(18px) saturate(1.4);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card), var(--shadow-glow);
        overflow: hidden;
        transition: border-color .25s, box-shadow .25s;
    }
 
  
    .filter-bar {
        padding: 14px 20px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        border-bottom: 1px solid var(--border);
    }
 
    .filter-label {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: var(--text-dim);
        margin-right: 4px;
    }
 
    .filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 14px;
        border-radius: var(--radius-pill);
        font-size: .73rem;
        font-weight: 600;
        letter-spacing: .2px;
        border: 1px solid var(--border);
        background: transparent;
        color: var(--text-muted);
        text-decoration: none;
        transition: all .18s ease;
        white-space: nowrap;
    }
 
    .filter-tab:hover {
        background: var(--bg-card-hover);
        color: var(--text-primary);
        border-color: rgba(255,255,255,0.14);
    }
 
    .filter-tab.active-all {
        background: var(--orange-glow);
        border-color: var(--border-accent);
        color: var(--orange-light);
    }
 
    .filter-tab.active-pending {
        background: rgba(250,204,21,0.12);
        border-color: rgba(250,204,21,0.35);
        color: var(--warning);
    }
 
    .filter-tab.active-confirmed {
        background: rgba(56,189,248,0.1);
        border-color: rgba(56,189,248,0.3);
        color: var(--info);
    }
 
    .filter-tab.active-in_transit {
        background: var(--orange-glow);
        border-color: var(--border-accent);
        color: var(--orange-light);
    }
 
    .filter-tab.active-out_for_delivery {
        background: rgba(34,197,94,0.1);
        border-color: rgba(34,197,94,0.3);
        color: var(--success);
    }
 
    .filter-tab.active-delivered {
        background: rgba(34,197,94,0.1);
        border-color: rgba(34,197,94,0.3);
        color: var(--success);
    }
 
    .filter-tab.active-cancelled {
        background: rgba(239,68,68,0.1);
        border-color: rgba(239,68,68,0.3);
        color: var(--danger);
    }
 
 
    .parcel-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        transition: background .18s ease;
        position: relative;
    }
 
    .parcel-row:last-child { border-bottom: none; }
 
    .parcel-row:hover {
        background: rgba(255,140,0,0.04);
    }
 
    .parcel-row:hover .parcel-icon-wrap {
        border-color: var(--border-accent);
        background: var(--orange-glow);
        color: var(--orange);
    }
 

    .parcel-icon-wrap {
        width: 44px; height: 44px;
        border-radius: 12px;
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        color: var(--text-muted);
        font-size: 1.1rem;
        flex-shrink: 0;
        transition: all .2s;
    }
 
    
    .parcel-info { flex: 1; min-width: 0; }
 
    .parcel-tracking-id {
        font-family: 'Syne', sans-serif;
        font-size: .9rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -.2px;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
 
    .parcel-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 12px;
        font-size: .72rem;
        color: var(--text-muted);
        line-height: 1.6;
    }
 
    .parcel-meta span {
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
 
    .parcel-meta i { color: var(--text-dim); font-size: .68rem; }
 
    .parcel-meta .route-highlight {
        color: var(--orange-light);
        font-weight: 600;
    }
 
    /* status + amount */
    .parcel-status-col {
        text-align: right;
        flex-shrink: 0;
    }
 
    .parcel-amount {
        font-family: 'Syne', sans-serif;
        font-size: .9rem;
        font-weight: 700;
        color: var(--orange-light);
        margin-top: 5px;
    }
 
    .parcel-payment-info {
        font-size: .68rem;
        color: var(--text-dim);
        margin-top: 2px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
    }
 
    .paid-check { color: var(--success); font-size: .72rem; }
 
   
    .parcel-actions {
        display: flex;
        gap: 6px;
        flex-shrink: 0;
        align-items: center;
    }
 
    
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 72px 24px;
        gap: 14px;
        text-align: center;
    }
 
    .empty-icon-wrap {
        width: 72px; height: 72px;
        border-radius: 20px;
        background: rgba(255,255,255,0.04);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem;
        color: var(--text-dim);
        margin-bottom: 4px;
    }
 
    .empty-title {
        font-family: 'Syne', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-primary);
    }
 
    .empty-sub {
        font-size: .82rem;
        color: var(--text-muted);
        max-width: 260px;
    }
 
    
    .pagination-bar {
        padding: 16px 22px;
        border-top: 1px solid var(--border);
    }
 
    .animate-in {
        opacity: 0;
        transform: translateY(16px);
        animation: fadeUp .45s ease forwards;
    }
    .animate-in:nth-child(1) { animation-delay: .04s; }
    .animate-in:nth-child(2) { animation-delay: .1s; }
    .animate-in:nth-child(3) { animation-delay: .17s; }
 
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
 

    .parcel-row { opacity: 0; animation: fadeUp .4s ease forwards; }
    @for($i = 1; $i <= 20; $i++)
        .parcel-row:nth-child({{ $i }}) { animation-delay: {{ 0.05 + $i * 0.04 }}s; }
    @endfor
 
    /* ── Responsive ── */
    @media (max-width: 768px) {
        .parcel-row { flex-wrap: wrap; gap: 12px; }
        .parcel-status-col { flex: 1; text-align: left; }
        .parcel-actions { width: 100%; justify-content: flex-start; }
        .filter-label { display: none; }
    }
 
    @media (max-width: 480px) {
        .parcel-row { padding: 14px 16px; }
        .page-title { font-size: 1.2rem; }
    }
</style>
 
<div class="parcels-page">
 

    <div class="page-header animate-in">
        <h5 class="page-title">
            <span class="title-icon"><i class="bi bi-box-seam"></i></span>
            My Parcels
        </h5>
        <a href="{{ route('user.parcels.create') }}" class="btn-glass btn-glass-orange">
            <i class="bi bi-plus-lg"></i> Book New Parcel
        </a>
    </div>
 

    <div class="glass-card mb-4 animate-in">
        <div class="filter-bar">
            <span class="filter-label">Filter</span>
            @php
                $filters = [
                    ''                 => ['All',            'all'],
                    'pending'          => ['Pending',         'pending'],
                    'confirmed'        => ['Confirmed',       'confirmed'],
                    'in_transit'       => ['In Transit',      'in_transit'],
                    'out_for_delivery' => ['Out for Delivery','out_for_delivery'],
                    'delivered'        => ['Delivered',       'delivered'],
                    'cancelled'        => ['Cancelled',       'cancelled'],
                ];
                $current = request('status', '');
            @endphp
 
            @foreach($filters as $status => $data)
            @php
                $isActive = $current === $status;
                $activeClass = $isActive ? 'active-' . ($status ?: 'all') : '';
            @endphp
            <a href="{{ route('user.parcels.index', $status ? ['status' => $status] : []) }}"
               class="filter-tab {{ $activeClass }}">
                {{ $data[0] }}
            </a>
            @endforeach
        </div>
    </div>
 

    <div class="glass-card animate-in">
 
        @forelse($parcels as $parcel)
        <div class="parcel-row">
 
      
            <div class="parcel-icon-wrap">
                <i class="bi bi-box2"></i>
            </div>
 
    
            <div class="parcel-info">
                <div class="parcel-tracking-id">{{ $parcel->tracking_id }}</div>
                <div class="parcel-meta">
                    <span>
                        <i class="bi bi-geo-alt-fill"></i>
                        <span class="route-highlight">{{ $parcel->pickup_city }}</span>
                        &rarr;
                        <span class="route-highlight">{{ $parcel->delivery_city }}</span>
                    </span>
                    <span>
                        <i class="bi bi-box"></i>
                        {{ $parcel->parcel_type_label }}
                    </span>
                    <span>
                        <i class="bi bi-speedometer2"></i>
                        {{ $parcel->weight }} KG
                    </span>
                    <span>
                        <i class="bi bi-calendar3"></i>
                        {{ $parcel->created_at->format('d M Y') }}
                    </span>
                    <span>
                        <i class="bi bi-truck"></i>
                        {{ $parcel->delivery_type_label }}
                    </span>
                </div>
            </div>
 
    
            <div class="parcel-status-col">
                {!! $parcel->status_badge !!}
                <div class="parcel-amount">Rs. {{ number_format($parcel->total_charge, 0) }}</div>
                <div class="parcel-payment-info">
                    {{ strtoupper($parcel->payment_method) }}
                    @if($parcel->payment_status === 'paid')
                        <i class="bi bi-check-circle-fill paid-check"></i>
                    @endif
                </div>
            </div>
 
           
            <div class="parcel-actions">
                <a href="{{ route('user.parcels.show', $parcel->id) }}"
                   class="btn-glass btn-glass-icon" title="View Details">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('user.invoices.download', $parcel->id) }}"
                   class="btn-glass btn-glass-icon" title="Download Invoice">
                    <i class="bi bi-download"></i>
                </a>
                @if(in_array($parcel->status, ['pending', 'confirmed']))
                <form action="{{ route('user.parcels.cancel', $parcel->id) }}" method="POST"
                      onsubmit="return confirm('Cancel this parcel?')" style="margin:0">
                    @csrf
                    <button type="submit" class="btn-glass btn-glass-icon btn-glass-danger" title="Cancel">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </form>
                @endif
            </div>
 
        </div>
        @empty
 

        <div class="empty-state">
            <div class="empty-icon-wrap">
                <i class="bi bi-inbox"></i>
            </div>
            <div class="empty-title">No parcels found</div>
            <div class="empty-sub">You have not booked any parcels yet. Start by booking your first one.</div>
            <a href="{{ route('user.parcels.create') }}" class="btn-glass btn-glass-orange mt-2">
                <i class="bi bi-plus-lg"></i> Book Your First Parcel
            </a>
        </div>
 
        @endforelse
 
     
        @if($parcels->hasPages())
        <div class="pagination-bar">
            {{ $parcels->appends(request()->query())->links() }}
        </div>
        @endif
 
    </div>
 
</div>
 
@endsection
 