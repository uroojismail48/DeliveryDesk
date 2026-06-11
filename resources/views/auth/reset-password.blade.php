<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password — DeliveryDesk</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--ink:#0A0A0B;--ink2:#141416;--ink3:#1C1C1F;--orange:#F5531D;--muted:rgba(255,255,255,0.45);--border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--ink);color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;}
body::before{content:'';position:fixed;inset:0;background-image:linear-gradient(rgba(245,83,29,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(245,83,29,0.04) 1px,transparent 1px);background-size:72px 72px;pointer-events:none;}
.bg-glow{position:fixed;top:-20%;left:50%;transform:translateX(-50%);width:600px;height:600px;background:radial-gradient(ellipse,rgba(245,83,29,0.08) 0%,transparent 65%);pointer-events:none;}

.auth-card{width:100%;max-width:440px;background:var(--ink2);border:1px solid var(--border2);border-radius:20px;overflow:hidden;position:relative;z-index:1;margin:16px;}

.card-header-dd{background:linear-gradient(135deg,var(--orange),#e04516);padding:32px 36px 28px;}
.brand{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:0.08em;color:#fff;text-decoration:none;display:flex;align-items:center;gap:8px;margin-bottom:16px;}
.brand-icon{width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:7px;display:flex;align-items:center;justify-content:center;}
.card-header-dd h1{font-family:'Barlow',sans-serif;font-size:1.5rem;font-weight:700;color:#fff;margin-bottom:6px;}
.card-header-dd p{font-size:0.875rem;color:rgba(255,255,255,0.8);line-height:1.6;margin:0;}

.card-body-dd{padding:32px 36px;}

.form-label-dd{font-size:0.72rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;font-family:'Barlow',sans-serif;}
.input-wrap{position:relative;margin-bottom:18px;}
.input-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.2);font-size:0.85rem;pointer-events:none;transition:color .2s;}
.form-ctrl{width:100%;background:var(--ink3);border:1px solid var(--border);color:#fff;border-radius:10px;padding:12px 14px 12px 38px;font-size:0.9rem;font-family:'DM Sans',sans-serif;transition:border-color .2s;}
.form-ctrl:focus{outline:none;border-color:var(--orange);}
.form-ctrl:focus + .input-icon, .input-wrap:focus-within .input-icon{color:var(--orange);}
.form-ctrl.has-toggle{padding-right:40px;}
.form-ctrl::placeholder{color:rgba(255,255,255,0.2);}
.pw-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,0.25);cursor:pointer;font-size:0.9rem;padding:2px 4px;transition:color .2s;}
.pw-toggle:hover{color:var(--orange);}
.error-msg{font-size:0.78rem;color:#f87171;margin-top:-12px;margin-bottom:10px;}

.error-alert{background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.2);color:#fca5a5;border-radius:10px;padding:12px 16px;font-size:0.875rem;margin-bottom:20px;}

.btn-submit{width:100%;background:var(--orange);color:#fff;border:none;border-radius:10px;padding:13px;font-family:'Barlow',sans-serif;font-weight:700;font-size:0.95rem;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:4px;}
.btn-submit:hover{background:#e04516;transform:translateY(-1px);}

.back-link{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:20px;font-size:0.875rem;color:var(--muted);text-decoration:none;transition:color .2s;}
.back-link:hover{color:#fff;}

@media(max-width:480px){.card-header-dd,.card-body-dd{padding:24px;}}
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
            DeliveryDesk
        </a>
        <h1>Reset Password</h1>
        <p>Enter your new password below to regain access to your account.</p>
    </div>

    <div class="card-body-dd">

        @if($errors->any())
        <div class="error-alert">
            @foreach($errors->all() as $error)
            <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <label class="form-label-dd">Email Address</label>
            <div class="input-wrap">
                <input type="email" name="email" class="form-ctrl"
                       placeholder="you@example.com"
                       value="{{ old('email', $request->email) }}"
                       required autofocus autocomplete="username">
                <i class="bi bi-envelope input-icon"></i>
            </div>
            @error('email') <div class="error-msg"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div> @enderror

            {{-- New Password --}}
            <label class="form-label-dd">New Password</label>
            <div class="input-wrap">
                <input type="password" id="password" name="password"
                       class="form-ctrl has-toggle"
                       placeholder="Enter new password"
                       required autocomplete="new-password">
                <i class="bi bi-lock input-icon"></i>
                <button type="button" class="pw-toggle" onclick="togglePw('password','pwIcon1')">
                    <i class="bi bi-eye-slash" id="pwIcon1"></i>
                </button>
            </div>
            @error('password') <div class="error-msg"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div> @enderror

            {{-- Confirm Password --}}
            <label class="form-label-dd">Confirm Password</label>
            <div class="input-wrap">
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-ctrl has-toggle"
                       placeholder="Confirm new password"
                       required autocomplete="new-password">
                <i class="bi bi-lock input-icon"></i>
                <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation','pwIcon2')">
                    <i class="bi bi-eye-slash" id="pwIcon2"></i>
                </button>
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-shield-check"></i> Reset Password
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Back to Login
        </a>

    </div>
</div>

<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-slash';
    }
}
</script>
</body>
</html>