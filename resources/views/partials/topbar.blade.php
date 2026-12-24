@php
    $headerFys = $financialYears ?? \App\Models\FinancialYear::orderByDesc('start_date')->get();
    $activeFy = $headerFys->firstWhere('is_active', true) ?? $headerFys->first();
    $headerCompanies = $companies ?? \App\Models\Company::with('units')->where('status', 'Active')->get();
    $activeCoId = session('active_company_id');
    $activeCo = ($activeCoId ? $headerCompanies->firstWhere('id', $activeCoId) : null) ?? $headerCompanies->first();
    $hasFingerprint = \App\Models\WebAuthnCredential::where('user_id', auth()->id())->exists();
@endphp
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        @if ($headerCompanies->count() > 0)
            <form method="POST" action="{{ route('company.switch') }}" class="tb-chip tb-co">
                @csrf
                <select name="company_id" onchange="this.form.submit()" class="tb-select">
                    @foreach ($headerCompanies as $co)
                        <option value="{{ $co->id }}" {{ $activeCo && $co->id === $activeCo->id ? 'selected' : '' }}>
                            {{ $co->name }} ({{ $co->code }}) - {{ $co->nature }}
                        </option>
                    @endforeach
                </select>
                @if ($activeCo && $activeCo->units->count())
                    <span class="tb-unit-count">| {{ $activeCo->units->count() }} {{ $activeCo->units->count() === 1 ? 'Unit' : 'Units' }}</span>
                @endif
            </form>
        @endif
        @if ($activeFy)
            <span class="tb-chip tb-fy">
                <strong style="color:#0f5132;">FY {{ $activeFy->name }}</strong>
                <span class="tb-fy-range">({{ $activeFy->start_date->format('d M Y') }} - {{ $activeFy->end_date->format('d M Y') }})</span>
                @if ($headerFys->count() > 1)
                    <select onchange="this.previousElementSibling.textContent = this.options[this.selectedIndex].dataset.range" class="tb-fy-select">
                        @foreach ($headerFys as $fy)
                            <option value="{{ $fy->code }}" data-range="({{ $fy->start_date->format('d M Y') }} - {{ $fy->end_date->format('d M Y') }})" {{ $fy->id === $activeFy->id ? 'selected' : '' }}>
                                {{ $fy->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </span>
        @else
            <a href="{{ route('company.setup') }}" style="font-size:.76rem;color:#d97706;font-weight:600;text-decoration:none;">No FY Configured</a>
        @endif
    </div>
    <div class="topbar-right" style="position:relative;display:flex;align-items:center;gap:8px;">
        <button type="button" onclick="toggleFullscreen()" title="Toggle Fullscreen" aria-label="Toggle Fullscreen"
            style="width:34px;height:34px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#334155;display:grid;place-items:center;cursor:pointer;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
        </button>
        <button type="button" onclick="toggleProfileMenu()" style="display:inline-flex;align-items:center;gap:8px;background:#fff;border:1px solid #cbd5e1;border-radius:99px;padding:3px 10px 3px 4px;cursor:pointer;">
            <img src="https://api.dicebear.com/11.x/thumbs/svg?seed=Felix"
                 alt="{{ auth()->user()->name }}"
                 width="28" height="28"
                 style="border-radius:50%;display:block;object-fit:cover;">
            <span style="font-size:.82rem;font-weight:600;color:#0f172a;">{{ auth()->user()->name }}</span>
            <span style="font-size:.7rem;color:#64748b;">&#9662;</span>
        </button>

        <div id="profileMenu" style="display:none;position:absolute;right:0;top:calc(100% + 8px);width:240px;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 16px 36px rgba(15,23,42,.18);padding:12px;z-index:80;">
            <div style="display:flex;align-items:center;gap:10px;padding-bottom:10px;border-bottom:1px solid #e2e8f0;margin-bottom:8px;">
                <img src="https://api.dicebear.com/11.x/thumbs/svg?seed=Felix"
                     alt="{{ auth()->user()->name }}"
                     width="38" height="38"
                     style="border-radius:50%;flex-shrink:0;">
                <div style="min-width:0;">
                    <div style="font-weight:700;font-size:.86rem;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }} ({{ auth()->user()->emp_id }})</div>
                    <span class="pill" style="display:inline-block;margin-top:3px;">{{ auth()->user()->role }}</span>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" style="display:block;padding:7px 8px;border-radius:6px;color:#0f172a;text-decoration:none;font-size:.82rem;">Dashboard</a>
            <a href="{{ route('sessions') }}" target="_blank" style="display:block;padding:7px 8px;border-radius:6px;color:#0f172a;text-decoration:none;font-size:.82rem;">Active JWT Sessions</a>
            <a href="{{ route('login-attempts') }}" target="_blank" style="display:block;padding:7px 8px;border-radius:6px;color:#0f172a;text-decoration:none;font-size:.82rem;">Login Attempts Log</a>
            <button type="button" onclick="registerFingerprint()" style="width:100%;text-align:left;background:#f8fafc;border:1px solid #cbd5e1;padding:7px 8px;border-radius:6px;color:#0f5132;font-weight:600;font-size:.82rem;cursor:pointer;margin-top:4px;">Register Fingerprint</button>
            <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;padding-top:8px;border-top:1px solid #e2e8f0;">
                @csrf
                <button type="submit" class="btn-logout" style="width:100%;">Logout</button>
            </form>
        </div>
    </div>
</header>

@if (!$hasFingerprint)
<div id="fpSetupPrompt" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:90;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:14px;width:100%;max-width:400px;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);text-align:center;">
        <div style="width:48px;height:48px;border-radius:12px;background:#d1e7dd;color:#0f5132;display:grid;place-items:center;margin:0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
        </div>
        <strong style="font-size:1.05rem;color:#0f172a;display:block;margin-bottom:6px;">Enable Fingerprint Login?</strong>
        <p style="font-size:.83rem;color:#64748b;margin-bottom:16px;">You haven't set up fingerprint authentication yet. Would you like to enable it for faster, secure sign-in?</p>
        <div style="display:flex;gap:8px;justify-content:center;">
            <button type="button" onclick="dismissFpPrompt()" style="background:#fff;border:1px solid #cbd5e1;color:#0f172a;padding:8px 14px;border-radius:8px;font-weight:600;cursor:pointer;">Not Now</button>
            <button type="button" onclick="confirmFpSetup()" style="background:#0f5132;border:0;color:#fff;padding:8px 16px;border-radius:8px;font-weight:700;cursor:pointer;">Enable Fingerprint</button>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.PublicKeyCredential && !sessionStorage.getItem('fp_prompt_dismissed')) {
        document.getElementById('fpSetupPrompt').style.display = 'flex';
    }
});
function dismissFpPrompt() {
    sessionStorage.setItem('fp_prompt_dismissed', '1');
    document.getElementById('fpSetupPrompt').style.display = 'none';
}
async function confirmFpSetup() {
    document.getElementById('fpSetupPrompt').style.display = 'none';
    await registerFingerprint();
}
</script>
@endif

