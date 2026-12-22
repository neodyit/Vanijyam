<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Sign Up'])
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
        .brand-row { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.15rem; color: #0f172a; margin-bottom: 22px; }
        .brand-badge {
            width: 32px; height: 32px; border-radius: 8px; background: #0f5132; color: #fff;
            display: grid; place-items: center; font-weight: 800; font-size: .95rem;
        }
        h1 { font-size: 1.65rem; font-weight: 800; color: #5c1610; margin-bottom: 4px; }
        .sub { font-size: .85rem; color: #64748b; margin-bottom: 20px; }

        .field { position: relative; margin-bottom: 14px; }
        .field label {
            position: absolute; top: -8px; left: 12px; background: #fff; padding: 0 5px;
            font-size: .72rem; font-weight: 600; color: #475569; z-index: 2;
        }
        .field input {
            width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px;
            font-size: .9rem; color: #0f172a; background: #fff;
        }
        .field input:focus { outline: none; border-color: #5c1610; box-shadow: 0 0 0 2px #fdf6ec; }

        .btn {
            width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #5c1610; color: #fff;
            font-weight: 700; font-size: .92rem; cursor: pointer; transition: background .15s; margin-top: 4px;
        }
        .btn:hover { background: #7a1f17; }

        .signup-line { text-align: center; font-size: .82rem; color: #475569; margin-top: 14px; }
        .signup-line a { color: #5c1610; font-weight: 700; text-decoration: none; }

        .err { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; padding: 9px 12px; border-radius: 8px; font-size: .82rem; margin-bottom: 14px; }

        .illus-pane {
            background: #f4f6f9; border-radius: 16px; padding: 36px 24px;
            display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 460px;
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

        <h1>Sign Up</h1>
        <p class="sub">Create your Vanijyam ERP account (first user becomes Admin)</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('signup.post') }}">
            @csrf
            <div class="field">
                <label for="emp_id">Employee ID</label>
                <input id="emp_id" name="emp_id" type="text" value="{{ old('emp_id') }}" placeholder="e.g. ADMIN01" required autofocus>
            </div>
            <div class="field">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="e.g. Rajesh Sharma" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@vanijyam.local" required>
            </div>
            <div class="field">
                <label for="password">Password (min 6 chars)</label>
                <div style="position:relative;">
                    <input id="password" name="password" type="password" required style="padding-right:38px;">
                    <button type="button" onclick="togglePass('password', this)" aria-label="Toggle password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:0;color:#64748b;cursor:pointer;display:grid;place-items:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <div style="position:relative;">
                    <input id="password_confirmation" name="password_confirmation" type="password" required style="padding-right:38px;">
                    <button type="button" onclick="togglePass('password_confirmation', this)" aria-label="Toggle password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:0;color:#64748b;cursor:pointer;display:grid;place-items:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <button class="btn" type="submit">Create Account</button>
        </form>

        <div class="signup-line">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

    <div class="illus-pane" style="padding:14px;background:#fdf6ec;border:1px solid #e6c896;">
        <img src="{{ asset('images/vanijyam-auth.jpg') }}" alt="Vanijyam ERP" style="width:100%;max-height:480px;object-fit:cover;border-radius:12px;display:block;">
    </div>
</div>

<script>
function togglePass(id, btn) {
    const inp = document.getElementById(id);
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    btn.style.opacity = show ? '1' : '0.7';
}
</script>
</body>
</html>
