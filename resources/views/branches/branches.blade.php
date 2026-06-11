<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Branches — DeliveryDesk</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root { --ink:#0A0A0B; --ink2:#141416; --ink3:#1C1C1F; --orange:#F5531D; --muted:rgba(255,255,255,0.45); --border:rgba(255,255,255,0.07); --border2:rgba(255,255,255,0.12); }
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--ink);color:#fff;overflow-x:hidden;}
h1,h2,h3,h4,h5,h6{font-family:'Barlow',sans-serif;font-weight:700;}
 

.top-nav{background:rgba(10,10,11,0.95);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:16px 0;position:sticky;top:0;z-index:100;}
.nav-brand{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:0.08em;color:#fff;text-decoration:none;}
.nav-brand span{color:var(--orange);}
.btn-back{display:inline-flex;align-items:center;gap:6px;color:rgba(255,255,255,0.5);text-decoration:none;font-size:0.875rem;font-family:'Barlow',sans-serif;font-weight:500;transition:color 0.2s;}
.btn-back:hover{color:#fff;}

.page-hero{padding:60px 0 48px;border-bottom:1px solid var(--border);}
.label-chip{display:inline-block;font-family:'Barlow',sans-serif;font-size:0.72rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--orange);padding:4px 12px;border:1px solid rgba(245,83,29,0.3);border-radius:4px;margin-bottom:16px;}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(3rem,6vw,5.5rem);line-height:0.92;letter-spacing:0.02em;margin-bottom:16px;}
 

