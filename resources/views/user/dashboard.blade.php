@extends('layouts.user')
 
@section('title', 'Dashboard')
 
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection
 
@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap');
 
    :root {
        --bg-base:      #0a0a0a;
        --bg-surface:   #111111;
        --bg-card:      #161616;
        --bg-hover:     #1c1c1c;
        --bg-input:     #1a1a1a;
        --border:       rgba(255,255,255,0.06);
        --border-hover: rgba(255,255,255,0.12);
        --orange:       #f97316;
        --orange-2:     #ea580c;
        --orange-3:     #c2410c;
        --orange-dim:   rgba(249,115,22,0.12);
        --orange-glow:  rgba(249,115,22,0.06);
        --text-1:       #f0f0f0;
        --text-2:       #888;
        --text-3:       #555;
        --r-sm:         8px;
        --r-md:         12px;
        --r-lg:         16px;
        --r-xl:         20px;
    }
 
    body {
        background: var(--bg-base) !important;
        color: var(--text-1) !important;
        font-family: 'DM Sans', sans-serif !important;
    }
 
   
    .dash-page { padding: 24px; }
 
    
    .dash-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-xl);
        padding: 14px 20px;
        margin-bottom: 24px;
        gap: 16px;
    }
    .dash-header-left .greet {
        font-family: 'Syne', sans-serif;
        font-size: 17px;
        font-weight: 600;
        color: var(--text-1);
        line-height: 1.2;
    }
    .dash-header-left .greet span { color: var(--orange); }
    .dash-header-left .sub {
        font-size: 12px;
        color: var(--text-3);
        margin-top: 2px;
    }
    .dash-header-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }
 
    
    .notif-wrap { position: relative; }
    .notif-btn {
        width: 38px; height: 38px;
        background: var(--bg-input);
        border: 1px solid var(--border);
        border-radius: var(--r-sm);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        color: var(--text-2);
        font-size: 18px;
        position: relative;
        transition: border-color .2s, color .2s;
    }
    .notif-btn:hover { border-color: var(--orange); color: var(--orange); }
    .notif-dot {
        position: absolute;
        top: -4px; right: -4px;
        width: 17px; height: 17px;
        background: var(--orange);
        border-radius: 50%;
        font-size: 10px;
        font-weight: 600;
        display: flex; align-items: center; justify-content: center;
        color: #fff;
        border: 2px solid var(--bg-card);
        font-family: 'Syne', sans-serif;
    }
 
    
    .notif-dropdown {
        position: absolute;
        top: 46px; right: 0;
        width: 310px;
        background: var(--bg-card);
        border: 1px solid var(--border-hover);
        border-radius: var(--r-lg);
        z-index: 999;
        overflow: hidden;
        opacity: 0;
        pointer-events: none;
        transform: translateY(-6px);
        transition: opacity .2s, transform .2s;
    }
    .notif-dropdown.open {
        opacity: 1;
        pointer-events: all;
        transform: translateY(0);
    }
    .nd-head {
        padding: 13px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border);
    }
    .nd-head-title {
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-1);
    }
    .nd-mark-all {
        font-size: 11px;
        color: var(--orange);
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
        font-family: 'DM Sans', sans-serif;
    }
    .nd-mark-all:hover { text-decoration: underline; }
    .nd-list { max-height: 300px; overflow-y: auto; }
    .nd-list::-webkit-scrollbar { width: 4px; }
    .nd-list::-webkit-scrollbar-track { background: transparent; }
    .nd-list::-webkit-scrollbar-thumb { background: var(--border-hover); border-radius: 4px; }
    .nd-item {
        padding: 11px 16px;
        border-bottom: 1px solid var(--border);
        cursor: pointer;
        transition: background .15s;
        position: relative;
    }
    .nd-item:last-child { border-bottom: none; }
    .nd-item:hover { background: var(--bg-hover); }
    .nd-item.unread { border-left: 2px solid var(--orange); padding-left: 14px; }
    .nd-item-title {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-1);
        margin-bottom: 2px;
    }
    .nd-item-msg {
        font-size: 11px;
        color: var(--text-2);
        line-height: 1.45;
        margin-bottom: 3px;
    }
    .nd-item-time { font-size: 10px; color: var(--text-3); }
    .nd-footer {
        padding: 10px 16px;
        text-align: center;
        border-top: 1px solid var(--border);
    }
    .nd-footer a {
        font-size: 12px;
        color: var(--orange);
        text-decoration: none;
    }
    .nd-footer a:hover { text-decoration: underline; }

    .user-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: var(--orange-dim);
        border: 1px solid rgba(249,115,22,0.3);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--orange);
        flex-shrink: 0;
    }

    .btn-book-parcel {
        background: var(--orange);
        color: #fff !important;
        border: none;
        border-radius: var(--r-sm);
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: background .2s, transform .15s;
        white-space: nowrap;
    }
    .btn-book-parcel:hover {
        background: var(--orange-2);
        transform: translateY(-1px);
        color: #fff !important;
    }
    .btn-book-parcel:active { transform: scale(0.98); }
 
   
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) { .stats-row { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .stats-row { grid-template-columns: 1fr 1fr; } }
 
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        transition: border-color .2s;
    }
    .stat-card:hover { border-color: var(--border-hover); }
    .stat-card.primary-stat {
        border-color: rgba(249,115,22,0.25);
        background: linear-gradient(135deg, rgba(249,115,22,0.08) 0%, var(--bg-card) 100%);
    }
    .stat-label {
        font-size: 11px;
        color: var(--text-3);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 6px;
    }
    .stat-value {
        font-family: 'Syne', sans-serif;
        font-size: 30px;
        font-weight: 700;
        color: var(--text-1);
        line-height: 1;
    }
    .stat-card.primary-stat .stat-value { color: var(--orange); }
    .stat-icon-wrap {
        width: 40px; height: 40px;
        border-radius: var(--r-sm);
        background: var(--bg-hover);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        color: var(--text-3);
        flex-shrink: 0;
        border: 1px solid var(--border);
    }
    .stat-card.primary-stat .stat-icon-wrap {
        background: var(--orange-dim);
        color: var(--orange);
        border-color: rgba(249,115,22,0.2);
    }
 
    /* ── Main Grid ── */
    .main-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 14px;
    }
    @media (max-width: 900px) { .main-grid { grid-template-columns: 1fr; } }
 

    .panel {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        overflow: hidden;
    }
    .panel-head {
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border);
    }
    .panel-title {
        font-family: 'Syne', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-1);
    }
    .panel-link {
        font-size: 11px;
        color: var(--orange);
        text-decoration: none;
        border: 1px solid rgba(249,115,22,0.25);
        border-radius: 6px;
        padding: 4px 12px;
        transition: background .2s;
    }
    .panel-link:hover {
        background: var(--orange-dim);
        color: var(--orange);
    }
 
    /* ── Parcel Row ── */
    .parcel-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 18px;
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }
    .parcel-row:last-child { border-bottom: none; }
    .parcel-row:hover { background: var(--bg-hover); }
    .parcel-icon-box {
        width: 38px; height: 38px;
        border-radius: var(--r-sm);
        background: var(--bg-input);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        color: var(--orange);
        flex-shrink: 0;
    }
    .parcel-info { flex: 1; min-width: 0; }
    .parcel-tid {
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-1);
        margin-bottom: 2px;
    }
    .parcel-route { font-size: 11px; color: var(--text-3); }
    .parcel-right { text-align: right; flex-shrink: 0; }
    .parcel-charge { font-size: 11px; color: var(--text-3); margin-top: 4px; }
    .btn-view {
        width: 32px; height: 32px;
        background: var(--bg-input);
        border: 1px solid var(--border);
        border-radius: var(--r-sm);
        display: flex; align-items: center; justify-content: center;
        color: var(--text-2);
        font-size: 16px;
        text-decoration: none;
        flex-shrink: 0;
        transition: border-color .2s, color .2s;
    }
    .btn-view:hover { border-color: var(--orange); color: var(--orange); }
 
  
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: var(--text-3);
    }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; }
    .empty-state a { color: var(--orange); text-decoration: none; }
 
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        font-size: 10px;
        font-weight: 500;
        padding: 3px 9px;
        border-radius: 20px;
        letter-spacing: 0.3px;
        font-family: 'Syne', sans-serif;
    }
    .badge-pending  { background: rgba(245,158,11,0.1);  color: #f59e0b; border: 1px solid rgba(245,158,11,0.2); }
    .badge-transit  { background: rgba(96,165,250,0.1);  color: #60a5fa; border: 1px solid rgba(96,165,250,0.2); }
    .badge-delivered{ background: rgba(74,222,128,0.1);  color: #4ade80; border: 1px solid rgba(74,222,128,0.2); }
    .badge-cancelled{ background: rgba(248,113,113,0.1); color: #f87171; border: 1px solid rgba(248,113,113,0.2); }
 
  
    .n-item {
        padding: 12px 18px;
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }
    .n-item:last-child { border-bottom: none; }
    .n-item:hover { background: var(--bg-hover); }
    .n-item.unread { border-left: 2px solid var(--orange); padding-left: 16px; }
    .n-item-title { font-size: 12px; font-weight: 500; color: var(--text-1); margin-bottom: 2px; }
    .n-item-msg   { font-size: 11px; color: var(--text-2); line-height: 1.45; margin-bottom: 3px; }
    .n-item-time  { font-size: 10px; color: var(--text-3); }
</style>
@endpush
 
@section('content')
 
<div class="dash-page">
 
  
    <div class="dash-header">
        <div class="dash-header-left">
            <div class="greet">Welcome back, <span>{{ auth()->user()->name }}</span></div>
            <div class="sub">Here's what's happening with your parcels today.</div>
        </div>
        <div class="dash-header-right">
 
        
 
     
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name)[1] ?? 'U', 0, 1)) }}
            </div>
 
        
            <a href="{{ route('user.parcels.create') }}" class="btn-book-parcel">
                <i class="bi bi-plus-lg"></i> Book Parcel
            </a>
        </div>
    </div>
 
    <div class="stats-row">
        <div class="stat-card primary-stat">
            <div>
                <div class="stat-label">Total Parcels</div>
                <div class="stat-value">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-icon-wrap">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Pending</div>
                <div class="stat-value">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat-icon-wrap">
                <i class="bi bi-clock"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">In Transit</div>
                <div class="stat-value">{{ $stats['in_transit'] }}</div>
            </div>
            <div class="stat-icon-wrap">
                <i class="bi bi-truck"></i>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-label">Delivered</div>
                <div class="stat-value">{{ $stats['delivered'] }}</div>
            </div>
            <div class="stat-icon-wrap">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>
 
 
    <div class="main-grid">
 
      
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">Recent Parcels</div>
                <a href="{{ route('user.parcels.index') }}" class="panel-link">View All</a>
            </div>
            <div>
                @forelse($recentParcels as $parcel)
                <div class="parcel-row">
                    <div class="parcel-icon-box">
                        <i class="bi bi-box2"></i>
                    </div>
                    <div class="parcel-info">
                        <div class="parcel-tid">{{ $parcel->tracking_id }}</div>
                        <div class="parcel-route">{{ $parcel->pickup_city }} &rarr; {{ $parcel->delivery_city }}</div>
                    </div>
                    <div class="parcel-right">
                        {!! $parcel->status_badge !!}
                        <div class="parcel-charge">Rs. {{ number_format($parcel->total_charge, 0) }}</div>
                    </div>
                    <a href="{{ route('user.parcels.show', $parcel->id) }}" class="btn-view">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    No parcels yet. <a href="{{ route('user.parcels.create') }}">Book your first parcel</a>
                </div>
                @endforelse
            </div>
        </div>
 
      
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">Notifications</div>
                <a href="{{ route('user.notifications.index') }}" class="panel-link">All</a>
            </div>
            <div>
                @forelse($notifications as $notif)
                <div class="n-item {{ $notif->is_read ? '' : 'unread' }}">
                    <div class="n-item-title">{{ $notif->title }}</div>
                    <div class="n-item-msg">{{ Str::limit($notif->message, 60) }}</div>
                    <div class="n-item-time">{{ $notif->created_at->diffForHumans() }}</div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-bell-slash"></i>
                    <div style="font-size:13px">No new notifications</div>
                </div>
                @endforelse
            </div>
        </div>
 
    </div>
</div>
 
@endsection
 
@push('scripts')
<script>
    const notifToggle   = document.getElementById('notifToggle');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifWrap     = document.getElementById('notifWrap');
 
    notifToggle.addEventListener('click', function () {
        notifDropdown.classList.toggle('open');
    });
 
    notifToggle.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            notifDropdown.classList.toggle('open');
        }
    });
 
    document.addEventListener('click', function (e) {
        if (!notifWrap.contains(e.target)) {
            notifDropdown.classList.remove('open');
        }
    });
</script>
@endpush