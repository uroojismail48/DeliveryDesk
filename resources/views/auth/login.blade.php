<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — DeliveryDesk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-base:       #0d0f14;
            --bg-card:       rgba(255,255,255,0.045);
            --border:        rgba(255,255,255,0.08);
            --border-accent: rgba(255,140,0,0.38);
            --orange:        #ff8c00;
            --orange-light:  #ffb347;
            --orange-glow:   rgba(255,140,0,0.14);
            --text-primary:  #f0f2f5;
            --text-muted:    #7b8494;
            --text-dim:      #3e4455;
            --danger:        #f87171;
            --danger-glow:   rgba(248,113,113,0.1);
            --radius-card:   18px;
            --radius-input:  10px;
            --shadow-card:   0 8px 48px rgba(0,0,0,0.55);
        }

        html, body {
            min-height: 100vh;
            background: var(--bg-base);
            font-family: 'DM Sans', sans-serif;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(130px);
            pointer-events: none;
            z-index: 0;
        }
        body::before {
            width: 520px; height: 520px;
            background: radial-gradient(circle, rgba(255,140,0,0.12) 0%, transparent 70%);
            top: -120px; right: -80px;
        }
        body::after {
            width: 360px; height: 360px;
            background: radial-gradient(circle, rgba(255,140,0,0.07) 0%, transparent 70%);
            bottom: 40px; left: -60px;
        }

        .page {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 24px 16px 48px;
        }

     
        .brand {
            text-align: center;
            margin-bottom: 28px;
            opacity: 0;
            animation: fadeUp .4s ease forwards;
        }

        .brand-icon {
            width: 54px; height: 54px;
            border-radius: 15px;
            background: var(--orange-glow);
            border: 1px solid var(--border-accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.45rem;
            color: var(--orange);
            margin: 0 auto 14px;
            box-shadow: 0 0 30px rgba(255,140,0,0.2);
        }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--text-primary);
        }

        .brand-name span { color: var(--orange); }

        .brand-sub {
            font-size: .78rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px) saturate(1.4);
            -webkit-backdrop-filter: blur(20px) saturate(1.4);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            padding: 32px 32px 28px;
            transition: border-color .3s;
            opacity: 0;
            animation: fadeUp .5s ease .06s forwards;
        }

        .glass-card:focus-within {
            border-color: var(--border-accent);
        }

        .card-heading {
            font-family: 'Syne', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -.3px;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .card-sub {
            font-size: .78rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }


        .error-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: var(--danger-glow);
            border: 1px solid rgba(248,113,113,0.28);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: .78rem;
            color: var(--danger);
            line-height: 1.5;
        }

        .error-alert i { font-size: .9rem; flex-shrink: 0; margin-top: 1px; }


        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            font-size: .85rem;
            pointer-events: none;
            transition: color .2s;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px 11px 38px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: var(--radius-input);
            color: var(--text-primary);
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
        }

        .form-input::placeholder { color: var(--text-dim); }

        .form-input:focus {
            border-color: var(--border-accent);
            background: rgba(255,140,0,0.04);
            box-shadow: 0 0 0 3px rgba(255,140,0,0.1);
        }

        .input-wrap:focus-within .input-icon { color: var(--orange); }

        .form-input.has-toggle { padding-right: 40px; }

        .pw-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-dim);
            cursor: pointer;
            font-size: .9rem;
            padding: 2px 4px;
            transition: color .2s;
        }
        .pw-toggle:hover { color: var(--orange); }

       
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            gap: 8px;
            flex-wrap: wrap;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: .78rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .remember-checkbox {
            width: 15px; height: 15px;
            accent-color: var(--orange);
            cursor: pointer;
        }

        .forgot-link {
            font-size: .76rem;
            color: var(--orange-light);
            text-decoration: none;
            font-weight: 600;
            transition: color .2s;
        }
        .forgot-link:hover { color: var(--orange); text-decoration: underline; }

        
        .divider {
            height: 1px;
            background: var(--border);
            margin: 4px 0 22px;
        }

        
        .btn-submit {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--orange), #d97000);
            border: none;
            color: #000;
            font-family: 'Syne', sans-serif;
            font-size: .88rem;
            font-weight: 800;
            letter-spacing: .3px;
            cursor: pointer;
            transition: all .2s ease;
            box-shadow: 0 4px 18px rgba(255,140,0,0.3);
            margin-bottom: 18px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--orange-light), var(--orange));
            box-shadow: 0 6px 24px rgba(255,140,0,0.45);
            transform: translateY(-2px);
        }

        
        .register-row {
            text-align: center;
            font-size: .78rem;
            color: var(--text-muted);
        }

        .register-row a {
            color: var(--orange-light);
            font-weight: 600;
            text-decoration: none;
            transition: color .2s;
        }
        .register-row a:hover { color: var(--orange); }


        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        
        @media (max-width: 480px) {
            .glass-card { padding: 24px 18px 20px; }
            .remember-row { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<div class="page">

    
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-truck-front-fill"></i>
        </div>
        <div class="brand-name">Delivery<span>Desk</span></div>
        <div class="brand-sub">Sign in to manage your deliveries</div>
    </div>


    <div class="glass-card">

        <div class="card-heading">Welcome back</div>
        <div class="card-sub">Enter your credentials to continue.</div>

    
        @if ($errors->any())
        <div class="error-alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif

   
        <form method="POST" action="{{ route('login') }}">
            @csrf

        
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-wrap">
                    <input id="email" name="email" type="email"
                           class="form-input"
                           placeholder="you@example.com"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="username">
                    <i class="bi bi-envelope input-icon"></i>
                </div>
            </div>

  <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <input id="password" name="password" type="password"
                           class="form-input has-toggle"
                           placeholder="Enter your password"
                           required autocomplete="current-password">
                    <i class="bi bi-lock input-icon"></i>
                    <button type="button" class="pw-toggle" onclick="togglePw()">
                        <i class="bi bi-eye-slash" id="pwIcon"></i>
                    </button>
                </div>
            </div>

            <div class="remember-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember" class="remember-checkbox"
                           {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
            </div>

            <div class="divider"></div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-arrow-right-circle-fill"></i>
                Sign In
            </button>

            <div class="register-row">
                Don't have an account?
                <a href="{{ route('register') }}">Create one</a>
            </div>

        </form>
    </div>
</div>

<script>
    function togglePw() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('pwIcon');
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