.branch-search{max-width:480px;}
.search-wrap{display:flex;background:var(--ink2);border:1px solid var(--border2);border-radius:12px;overflow:hidden;}
.search-wrap input{flex:1;background:transparent;border:none;color:#fff;padding:13px 18px;font-family:'DM Sans',sans-serif;font-size:0.9rem;}
.search-wrap input:focus{outline:none;}
.search-wrap input::placeholder{color:rgba(255,255,255,0.25);}
.search-wrap button{background:var(--orange);border:none;color:#fff;padding:0 22px;font-family:'Barlow',sans-serif;font-weight:700;font-size:0.875rem;transition:background 0.2s;}
.search-wrap button:hover{background:#e04516;}
 
.filter-tabs{display:flex;gap:8px;flex-wrap:wrap;margin:32px 0 40px;}
.tab-btn{font-family:'Barlow',sans-serif;font-size:0.8rem;font-weight:600;letter-spacing:0.04em;padding:7px 16px;border-radius:8px;border:1px solid var(--border2);background:transparent;color:rgba(255,255,255,0.5);cursor:pointer;transition:all 0.2s;}
.tab-btn:hover{color:#fff;border-color:rgba(255,255,255,0.25);}
.tab-btn.active{background:var(--orange);border-color:var(--orange);color:#fff;}
 

.branches-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2px;margin-bottom:2px;}
.branch-card{background:var(--ink2);padding:32px 28px;transition:background 0.25s;position:relative;overflow:hidden;}
.branch-card:hover{background:var(--ink3);}
.branch-card::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(245,83,29,0.04),transparent);opacity:0;transition:opacity 0.3s;}
.branch-card:hover::after{opacity:1;}
.branch-city{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;letter-spacing:0.03em;margin-bottom:4px;}
.branch-type{display:inline-block;font-family:'Barlow',sans-serif;font-size:0.65rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;padding:2px 10px;border-radius:100px;margin-bottom:14px;}
.type-hq{background:rgba(245,83,29,0.15);color:var(--orange);border:1px solid rgba(245,83,29,0.25);}
.type-main{background:rgba(96,165,250,0.1);color:#93c5fd;border:1px solid rgba(96,165,250,0.2);}
.type-drop{background:rgba(74,222,128,0.1);color:#86efac;border:1px solid rgba(74,222,128,0.2);}
.branch-info{font-size:0.82rem;color:var(--muted);line-height:1.65;margin-bottom:16px;}
.branch-info i{color:var(--orange);margin-right:6px;width:14px;}
.branch-meta{display:flex;gap:16px;flex-wrap:wrap;margin-bottom:18px;}
.meta-item{font-size:0.75rem;color:rgba(255,255,255,0.35);display:flex;align-items:center;gap:5px;}
.meta-item i{color:rgba(255,255,255,0.2);}
.branch-actions{display:flex;gap:8px;}
.btn-branch{font-family:'Barlow',sans-serif;font-size:0.78rem;font-weight:700;padding:7px 14px;border-radius:7px;text-decoration:none;transition:all 0.2s;display:inline-flex;align-items:center;gap:5px;border:none;cursor:pointer;}
.btn-branch-outline{border:1px solid var(--border2);color:rgba(255,255,255,0.6);background:transparent;}
.btn-branch-outline:hover{border-color:rgba(255,255,255,0.3);color:#fff;}
.btn-branch-fill{background:var(--orange);color:#fff;}
.btn-branch-fill:hover{background:#e04516;color:#fff;}
.status-dot{width:8px;height:8px;border-radius:50%;background:#4ade80;display:inline-block;margin-right:6px;}
.status-dot.closed{background:#f87171;}
 

.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:2px;margin-bottom:2px;}
.stats-box{background:var(--ink2);padding:32px 28px;text-align:center;}
.stats-n{font-family:'Bebas Neue',sans-serif;font-size:3rem;color:var(--orange);line-height:1;}
.stats-l{font-size:0.8rem;color:var(--muted);margin-top:4px;}
 

.no-results{text-align:center;padding:80px 20px;color:var(--muted);}
.no-results i{font-size:3rem;margin-bottom:16px;display:block;color:rgba(255,255,255,0.1);}
 

.page-footer{border-top:1px solid var(--border);padding:28px 0;margin-top:80px;}
.page-footer p{font-size:0.8rem;color:rgba(255,255,255,0.2);margin:0;}
 
@media(max-width:992px){.branches-grid{grid-template-columns:repeat(2,1fr);}
.stats-row{grid-template-columns:repeat(2,1fr);}}
@media(max-width:600px){.branches-grid{grid-template-columns:1fr;}
.stats-row{grid-template-columns:1fr 1fr;}}
</style>
</head>
<body>
 

<nav class="top-nav">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="/" class="nav-brand">Delivery<span>Desk</span></a>
    <a href="/" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Home</a>
  </div>
</nav>
 

<div class="page-hero">
  <div class="container">
    <span class="label-chip">Our Network</span>
    <h1 class="page-title">OUR BRANCHES<br>ACROSS PAKISTAN</h1>
    <p style="color:var(--muted);font-size:1rem;max-width:500px;line-height:1.7;margin-bottom:28px;">
      With branches in 120+ cities, there's always a DeliveryDesk location near you. Walk in, drop off, or schedule a pickup.
    </p>
    <div class="branch-search">
      <div class="search-wrap">
        <input type="text" id="branchSearch" placeholder="Search by city or area..." oninput="filterBranches()">
        <button><i class="bi bi-search"></i></button>
      </div>
    </div>
  </div>
</div>
 

<div class="container" style="margin-top:2px;">
  <div class="stats-row">
    <div class="stats-box"><div class="stats-n">120+</div><div class="stats-l">Cities Covered</div></div>
    <div class="stats-box"><div class="stats-n">48</div><div class="stats-l">Main Branches</div></div>
    <div class="stats-box"><div class="stats-n">320+</div><div class="stats-l">Drop Points</div></div>
    <div class="stats-box"><div class="stats-n">24/7</div><div class="stats-l">Hub Operations</div></div>
  </div>
</div>

<div class="container">
  <div class="filter-tabs" id="filterTabs">
    <button class="tab-btn active" data-filter="all" onclick="setFilter('all',this)">All Branches</button>
    <button class="tab-btn" data-filter="hq" onclick="setFilter('hq',this)">HQ</button>
    <button class="tab-btn" data-filter="main" onclick="setFilter('main',this)">Main Branch</button>
    <button class="tab-btn" data-filter="drop" onclick="setFilter('drop',this)">Drop Point</button>
  </div>
</div>
 

<div class="container">
  <div class="branches-grid" id="branchesGrid">
 
    @php
    $branches = [
      ['city'=>'Karachi','area'=>'Shahrah-e-Faisal','address'=>'Plot 45, Shahrah-e-Faisal, Karachi','phone'=>'+92-21-111-3375-00','hours'=>'Mon–Sat: 8AM–9PM','type'=>'hq','open'=>true,'services'=>['Express','COD','International']],
      ['city'=>'Lahore','area'=>'Gulberg III','address'=>'14 Main Boulevard, Gulberg III, Lahore','phone'=>'+92-42-111-3375-00','hours'=>'Mon–Sat: 8AM–9PM','type'=>'main','open'=>true,'services'=>['Express','COD','Standard']],
      ['city'=>'Islamabad','area'=>'Blue Area','address'=>'G-7/4, Jinnah Avenue, Blue Area','phone'=>'+92-51-111-3375-00','hours'=>'Mon–Sat: 9AM–8PM','type'=>'main','open'=>true,'services'=>['Express','COD','Standard']],
      ['city'=>'Rawalpindi','area'=>'Saddar','address'=>'The Mall, Saddar, Rawalpindi','phone'=>'+92-51-555-0000','hours'=>'Mon–Sat: 9AM–7PM','type'=>'main','open'=>true,'services'=>['Standard','COD']],
      ['city'=>'Faisalabad','area'=>'D-Ground','address'=>'Susan Road, D-Ground, Faisalabad','phone'=>'+92-41-555-0000','hours'=>'Mon–Sat: 9AM–7PM','type'=>'main','open'=>true,'services'=>['Express','Standard','COD']],
      ['city'=>'Multan','area'=>'Cantt','address'=>'Nishtar Road, Cantt, Multan','phone'=>'+92-61-555-0000','hours'=>'Mon–Sat: 9AM–7PM','type'=>'main','open'=>false,'services'=>['Standard','COD']],
      ['city'=>'Peshawar','area'=>'Saddar','address'=>'Qissa Khwani Bazaar, Saddar, Peshawar','phone'=>'+92-91-555-0000','hours'=>'Mon–Sat: 9AM–6PM','type'=>'main','open'=>true,'services'=>['Standard','COD']],
      ['city'=>'Quetta','area'=>'Jinnah Road','address'=>'Jinnah Road, Quetta','phone'=>'+92-81-555-0000','hours'=>'Mon–Fri: 9AM–5PM','type'=>'main','open'=>true,'services'=>['Standard']],
      ['city'=>'Hyderabad','area'=>'Latifabad','address'=>'Unit 9, Latifabad, Hyderabad','phone'=>'+92-22-555-0000','hours'=>'Mon–Sat: 9AM–7PM','type'=>'drop','open'=>true,'services'=>['Standard','COD']],
      ['city'=>'Sialkot','area'=>'Cantt','address'=>'Paris Road, Cantt, Sialkot','phone'=>'+92-52-555-0000','hours'=>'Mon–Sat: 9AM–7PM','type'=>'drop','open'=>true,'services'=>['Standard','COD']],
      ['city'=>'Gujranwala','area'=>'GT Road','address'=>'Main GT Road, Gujranwala','phone'=>'+92-55-555-0000','hours'=>'Mon–Sat: 9AM–7PM','type'=>'drop','open'=>false,'services'=>['Standard']],
      ['city'=>'Abbottabad','area'=>'Mansehra Road','address'=>'Mansehra Road, Abbottabad','phone'=>'+92-99-555-0000','hours'=>'Mon–Fri: 9AM–5PM','type'=>'drop','open'=>true,'services'=>['Standard']],
    ];
    $typeLabels = ['hq'=>'Headquarters','main'=>'Main Branch','drop'=>'Drop Point'];
    @endphp
 
    @foreach($branches as $b)
    <div class="branch-card" data-city="{{ strtolower($b['city']) }}" data-area="{{ strtolower($b['area']) }}" data-type="{{ $b['type'] }}">
      <div class="branch-city">{{ $b['city'] }}</div>
      <span class="branch-type type-{{ $b['type'] }}">{{ $typeLabels[$b['type']] }}</span>
      <div class="branch-info">
        <div class="mb-1"><i class="bi bi-geo-alt-fill"></i>{{ $b['address'] }}</div>
        <div class="mb-1"><i class="bi bi-telephone-fill"></i>{{ $b['phone'] }}</div>
        <div><i class="bi bi-clock-fill"></i>{{ $b['hours'] }}</div>
      </div>
      <div class="branch-meta">
        <span class="meta-item">
          <span class="status-dot {{ $b['open'] ? '' : 'closed' }}"></span>
          {{ $b['open'] ? 'Open Now' : 'Closed' }}
        </span>
        @foreach($b['services'] as $svc)
        <span class="meta-item"><i class="bi bi-check-circle"></i>{{ $svc }}</span>
        @endforeach
      </div>
      <div class="branch-actions">
        <a href="https://maps.google.com/?q={{ urlencode($b['address']) }}" target="_blank" class="btn-branch btn-branch-outline">
          <i class="bi bi-map"></i> Map
        </a>
        <a href="{{ route('register') }}" class="btn-branch btn-branch-fill">
          <i class="bi bi-box-arrow-in-right"></i> Book Here
        </a>
      </div>
    </div>
    @endforeach
 
  </div>
  <div class="no-results" id="noResults" style="display:none;">
    <i class="bi bi-building-slash"></i>
    <p style="font-size:1rem;color:rgba(255,255,255,0.4);">No branches found matching your search.</p>
  </div>
</div>
 

<div class="page-footer">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <p>© 2026 DeliveryDesk. All Rights Reserved.</p>
    <a href="/" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Home</a>
  </div>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let activeFilter = 'all';
 
function setFilter(type, el) {
  activeFilter = type;
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  el.classList.add('active');
  filterBranches();
}
 
function filterBranches() {
  const query = document.getElementById('branchSearch').value.toLowerCase();
  const cards = document.querySelectorAll('.branch-card');
  let visible = 0;
 
  cards.forEach(card => {
    const city = card.dataset.city;
    const area = card.dataset.area;
    const type = card.dataset.type;
    const matchSearch = !query || city.includes(query) || area.includes(query);
    const matchFilter = activeFilter === 'all' || type === activeFilter;
 
    if (matchSearch && matchFilter) { card.style.display = ''; visible++; }
    else { card.style.display = 'none'; }
  });
 
  document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}
</script>
</body>
</html>