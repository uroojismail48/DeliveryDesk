
@extends('layouts.user')
@section('title', 'Parcel ' . $parcel->tracking_id)
 
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.parcels.index') }}">My Parcels</a></li>
    <li class="breadcrumb-item active">{{ $parcel->tracking_id }}</li>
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
        --orange-glow:   rgba(255,140,0,0.18);
        --text-primary:  #f0f2f5;
        --text-muted:    #7b8494;
        --text-dim:      #4a5162;
        --success:       #22c55e;
        --info:          #38bdf8;
        --radius-card:   16px;
        --radius-sm:     8px;
        --shadow-card:   0 4px 32px rgba(0,0,0,0.45);
        --shadow-glow:   0 0 40px rgba(255,140,0,0.08);
    }
 
   
    .parcel-page {
        font-family: 'DM Sans', sans-serif;
        color: var(--text-primary);
        min-height: 100vh;
        padding-bottom: 60px;
        position: relative;
    }
 
   
    .parcel-page::before,
    .parcel-page::after {
        content: '';
        position: fixed;
        border-radius: 50%;
        filter: blur(120px);
        pointer-events: none;
        z-index: 0;
    }
    .parcel-page::before {
        width: 520px; height: 520px;
        background: radial-gradient(circle, rgba(255,140,0,0.12) 0%, transparent 70%);
        top: -120px; right: -80px;
    }
    .parcel-page::after {
        width: 380px; height: 380px;
        background: radial-gradient(circle, rgba(255,140,0,0.07) 0%, transparent 70%);
        bottom: 80px; left: -60px;
    }
 
    .parcel-page > * { position: relative; z-index: 1; }
 

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 32px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--border);
    }
 
    .page-header .tracking-id {
        font-family: 'Syne', sans-serif;
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--text-primary);
        margin: 0;
    }
 
    .page-header .tracking-id span {
        color: var(--orange);
    }
 
    .page-header .booked-on {
        font-size: .78rem;
        color: var(--text-muted);
        margin-top: 4px;
        letter-spacing: .3px;
    }
 
    
    .glass-card {
        background: var(--bg-card);
        backdrop-filter: blur(18px) saturate(1.4);
        -webkit-backdrop-filter: blur(18px) saturate(1.4);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card), var(--shadow-glow);
        transition: border-color .25s ease, box-shadow .25s ease;
        overflow: hidden;
    }
 
    .glass-card:hover {
        border-color: var(--border-accent);
        box-shadow: var(--shadow-card), 0 0 50px rgba(255,140,0,0.12);
    }
 
    .glass-card .card-header-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 20px 24px 0;
        font-family: 'Syne', sans-serif;
        font-size: .82rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: var(--text-muted);
    }
 
    .glass-card .card-header-custom .icon-dot {
        width: 28px; height: 28px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem;
        flex-shrink: 0;
    }
 
    .glass-card .card-body-custom {
        padding: 20px 24px 24px;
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
        border-color: rgba(255,255,255,0.16);
        color: var(--text-primary);
        transform: translateY(-1px);
    }
 
    .btn-glass-orange {
        background: linear-gradient(135deg, var(--orange), #e07000);
        border-color: var(--orange);
        color: #000;
        font-weight: 700;
        box-shadow: 0 4px 18px rgba(255,140,0,0.28);
    }
 
    .btn-glass-orange:hover {
        background: linear-gradient(135deg, var(--orange-light), var(--orange));
        color: #000;
        box-shadow: 0 6px 24px rgba(255,140,0,0.4);
        transform: translateY(-2px);
    }
 
    .btn-glass-danger {
        border-color: rgba(239,68,68,0.35);
        color: #f87171;
    }
 
    .btn-glass-danger:hover {
        background: rgba(239,68,68,0.1);
        border-color: rgba(239,68,68,0.5);
        color: #fca5a5;
    }
 
    /* ── Status Badge ── */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 100px;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        background: var(--orange-glow);
        border: 1px solid var(--border-accent);
        color: var(--orange-light);
    }
 
    .status-pill::before {
        content: '';
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--orange);
        animation: pulse-dot 1.8s ease-in-out infinite;
    }
 
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: .4; transform: scale(.7); }
    }
 
   
    .progress-track {
        margin-top: 20px;
    }
 
    .progress-bar-wrapper {
        height: 6px;
        background: rgba(255,255,255,0.06);
        border-radius: 100px;
        overflow: hidden;
        margin-bottom: 28px;
    }
 
    .progress-bar-fill {
        height: 100%;
        border-radius: 100px;
        background: linear-gradient(90deg, #e07000, var(--orange), var(--orange-light));
        box-shadow: 0 0 16px rgba(255,140,0,0.45);
        transition: width .6s cubic-bezier(.4,0,.2,1);
    }
 
   
    .steps-row {
        display: flex;
        justify-content: space-between;
        gap: 4px;
    }
 
    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        min-width: 0;
    }
 
    .step-circle {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .72rem;
        font-weight: 700;
        border: 2px solid transparent;
        margin-bottom: 8px;
        flex-shrink: 0;
        transition: all .3s ease;
    }
 
    .step-circle.done {
        background: linear-gradient(135deg, var(--orange), #e07000);
        border-color: var(--orange);
        color: #000;
        box-shadow: 0 0 14px rgba(255,140,0,0.4);
    }
 
    .step-circle.pending {
        background: rgba(255,255,255,0.04);
        border-color: var(--border);
        color: var(--text-dim);
    }
 
    .step-circle.current {
        background: var(--orange-glow);
        border-color: var(--orange);
        color: var(--orange);
        box-shadow: 0 0 0 4px rgba(255,140,0,0.12);
    }
 
    .step-label {
        font-size: .65rem;
        font-weight: 600;
        letter-spacing: .3px;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
        text-align: center;
    }
 
    .step-label.done   { color: var(--orange-light); }
    .step-label.pending { color: var(--text-dim); }
    .step-label.current { color: var(--orange); }
 
    .route-box {
        border-radius: var(--radius-sm);
        padding: 16px;
        border: 1px solid var(--border);
        background: rgba(255,255,255,0.03);
        transition: border-color .2s;
    }
 
    .route-box:hover { border-color: var(--border-accent); }
 
    .route-box .label-tiny {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
 
    .route-box .route-name {
        font-family: 'Syne', sans-serif;
        font-size: .95rem;
        font-weight: 700;
        color: var(--text-primary);
    }
 
    .route-box .route-city {
        font-size: .82rem;
        color: var(--orange-light);
        font-weight: 600;
        margin-top: 2px;
    }
 
    .route-box .route-addr {
        font-size: .74rem;
        color: var(--text-muted);
        margin-top: 2px;
        line-height: 1.4;
    }
 
    .route-from .label-tiny { color: var(--success); }
    .route-to   .label-tiny { color: var(--info); }
 
    /* arrow between route boxes */
    .route-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--orange);
        font-size: 1.1rem;
        padding: 0 4px;
        flex-shrink: 0;
    }
 

    .divider-line {
        height: 1px;
        background: var(--border);
        margin: 18px 0;
    }
 
    .meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
 
    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
 
    .meta-item .meta-label {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: var(--text-dim);
    }
 
    .meta-item .meta-value {
        font-size: .85rem;
        font-weight: 600;
        color: var(--text-primary);
    }
 
    .meta-item .meta-value.accent {
        color: var(--orange-light);
        font-family: 'Syne', sans-serif;
    }
 

    .timeline-scroll {
        max-height: 320px;
        overflow-y: auto;
        padding-right: 4px;
    }
 
    .timeline-scroll::-webkit-scrollbar { width: 3px; }
    .timeline-scroll::-webkit-scrollbar-track { background: transparent; }
    .timeline-scroll::-webkit-scrollbar-thumb {
        background: var(--border-accent);
        border-radius: 100px;
    }
 
    .timeline-item {
        display: flex;
        gap: 14px;
        margin-bottom: 20px;
        position: relative;
    }
 
    .timeline-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
    }
 
    .timeline-dot {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: var(--orange-glow);
        border: 2px solid var(--border-accent);
        display: flex; align-items: center; justify-content: center;
        color: var(--orange);
        font-size: .75rem;
        flex-shrink: 0;
    }
 
    .timeline-line {
        width: 2px;
        flex: 1;
        min-height: 20px;
        background: linear-gradient(180deg, var(--border-accent) 0%, var(--border) 100%);
        margin-top: 4px;
    }
 
    .timeline-content {
        padding-top: 4px;
        padding-bottom: 4px;
    }
 
    .timeline-status {
        font-size: .84rem;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.3;
    }
 
    .timeline-location {
        font-size: .75rem;
        color: var(--text-muted);
        margin-top: 3px;
        display: flex; align-items: center; gap: 4px;
    }
 
    .timeline-note {
        font-size: .75rem;
        color: var(--text-muted);
        margin-top: 2px;
        font-style: italic;
    }
 
    .timeline-time {
        font-size: .67rem;
        color: var(--text-dim);
        margin-top: 5px;
        font-weight: 500;
        letter-spacing: .2px;
    }
 
    .timeline-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
        color: var(--text-dim);
        font-size: .82rem;
        gap: 10px;
    }
 
    .timeline-empty i {
        font-size: 2rem;
        color: var(--border);
    }
 
   
    @media (max-width: 768px) {
        .page-header .tracking-id { font-size: 1.15rem; }
        .steps-row { gap: 2px; }
        .step-circle { width: 26px; height: 26px; font-size: .6rem; }
        .step-label { font-size: .58rem; }
        .glass-card .card-body-custom { padding: 16px; }
        .meta-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
    }
 
    @media (max-width: 480px) {
        .steps-row { overflow-x: auto; padding-bottom: 4px; }
        .step-item { min-width: 60px; }
        .route-arrow { display: none; }
    }
 
  
    .animate-in {
        opacity: 0;
        transform: translateY(18px);
        animation: fadeUp .5s ease forwards;
    }
    .animate-in:nth-child(1) { animation-delay: .05s; }
    .animate-in:nth-child(2) { animation-delay: .12s; }
    .animate-in:nth-child(3) { animation-delay: .19s; }
    .animate-in:nth-child(4) { animation-delay: .26s; }
 
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
</style>
 
