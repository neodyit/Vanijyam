<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Login'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px;
            background: radial-gradient(circle at top left, #fdf6ec 0%, #f5e9d6 100%); color: #1e0b09;
        }
        .login-card {
            width: 100%; max-width: 960px; background: #ffffff; border-radius: 20px;
            border: 1px solid #e6c896;
            padding: 36px 40px; box-shadow: 0 20px 50px rgba(92, 22, 16, .12);
            display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center;
        }
        .brand-row { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.15rem; color: #0f172a; margin-bottom: 26px; }
        .brand-badge {
            width: 32px; height: 32px; border-radius: 8px; background: #0f5132; color: #fff;
            display: grid; place-items: center; font-weight: 800; font-size: .95rem;
        }
        h1 { font-size: 1.65rem; font-weight: 800; color: #5c1610; margin-bottom: 4px; }
        .sub { font-size: .85rem; color: #64748b; margin-bottom: 22px; }

        .field { position: relative; margin-bottom: 16px; }
        .field label {
            position: absolute; top: -8px; left: 12px; background: #fff; padding: 0 5px;
            font-size: .72rem; font-weight: 600; color: #475569; z-index: 2;
        }
        .field input[type="text"], .field input[type="password"] {
            width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px;
            font-size: .9rem; color: #0f172a; background: #fff;
        }
        .field input:focus { outline: none; border-color: #5c1610; box-shadow: 0 0 0 2px #fdf6ec; }

        .row-between { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; font-size: .8rem; color: #475569; }
        .remember { display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }

        .btn {
            width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #5c1610; color: #fff;
            font-weight: 700; font-size: .92rem; cursor: pointer; transition: background .15s;
        }
        .btn:hover { background: #7a1f17; }

        .signup-line { text-align: center; font-size: .82rem; color: #475569; margin-top: 14px; }
        .signup-line a { color: #5c1610; font-weight: 700; text-decoration: none; }

        .divider {
            display: flex; align-items: center; gap: 10px; margin: 18px 0 14px;
            color: #94a3b8; font-size: .75rem; font-weight: 600;
        }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e2e8f0; }

        .btn-bio {
            width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff;
            color: #0f172a; font-weight: 600; font-size: .86rem; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-bio:hover { background: #fdf6ec; border-color: #c98e27; color: #5c1610; }

        .err { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; padding: 9px 12px; border-radius: 8px; font-size: .82rem; margin-bottom: 16px; }

        .illus-pane {
            background: #f4f6f9; border-radius: 16px; padding: 36px 24px;
            display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 440px;
        }

        @media (max-width: 768px) {
            .login-card { grid-template-columns: 1fr; max-width: 440px; padding: 26px 22px; }
            .illus-pane { display: none; }
        }
    </style>
</head>
<body>
<div class="login-card">
    <div>
        <div class="brand-row">
            @include('partials.logo', ['variant' => 'full', 'size' => 36])
        </div>

        <h1>Login</h1>
        <p class="sub">Login to access your Vanijyam ERP account</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif
        <div id="bioErr" class="err" style="display:none;"></div>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="field">
                <label for="login">Employee ID or Email</label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" placeholder="e.g. EMP001 or admin@vanijyam.local" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div style="position:relative;">
                    <input id="password" name="password" type="password" placeholder="Enter your password" required style="padding-right:38px;">
                    <button type="button" onclick="togglePass('password', this)" aria-label="Toggle password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:0;color:#64748b;cursor:pointer;display:grid;place-items:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div class="row-between">
                <label class="remember">
                    <input type="checkbox" name="remember" checked> Remember me
                </label>
            </div>
            <button class="btn" type="submit">Login</button>
        </form>

        <div class="signup-line">
            @if (!$hasUsers)
                No users yet? <a href="{{ route('signup') }}">Create Admin Account</a>
            @else
                Don't have an account? <a href="{{ route('signup') }}">Sign up</a>
            @endif
        </div>

        <div class="divider">Or login with</div>

        <button type="button" onclick="loginWithFingerprint()" class="btn-bio">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5c1610" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
            <span>Sign in with Fingerprint</span>
        </button>
    </div>

    <div class="illus-pane" style="padding:14px;background:#fdf6ec;border:1px solid #e6c896;">
        <img src="{{ asset('images/vanijyam-auth.jpg') }}" alt="Vanijyam ERP" style="width:100%;max-height:460px;object-fit:cover;border-radius:12px;display:block;">
    </div>
</div>

<script>
function togglePass(id, btn) {
    const inp = document.getElementById(id);
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    btn.style.opacity = show ? '1' : '0.7';
}
function b64uToBuf(b64u) {
    const pad = '='.repeat((4 - b64u.length % 4) % 4);
    const bin = atob((b64u + pad).replace(/-/g, '+').replace(/_/g, '/'));
    return Uint8Array.from(bin, c => c.charCodeAt(0)).buffer;
}
function bufToB64u(buf) {
    return btoa(String.fromCharCode(...new Uint8Array(buf))).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}
async function loginWithFingerprint() {
    const errBox = document.getElementById('bioErr');
    errBox.style.display = 'none';
    if (window.location.hostname === '127.0.0.1') {
        window.location.href = window.location.href.replace('127.0.0.1', 'localhost');
        return;
    }
    if (!window.PublicKeyCredential) {
        errBox.textContent = 'Biometric login is not supported in this browser.';
        errBox.style.display = 'block';
        return;
    }
    try {
        const optRes = await fetch('{{ route('webauthn.login.options') }}', { headers: { 'Accept': 'application/json' } });
        const opts = await optRes.json();
        opts.challenge = b64uToBuf(opts.challenge);

        const assertion = await navigator.credentials.get({ publicKey: opts });
        const verRes = await fetch('{{ route('webauthn.login.verify') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({
                id: assertion.id,
                clientDataJSON: bufToB64u(assertion.response.clientDataJSON),
                authenticatorData: bufToB64u(assertion.response.authenticatorData),
                signature: bufToB64u(assertion.response.signature)
            })
        });
        const data = await verRes.json();
        if (!verRes.ok) {
            errBox.textContent = data.message || 'Fingerprint login failed.';
            errBox.style.display = 'block';
            return;
        }
        window.location.href = data.redirect || '/dashboard';
    } catch (e) {
        errBox.textContent = e.message || 'Fingerprint verification cancelled.';
        errBox.style.display = 'block';
    }
}
</script>
</body>
</html>
