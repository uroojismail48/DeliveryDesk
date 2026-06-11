<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DeliveryDesk') | Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w:  260px;
            --bg-base:    #0a0a0a;
            --bg-surface: #111111;
            --bg-card:    #161616;
            --bg-hover:   #1c1c1c;
            --border:     rgba(255,255,255,0.06);
            --border-2:   rgba(255,255,255,0.10);
            --orange:     #f97316;
            --orange-dim: rgba(249,115,22,0.12);
            --text-1:     #f0f0f0;
            --text-2:     #888888;
            --text-3:     #555555;
            --r-sm:       8px;
            --r-md:       12px;
            --r-lg:       16px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            background: var(--bg-base) !important;
            color: var(--text-1) !important;
            font-family: 'DM Sans', sans-serif !important;
            margin: 0;
        }


        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: width .25s ease;
        }

        .sidebar-brand {
            padding: 20px 20px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .sidebar-brand-icon {
            width: 34px; height: 34px;
            background: var(--orange-dim);
            border: 1px solid rgba(249,115,22,0.25);
            border-radius: var(--r-sm);
            display: flex; align-items: center; justify-content: center;
            color: var(--orange);
            font-size: 17px;
            flex-shrink: 0;
        }
        .sidebar-brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 15px; font-weight: 700;
            color: var(--text-1);
            white-space: nowrap;
        }
        .sidebar-brand-name span { color: var(--orange); }

        .sidebar-nav { padding: 12px 0; flex: 1; overflow-y: auto; }
        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: var(--border-2); border-radius: 3px; }

        .nav-section {
            font-size: 10px; font-weight: 700;
            color: var(--text-3);
            padding: 14px 20px 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            color: var(--text-2);
            font-size: 13.5px;
            text-decoration: none;
            border-left: 2px solid transparent;
            border-right: none; border-top: none; border-bottom: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            white-space: nowrap;
            transition: color .18s, background .18s, border-color .18s;
        }
        .sidebar-link i {
            font-size: 16px; width: 18px;
            text-align: center; flex-shrink: 0;
        }
        .sidebar-link:hover {
            color: var(--text-1);
            background: var(--bg-hover);
            border-left-color: var(--border-2);
        }
        .sidebar-link.active {
            color: var(--orange);
            background: var(--orange-dim);
            border-left-color: var(--orange);
        }

        .sidebar-badge {
            margin-left: auto;
            background: var(--orange);
            color: #fff;
            font-size: 10px; font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            font-family: 'Syne', sans-serif;
            flex-shrink: 0;
        }

        .branch-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 20px;
            color: var(--text-2);
            font-size: 13.5px;
            border-left: 2px solid transparent;
            border-right: none; border-top: none; border-bottom: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            white-space: nowrap;
            transition: color .18s, background .18s, border-color .18s;
        }
        .branch-toggle:hover {
            color: var(--text-1);
            background: var(--bg-hover);
            border-left-color: var(--border-2);
        }
        .branch-toggle.active-parent {
            color: var(--orange);
            background: var(--orange-dim);
            border-left-color: var(--orange);
        }
        .branch-toggle .toggle-left {
            display: flex; align-items: center; gap: 10px;
        }
        .branch-toggle .toggle-left i {
            font-size: 16px; width: 18px;
            text-align: center; flex-shrink: 0;
        }
        .branch-caret {
            font-size: 11px;
            transition: transform .22s ease;
            flex-shrink: 0;
        }
        .branch-caret.open { transform: rotate(90deg); }

        .branch-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .25s ease;
            background: rgba(0,0,0,0.15);
            border-left: 2px solid rgba(249,115,22,0.2);
            margin-left: 20px;
        }
        .branch-submenu.open { max-height: 150px; }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 16px;
            color: var(--text-2);
            font-size: 12.5px;
            text-decoration: none;
            transition: color .15s, background .15s;
            white-space: nowrap;
        }
        .submenu-link i { font-size: 13px; width: 15px; text-align: center; flex-shrink: 0; }
        .submenu-link:hover { color: var(--text-1); background: var(--bg-hover); }
        .submenu-link.active { color: var(--orange); font-weight: 600; }

        .sidebar-footer {
            border-top: 1px solid var(--border);
            padding: 10px 0;
            flex-shrink: 0;
        }

        #main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        
        .top-navbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 11px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0; z-index: 99;
            gap: 12px;
        }

        .breadcrumb { margin: 0; }
        .breadcrumb-item a { color: var(--text-2); text-decoration: none; font-size: 12px; }
        .breadcrumb-item a:hover { color: var(--orange); }
        .breadcrumb-item.active { color: var(--text-3); font-size: 12px; }
        .breadcrumb-item + .breadcrumb-item::before { color: var(--text-3); }

        .btn-sidebar-toggle {
            width: 34px; height: 34px;
            background: var(--bg-card);
            border: 1px solid var(--border-2);
            border-radius: var(--r-sm);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-2);
            font-size: 18px;
            cursor: pointer;
            transition: border-color .2s, color .2s;
        }
        .btn-sidebar-toggle:hover { border-color: var(--orange); color: var(--orange); }

        .navbar-right { display: flex; align-items: center; gap: 10px; }

 
        .notif-wrap { position: relative; }
        .notif-btn {
            width: 36px; height: 36px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-2); font-size: 18px;
            cursor: pointer;
            transition: border-color .2s, color .2s;
        }
        .notif-btn:hover { border-color: var(--orange); color: var(--orange); }
        .notif-dot {
            position: absolute;
            top: -4px; right: -4px;
            width: 17px; height: 17px;
            background: var(--orange);
            border-radius: 50%;
            font-size: 10px; font-weight: 600;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            border: 2px solid var(--bg-surface);
            font-family: 'Syne', sans-serif;
        }

        .notif-dropdown {
            position: absolute;
            top: 44px; right: 0;
            width: 310px;
            background: var(--bg-card);
            border: 1px solid var(--border-2);
            border-radius: var(--r-lg);
            z-index: 999;
            overflow: hidden;
            opacity: 0; pointer-events: none;
            transform: translateY(-6px);
            transition: opacity .2s, transform .2s;
            box-shadow: 0 16px 48px rgba(0,0,0,0.5);
        }
        .notif-dropdown.open { opacity: 1; pointer-events: all; transform: translateY(0); }

        .nd-head {
            padding: 13px 16px;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid var(--border);
        }
        .nd-head-title { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 600; color: var(--text-1); }
        .nd-mark-all { font-size: 11px; color: var(--orange); background: none; border: none; padding: 0; cursor: pointer; }
        .nd-mark-all:hover { text-decoration: underline; }
        .nd-list { max-height: 280px; overflow-y: auto; }
        .nd-list::-webkit-scrollbar { width: 3px; }
        .nd-list::-webkit-scrollbar-thumb { background: var(--border-2); border-radius: 3px; }
        .nd-item { padding: 11px 16px; border-bottom: 1px solid var(--border); cursor: pointer; transition: background .15s; }
        .nd-item:last-child { border-bottom: none; }
        .nd-item:hover { background: var(--bg-hover); }
        .nd-item.unread { border-left: 2px solid var(--orange); padding-left: 14px; }
        .nd-item-title { font-size: 12px; font-weight: 500; color: var(--text-1); margin-bottom: 2px; }
        .nd-item-msg   { font-size: 11px; color: var(--text-2); line-height: 1.45; margin-bottom: 3px; }
        .nd-item-time  { font-size: 10px; color: var(--text-3); }
        .nd-empty { padding: 24px 16px; text-align: center; color: var(--text-3); font-size: 12px; }
        .nd-empty i { font-size: 28px; display: block; margin-bottom: 6px; }
        .nd-footer { padding: 10px 16px; text-align: center; border-top: 1px solid var(--border); }
        .nd-footer a { font-size: 12px; color: var(--orange); text-decoration: none; }
        .nd-footer a:hover { text-decoration: underline; }

        
        .user-pill {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            padding: 5px 10px 5px 5px;
            cursor: pointer;
            text-decoration: none !important;
            transition: border-color .2s;
        }
        .user-pill:hover { border-color: var(--border-2); }
        .user-pill::after { display: none !important; }
        .user-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--orange-dim);
            border: 1px solid rgba(249,115,22,0.3);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 11px; font-weight: 700;
            color: var(--orange);
            flex-shrink: 0; overflow: hidden;
        }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
        .user-name { font-size: 13px; color: var(--text-1); font-weight: 500; }
        .user-chevron { font-size: 12px; color: var(--text-3); }

        .dropdown-menu {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-2) !important;
            border-radius: var(--r-md) !important;
            box-shadow: 0 16px 48px rgba(0,0,0,0.5) !important;
            padding: 6px !important;
            min-width: 160px;
        }
        .dropdown-item {
            color: var(--text-2) !important;
            font-size: 13px !important;
            border-radius: var(--r-sm) !important;
            padding: 8px 12px !important;
            display: flex; align-items: center; gap: 8px;
            transition: background .15s, color .15s !important;
        }
        .dropdown-item:hover { background: var(--bg-hover) !important; color: var(--text-1) !important; }
        .dropdown-item.text-danger { color: #f87171 !important; }
        .dropdown-item.text-danger:hover { background: rgba(248,113,113,0.08) !important; }
        .dropdown-divider { border-color: var(--border) !important; margin: 4px 0 !important; }

        .page-content { padding: 24px; flex: 1; }

        .alert { border-radius: var(--r-md) !important; border: 1px solid var(--border-2) !important; font-size: 13.5px; }
        .alert-success { background: rgba(74,222,128,0.08) !important; color: #4ade80 !important; border-color: rgba(74,222,128,0.2) !important; }
        .alert-info    { background: rgba(96,165,250,0.08) !important; color: #60a5fa !important; border-color: rgba(96,165,250,0.2) !important; }
        .alert-danger  { background: rgba(248,113,113,0.08) !important; color: #f87171 !important; border-color: rgba(248,113,113,0.2) !important; }
        .btn-close { filter: invert(1) opacity(.5); }
        .btn-close:hover { filter: invert(1) opacity(.9); }

        
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 99;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.show { display: block; }

        @media (max-width: 768px) {
            #sidebar { width: 0; }
            #sidebar.open { width: var(--sidebar-w); }
            #main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>


<nav id="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-truck-front-fill"></i>
        </div>
        <div class="sidebar-brand-name">Delivery<span>Desk</span></div>
    </div>

    <div class="sidebar-nav">

        <div class="nav-section">Main</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="/admin/parcels"
           class="sidebar-link {{ request()->is('admin/parcels*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Parcel Management
        </a>

        <a href="/admin/customers"
           class="sidebar-link {{ request()->is('admin/customers*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Customer Management
        </a>

        <a href="/admin/riders"
           class="sidebar-link {{ request()->is('admin/riders*') ? 'active' : '' }}">
            <i class="bi bi-bicycle"></i> Rider Management
        </a>

        <a href="/admin/payments"
           class="sidebar-link {{ request()->is('admin/payments*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> Payment Management
        </a>

        <a href="/admin/agents"
           class="sidebar-link {{ request()->is('admin/agents*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Agent Management
        </a>

        
        <button type="button"
        class="branch-toggle {{ request()->is('admin/branches*') ? 'active-parent' : '' }}"
        id="branchToggle">
    <span class="toggle-left">
        <i class="bi bi-building"></i>
        Branch Management
    </span>
    <i class="bi bi-chevron-right branch-caret {{ request()->is('admin/branches*') ? 'open' : '' }}"
       id="branchCaret"></i>
</button>

<div class="branch-submenu {{ request()->is('admin/branches*') ? 'open' : '' }}" id="branchSubmenu">
    
    <a href="{{ route('admin.branches.index') }}"
       class="submenu-link {{ request()->is('admin/branches') ? 'active' : '' }}">
        <i class="bi bi-list-ul"></i> All Branches
    </a>

    <a href="{{ route('admin.branches.create') }}"
       class="submenu-link {{ request()->is('admin/branches/create') ? 'active' : '' }}">
        <i class="bi bi-plus-circle"></i> Add Branch
    </a>

</div>
        <div class="nav-section">Account</div>

        <a href="{{ route('user.notifications.index') }}"
           class="sidebar-link {{ request()->routeIs('user.notifications.*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i> Notifications
            @if(optional(auth()->user())->unreadNotificationsCount() > 0)
                <span class="sidebar-badge">{{ auth()->user()->unreadNotificationsCount() }}</span>
            @endif
        </a>

        <a href="{{ route('user.profile.show') }}"
           class="sidebar-link {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profile
        </a>

    </div>

    <div class="sidebar-footer">
        <div class="nav-section" style="padding-top:8px">System</div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="sidebar-link" style="color:#f87171">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>

</nav>


<div id="main-content">

    <div class="top-navbar">
        <div style="display:flex;align-items:center;gap:12px">
            <button class="btn-sidebar-toggle d-md-none" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>

        <div class="navbar-right">

            
            <div class="notif-wrap" id="notifWrap">
                <div class="notif-btn" id="notifToggle" role="button" tabindex="0" aria-label="Notifications">
                    <i class="bi bi-bell"></i>
                    @if(optional(auth()->user())->unreadNotificationsCount() > 0)
                        <div class="notif-dot">{{ auth()->user()->unreadNotificationsCount() }}</div>
                    @endif
                </div>

                <div class="notif-dropdown" id="notifDropdown">
                    <div class="nd-head">
                        <div class="nd-head-title">Notifications</div>
                        <button class="nd-mark-all">Mark all read</button>
                    </div>
                    <div class="nd-list" id="notifList">
                        <div class="nd-empty">
                            <i class="bi bi-arrow-clockwise"></i>
                            Loading...
                        </div>
                    </div>
                    <div class="nd-footer">
                        <a href="{{ route('user.notifications.index') }}">View all notifications</a>
                    </div>
                </div>
            </div>

         
            <div class="dropdown">
                <a href="#" class="user-pill dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar">
                        @if(auth()->check() && auth()->user()->profile_photo_url)
                            <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name ?? 'A U')[1] ?? 'U', 0, 1)) }}
                        @endif
                    </div>
                    <span class="user-name d-none d-md-inline">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <i class="bi bi-chevron-down user-chevron"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('user.profile.show') }}">
                            <i class="bi bi-person"></i> Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger w-100 border-0 bg-transparent">
                                <i class="bi bi-box-arrow-left"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>

    <div class="page-content">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  
    const sidebar        = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle  = document.getElementById('sidebarToggle');

    sidebarToggle?.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        sidebarOverlay.classList.toggle('show');
    });
    sidebarOverlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    });

   
    const branchToggle  = document.getElementById('branchToggle');
    const branchSubmenu = document.getElementById('branchSubmenu');
    const branchCaret   = document.getElementById('branchCaret');

    branchToggle?.addEventListener('click', () => {
        const isOpen = branchSubmenu.classList.toggle('open');
        branchCaret.classList.toggle('open', isOpen);
    });

   
    const notifToggle   = document.getElementById('notifToggle');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifWrap     = document.getElementById('notifWrap');
    const notifList     = document.getElementById('notifList');
    let   notifLoaded   = false;

    notifToggle?.addEventListener('click', () => {
        const isOpen = notifDropdown.classList.toggle('open');
        if (isOpen && !notifLoaded) loadNotifications();
    });
    notifToggle?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); notifToggle.click(); }
    });
    document.addEventListener('click', (e) => {
        if (!notifWrap.contains(e.target)) notifDropdown.classList.remove('open');
    });

    async function loadNotifications() {
        try {
            const res  = await fetch('{{ route("user.notifications.recent") }}', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            notifLoaded = true;

            if (!data.notifications || data.notifications.length === 0) {
                notifList.innerHTML = `<div class="nd-empty"><i class="bi bi-bell-slash"></i>No notifications yet</div>`;
                return;
            }
            notifList.innerHTML = data.notifications.map(n => `
                <div class="nd-item ${n.is_read ? '' : 'unread'}">
                    <div class="nd-item-title">${n.title}</div>
                    <div class="nd-item-msg">${n.message.substring(0,65)}${n.message.length > 65 ? '...' : ''}</div>
                    <div class="nd-item-time">${n.time_ago}</div>
                </div>`).join('');
        } catch {
            notifList.innerHTML = `<div class="nd-empty"><i class="bi bi-wifi-off"></i>Could not load notifications</div>`;
        }
    }

    
    document.querySelector('.nd-mark-all')?.addEventListener('click', async () => {
        await fetch('{{ route("user.notifications.markAllRead") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        document.querySelectorAll('.nd-item.unread').forEach(el => el.classList.remove('unread'));
        document.querySelectorAll('.notif-dot, .sidebar-badge').forEach(el => el.remove());
    });
</script>
@stack('scripts')
</body>
</html>