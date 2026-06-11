<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');
 
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
        :root {
            --bg-base:        #0d0f14;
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
            --radius-card:    16px;
            --radius-sm:      8px;
            --shadow-card:    0 4px 32px rgba(0,0,0,0.45);
            --shadow-glow:    0 0 40px rgba(255,140,0,0.07);
        }
 
        html, body {
            min-height: 100vh;
            background: var(--bg-base);
            font-family: 'DM Sans', sans-serif;
            color: var(--text-primary);
        }
 
      
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(130px);
            pointer-events: none;
            z-index: 0;
        }
        body::before {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(255,140,0,0.11) 0%, transparent 70%);
            top: -100px; right: -60px;
        }
        body::after {
            width: 340px; height: 340px;
            background: radial-gradient(circle, rgba(255,140,0,0.06) 0%, transparent 70%);
            bottom: 60px; left: -40px;
        }
 
     
        .page {
            position: relative;
            z-index: 1;
            max-width: 680px;
            margin: 0 auto;
            padding: 48px 20px 60px;
        }
   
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
 
        .page-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
 
        .title-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: var(--orange-glow);
            border: 1px solid var(--border-accent);
            display: flex; align-items: center; justify-content: center;
            color: var(--orange);
            font-size: 1.1rem;
            box-shadow: 0 0 24px rgba(255,140,0,0.18);
            flex-shrink: 0;
        }
 
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--text-primary);
        }
 
       
        .unread-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            padding: 0 7px;
            border-radius: 100px;
            background: linear-gradient(135deg, var(--orange), #d97000);
            color: #000;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .2px;
            box-shadow: 0 2px 10px rgba(255,140,0,0.35);
            margin-left: 6px;
        }
 
     
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(18px) saturate(1.4);
            -webkit-backdrop-filter: blur(18px) saturate(1.4);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card), var(--shadow-glow);
            overflow: hidden;
        }
 
      
        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
            position: relative;
            transition: background .18s ease;
        }
 
        .notif-item:last-child { border-bottom: none; }
 
        .notif-item:hover { background: rgba(255,140,0,0.03); }
 
     
        .notif-item.unread::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, var(--orange), var(--orange-light));
            border-radius: 0 2px 2px 0;
        }
 
      
        .notif-dot {
            width: 38px; height: 38px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            flex-shrink: 0;
            margin-top: 2px;
            transition: all .2s;
        }
 
        .notif-item.unread  .notif-dot {
            background: var(--orange-glow);
            border: 1.5px solid var(--border-accent);
            color: var(--orange);
        }
 
        .notif-item.read .notif-dot {
            background: rgba(255,255,255,0.04);
            border: 1.5px solid var(--border);
            color: var(--text-dim);
        }
 
       
        .notif-content { flex: 1; min-width: 0; }
 
        .notif-title {
            font-family: 'Syne', sans-serif;
            font-size: .92rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.3;
            margin-bottom: 5px;
        }
 
        .notif-item.read .notif-title { color: var(--text-muted); font-weight: 600; }
 
        .notif-message {
            font-size: .8rem;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 10px;
        }
 
        .notif-item.read .notif-message { color: var(--text-dim); }
 

        .notif-footer {
            display: flex;
            align-items: center;
            gap: 10px;
        }
 
        
        .btn-mark-read {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 14px;
            border-radius: 100px;
            border: 1px solid var(--border-accent);
            background: var(--orange-glow);
            color: var(--orange-light);
            font-family: 'DM Sans', sans-serif;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .2px;
            cursor: pointer;
            transition: all .2s ease;
        }
 
        .btn-mark-read:hover {
            background: rgba(255,140,0,0.22);
            border-color: var(--orange);
            color: var(--orange-light);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(255,140,0,0.2);
        }
 
      
        .read-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: var(--text-dim);
        }
 
        .read-tag i { font-size: .72rem; color: var(--success); }
 
      
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 64px 24px;
            gap: 12px;
            text-align: center;
        }
 
        .empty-icon {
            width: 64px; height: 64px;
            border-radius: 18px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            color: var(--text-dim);
            margin-bottom: 4px;
        }
 
        .empty-title {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
        }
 
        .empty-sub {
            font-size: .8rem;
            color: var(--text-muted);
            max-width: 240px;
        }
 
        
        .animate-in {
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .45s ease forwards;
        }
        .animate-in:nth-child(1) { animation-delay: .04s; }
        .animate-in:nth-child(2) { animation-delay: .12s; }
 
        .notif-item {
            opacity: 0;
            animation: fadeUp .4s ease forwards;
        }
 
        .notif-item:nth-child(1)  { animation-delay: .10s; }
        .notif-item:nth-child(2)  { animation-delay: .15s; }
        .notif-item:nth-child(3)  { animation-delay: .20s; }
        .notif-item:nth-child(4)  { animation-delay: .25s; }
        .notif-item:nth-child(5)  { animation-delay: .30s; }
        .notif-item:nth-child(6)  { animation-delay: .35s; }
        .notif-item:nth-child(7)  { animation-delay: .40s; }
        .notif-item:nth-child(8)  { animation-delay: .45s; }
        .notif-item:nth-child(9)  { animation-delay: .50s; }
        .notif-item:nth-child(10) { animation-delay: .55s; }
 
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
 
        /* ── Responsive ── */
        @media (max-width: 480px) {
            .page { padding: 28px 14px 48px; }
            .page-title { font-size: 1.15rem; }
            .notif-item { padding: 16px; gap: 12px; }
        }
    </style>
</head>
<body>
 
<div class="page">

    <div class="page-header animate-in">
        <div class="page-title-wrap">
            <div class="title-icon">
                <i class="bi bi-bell-fill"></i>
            </div>
            <div class="page-title">
                Notifications
                @php $unreadCount = $notifications->where('is_read', false)->count(); @endphp
                @if($unreadCount > 0)
                    <span class="unread-badge">{{ $unreadCount }}</span>
                @endif
            </div>
        </div>
    </div>
 

    <div class="glass-card animate-in">
 
        @forelse($notifications as $notification)
 
        <div class="notif-item {{ $notification->is_read ? 'read' : 'unread' }}">
 
          
            <div class="notif-dot">
                @if($notification->is_read)
                    <i class="bi bi-check2"></i>
                @else
                    <i class="bi bi-bell-fill"></i>
                @endif
            </div>
 
            
            <div class="notif-content">
                <div class="notif-title">{{ $notification->title }}</div>
                <div class="notif-message">{{ $notification->message }}</div>
 
                <div class="notif-footer">
                    @if(!$notification->is_read)
                        <form method="POST"
                              action="{{ route('user.notifications.markRead', $notification->id) }}"
                              style="margin:0">
                            @csrf
                            <button type="submit" class="btn-mark-read">
                                <i class="bi bi-check2-circle"></i> Mark as Read
                            </button>
                        </form>
                    @else
                        <span class="read-tag">
                            <i class="bi bi-check2-all"></i> Read
                        </span>
                    @endif
                </div>
            </div>
 
        </div>
 
        @empty
 
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-bell-slash"></i>
            </div>
            <div class="empty-title">All caught up</div>
            <div class="empty-sub">You have no notifications at the moment.</div>
        </div>
 
        @endforelse
 
    </div>
 
</div>
 
</body>
</html>