<script>
function toggleFullscreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen?.();
    } else {
        document.exitFullscreen?.();
    }
}
function toggleProfileMenu() {
    const m = document.getElementById('profileMenu');
    m.style.display = m.style.display === 'block' ? 'none' : 'block';
}66
function b64uToBuf(b64u) {
    const pad = '='.repeat((4 - b64u.length % 4) % 4);
    const bin = atob((b64u + pad).replace(/-/g, '+').replace(/_/g, '/'));
    return Uint8Array.from(bin, c => c.charCodeAt(0)).buffer;
}
function bufToB64u(buf) {
    return btoa(String.fromCharCode(...new Uint8Array(buf))).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}
async function registerFingerprint() {
    if (window.location.hostname === '127.0.0.1') {
        alert('Fingerprint/WebAuthn requires "localhost" instead of "127.0.0.1". Redirecting to localhost...');
        window.location.href = window.location.href.replace('127.0.0.1', 'localhost');
        return;
    }
    if (!window.PublicKeyCredential) {
        alert('Biometric / WebAuthn is not supported in this browser.');
        return;
    }
    try {
        const optRes = await fetch('{{ route('webauthn.register.options') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        const opts = await optRes.json();
        opts.challenge = b64uToBuf(opts.challenge);
        opts.user.id = b64uToBuf(opts.user.id);
        opts.excludeCredentials = (opts.excludeCredentials || []).map(c => ({ ...c, id: b64uToBuf(c.id) }));

        const cred = await navigator.credentials.create({ publicKey: opts });
        const verRes = await fetch('{{ route('webauthn.register.verify') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({
                clientDataJSON: bufToB64u(cred.response.clientDataJSON),
                attestationObject: bufToB64u(cred.response.attestationObject),
                device_name: navigator.platform || 'Biometric Device'
            })
        });
        const res = await verRes.json();
        alert(res.message || (verRes.ok ? 'Fingerprint registered!' : 'Registration failed.'));
    } catch (e) {
        alert(e.message || 'Fingerprint registration cancelled.');
    }
}
document.addEventListener('click', (e) => {
    const m = document.getElementById('profileMenu');
    if (m && m.style.display === 'block' && !e.target.closest('.topbar-right')) {
        m.style.display = 'none';
    }
});
</script>

<style>
    .topbar-left { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .tb-chip { display: inline-flex; align-items: center; gap: 6px; border-radius: 7px; padding: 4px 9px; font-size: .76rem; }
    .tb-co { background: #d1e7dd; border: 1px solid #a3cfbb; color: #0f5132; }
    .tb-select { border: 0; background: transparent; font-size: .78rem; font-weight: 800; color: #0f5132; cursor: pointer; outline: none; max-width: 100%; }
    .tb-unit-count { opacity: .85; white-space: nowrap; }
    .tb-fy { background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; }
    .tb-fy-select { border: 0; background: transparent; font-size: .75rem; font-weight: 700; color: #0f5132; cursor: pointer; }

    @media (max-width: 640px) {
        .topbar { flex-wrap: wrap; padding: 8px 12px; gap: 8px; }
        .topbar-left { width: 100%; display: grid; grid-template-columns: auto 1fr; gap: 6px; min-width: 0; }
        .tb-co { grid-column: 2; width: 100%; justify-content: space-between; min-width: 0; overflow: hidden; }
        .tb-select { min-width: 0; text-overflow: ellipsis; }
        .tb-fy { grid-column: 1 / -1; width: 100%; justify-content: space-between; }
        .tb-fy-range { font-size: .7rem; }
        .topbar-right { width: 100%; justify-content: flex-end; padding-top: 6px; border-top: 1px solid #e2e8f0; }
    }
</style>
