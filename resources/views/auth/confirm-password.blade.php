<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password — DeliveryDesk</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--ink:#0A0A0B;--ink2:#141416;--ink3:#1C1C1F;--orange:#F5531D;--muted:rgba(255,255,255,0.45);--border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--ink);color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;}

/* Background grid */
body::before{content:'';position:fixed;inset:0;background-image:linear-gradient(rgba(245,83,29,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(245,83,29,0.04) 1px,transparent 1px);background-size:72px 72px;pointer-events:none;}

/* Glow */
.bg-glow{position:fixed;top:-20%;left:50%;transform:translateX(-50%);width:600px;height:600px;background:radial-gradient(ellipse,rgba(245,83,29,0.08) 0%,transparent 65%);pointer-events:none;}

.auth-card{width:100%;max-width:440px;background:var(--ink2);border:1px solid var(--border2);border-radius:20px;overflow:hidden;position:relative;z-index:1;}

.card-header-dd{background:linear-gradient(135deg,var(--orange),#e04516);padding:32px 36px 28px;}
.brand{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:0.08em;color:#fff;text-decoration:none;display:flex;align-items:center;gap:8px;margin-bottom:16px;}
.brand-icon{width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:7px;display:flex;align-items:center;justify-content:center;}
.card-header-dd h1{font-family:'Barlow',sans-serif;font-size:1.5rem;font-weight:700;color:#fff;margin-bottom:6px;}
.card-header-dd p{font-size:0.875rem;color:rgba(255,255,255,0.8);line-height:1.6;margin:0;}

.card-body-dd{padding:32px 36px;}

.form-label-dd{font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;font-family:'Barlow',sans-serif;}
.form-ctrl{width:100%;background:var(--ink3);border:1px solid var(--border);color:#fff;border-radius:10px;padding:12px 16px;font-size:0.9rem;font-family:'DM Sans',sans-serif;transition:border-color .2s;}
.form-ctrl:focus{outline:none;border-color:var(--orange);}
.form-ctrl::placeholder{color:rgba(255,255,255,0.2);}
.error-msg{font-size:0.78rem;color:#f87171;margin-top:5px;}

.btn-submit{width:100%;background:var(--orange);color:#fff;border:none;border-radius:10px;padding:13px;font-family:'Barlow',sans-serif;font-weight:700;font-size:0.95rem;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:20px;}
.btn-submit:hover{background:#e04516;transform:translateY(-1px);}

.status-alert{background:rgba(74,222,128,0.08);border:1px solid rgba(74,222,128,0.2);color:#86efac;border-radius:10px;padding:12px 16px;font-size:0.875rem;margin-bottom:20px;display:flex;align-items:center;gap:10px;}

.back-link{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:20px;font-size:0.875rem;color:var(--muted);text-decoration:none;transition:color .2s;}
.back-link:hover{color:#fff;}

@media(max-width:480px){.auth-card{margin:16px;border-radius:16px;}.card-header-dd,.card-body-dd{padding:24px 24px;}}
</style>
</head>
<body>

<div class="bg-glow"></div>

<div class="auth-card">

   
    <div class="card-header-dd">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-icon">
                <i class="bi bi-truck-front-fill" style="color:#fff;font-size:1rem;"></i>
            </div>
            Delivery<span style="opacity:0.8">Desk</span>
        </a>
        <h1>Forgot Password?</h1>
        <p>No problem. Enter your email and we'll send you a password reset link.</p>
    </div>

    <div class="card-body-dd">

     
        @if(session('status'))
        <div class="status-alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('status') }}
        </div>
        @endif

        {{-- Validation errors --}}
        @if($errors->any())
        <div style="background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.2);color:#fca5a5;border-radius:10px;padding:12px 16px;font-size:0.875rem;margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div>
                <label class="form-label-dd" for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       class="form-ctrl"
                       placeholder="you@example.com"
                       value="{{ old('email') }}"
                       required autofocus>
                @error('email')
                <div class="error-msg"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-send"></i> Send Reset Link
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Back to Login
        </a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>