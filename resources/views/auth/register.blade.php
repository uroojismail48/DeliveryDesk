<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — DeliveryDesk</title>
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
            --danger-glow:   rgba(248,113,113,0.12);
            --success:       #22c55e;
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
            max-width: 480px;
            padding: 24px 16px 48px;
        }

        
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            background: var(--orange-glow);
            border: 1px solid var(--border-accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            color: var(--orange);
            margin: 0 auto 12px;
            box-shadow: 0 0 28px rgba(255,140,0,0.2);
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

 
        .role-toggle {
            display: flex;
            gap: 8px;
            margin-bottom: 22px;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 5px;
        }

        .role-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 0;
            border-radius: 7px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-family: 'DM Sans', sans-serif;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .2px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .role-btn.active {
            background: linear-gradient(135deg, var(--orange), #d97000);
            color: #000;
            box-shadow: 0 3px 14px rgba(255,140,0,0.3);
        }

        .role-btn i { font-size: .85rem; }

        
        .admin-code-wrap {
            display: none;
            margin-bottom: 16px;
        }

        .admin-code-wrap.visible { display: block; }

        .admin-notice {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: rgba(255,140,0,0.07);
            border: 1px solid rgba(255,140,0,0.25);
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 14px;
            font-size: .75rem;
            color: var(--orange-light);
            line-height: 1.5;
        }

        .admin-notice i { font-size: .9rem; flex-shrink: 0; margin-top: 1px; }

    
        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: .74rem;
            font-weight: 600;
            letter-spacing: .3px;
            color: var(--text-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .input-wrap {
            position: relative;
        }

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

        .form-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            color: var(--orange);
        }

     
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

        .form-input.has-toggle { padding-right: 40px; }

 
        .validation-errors {
            background: var(--danger-glow);
            border: 1px solid rgba(248,113,113,0.3);
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 18px;
        }

        .validation-errors p {
            font-size: .78rem;
            color: var(--danger);
            line-height: 1.6;
        }


        .terms-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .terms-checkbox {
            width: 16px; height: 16px;
            accent-color: var(--orange);
            margin-top: 2px;
            flex-shrink: 0;
            cursor: pointer;
        }

        .terms-text {
            font-size: .76rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .terms-text a {
            color: var(--orange-light);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .terms-text a:hover { color: var(--orange); }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 20px 0;
        }

        
        .submit-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .login-link {
            font-size: .78rem;
            color: var(--text-muted);
            text-decoration: none;
            transition: color .2s;
        }

        .login-link span { color: var(--orange-light); font-weight: 600; }
        .login-link:hover span { color: var(--orange); }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 26px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--orange), #d97000);
            border: none;
            color: #000;
            font-family: 'Syne', sans-serif;
            font-size: .82rem;
            font-weight: 800;
            letter-spacing: .3px;
            cursor: pointer;
            transition: all .2s ease;
            box-shadow: 0 4px 18px rgba(255,140,0,0.3);
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--orange-light), var(--orange));
            box-shadow: 0 6px 24px rgba(255,140,0,0.45);
            transform: translateY(-2px);
        }

     
        .glass-card {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .5s ease .05s forwards;
        }

        .brand {
            opacity: 0;
            animation: fadeUp .4s ease forwards;
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 520px) {
            .glass-card { padding: 24px 18px 20px; }
            .submit-row { flex-direction: column-reverse; align-items: stretch; }
            .btn-submit { justify-content: center; }
        }
    </style>
</head>
<body>