<div class="parcel-page">
 
    
    <div class="page-header animate-in">
        <div>
            <h5 class="tracking-id">
                Parcel <span>#{{ $parcel->tracking_id }}</span>
            </h5>
            <div class="booked-on">
                Booked on {{ $parcel->created_at->format('d M Y, h:i A') }}
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('user.invoices.download', $parcel->id) }}" class="btn-glass">
                <i class="bi bi-download"></i> Invoice PDF
            </a>
            @if(in_array($parcel->status, ['pending','confirmed']))
            <form action="{{ route('user.parcels.cancel', $parcel->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to cancel this parcel?')" style="margin:0">
                @csrf
                <button type="submit" class="btn-glass btn-glass-danger">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
            </form>
            @endif
        </div>
    </div>
 
    <div class="row g-4">
 
       
        <div class="col-12 animate-in">
            <div class="glass-card">
                <div class="card-header-custom">
                    <div class="icon-dot" style="background:rgba(255,140,0,.15);color:var(--orange)">
                        <i class="bi bi-broadcast"></i>
                    </div>
                    Delivery Status
                    <div class="ms-auto">
                        {!! $parcel->status_badge !!}
                    </div>
                </div>
                <div class="card-body-custom">
                    <div class="progress-track">
                        <div class="progress-bar-wrapper">
                            <div class="progress-bar-fill" style="width:{{ $parcel->progress_percent }}%"></div>
                        </div>
 
                        @php
                            $statuses    = ['pending','confirmed','picked_up','in_transit','out_for_delivery','delivered'];
                            $labels      = ['Booked','Confirmed','Picked Up','In Transit','Out for Delivery','Delivered'];
                            $currentIdx  = array_search($parcel->status, $statuses);
                        @endphp
 
                        <div class="steps-row">
                            @foreach($statuses as $i => $s)
                            @php
                                $thisIdx = $i;
                                $state   = $thisIdx < $currentIdx ? 'done' : ($thisIdx == $currentIdx ? 'current' : 'pending');
                            @endphp
                            <div class="step-item">
                                <div class="step-circle {{ $state }}">
                                    @if($state === 'done')
                                        <i class="bi bi-check2"></i>
                                    @elseif($state === 'current')
                                        <i class="bi bi-circle-fill" style="font-size:.4rem"></i>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </div>
                                <div class="step-label {{ $state }}">{{ $labels[$i] }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
 

        <div class="col-md-6 animate-in">
            <div class="glass-card h-100">
                <div class="card-header-custom">
                    <div class="icon-dot" style="background:rgba(255,140,0,.12);color:var(--orange)">
                        <i class="bi bi-map"></i>
                    </div>
                    Route Info
                </div>
                <div class="card-body-custom">
 
       
                    <div class="d-flex gap-3 align-items-stretch">
                        <div class="route-box route-from flex-fill">
                            <div class="label-tiny">From</div>
                            <div class="route-name">{{ $parcel->sender_name }}</div>
                            <div class="route-city">{{ $parcel->pickup_city }}</div>
                            <div class="route-addr">{{ $parcel->pickup_address }}</div>
                        </div>
                        <div class="route-arrow">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                        <div class="route-box route-to flex-fill">
                            <div class="label-tiny">To</div>
                            <div class="route-name">{{ $parcel->receiver_name }}</div>
                            <div class="route-city">{{ $parcel->delivery_city }}</div>
                            <div class="route-addr">{{ $parcel->delivery_address }}</div>
                        </div>
                    </div>
 
                    <div class="divider-line"></div>
 
                    <div class="meta-grid">
                        <div class="meta-item">
                            <span class="meta-label">Parcel Type</span>
                            <span class="meta-value">{{ $parcel->parcel_type_label }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Weight</span>
                            <span class="meta-value">{{ $parcel->weight }} KG</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Delivery</span>
                            <span class="meta-value">{{ $parcel->delivery_type_label }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Fragile</span>
                            <span class="meta-value">{{ $parcel->is_fragile ? 'Yes' : 'No' }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Payment</span>
                            <span class="meta-value">{{ strtoupper($parcel->payment_method) }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Total Charge</span>
                            <span class="meta-value accent">Rs. {{ number_format($parcel->total_charge, 0) }}</span>
                        </div>
                    </div>
 
                </div>
            </div>
        </div>
 
      
        <div class="col-md-6 animate-in">
            <div class="glass-card h-100">
                <div class="card-header-custom">
                    <div class="icon-dot" style="background:rgba(56,189,248,.1);color:var(--info)">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    Tracking History
                </div>
                <div class="card-body-custom">
                    <div class="timeline-scroll">
                        @forelse($parcel->trackings as $track)
                        <div class="timeline-item">
                            <div class="timeline-left">
                                <div class="timeline-dot">
                                    <i class="bi bi-check2"></i>
                                </div>
                                @if(!$loop->last)
                                <div class="timeline-line"></div>
                                @endif
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-status">
                                    {{ ucwords(str_replace('_', ' ', $track->status)) }}
                                </div>
                                @if($track->location)
                                <div class="timeline-location">
                                    <i class="bi bi-geo-alt-fill" style="color:var(--orange);font-size:.7rem"></i>
                                    {{ $track->location }}
                                </div>
                                @endif
                                @if($track->note)
                                <div class="timeline-note">{{ $track->note }}</div>
                                @endif
                                <div class="timeline-time">
                                    {{ $track->created_at->format('d M Y, h:i A') }}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="timeline-empty">
                            <i class="bi bi-hourglass-split"></i>
                            <span>No tracking updates yet.</span>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
 
    </div>
</div>
 
@endsection
 