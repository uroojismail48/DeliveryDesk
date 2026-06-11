<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>DeliveryDesk — Pakistan's Courier Platform</title>
 
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<!-- Bebas Neue for hero display, Barlow for headings, DM Sans for body -->
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
 
<style>
:root {
  --ink:      #0A0A0B;
  --ink2:     #141416;
  --ink3:     #1C1C1F;
  --ink4:     #242428;
  --orange:   #F5531D;
  --orange2:  #FF6B35;
  --gold:     #E8B84B;
  --cream:    #F2EDE6;
  --muted:    rgba(255,255,255,0.42);
  --border:   rgba(255,255,255,0.07);
  --border2:  rgba(255,255,255,0.12);
}
 
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }
 
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--ink);
  color: #fff;
  overflow-x: hidden;
  
}
 


.display-font { font-family: 'Bebas Neue', sans-serif; letter-spacing: 0.02em; }
h1,h2,h3,h4,h5,h6 { font-family: 'Barlow', sans-serif; font-weight: 700; }
 

body::after {
  content:'';
  position:fixed; inset:0;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
  pointer-events:none; z-index:99997; opacity:0.6;
}
 

#navbar {
  position: fixed; top:0; left:0; right:0; z-index:1000;
  padding: 0;
  transition: all 0.4s cubic-bezier(0.16,1,0.3,1);
}
.nav-inner {
  display: flex; align-items: center;
  padding: 20px 40px;
  background: transparent;
  transition: all 0.4s;
}
#navbar.scrolled .nav-inner {
  background: rgba(10,10,11,0.92);
  backdrop-filter: blur(24px);
  border-bottom: 1px solid var(--border);
  padding: 14px 40px;
}
.nav-brand {
  font-family: 'Bebas Neue', sans-serif;
  font-size: 1.65rem;
  letter-spacing: 0.08em;
  color: #fff;
  text-decoration: none;
  display: flex; align-items: center; gap: 10px;
}
.brand-icon {
  width: 36px; height: 36px;
  background: var(--orange);
  border-radius: 8px;
  display:flex; align-items:center; justify-content:center;
}
.brand-icon svg { width:18px; height:18px; fill:#fff; }
.brand-dot { color: var(--orange); }
 
.nav-links {
  display:flex; align-items:center; gap: 2px;
  list-style:none; margin: 0 auto;
}
.nav-links a {
  color: rgba(255,255,255,0.6);
  text-decoration: none;
  font-size: 0.875rem;
  font-weight: 500;
  padding: 8px 14px;
  border-radius: 6px;
  transition: all 0.2s;
  font-family: 'Barlow', sans-serif;
}
.nav-links a:hover { color: #fff; background: rgba(255,255,255,0.06); }
.nav-links a.active { color: var(--orange); }
 
.nav-cta { display:flex; align-items:center; gap:10px; }
.btn-ghost {
  color: rgba(255,255,255,0.7);
  border: 1px solid var(--border2);
  background: transparent;
  padding: 9px 22px;
  border-radius: 8px;
  font-family: 'Barlow', sans-serif;
  font-size: 0.875rem; font-weight: 600;
  text-decoration: none;
  transition: all 0.2s;
}
.btn-ghost:hover { color:#fff; border-color:rgba(255,255,255,0.25); }
.btn-solid {
  background: var(--orange);
  color: #fff;
  padding: 9px 22px;
  border-radius: 8px;
  font-family: 'Barlow', sans-serif;
  font-size: 0.875rem; font-weight: 700;
  text-decoration: none;
  transition: all 0.25s;
  border: none;
}
.btn-solid:hover { background: #e04516; color:#fff; transform: translateY(-1px); }
 
.hamburger { display:none; flex-direction:column; gap:5px; cursor:pointer; padding:4px; }
.hamburger span { display:block; width:24px; height:2px; background:#fff; transition: all 0.3s; border-radius:2px; }
.hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px,5px); }
.hamburger.open span:nth-child(2) { opacity:0; }
.hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px,-5px); }
 
.mobile-menu {
  display:none;
  position:fixed; top:0; left:0; right:0; bottom:0;
  background: var(--ink);
  z-index: 999;
  flex-direction:column;
  align-items:center; justify-content:center;
  gap:8px;
}
.mobile-menu.open { display:flex; }
.mobile-menu a {
  font-family:'Bebas Neue',sans-serif;
  font-size:2.2rem; letter-spacing:0.05em;
  color:rgba(255,255,255,0.7);
  text-decoration:none;
  transition: color 0.2s;
}
.mobile-menu a:hover { color: var(--orange); }
 

.hero {
  min-height: 100vh;
  display: flex; align-items: center;
  padding: 120px 0 80px;
  position: relative;
  overflow: hidden;
}
.hero-grid {
  position:absolute; inset:0;
  background-image:
    linear-gradient(rgba(245,83,29,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(245,83,29,0.04) 1px, transparent 1px);
  background-size: 72px 72px;
}
.hero-glow {
  position:absolute; top:-20%; right:-10%;
  width:60vw; height:60vw; max-width:800px;
  background: radial-gradient(ellipse, rgba(245,83,29,0.13) 0%, transparent 65%);
  pointer-events:none;
}
.hero-tag {
  display:inline-flex; align-items:center; gap:8px;
  background: rgba(245,83,29,0.1);
  border: 1px solid rgba(245,83,29,0.25);
  color: var(--orange2);
  padding: 5px 14px 5px 8px;
  border-radius: 100px;
  font-size: 0.78rem; font-weight: 600;
  font-family: 'Barlow',sans-serif;
  letter-spacing:0.03em;
  margin-bottom: 24px;
}
.hero-tag .dot {
  width:6px; height:6px; border-radius:50%;
  background: var(--orange);
  animation: pulse 2s infinite;
}
@keyframes pulse {
  0%,100% { opacity:1; transform:scale(1); }
  50% { opacity:0.5; transform:scale(1.4); }
}
 
.hero-title {
  font-family: 'Bebas Neue', sans-serif;
  font-size: clamp(4rem,9vw,8.5rem);
  line-height: 0.9;
  letter-spacing: 0.01em;
  margin-bottom: 28px;
  color: #fff;
}
.hero-title .line-orange { color: var(--orange); }
.hero-title .line-outline {
  -webkit-text-stroke: 2px rgba(255,255,255,0.25);
  color: transparent;
}
.hero-sub {
  font-size: 1.05rem;
  color: var(--muted);
  line-height: 1.75;
  max-width: 480px;
  margin-bottom: 40px;
}
.hero-actions { display:flex; gap:14px; flex-wrap:wrap; margin-bottom:56px; }
.btn-hero-primary {
  background: var(--orange);
  color: #fff; font-family:'Barlow',sans-serif;
  font-weight:700; font-size:0.95rem;
  padding: 14px 30px;
  border-radius:10px; border:none;
  text-decoration:none;
  display:inline-flex; align-items:center; gap:8px;
  transition: all 0.3s;
  box-shadow: 0 0 40px rgba(245,83,29,0.25);
}
.btn-hero-primary:hover { background:#e04516; color:#fff; transform:translateY(-2px); box-shadow:0 8px 40px rgba(245,83,29,0.4); }
.btn-hero-ghost {
  background:rgba(255,255,255,0.05);
  color:#fff; font-family:'Barlow',sans-serif;
  font-weight:600; font-size:0.95rem;
  padding:14px 30px;
  border-radius:10px;
  border:1px solid var(--border2);
  text-decoration:none;
  display:inline-flex; align-items:center; gap:8px;
  transition: all 0.3s;
}
.btn-hero-ghost:hover { color:#fff; border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.08); }
 
.hero-stats {
  display:flex; gap:40px; flex-wrap:wrap;
  padding-top: 40px;
  border-top: 1px solid var(--border);
}
.stat-val {
  font-family:'Bebas Neue',sans-serif;
  font-size:2.4rem; letter-spacing:0.03em;
  color:#fff; line-height:1;
}
.stat-val span { color: var(--orange); }
.stat-lbl { font-size:0.78rem; color:var(--muted); margin-top:4px; letter-spacing:0.03em; }
 

.ticker {
  background: var(--orange);
  overflow:hidden; padding:13px 0;
  position:relative;
}
.ticker-inner {
  display:flex; gap:0; white-space:nowrap;
  animation: ticker 25s linear infinite;
}
.ticker-item {
  display:inline-flex; align-items:center; gap:10px;
  font-family:'Barlow',sans-serif;
  font-weight:700; font-size:0.82rem;
  text-transform:uppercase; letter-spacing:0.12em;
  padding: 0 40px; color:#fff;
}
.ticker-sep { color:rgba(255,255,255,0.4); font-size:0.6rem; }
@keyframes ticker { from{transform:translateX(0)} to{transform:translateX(-50%)} }
 
#track-circle {
  position:fixed;
  right: -72px;
  top: 50%;
  transform: translateY(-50%);
  z-index: 900;
  transition: right 0.4s cubic-bezier(0.16,1,0.3,1);
}
#track-circle.visible { right: 20px; }
.track-orb {
  width: 72px; height: 72px;
  background: var(--orange);
  border-radius: 50%;
  display:flex; flex-direction:column;
  align-items:center; justify-content:center;
  cursor:pointer;
  box-shadow: 0 0 0 0 rgba(245,83,29,0.4);
  animation: orbPulse 3s infinite;
  transition: transform 0.2s;
}
.track-orb:hover { transform:scale(1.08); }
.track-orb i { font-size:1.4rem; color:#fff; }
.track-orb span { font-family:'Barlow',sans-serif; font-size:0.55rem; font-weight:700; letter-spacing:0.06em; color:rgba(255,255,255,0.85); margin-top:2px; }
@keyframes orbPulse {
  0%,100% { box-shadow: 0 0 0 0 rgba(245,83,29,0.4); }
  50% { box-shadow: 0 0 0 16px rgba(245,83,29,0); }
}
 

#trackModal .modal-content {
  background: var(--ink2);
  border: 1px solid var(--border2);
  border-radius: 20px;
  color:#fff;
}
#trackModal .modal-header { border-bottom:1px solid var(--border); padding:24px 28px 20px; }
#trackModal .modal-title { font-family:'Barlow',sans-serif; font-weight:700; }
#trackModal .modal-body { padding:24px 28px; }
.track-input-group {
  display:flex; gap:10px;
}
.track-input {
  flex:1;
  background: var(--ink3);
  border: 1px solid var(--border2);
  color:#fff; border-radius:10px;
  padding:12px 16px; font-size:0.9rem;
  font-family:'DM Sans',sans-serif;
}
.track-input:focus { outline:none; border-color:var(--orange); box-shadow:0 0 0 3px rgba(245,83,29,0.12); }
.btn-track-go {
  background:var(--orange); color:#fff; border:none;
  padding:12px 20px; border-radius:10px;
  font-family:'Barlow',sans-serif; font-weight:700;
  transition:all 0.2s; white-space:nowrap;
}
.btn-track-go:hover { background:#e04516; }
#trackResult { margin-top:20px; }
.track-result-card {
  background:var(--ink3); border:1px solid var(--border2);
  border-radius:14px; padding:20px;
}
.tracking-timeline { margin-top:16px; }
.t-step {
  display:flex; gap:14px; align-items:flex-start;
  position:relative; padding-bottom:20px;
}
.t-step:last-child { padding-bottom:0; }
.t-step:not(:last-child)::after {
  content:''; position:absolute;
  left:15px; top:34px;
  width:2px; height:calc(100% - 14px);
  background: var(--border2);
}
.t-step.done:not(:last-child)::after { background:rgba(245,83,29,0.35); }
.t-dot {
  width:32px; height:32px; min-width:32px;
  border-radius:50%; border:2px solid var(--border2);
  background:var(--ink4); display:flex; align-items:center; justify-content:center;
  font-size:0.75rem; color:var(--muted);
}
.t-dot.done { background:rgba(245,83,29,0.15); border-color:rgba(245,83,29,0.5); color:var(--orange); }
.t-dot.active { background:var(--orange); border-color:var(--orange); color:#fff; }
.t-info h6 { font-size:0.88rem; font-weight:600; margin-bottom:2px; }
.t-info p { font-size:0.75rem; color:var(--muted); margin:0; }
 
.section { padding: 100px 0; }
.section-sm { padding: 70px 0; }
.label-chip {
  display:inline-block;
  font-family:'Barlow',sans-serif;
  font-size:0.72rem; font-weight:700;
  letter-spacing:0.14em; text-transform:uppercase;
  color:var(--orange);
  padding:4px 12px;
  border:1px solid rgba(245,83,29,0.3);
  border-radius:4px;
  margin-bottom:16px;
}
.section-heading {
  font-family:'Bebas Neue',sans-serif;
  font-size: clamp(2.4rem,5vw,4rem);
  line-height:0.95; letter-spacing:0.02em;
  margin-bottom:16px;
}
.section-sub {
  color:var(--muted); font-size:1rem; line-height:1.75;
  max-width:520px;
}
 

#features { background: var(--ink2); }
.feat-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:2px; }
.feat-card {
  background:var(--ink3);
  padding:36px 32px;
  transition: background 0.25s;
  position:relative; overflow:hidden;
}
.feat-card::before {
  content:''; position:absolute;
  inset:0; background:linear-gradient(135deg, rgba(245,83,29,0.06),transparent);
  opacity:0; transition:opacity 0.3s;
}
.feat-card:hover { background:var(--ink4); }
.feat-card:hover::before { opacity:1; }
.feat-num {
  font-family:'Bebas Neue',sans-serif;
  font-size:3rem; line-height:1;
  color:rgba(255,255,255,0.06);
  margin-bottom:20px;
}
.feat-icon {
  width:48px; height:48px;
  background:rgba(245,83,29,0.1);
  border-radius:10px;
  display:flex; align-items:center; justify-content:center;
  color:var(--orange); font-size:1.2rem;
  margin-bottom:18px;
}
.feat-card h5 { font-size:1rem; font-weight:700; margin-bottom:10px; font-family:'Barlow',sans-serif; }
.feat-card p { font-size:0.875rem; color:var(--muted); line-height:1.65; }
 

#how { background:var(--ink); }
.step-list { display:flex; flex-direction:column; gap:0; }
.step-row {
  display:flex; gap:28px; align-items:flex-start;
  padding:28px 0;
  border-bottom:1px solid var(--border);
  cursor:default;
  transition:all 0.3s;
}
.step-row:first-child { padding-top:0; }
.step-row:last-child { border-bottom:none; }
.step-row:hover .step-label { color:var(--orange); }
.step-label {
  font-family:'Bebas Neue',sans-serif;
  font-size:4rem; line-height:1;
  color:rgba(255,255,255,0.07);
  min-width:90px;
  transition:color 0.3s;
}
.step-body h4 { font-size:1.1rem; margin-bottom:6px; font-family:'Barlow',sans-serif; }
.step-body p { font-size:0.875rem; color:var(--muted); line-height:1.65; margin:0; }
.step-arrow {
  margin-left:auto; color:rgba(255,255,255,0.15);
  font-size:1.2rem; padding-top:6px;
  transition:all 0.3s;
}
.step-row:hover .step-arrow { color:var(--orange); transform:translateX(4px); }
 
.how-visual {
  background:var(--ink2);
  border:1px solid var(--border);
  border-radius:24px; padding:40px;
  position:sticky; top:100px;
}
.visual-phone {
  background:var(--ink3); border:1px solid var(--border2);
  border-radius:20px; padding:24px; margin-bottom:20px;
}
.vp-header { display:flex; align-items:center; gap:10px; margin-bottom:16px; }
.vp-dot { width:8px; height:8px; border-radius:50%; }
.vp-status {
  background:rgba(245,83,29,0.1);
  border:1px solid rgba(245,83,29,0.2);
  color:var(--orange2); padding:4px 10px;
  border-radius:100px; font-size:0.72rem; font-weight:600;
}
.vp-track { display:flex; flex-direction:column; gap:12px; }
.vp-step {
  display:flex; align-items:center; gap:10px;
  font-size:0.8rem;
}
.vp-dot-s { width:8px; height:8px; border-radius:50%; background:var(--border2); flex-shrink:0; }
.vp-step.active .vp-dot-s { background:var(--orange); }
.vp-step.done .vp-dot-s { background:rgba(245,83,29,0.5); }
.stat-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.stat-box {
  background:var(--ink3); border:1px solid var(--border);
  border-radius:12px; padding:16px; text-align:center;
}
.stat-box .n { font-family:'Bebas Neue',sans-serif; font-size:1.8rem; color:var(--orange); }
.stat-box .l { font-size:0.72rem; color:var(--muted); }
 
/* ── SERVICES ── */
#services { background:var(--ink2); }
.svc-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:2px; }
.svc-card {
  background:var(--ink3); padding:40px 36px;
  position:relative; overflow:hidden;
  transition:background 0.25s;
}
.svc-card:hover { background:var(--ink4); }
.svc-card:hover .svc-num { color:rgba(245,83,29,0.08); }
.svc-num {
  font-family:'Bebas Neue',sans-serif;
  font-size:6rem; line-height:1;
  color:rgba(255,255,255,0.03);
  position:absolute; bottom:20px; right:20px;
  transition:color 0.3s;
}
.svc-badge {
  display:inline-block;
  font-size:0.7rem; font-weight:700; letter-spacing:0.06em;
  padding:3px 10px; border-radius:100px; margin-bottom:20px;
  font-family:'Barlow',sans-serif;
}
.b-orange { background:rgba(245,83,29,0.15); color:var(--orange2); border:1px solid rgba(245,83,29,0.25); }
.b-blue   { background:rgba(96,165,250,0.1); color:#93c5fd; border:1px solid rgba(96,165,250,0.2); }
.b-green  { background:rgba(74,222,128,0.1); color:#86efac; border:1px solid rgba(74,222,128,0.2); }
.b-purple { background:rgba(192,132,252,0.1); color:#d8b4fe; border:1px solid rgba(192,132,252,0.2); }
.svc-card h4 { font-family:'Barlow',sans-serif; font-size:1.2rem; font-weight:700; margin-bottom:10px; }
.svc-card p { font-size:0.875rem; color:var(--muted); line-height:1.65; }
 

#pricing { background:var(--ink); }
.price-cards { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
.price-card {
  background:var(--ink2); border:1px solid var(--border);
  border-radius:20px; padding:36px 30px;
  position:relative; transition:transform 0.3s, border-color 0.3s;
}
.price-card:hover { transform:translateY(-6px); }
.price-card.featured {
  border-color:var(--orange);
  background:linear-gradient(160deg, rgba(245,83,29,0.07), var(--ink2));
}
.price-card.featured:hover { transform:translateY(-8px); }
.featured-tag {
  position:absolute; top:-14px; left:50%; transform:translateX(-50%);
  background:var(--orange); color:#fff;
  font-family:'Barlow',sans-serif; font-size:0.7rem; font-weight:700;
  letter-spacing:0.08em; text-transform:uppercase;
  padding:4px 16px; border-radius:100px;
}
.price-name { font-family:'Barlow',sans-serif; font-size:0.8rem; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--muted); margin-bottom:12px; }
.price-amount {
  font-family:'Bebas Neue',sans-serif;
  font-size:3.5rem; line-height:1; margin-bottom:8px;
}
.price-amount sup { font-size:1.5rem; vertical-align:super; color:var(--orange); }
.price-amount .per { font-size:1rem; color:var(--muted); font-family:'Barlow',sans-serif; font-weight:400; }
.price-desc { font-size:0.85rem; color:var(--muted); margin-bottom:28px; line-height:1.6; }
.price-features { list-style:none; margin-bottom:32px; }
.price-features li {
  display:flex; align-items:center; gap:10px;
  font-size:0.85rem; padding:9px 0;
  border-bottom:1px solid var(--border);
  color:rgba(255,255,255,0.7);
}
.price-features li i { color:var(--orange); flex-shrink:0; }
.price-features li.off { color:rgba(255,255,255,0.25); }
.price-features li.off i { color:rgba(255,255,255,0.15); }
.btn-price {
  display:block; text-align:center;
  padding:13px; border-radius:10px;
  font-family:'Barlow',sans-serif; font-weight:700; font-size:0.9rem;
  text-decoration:none; transition:all 0.2s;
}
.btn-price-ghost { border:1px solid var(--border2); color:#fff; }
.btn-price-ghost:hover { border-color:rgba(255,255,255,0.3); color:#fff; background:rgba(255,255,255,0.05); }
.btn-price-fill { background:var(--orange); color:#fff; }
.btn-price-fill:hover { background:#e04516; color:#fff; }
 

#faq { background:var(--ink2); }
.faq-wrap { max-width:760px; margin:0 auto; }
.faq-item {
  border-bottom:1px solid var(--border);
}
.faq-q {
  display:flex; align-items:center; justify-content:space-between;
  padding:22px 0; cursor:pointer;
  font-family:'Barlow',sans-serif; font-weight:600; font-size:0.97rem;
  user-select:none;
  transition:color 0.2s;
}
.faq-q:hover { color:var(--orange2); }
.faq-q .faq-icon {
  width:28px; height:28px; border-radius:50%;
  border:1px solid var(--border2);
  display:flex; align-items:center; justify-content:center;
  flex-shrink:0; color:var(--muted);
  transition:all 0.3s;
  font-size:0.8rem;
}
.faq-item.open .faq-q { color:var(--orange); }
.faq-item.open .faq-icon { background:var(--orange); border-color:var(--orange); color:#fff; transform:rotate(45deg); }
.faq-a {
  font-size:0.875rem; color:var(--muted);
  line-height:1.75; padding-bottom:22px;
  display:none;
}
.faq-item.open .faq-a { display:block; }
 

#contact { background:var(--ink); }
.contact-grid { display:grid; grid-template-columns:1fr 1.4fr; gap:48px; }
.cinfo-item {
  display:flex; align-items:flex-start; gap:16px;
  padding:20px 0; border-bottom:1px solid var(--border);
}
.cinfo-icon {
  width:42px; height:42px; min-width:42px;
  background:rgba(245,83,29,0.1);
  border-radius:10px; display:flex; align-items:center; justify-content:center;
  color:var(--orange); font-size:1rem;
}
.cinfo-item h6 { font-size:0.82rem; color:var(--muted); margin-bottom:3px; font-weight:600; letter-spacing:0.04em; text-transform:uppercase; font-family:'Barlow',sans-serif; }
.cinfo-item p { font-size:0.9rem; margin:0; line-height:1.5; }
 
.contact-form-wrap {
  background:var(--ink2); border:1px solid var(--border);
  border-radius:20px; padding:40px;
}
.form-group { margin-bottom:18px; }
.form-label-dd { font-size:0.78rem; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:var(--muted); margin-bottom:8px; display:block; font-family:'Barlow',sans-serif; }
.form-ctrl {
  width:100%; background:var(--ink3);
  border:1px solid var(--border);
  color:#fff; border-radius:10px;
  padding:12px 16px; font-size:0.9rem;
  font-family:'DM Sans',sans-serif;
  transition:border-color 0.2s;
}
.form-ctrl:focus { outline:none; border-color:var(--orange); }
.form-ctrl::placeholder { color:rgba(255,255,255,0.25); }
select.form-ctrl option { background:var(--ink3); }
textarea.form-ctrl { resize:vertical; min-height:120px; }
.btn-submit {
  width:100%; background:var(--orange); color:#fff;
  border:none; border-radius:10px; padding:14px;
  font-family:'Barlow',sans-serif; font-weight:700; font-size:1rem;
  cursor:pointer; transition:all 0.2s;
  display:flex; align-items:center; justify-content:center; gap:8px;
}
.btn-submit:hover { background:#e04516; transform:translateY(-1px); }
.btn-submit:disabled { opacity:0.6; cursor:not-allowed; transform:none; }
 
#contactAlert { display:none; margin-top:16px; }
.alert-success-dd {
  background:rgba(74,222,128,0.08); border:1px solid rgba(74,222,128,0.2);
  color:#86efac; border-radius:10px; padding:14px 18px;
  font-size:0.875rem; display:flex; align-items:center; gap:10px;
}
 

.cta-banner {
  background:var(--orange);
  border-radius:24px; padding:72px 60px;
  position:relative; overflow:hidden;
}
.cta-banner::before {
  content:'';
  position:absolute; right:-60px; top:-60px;
  width:300px; height:300px; border-radius:50%;
  background:rgba(255,255,255,0.06);
}
.cta-banner::after {
  content:'';
  position:absolute; left:30%; bottom:-80px;
  width:200px; height:200px; border-radius:50%;
  background:rgba(0,0,0,0.08);
}
.cta-banner h2 {
  font-family:'Bebas Neue',sans-serif;
  font-size:clamp(2.5rem,5vw,4rem);
  line-height:0.95; margin-bottom:16px;
}
.cta-banner p { color:rgba(255,255,255,0.8); font-size:1rem; margin-bottom:32px; }
.btn-cta-wh {
  background:#fff; color:var(--orange);
  padding:14px 30px; border-radius:10px;
  font-family:'Barlow',sans-serif; font-weight:700; font-size:0.95rem;
  text-decoration:none; display:inline-flex; align-items:center; gap:8px;
  transition:all 0.25s;
}
.btn-cta-wh:hover { color:var(--orange); transform:translateY(-2px); box-shadow:0 10px 30px rgba(0,0,0,0.2); }
 

footer {
  background:var(--ink2);
  border-top:1px solid var(--border);
  padding:64px 0 28px;
}
.footer-brand-text {
  font-family:'Bebas Neue',sans-serif;
  font-size:1.6rem; letter-spacing:0.06em;
  color:#fff; text-decoration:none;
}
.footer-desc { font-size:0.85rem; color:var(--muted); line-height:1.7; margin-top:12px; max-width:260px; }
.footer-head { font-family:'Barlow',sans-serif; font-size:0.72rem; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:rgba(255,255,255,0.4); margin-bottom:18px; }
.footer-links { list-style:none; }
.footer-links li { margin-bottom:9px; }
.footer-links a { font-size:0.875rem; color:rgba(255,255,255,0.45); text-decoration:none; transition:color 0.2s; }
.footer-links a:hover { color:var(--orange2); }
.socials { display:flex; gap:10px; margin-top:20px; }
.soc-btn {
  width:36px; height:36px; border:1px solid var(--border);
  border-radius:8px; display:flex; align-items:center; justify-content:center;
  color:rgba(255,255,255,0.35); font-size:0.85rem; text-decoration:none;
  transition:all 0.2s;
}
.soc-btn:hover { border-color:var(--orange); color:var(--orange); }
.footer-bottom {
  border-top:1px solid var(--border);
  margin-top:48px; padding-top:24px;
  display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;
}
.footer-bottom p { font-size:0.78rem; color:rgba(255,255,255,0.25); margin:0; }
 
#welcomeModal .modal-content {
  background:var(--ink2);
  border:1px solid var(--border2);
  border-radius:20px; color:#fff; overflow:hidden;
}
#welcomeModal .modal-header {
  background:var(--orange);
  border:none; padding:28px 32px;
}
#welcomeModal .modal-title { font-family:'Bebas Neue',sans-serif; font-size:1.6rem; letter-spacing:0.04em; color:#fff; }
#welcomeModal .modal-body { padding:32px; }
.modal-body p { font-size:0.95rem; color:var(--muted); margin-bottom:24px; line-height:1.65; }
.modal-auth-btns { display:flex; gap:12px; margin-bottom:16px; }
.btn-modal-primary { flex:1; background:var(--orange); color:#fff; border:none; padding:13px; border-radius:10px; font-family:'Barlow',sans-serif; font-weight:700; font-size:0.9rem; text-decoration:none; text-align:center; transition:all 0.2s; }
.btn-modal-primary:hover { background:#e04516; color:#fff; }
.btn-modal-ghost { flex:1; background:transparent; color:#fff; border:1px solid var(--border2); padding:13px; border-radius:10px; font-family:'Barlow',sans-serif; font-weight:600; font-size:0.9rem; text-decoration:none; text-align:center; transition:all 0.2s; }
.btn-modal-ghost:hover { border-color:rgba(255,255,255,0.3); color:#fff; }
.modal-guest-btn { display:block; text-align:center; font-size:0.82rem; color:rgba(255,255,255,0.35); text-decoration:none; transition:color 0.2s; }
.modal-guest-btn:hover { color:rgba(255,255,255,0.6); }
#welcomeModal .btn-close { filter:brightness(0) invert(1) opacity(0.7); }
 

.user-dropdown .dropdown-menu {
  background:var(--ink2);
  border:1px solid var(--border2);
  border-radius:12px; min-width:180px; padding:8px;
}
.user-dropdown .dropdown-item {
  color:rgba(255,255,255,0.7); border-radius:8px;
  font-size:0.875rem; padding:9px 14px;
  transition:all 0.2s;
}
.user-dropdown .dropdown-item:hover { background:rgba(255,255,255,0.07); color:#fff; }
.user-dropdown .dropdown-divider { border-color:var(--border); }
.user-avatar { width:34px; height:34px; border-radius:50%; object-fit:cover; }
 

#scrollTop {
  position:fixed; bottom:28px; left:28px; z-index:800;
  width:44px; height:44px; border-radius:10px;
  background:var(--ink3); border:1px solid var(--border2);
  display:flex; align-items:center; justify-content:center;
  color:rgba(255,255,255,0.5); text-decoration:none;
  opacity:0; transition:all 0.3s; font-size:1rem;
}
#scrollTop.show { opacity:1; }
#scrollTop:hover { border-color:var(--orange); color:var(--orange); }

@media (max-width:992px) {
  .nav-links, .nav-cta { display:none !important; }
  .hamburger { display:flex; }
  .feat-grid { grid-template-columns:1fr 1fr; }
  .price-cards { grid-template-columns:1fr; max-width:420px; margin:0 auto; }
  .contact-grid { grid-template-columns:1fr; }
  .svc-grid { grid-template-columns:1fr; }
}
@media (max-width:768px) {
  .feat-grid { grid-template-columns:1fr; }
  .hero-title { font-size:clamp(3.2rem,10vw,6rem); }
  .cta-banner { padding:40px 28px; }
  .how-visual { display:none; }
  .nav-inner { padding:16px 20px; }
  body { cursor:auto; }
 
}
</style>
</head>
<body>
 


<div class="mobile-menu" id="mobileMenu">
  <a href="#hero" onclick="closeMobile()">Home</a>
  <a href="#track-section" onclick="closeMobile()">Track</a>
  <a href="#services" onclick="closeMobile()">Services</a>
  <a href="#pricing" onclick="closeMobile()">Pricing</a>
  <a href="{{ route('branches.index') }}" onclick="closeMobile()">Branches</a>
  <a href="{{ route('rider.apply') }}" onclick="closeMobile()">Become a Rider</a>
  <a href="#faq" onclick="closeMobile()">FAQ</a>
  <a href="#contact" onclick="closeMobile()">Contact</a>
  <div style="display:flex;gap:12px;margin-top:16px;">
    <a href="{{ route('login') }}" class="btn-ghost">Login</a>
    <a href="{{ route('register') }}" class="btn-solid">Sign Up</a>
  </div>
</div>
 

<nav id="navbar">
  <div class="nav-inner">
    <a href="{{ url('/') }}" class="nav-brand">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4z"/></svg>
      </div>
      Delivery<span class="brand-dot">Desk</span>
    </a>
 
    <ul class="nav-links">
      <li><a href="#hero" class="active">Home</a></li>
      <li><a href="#track-section">Track</a></li>
      <li><a href="#services">Services</a></li>
      
      <li><a href="{{ route('branches.index') }}">Branches</a></li>
      <li><a href="{{ route('rider.apply') }}">Become a Rider</a></li>
      <li><a href="#faq">FAQ</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
 
    <div class="nav-cta">
      @guest
        <a href="{{ route('login') }}" class="btn-ghost">Login</a>
        <a href="{{ route('register') }}" class="btn-solid">Get Started</a>
      @endguest
      @auth
        <div class="dropdown user-dropdown">
          <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
             style="color:#fff;" data-bs-toggle="dropdown">
            <img src="{{ auth()->user()->profile_photo_url }}" class="user-avatar" alt="">
            <span style="font-family:'Barlow',sans-serif;font-size:0.875rem;font-weight:600;">{{ auth()->user()->name }}</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a class="dropdown-item" href="{{ route('user.parcels.create') }}"><i class="bi bi-plus-circle me-2"></i>Book Parcel</a></li>
            <li><a class="dropdown-item" href="{{ route('user.profile.show') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
              </form>
            </li>
          </ul>
        </div>
      @endauth
    </div>
 
    <div class="hamburger" id="hamburger" onclick="toggleMobile()">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>

<div id="track-circle">
  <div class="track-orb" data-bs-toggle="modal" data-bs-target="#trackModal">
    <i class="bi bi-geo-alt-fill"></i>
    <span>TRACK</span>
  </div>
</div>
 

<div class="modal fade" id="trackModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-geo-alt-fill me-2" style="color:rgba(255,255,255,0.8)"></i>Track Your Parcel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p style="font-size:0.875rem;color:var(--muted);margin-bottom:16px;">Enter your tracking ID to get real-time status updates.</p>
        <div class="track-input-group">
          <input type="text" class="track-input" id="trackInput" placeholder="e.g. CS-20240101-ABCD">
          <button class="btn-track-go" onclick="doTrack()">Track</button>
        </div>
        <div id="trackResult"></div>
        <p style="font-size:0.75rem;color:rgba(255,255,255,0.25);text-align:center;margin-top:16px;">
          SMS tracking: Send tracking ID to <strong style="color:rgba(255,255,255,0.4)">8786</strong>
        </p>
      </div>
    </div>
  </div>
</div>
 

<section id="hero" class="hero">
  <div class="hero-grid"></div>
  <div class="hero-glow"></div>
  <div class="container position-relative">
    <div class="row align-items-center gy-5">
      <div class="col-lg-10">
        <div class="hero-tag">
          <div class="dot"></div>
          Pakistan's Fastest Growing Courier Network
        </div>
        <h1 class="hero-title">
          SHIP<br>
          <span class="line-orange">SMARTER.</span><br>
          <span class="line-outline">TRACK ANYWHERE.</span>
        </h1>
        <p class="hero-sub">
          DeliveryDesk gives you real-time visibility into every shipment. Book pickups, manage deliveries, and grow your business — from one unified platform.
        </p>
        <div class="hero-actions">
        <a href="{{ route('register') }}" class="btn-hero-primary">
           Get started with us <i class="bi bi-arrow-right"></i>
          </a>
          <a href="#how" class="btn-hero-ghost">
            <i class="bi bi-play-circle"></i> How It Works
          </a>
        </div>
        <div class="hero-stats">
          <div>
            <div class="stat-val">50<span>K+</span></div>
            <div class="stat-lbl">Parcels Delivered</div>
          </div>
          <div>
            <div class="stat-val">120<span>+</span></div>
            <div class="stat-lbl">Cities Covered</div>
          </div>
          <div>
            <div class="stat-val">99<span>.2%</span></div>
            <div class="stat-lbl">On-Time Rate</div>
          </div>
          <div>
            <div class="stat-val">24<span>/7</span></div>
            <div class="stat-lbl">Live Support</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
 
<div class="ticker">
  <div class="ticker-inner">
    <div class="ticker-item"><i class="bi bi-lightning-charge-fill"></i> Same Day Delivery <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-globe"></i> International Shipping <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-shield-check-fill"></i> Insured Parcels <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-geo-alt-fill"></i> Real-Time Tracking <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-truck"></i> Door-to-Door Pickup <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-building"></i> Warehouse Storage <span class="ticker-sep">◆</span></div>
    <!-- Duplicate for seamless loop -->
    <div class="ticker-item"><i class="bi bi-lightning-charge-fill"></i> Same Day Delivery <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-globe"></i> International Shipping <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-shield-check-fill"></i> Insured Parcels <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-geo-alt-fill"></i> Real-Time Tracking <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-truck"></i> Door-to-Door Pickup <span class="ticker-sep">◆</span></div>
    <div class="ticker-item"><i class="bi bi-building"></i> Warehouse Storage <span class="ticker-sep">◆</span></div>
  </div>
</div>
 

<section id="features" class="section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-6">
        <span class="label-chip">Why DeliveryDesk</span>
        <h2 class="section-heading">EVERYTHING YOU NEED<br>TO RUN LOGISTICS</h2>
      </div>
      <div class="col-lg-5 offset-lg-1 d-flex align-items-end">
        <p class="section-sub">From booking to delivery confirmation, our platform gives you complete control over your entire courier operation.</p>
      </div>
    </div>
    <div class="feat-grid">
      <div class="feat-card">
        <div class="feat-num">01</div>
        <div class="feat-icon"><i class="bi bi-geo-alt-fill"></i></div>
        <h5>Live GPS Tracking</h5>
        <p>Track every parcel in real-time with pinpoint GPS accuracy. Know exactly where your shipment is at every moment of the journey.</p>
      </div>
      <div class="feat-card">
        <div class="feat-num">02</div>
        <div class="feat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
        <h5>Instant Booking</h5>
        <p>Book a pickup in under 2 minutes. Schedule same-day, next-day, or advance pickups with just a few clicks from your dashboard.</p>
      </div>
      <div class="feat-card">
        <div class="feat-num">03</div>
        <div class="feat-icon"><i class="bi bi-bell-fill"></i></div>
        <h5>Smart Notifications</h5>
        <p>Automated SMS and email alerts keep senders and receivers informed at every stage — from pickup to final delivery.</p>
      </div>
      <div class="feat-card">
        <div class="feat-num">04</div>
        <div class="feat-icon"><i class="bi bi-people-fill"></i></div>
        <h5>Role-Based Access</h5>
        <p>Separate portals for Admins, Branch Managers, Riders, and Customers — each with precise, tailored permissions.</p>
      </div>
      <div class="feat-card">
        <div class="feat-num">05</div>
        <div class="feat-icon"><i class="bi bi-bar-chart-fill"></i></div>
        <h5>Analytics Dashboard</h5>
        <p>Deep insights on delivery performance, revenue trends, rider efficiency, and branch-wise reports all in one view.</p>
      </div>
      <div class="feat-card">
        <div class="feat-num">06</div>
        <div class="feat-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h5>Secure COD Handling</h5>
        <p>Cash-on-delivery with full audit trails, automatic reconciliation, and completely transparent payment tracking.</p>
      </div>
    </div>
  </div>
</section>
 

<section id="how" class="section">
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-6">
        <span class="label-chip">Simple Process</span>
        <h2 class="section-heading mb-5">HOW DELIVERY<br>DESK WORKS</h2>
        <div class="step-list">
          <div class="step-row">
            <div class="step-label">01</div>
            <div class="step-body">
              <h4>Create a Shipment</h4>
              <p>Enter sender and receiver details, package weight, and select your service type. Get an instant price quote before confirming.</p>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
          </div>
          <div class="step-row">
            <div class="step-label">02</div>
            <div class="step-body">
              <h4>Schedule Pickup</h4>
              <p>Choose a pickup window and our verified rider arrives at your doorstep. No need to visit a branch office.</p>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
          </div>
          <div class="step-row">
            <div class="step-label">03</div>
            <div class="step-body">
              <h4>Track in Real-Time</h4>
              <p>You and your receiver both get a unique tracking link. Watch the parcel move through our network live on a map.</p>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
          </div>
          <div class="step-row">
            <div class="step-label">04</div>
            <div class="step-body">
              <h4>Delivered and Confirmed</h4>
              <p>Digital proof of delivery with photo and signature capture. Instant payment settlement for all COD orders.</p>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
          </div>
        </div>
      </div>
      <div class="col-lg-5 offset-lg-1">
        <div class="how-visual">
          <div class="visual-phone">
            <div class="vp-header">
              <div class="vp-dot" style="background:#ff5f57"></div>
              <div class="vp-dot" style="background:#febc2e"></div>
              <div class="vp-dot" style="background:#28c840"></div>
              <div style="margin-left:8px;font-size:0.75rem;color:var(--muted);">DD-2024-00123456</div>
              <div class="vp-status ms-auto">In Transit</div>
            </div>
            <div class="vp-track">
              <div class="vp-step done"><div class="vp-dot-s"></div><span style="color:rgba(255,255,255,0.5);">Order Placed — 10:30 AM</span></div>
              <div class="vp-step done"><div class="vp-dot-s"></div><span style="color:rgba(255,255,255,0.5);">Picked Up — 12:45 PM</span></div>
              <div class="vp-step done"><div class="vp-dot-s"></div><span style="color:rgba(255,255,255,0.5);">At Karachi Hub — 4:00 PM</span></div>
              <div class="vp-step active"><div class="vp-dot-s"></div><span style="color:#fff;font-weight:600;">In Transit to Lahore</span></div>
              <div class="vp-step"><div class="vp-dot-s"></div><span style="color:rgba(255,255,255,0.3);">Out for Delivery</span></div>
              <div class="vp-step"><div class="vp-dot-s"></div><span style="color:rgba(255,255,255,0.3);">Delivered</span></div>
            </div>
          </div>
          <div class="stat-grid">
            <div class="stat-box"><div class="n">98%</div><div class="l">Success Rate</div></div>
            <div class="stat-box"><div class="n">2hr</div><div class="l">Avg Pickup</div></div>
            <div class="stat-box"><div class="n">120+</div><div class="l">Cities</div></div>
            <div class="stat-box"><div class="n">24/7</div><div class="l">Support</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
 

<section id="services" class="section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">Our Services</span>
      <h2 class="section-heading">DELIVERY SOLUTIONS<br>FOR EVERY NEED</h2>
    </div>
    <div class="svc-grid">
      <div class="svc-card">
        <div class="svc-num">01</div>
        <span class="svc-badge b-orange">Most Popular</span>
        <h4>Express Delivery</h4>
        <p>Same-day delivery within city limits. For when your parcel absolutely cannot wait until tomorrow. Guaranteed pickup within 2 hours.</p>
      </div>
      <div class="svc-card">
        <div class="svc-num">02</div>
        <span class="svc-badge b-blue">Standard</span>
        <h4>Standard Delivery</h4>
        <p>2–3 day delivery across all major cities in Pakistan. The most cost-effective option for regular shipments and e-commerce orders.</p>
      </div>
      <div class="svc-card">
        <div class="svc-num">03</div>
        <span class="svc-badge b-green">E-Commerce</span>
        <h4>COD Service</h4>
        <p>Cash-on-delivery with full financial reconciliation and transparent reporting. The preferred choice of Pakistan's online sellers.</p>
      </div>
      <div class="svc-card">
        <div class="svc-num">04</div>
        <span class="svc-badge b-purple">International</span>
        <h4>International Shipping</h4>
        <p>Ship globally with door-to-door service across 80+ countries. Customs clearance and documentation handled entirely by our team.</p>
      </div>
    </div>
  </div>
</section>
 

<section id="track-section" class="section" style="background:var(--ink2);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">Live Tracking</span>
      <h2 class="section-heading">KNOW WHERE YOUR<br>PARCEL IS, ALWAYS.</h2>
    </div>
    <div style="max-width:640px;margin:0 auto;">
      <div style="background:var(--ink3);border:1px solid var(--border2);border-radius:20px;padding:36px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:28px;">
          <div>
            <h5 style="font-family:'Barlow',sans-serif;font-weight:700;margin-bottom:4px;">DD-2024-00123456</h5>
            <p style="color:var(--muted);font-size:0.85rem;margin:0;">Karachi to Lahore &nbsp;·&nbsp; Est. Tomorrow</p>
          </div>
          <span style="background:rgba(245,83,29,0.12);border:1px solid rgba(245,83,29,0.3);color:var(--orange2);padding:5px 14px;border-radius:100px;font-size:0.78rem;font-weight:700;font-family:'Barlow',sans-serif;">IN TRANSIT</span>
        </div>
        <div class="tracking-timeline">
          <div class="t-step done">
            <div class="t-dot done"><i class="bi bi-check"></i></div>
            <div class="t-info"><h6>Order Placed</h6><p>May 20 · 10:30 AM — Booked at Karachi South Branch</p></div>
          </div>
          <div class="t-step done">
            <div class="t-dot done"><i class="bi bi-check"></i></div>
            <div class="t-info"><h6>Picked Up</h6><p>May 20 · 12:45 PM — Rider collected from sender</p></div>
          </div>
          <div class="t-step done">
            <div class="t-dot done"><i class="bi bi-check"></i></div>
            <div class="t-info"><h6>At Karachi Hub</h6><p>May 20 · 4:00 PM — Sorted and dispatched</p></div>
          </div>
          <div class="t-step">
            <div class="t-dot active"><i class="bi bi-truck"></i></div>
            <div class="t-info"><h6>In Transit to Lahore</h6><p>May 21 — En route via motorway</p></div>
          </div>
          <div class="t-step">
            <div class="t-dot"><i class="bi bi-geo-alt"></i></div>
            <div class="t-info"><h6>Out for Delivery</h6><p>Expected: May 22, Morning</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
 

 

<section style="padding:60px 0;background:var(--ink2);">
  <div class="container">
    <div class="cta-banner">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <h2>START SHIPPING WITH<br>DELIVERYDESK TODAY</h2>
          <p>Join thousands of businesses delivering smarter across Pakistan.</p>
          <a href="{{ route('register') }}" class="btn-cta-wh">Create Free Account <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>
 

<section id="faq" class="section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">FAQ</span>
      <h2 class="section-heading">FREQUENTLY ASKED<br>QUESTIONS</h2>
    </div>
    <div class="faq-wrap">
      <div class="faq-item open">
        <div class="faq-q">How do I book a pickup?<div class="faq-icon"><i class="bi bi-plus"></i></div></div>
        <div class="faq-a">Simply register an account, go to "Book Parcel", enter sender and receiver details, choose your service type, and confirm. A verified rider will arrive at your location within the scheduled time window.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">What areas do you cover?<div class="faq-icon"><i class="bi bi-plus"></i></div></div>
        <div class="faq-a">We currently operate in 120+ cities across Pakistan including all major hubs: Karachi, Lahore, Islamabad, Faisalabad, Peshawar, Quetta, and many more. Visit our Branches page for full city coverage details.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">How does Cash-on-Delivery (COD) work?<div class="faq-icon"><i class="bi bi-plus"></i></div></div>
        <div class="faq-a">Our rider collects cash from the receiver upon delivery. The amount is fully reconciled and transferred to your registered bank account within 2 business days. Complete payment logs are always available in your dashboard.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">What is the maximum parcel weight?<div class="faq-icon"><i class="bi bi-plus"></i></div></div>
        <div class="faq-a">For standard delivery, we accept parcels up to 30 KG. For heavier freight or bulk shipments, please contact our enterprise team for a custom quote and special handling arrangements.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">Is my parcel insured?<div class="faq-icon"><i class="bi bi-plus"></i></div></div>
        <div class="faq-a">Yes. All parcels are insured up to Rs. 5,000 by default at no extra charge. For high-value items, enhanced insurance coverage is available at checkout for a small additional fee.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q">Can I cancel or reschedule a pickup?<div class="faq-icon"><i class="bi bi-plus"></i></div></div>
        <div class="faq-a">Yes, you can cancel or reschedule a pickup up to 1 hour before the scheduled time directly from your dashboard. Cancellations after the rider has been dispatched may incur a small service fee.</div>
      </div>
    </div>
  </div>
</section>
 

<section id="contact" class="section" style="background:var(--ink2);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="label-chip">Get In Touch</span>
      <h2 class="section-heading">CONTACT US</h2>
    </div>
    <div class="contact-grid">
      <div>
        <div class="cinfo-item">
          <div class="cinfo-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div><h6>Head Office</h6><p>Plot 45, Shahrah-e-Faisal, Karachi, Pakistan</p></div>
        </div>
        <div class="cinfo-item">
          <div class="cinfo-icon"><i class="bi bi-telephone-fill"></i></div>
          <div><h6>Call Us</h6><p>+92-300-0000000</p></div>
        </div>
        <div class="cinfo-item">
          <div class="cinfo-icon"><i class="bi bi-envelope-fill"></i></div>
          <div><h6>Email Us</h6><p>support@deliverydesk.pk</p></div>
        </div>
        <div class="cinfo-item" style="border:none;">
          <div class="cinfo-icon"><i class="bi bi-clock-fill"></i></div>
          <div><h6>Business Hours</h6><p>Mon–Sat: 9:00 AM – 7:00 PM<br>Sunday: 10:00 AM – 4:00 PM</p></div>
        </div>
      </div>
      <div class="contact-form-wrap">
        <h5 style="font-family:'Barlow',sans-serif;font-weight:700;margin-bottom:24px;">Send Us a Message</h5>
        <form id="contactForm">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label-dd">Your Name</label>
              <input type="text" name="name" class="form-ctrl" placeholder="Ahmad Khan" required>
            </div>
            <div class="col-md-6">
              <label class="form-label-dd">Email Address</label>
              <input type="email" name="email" class="form-ctrl" placeholder="you@example.com" required>
            </div>
            <div class="col-md-6">
              <label class="form-label-dd">Phone Number</label>
              <input type="tel" name="phone" class="form-ctrl" placeholder="+92 300 0000000">
            </div>
            <div class="col-md-6">
              <label class="form-label-dd">Topic</label>
              <select name="topic" class="form-ctrl">
                <option value="">Select Topic</option>
                <option>Shipment Issue</option>
                <option>Billing Query</option>
                <option>Partnership</option>
                <option>General Inquiry</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label-dd">Your Message</label>
              <textarea name="message" class="form-ctrl" placeholder="Tell us how we can help..." required></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-submit" id="submitBtn">
                <span id="submitText">Send Message</span>
                <i class="bi bi-send-fill" id="submitIcon"></i>
                <span id="submitSpinner" style="display:none;">
                  <span class="spinner-border spinner-border-sm" role="status"></span>
                </span>
              </button>
              <div id="contactAlert"></div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
 

<footer>
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <a href="/" class="footer-brand-text">Delivery<span style="color:var(--orange)">Desk</span></a>
        <p class="footer-desc">Pakistan's most reliable courier management platform. Connecting senders, riders, and receivers with intelligent technology.</p>
        <div class="socials">
          <a href="#" class="soc-btn"><i class="bi bi-facebook"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-instagram"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="soc-btn"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <p class="footer-head">Company</p>
        <ul class="footer-links">
          <li><a href="#">About Us</a></li>
          <li><a href="#">Careers</a></li>
         
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <p class="footer-head">Services</p>
        <ul class="footer-links">
          <li><a href="#services">Express Delivery</a></li>
          <li><a href="#services">Standard Shipping</a></li>
          <li><a href="#services">COD Service</a></li>
          <li><a href="#services">International</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <p class="footer-head">Support</p>
        <ul class="footer-links">
          <li><a href="#" data-bs-toggle="modal" data-bs-target="#trackModal">Track Parcel</a></li>
          <li><a href="#faq">Help Center</a></li>
          <li><a href="#contact">Contact Us</a></li>
         <a href="{{ route('rider.apply') }}" onclick="closeMobile()">Claim form</a>
        </ul>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <p class="footer-head">Legal</p>
        <ul class="footer-links">
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Cookie Policy</a></li>
          <li><a href="#">Refund Policy</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 DeliveryDesk. All Rights Reserved.</p>
      <p>Made with care in Pakistan</p>
    </div>
  </div>
</footer>
 

<div class="modal fade" id="welcomeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Welcome to DeliveryDesk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Pakistan's smartest courier platform is ready for you. Sign in to book shipments, track parcels, and manage your deliveries — or continue browsing as a guest.</p>
        <div class="modal-auth-btns">
          <a href="{{ route('login') }}" class="btn-modal-primary">Sign In</a>
          <a href="{{ route('register') }}" class="btn-modal-ghost">Create Account</a>
        </div>
        <a href="#" class="modal-guest-btn" data-bs-dismiss="modal">Continue as Guest</a>
      </div>
    </div>
  </div>
</div>
 

<a href="#hero" id="scrollTop"><i class="bi bi-arrow-up"></i></a>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

const navbar = document.getElementById('navbar');

 

function toggleMobile() {
  document.getElementById('mobileMenu').classList.toggle('open');
  document.getElementById('hamburger').classList.toggle('open');
}
function closeMobile() {
  document.getElementById('mobileMenu').classList.remove('open');
  document.getElementById('hamburger').classList.remove('open');
}
 

document.querySelectorAll('.faq-q').forEach(q => {
  q.addEventListener('click', () => {
    const item = q.parentElement;
    const isOpen = item.classList.contains('open');
    
    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));

    if (!isOpen) item.classList.add('open');
  });
});

function doTrack() {
  const val = document.getElementById('trackInput').value.trim();
  const res = document.getElementById('trackResult');
  if (!val) { res.innerHTML = '<p style="color:#f87171;font-size:0.85rem;margin-top:12px;">Please enter a tracking ID.</p>'; return; }
 
  res.innerHTML = '<p style="color:var(--muted);font-size:0.85rem;margin-top:12px;"><span class="spinner-border spinner-border-sm me-2"></span>Looking up tracking ID...</p>';
 

  fetch(`/track?tracking_id=${encodeURIComponent(val)}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.text())
    .then(() => {
      window.location.href = `/track?tracking_id=${encodeURIComponent(val)}`;
    })
    .catch(() => {
      res.innerHTML = `
        <div class="track-result-card" style="margin-top:16px;">
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
            <i class="bi bi-exclamation-triangle" style="color:#fbbf24;"></i>
            <strong style="font-size:0.9rem;">No tracking found</strong>
          </div>
          <p style="color:var(--muted);font-size:0.82rem;margin:0;">No parcel found with ID <strong style="color:#fff;">${val}</strong>. Please check and try again.</p>
        </div>`;
    });
}
document.getElementById('trackInput')?.addEventListener('keydown', e => { if(e.key==='Enter') doTrack(); });
 
document.getElementById('contactForm')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('submitBtn');
  const txt = document.getElementById('submitText');
  const ico = document.getElementById('submitIcon');
  const spin = document.getElementById('submitSpinner');
  const alert = document.getElementById('contactAlert');
 
  btn.disabled = true;
  txt.textContent = 'Sending...';
  ico.style.display = 'none';
  spin.style.display = 'inline';
 
  const formData = new FormData(this);
 
  try {
    const res = await fetch('{{ route("contact.send") }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: formData
    });
    const data = await res.json();
 
    if (data.success) {
      alert.innerHTML = `<div class="alert-success-dd"><i class="bi bi-check-circle-fill"></i><div><strong>Message sent successfully.</strong><br><span style="font-size:0.82rem;opacity:0.8;">Thank you for reaching out. Our support team will respond within 24 business hours.</span></div></div>`;
      alert.style.display = 'block';
      this.reset();
    } else {
      alert.innerHTML = `<div style="background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.2);color:#fca5a5;border-radius:10px;padding:14px 18px;font-size:0.875rem;">Something went wrong. Please try again.</div>`;
      alert.style.display = 'block';
    }
  } catch {
    alert.innerHTML = `<div style="background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.2);color:#fca5a5;border-radius:10px;padding:14px 18px;font-size:0.875rem;">Unable to send message. Please check your connection and try again.</div>`;
    alert.style.display = 'block';
  }
 
  btn.disabled = false;
  txt.textContent = 'Send Message';
  ico.style.display = '';
  spin.style.display = 'none';
  setTimeout(() => { alert.style.display='none'; }, 6000);
});
 

@guest
if (!sessionStorage.getItem('ddModalShown')) {
  setTimeout(() => {
    new bootstrap.Modal(document.getElementById('welcomeModal')).show();
    sessionStorage.setItem('ddModalShown', '1');
  }, 1800);
}
@endguest
 

const sections = document.querySelectorAll('section[id], div[id]');
const navLinks = document.querySelectorAll('.nav-links a');
window.addEventListener('scroll', () => {
  let current = '';
  sections.forEach(s => { if(window.scrollY >= s.offsetTop - 120) current = s.id; });
  navLinks.forEach(a => {
    a.classList.remove('active');
    if(a.getAttribute('href') === '#'+current) a.classList.add('active');
  });
});

document.getElementById('contactForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const btn           = document.getElementById('submitBtn');
    const submitText    = document.getElementById('submitText');
    const submitIcon    = document.getElementById('submitIcon');
    const submitSpinner = document.getElementById('submitSpinner');
    const alertBox      = document.getElementById('contactAlert');

    btn.disabled = true;
    submitText.textContent      = 'Sending...';
    submitIcon.style.display    = 'none';
    submitSpinner.style.display = 'inline-block';
    alertBox.innerHTML          = '';

    try {
        const res  = await fetch('{{ route("contact.send") }}', {
            method:  'POST',
            headers: {
                'X-CSRF-TOKEN':     document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new FormData(this),
        });

        const data = await res.json();

        if (data.success) {
            alertBox.innerHTML = `
                <div style="margin-top:14px;padding:12px 16px;border-radius:10px;
                     background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);
                     color:#4ade80;font-size:.84rem;display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-check-circle-fill"></i> ${data.message}
                </div>`;
            this.reset();
        } else {
            throw new Error();
        }
    } catch {
        alertBox.innerHTML = `
            <div style="margin-top:14px;padding:12px 16px;border-radius:10px;
                 background:rgba(248,113,113,0.1);border:1px solid rgba(248,113,113,0.3);
                 color:#f87171;font-size:.84rem;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-exclamation-circle-fill"></i> Something went wrong. Please try again.
            </div>`;
    } finally {
        btn.disabled                = false;
        submitText.textContent      = 'Send Message';
        submitIcon.style.display    = 'inline';
        submitSpinner.style.display = 'none';
    }
});

</script>
</body>
</html>