<div class="page">

  
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-box-seam-fill"></i>
        </div>
        <div class="brand-name">Delivery<span>Desk</span></div>
        <div class="brand-sub">Create your account to get started</div>
    </div>

    
    <div class="glass-card">

        <div class="card-heading">Create Account</div>
        <div class="card-sub">Fill in the details below to register.</div>

   
        @if ($errors->any())
        <div class="validation-errors">
            @foreach ($errors->all() as $error)
            <p><i class="bi bi-exclamation-circle me-1"></i> {{ $error }}</p>
            @endforeach
        </div>
        @endif

    
        <div class="role-toggle" id="roleToggle">
            <button type="button" class="role-btn active" id="btnUser" onclick="setRole('user')">
                <i class="bi bi-person-fill"></i> User
            </button>
            <button type="button" class="role-btn" id="btnAgent" onclick="setRole('agent')">
                <i class="bi bi-person-badge-fill"></i> Agent
            </button>
            <button type="button" class="role-btn" id="btnAdmin" onclick="setRole('admin')">
                <i class="bi bi-shield-lock-fill"></i> Admin
            </button>
        </div>

            <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            
            <input type="hidden" name="role" id="roleField" value="user">

        
            <div class="admin-code-wrap" id="adminCodeWrap">
                <div class="admin-notice">
                    <i class="bi bi-shield-exclamation"></i>
                    Admin / Agent access requires a secret authorization code. Contact your system administrator if you do not have one.
                </div>
                <div class="form-group">
                    <label class="form-label" for="admin_code">Admin Authorization Code</label>
                    <div class="input-wrap">
                        <input id="admin_code" name="admin_code" type="password"
                               class="form-input has-toggle"
                               placeholder="Enter admin code"
                               autocomplete="off">
                        <i class="bi bi-shield-lock input-icon"></i>
                        <button type="button" class="pw-toggle" onclick="togglePw('admin_code', this)">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>
            </div>

           
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <div class="input-wrap">
                    <input id="name" name="name" type="text"
                           class="form-input"
                           placeholder="John Doe"
                           value="{{ old('name') }}"
                           required autofocus autocomplete="name">
                    <i class="bi bi-person input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-wrap">
                    <input id="email" name="email" type="email"
                           class="form-input"
                           placeholder="you@example.com"
                           value="{{ old('email') }}"
                           required autocomplete="username">
                    <i class="bi bi-envelope input-icon"></i>
                </div>
            </div>

          
            <div class="form-group">
                <label class="form-label" for="phone">Phone Number</label>
                <div class="input-wrap">
                    <input id="phone" name="phone" type="tel"
                           class="form-input"
                           placeholder="+92 300 0000000"
                           value="{{ old('phone') }}"
                           required>
                    <i class="bi bi-telephone input-icon"></i>
                </div>
            </div>

     
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <input id="password" name="password" type="password"
                           class="form-input has-toggle"
                           placeholder="Min. 8 characters"
                           required autocomplete="new-password">
                    <i class="bi bi-lock input-icon"></i>
                    <button type="button" class="pw-toggle" onclick="togglePw('password', this)">
                        <i class="bi bi-eye-slash"></i>
                    </button>
                </div>
            </div>

           
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <div class="input-wrap">
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="form-input has-toggle"
                           placeholder="Re-enter password"
                           required autocomplete="new-password">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation', this)">
                        <i class="bi bi-eye-slash"></i>
                    </button>
                </div>
            </div>

          
            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
            <div class="terms-row">
                <input type="checkbox" name="terms" id="terms" class="terms-checkbox" required>
                <label for="terms" class="terms-text">
                    {!! __('I agree to the :terms_of_service and :privacy_policy', [
                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'">'.__('Terms of Service').'</a>',
                        'privacy_policy'   => '<a target="_blank" href="'.route('policy.show').'">'.__('Privacy Policy').'</a>',
                    ]) !!}
                </label>
            </div>
            @endif

            <div class="divider"></div>

            
            <div class="submit-row">
                <a href="{{ route('login') }}" class="login-link">
                    Already have an account? <span>Sign in</span>
                </a>
                <button type="submit" class="btn-submit">
                    <i class="bi bi-arrow-right-circle-fill"></i> Register
                </button>
            </div>

        </form>
    </div>
</div>

<script>

    function setRole(role) {
        document.getElementById('roleField').value = role;

        const btnUser   = document.getElementById('btnUser');
        const btnAgent  = document.getElementById('btnAgent');
        const btnAdmin  = document.getElementById('btnAdmin');
        const wrap      = document.getElementById('adminCodeWrap');
        const codeInput = document.getElementById('admin_code');

        [btnUser, btnAgent, btnAdmin].forEach(b => b.classList.remove('active'));

        if (role === 'admin') {
            btnAdmin.classList.add('active');
            wrap.classList.add('visible');
            codeInput.required = true;
        } else if (role === 'agent') {
            btnAgent.classList.add('active');
            wrap.classList.add('visible');
            codeInput.required = true;
        } else {
            btnUser.classList.add('active');
            wrap.classList.remove('visible');
            codeInput.required = false;
            codeInput.value = '';
        }
    }

    function togglePw(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye-slash';
        }
    }

    
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const role = document.getElementById('roleField').value;
        if (role === 'admin' || role === 'agent') {
            const code        = document.getElementById('admin_code').value.trim();
            const correctCode = role === 'admin' ? 'Adminpakistan22' : 'Agentpakistan22';

            if (code !== correctCode) {
                e.preventDefault();
                const wrap = document.getElementById('adminCodeWrap');

                const existing = wrap.querySelector('.code-error');
                if (existing) existing.remove();

                const err = document.createElement('p');
                err.className = 'code-error';
                err.style.cssText = 'font-size:.75rem;color:#f87171;margin-top:6px;display:flex;align-items:center;gap:5px;';
                err.innerHTML = '<i class="bi bi-x-circle-fill"></i> Invalid authorization code.';
                wrap.appendChild(err);

                document.getElementById('admin_code').style.borderColor = 'rgba(248,113,113,0.6)';
                document.getElementById('admin_code').focus();
            }
        }
    });
</script>

</body>
</html>