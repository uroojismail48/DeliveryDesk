{{-- ============================================================
     resources/views/user/parcels/track.blade.php  (PUBLIC)
     Dark Glass + Orange Theme — Professional & Responsive
     ============================================================ --}}
@extends('layouts.user')
@section('title', 'Track Parcel')
 
@section('breadcrumb')
    <li class="breadcrumb-item active">Track Parcel</li>
@endsection
 
@section('content')
 
<style>
    @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');
 
    :root {
        --bg-card:        rgba(255,255,255,0.045);
        --bg-card-hover:  rgba(255,255,255,0.07);
        --border:         rgba(255,255,255,0.08);
        --border-accent:  rgba(255,140,0,0.35);
        --orange:         #ff8c00;
        --orange-light:   #ffb347;
        --orange-glow:    rgba(255,140,0,0.14);
        --text-primary:   #f0f2f5;
        --text-muted:     #7b8494;
        --text-dim:       #3e4455;
        --success:        #22c55e;
        --success-glow:   rgba(34,197,94,0.12);
        --warning:        #facc15;
        --warning-glow:   rgba(250,204,21,0.12);
        --info:           #38bdf8;
        --radius-card:    16px;
        --radius-sm:      8px;
        --shadow-card:    0 4px 32px rgba(0,0,0,0.45);
        --shadow-glow:    0 0 40px rgba(255,140,0,0.07);
    }
 
  
    .track-page {
        font-family: 'DM Sans', sans-serif;
        color: var(--text-primary);
        min-height: 100vh;
        padding-bottom: 60px;
        position: relative;
    }
 
   
    .track-page::before,
    .track-page::after {
        content: '';
        position: fixed;
        border-radius: 50%;
        filter: blur(130px);
        pointer-events: none;
        z-index: 0;
    }
    .track-page::before {
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,140,0,0.11) 0%, transparent 70%);
        top: -100px; right: -60px;
    }
    .track-page::after {
        width: 340px; height: 340px;
        background: radial-gradient(circle, rgba(255,140,0,0.06) 0%, transparent 70%);
        bottom: 60px; left: -40px;
    }
 
    .track-page > * { position: relative; z-index: 1; }
 
    
    .track-hero {
        text-align: center;
        padding: 36px 0 28px;
    }
 
    .track-hero .hero-icon {
        width: 60px; height: 60px;
        border-radius: 16px;
        background: var(--orange-glow);
        border: 1px solid var(--border-accent);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        color: var(--orange);
        margin: 0 auto 18px;
        box-shadow: 0 0 28px rgba(255,140,0,0.18);
    }
 
    .track-hero h4 {
        font-family: 'Syne', sans-serif;
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -.5px;
        color: var(--text-primary);
        margin-bottom: 8px;
    }
 
    .track-hero h4 span { color: var(--orange); }
 
    .track-hero p {
        font-size: .88rem;
        color: var(--text-muted);
        margin: 0;
    }
 
    .search-glass {
        display: flex;
        align-items: center;
        gap: 0;
        background: var(--bg-card);
        backdrop-filter: blur(18px) saturate(1.4);
        -webkit-backdrop-filter: blur(18px) saturate(1.4);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card), var(--shadow-glow);
        overflow: hidden;
        transition: border-color .25s, box-shadow .25s;
        margin-bottom: 24px;
    }
 
    .search-glass:focus-within {
        border-color: var(--border-accent);
        box-shadow: var(--shadow-card), 0 0 0 3px rgba(255,140,0,0.12);
    }
 
    .search-glass .search-icon {
        padding: 0 18px;
        color: var(--text-dim);
        font-size: 1rem;
        flex-shrink: 0;
    }
 
    .search-glass input {
        flex: 1;
        background: transparent;
        border: none;
        outline: none;
        padding: 16px 0;
        font-family: 'DM Sans', sans-serif;
        font-size: .95rem;
        font-weight: 500;
        color: var(--text-primary);
        min-width: 0;
    }
 
    .search-glass input::placeholder { color: var(--text-dim); }
 
    .search-glass .search-btn {
        padding: 12px 28px;
        margin: 6px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--orange), #d97000);
        border: none;
        color: #000;
        font-family: 'Syne', sans-serif;
        font-size: .82rem;
        font-weight: 700;
        letter-spacing: .4px;
        cursor: pointer;
        flex-shrink: 0;
        transition: all .2s ease;
        box-shadow: 0 4px 16px rgba(255,140,0,0.28);
        white-space: nowrap;
    }
 
    .search-glass .search-btn:hover {
        background: linear-gradient(135deg, var(--orange-light), var(--orange));
        box-shadow: 0 6px 22px rgba(255,140,0,0.4);
        transform: translateY(-1px);
    }
 
   
    .alert-glass {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-radius: var(--radius-sm);
        border: 1px solid rgba(250,204,21,0.3);
        background: rgba(250,204,21,0.08);
        color: var(--warning);
        font-size: .84rem;
        font-weight: 500;
        margin-bottom: 20px;
    }
 
    .alert-glass i { font-size: 1rem; flex-shrink: 0; }
    .alert-glass strong { color: var(--orange-light); }
 
  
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
 
    .glass-card:hover {
        border-color: var(--border-accent);
        box-shadow: var(--shadow-card), 0 0 50px rgba(255,140,0,0.1);
    }
 
   
    .result-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }
 
    .result-tracking-id {
        font-family: 'Syne', sans-serif;
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -.3px;
    }
 
    .result-tracking-id span { color: var(--orange); }
 
    .result-route {
        font-size: .78rem;
        color: var(--text-muted);
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
 
    .result-route .city { color: var(--orange-light); font-weight: 600; }
 
    .card-body-custom { padding: 24px; }
 
  
    .progress-bar-wrapper {
        height: 6px;
        background: rgba(255,255,255,0.06);
        border-radius: 100px;
        overflow: hidden;
        margin-bottom: 10px;
    }
 
    .progress-bar-fill {
        height: 100%;
        border-radius: 100px;
        background: linear-gradient(90deg, #e07000, var(--orange), var(--orange-light));
        box-shadow: 0 0 16px rgba(255,140,0,0.45);
        transition: width .6s cubic-bezier(.4,0,.2,1);
    }
 
    .progress-label {
        text-align: right;
        font-size: .68rem;
        color: var(--orange-light);
        font-weight: 600;
        letter-spacing: .3px;
        margin-bottom: 24px;
    }
 
    
    .route-grid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 12px;
        align-items: center;
        margin-bottom: 24px;
    }
 
    .route-box {
        border-radius: var(--radius-sm);
        padding: 16px;
        border: 1px solid var(--border);
        background: rgba(255,255,255,0.03);
        transition: border-color .2s;
    }
    .route-box:hover { border-color: var(--border-accent); }
 
    .route-box .rb-label {
        font-size: .65rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
 
    .route-box.sender .rb-label { color: var(--success); }
    .route-box.receiver .rb-label { color: var(--info); }
 
    .route-box .rb-name {
        font-family: 'Syne', sans-serif;
        font-size: .9rem;
        font-weight: 700;
        color: var(--text-primary);
    }
 
    .route-box .rb-city {
        font-size: .78rem;
        color: var(--orange-light);
        font-weight: 600;
        margin-top: 3px;
    }
 
    .route-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--orange);
        font-size: 1.1rem;
        flex-shrink: 0;
    }
 
    /* ── Divider ── */
    .divider-line {
        height: 1px;
        background: var(--border);
        margin: 20px 0;
    }
 
    
    .section-title {
        font-family: 'Syne', sans-serif;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
 
    .section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }
 

    .timeline-item {
        display: flex;
        gap: 14px;
        margin-bottom: 20px;
    }
 
    .tl-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
    }
 
    .tl-dot {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: rgba(34,197,94,0.12);
        border: 2px solid rgba(34,197,94,0.35);
        display: flex; align-items: center; justify-content: center;
        color: var(--success);
        font-size: .8rem;
        flex-shrink: 0;
    }
 
    .tl-line {
        width: 2px;
        flex: 1;
        min-height: 18px;
        background: linear-gradient(180deg, rgba(34,197,94,0.3) 0%, var(--border) 100%);
        margin-top: 4px;
    }
 
    .tl-content { padding-top: 4px; }
 
    .tl-status {
        font-size: .85rem;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.3;
    }
 
    .tl-location {
        font-size: .74rem;
        color: var(--text-muted);
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
 
    .tl-location i { color: var(--orange); font-size: .68rem; }
 
    .tl-note {
        font-size: .74rem;
        color: var(--text-muted);
        margin-top: 2px;
        font-style: italic;
    }
 
    .tl-time {
        font-size: .67rem;
        color: var(--text-dim);
        margin-top: 5px;
        font-weight: 500;
        letter-spacing: .2px;
    }
 
  
    .tl-empty {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 8px 0;
    }
 
    .tl-empty-dot {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
        border: 2px dashed var(--border);
        display: flex; align-items: center; justify-content: center;
        color: var(--text-dim);
        font-size: .8rem;
        flex-shrink: 0;
    }
 
    .tl-empty-text {
        padding-top: 6px;
        font-size: .82rem;
        color: var(--text-muted);
        line-height: 1.5;
    }
 
    
    .animate-in {
        opacity: 0;
        transform: translateY(18px);
        animation: fadeUp .48s ease forwards;
    }
 
    .animate-in:nth-child(1) { animation-delay: .04s; }
    .animate-in:nth-child(2) { animation-delay: .12s; }
    .animate-in:nth-child(3) { animation-delay: .20s; }
    .animate-in:nth-child(4) { animation-delay: .28s; }
 
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
 
   
    @media (max-width: 576px) {
        .track-hero h4 { font-size: 1.3rem; }
        .route-grid { grid-template-columns: 1fr; }
        .route-arrow { display: none; }
        .result-topbar { flex-direction: column; align-items: flex-start; }
        .card-body-custom { padding: 16px; }
        .search-glass .search-btn { padding: 12px 18px; }
    }
</style>
 
<div class="track-page">
<div class="row justify-content-center">
<div class="col-lg-7 col-md-9">
 

    <div class="track-hero animate-in">
        <div class="hero-icon">
            <i class="bi bi-broadcast-pin"></i>
        </div>
        <h4>Track Your <span>Parcel</span></h4>
        <p>Enter your tracking ID to get real-time status updates.</p>
    </div>
 
    
    <div class="animate-in">
        <form method="GET" action="{{ route('parcel.track') }}">
            <div class="search-glass">
                <span class="search-icon"><i class="bi bi-search"></i></span>
                <input
                    type="text"
                    name="tracking_id"
                    placeholder="e.g. CS-20240101-ABCD"
                    value="{{ $trackingId ?? '' }}"
                    autocomplete="off"
                >
                <button type="submit" class="search-btn">
                    <i class="bi bi-arrow-right-circle me-1"></i> Track
                </button>
            </div>
        </form>
    </div>
 
    
    @if($trackingId && !$parcel)
    <div class="alert-glass animate-in">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>
            No parcel found with tracking ID <strong>{{ $trackingId }}</strong>.
            Please check the ID and try again.
        </span>
    </div>
    @endif
 

    @if($parcel)
    <div class="glass-card animate-in">
 
      
        <div class="result-topbar">
            <div>
                <div class="result-tracking-id">
                    <span>#</span>{{ $parcel->tracking_id }}
                </div>
                <div class="result-route">
                    <i class="bi bi-geo-alt-fill" style="color:var(--orange);font-size:.68rem"></i>
                    <span class="city">{{ $parcel->pickup_city }}</span>
                    <i class="bi bi-arrow-right" style="font-size:.7rem;color:var(--text-dim)"></i>
                    <span class="city">{{ $parcel->delivery_city }}</span>
                </div>
            </div>
            {!! $parcel->status_badge !!}
        </div>
 
        <div class="card-body-custom">
 
           
            <div class="progress-bar-wrapper">
                <div class="progress-bar-fill" style="width:{{ $parcel->progress_percent }}%"></div>
            </div>
            <div class="progress-label">{{ $parcel->progress_percent }}% Complete</div>
 
            
            <div class="route-grid">
                <div class="route-box sender">
                    <div class="rb-label">Sender</div>
                    <div class="rb-name">{{ $parcel->sender_name }}</div>
                    <div class="rb-city">{{ $parcel->pickup_city }}</div>
                </div>
                <div class="route-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>
                <div class="route-box receiver">
                    <div class="rb-label">Receiver</div>
                    <div class="rb-name">{{ $parcel->receiver_name }}</div>
                    <div class="rb-city">{{ $parcel->delivery_city }}</div>
                </div>
            </div>
 
            <div class="divider-line"></div>
 
          
            <div class="section-title">
                <i class="bi bi-clock-history" style="color:var(--orange)"></i>
                Tracking Updates
            </div>
 
            @forelse($parcel->trackings as $track)
            <div class="timeline-item">
                <div class="tl-left">
                    <div class="tl-dot">
                        <i class="bi bi-check2"></i>
                    </div>
                    @if(!$loop->last)
                    <div class="tl-line"></div>
                    @endif
                </div>
                <div class="tl-content">
                    <div class="tl-status">
                        {{ ucwords(str_replace('_', ' ', $track->status)) }}
                    </div>
                    @if($track->location)
                    <div class="tl-location">
                        <i class="bi bi-geo-alt-fill"></i>
                        {{ $track->location }}
                    </div>
                    @endif
                    @if($track->note)
                    <div class="tl-note">{{ $track->note }}</div>
                    @endif
                    <div class="tl-time">
                        {{ $track->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>
            </div>
            @empty
            <div class="tl-empty">
                <div class="tl-empty-dot">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="tl-empty-text">
                    No tracking updates yet. Your parcel has been booked and will be processed shortly.
                </div>
            </div>
            @endforelse
 
        </div>
    </div>
    @endif
 
</div>
</div>
</div>
 
@endsection
 