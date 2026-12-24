<div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar(false)"></div>
<aside id="appSidebar" class="sidebar">
    <div class="sidebar-header">
        @include('partials.logo', ['variant' => 'full', 'size' => 32, 'dark' => true])
    </div>

    <div style="padding:10px 10px 4px;">
        <input id="sidebarSearch" type="text" placeholder="Search menu..." oninput="filterSidebarMenu(this.value)"
            style="width:100%;padding:7px 10px;border-radius:7px;border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.07);color:#fff;font-size:.8rem;outline:none;">
    </div>
    <div id="sidebarSearchResults" style="display:none;padding:4px 10px 8px;"></div>

    <div class="nav-group">
        <div class="nav-label">Menu</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('company.setup') }}" class="nav-link {{ request()->routeIs('company.setup') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
            <span>Organization Setup</span>
        </a>
        <a href="{{ route('heads.index') }}" class="nav-link {{ request()->routeIs('heads.index') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span>Accounts &amp; Parties</span>
        </a>
        <a href="{{ route('settings.sales-bill') }}" class="nav-link {{ request()->routeIs('settings.sales-bill') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <span>Settings</span>
        </a>
    </div>

    <div class="nav-group">
        <div class="nav-label">Mega Menus</div>

        <div class="mega-item">
            <button type="button" class="nav-link mega-trigger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Billing &amp; Accounting</span>
                <span class="chev">&#8250;</span>
            </button>
            <div class="mega-panel">
                <div class="mega-title">Billing &amp; Accounting</div>
                <div class="mega-grid">
                    <a href="{{ route('sales.index') }}" class="mega-card"><strong>Sales Bill Entry</strong><small>Invoices, GST &amp; split payments</small></a>
                    <a href="{{ route('purchases.index') }}" class="mega-card"><strong>Purchase Bill Entry</strong><small>Supplier bills &amp; stock inward</small></a>
                    <a href="{{ route('returns.index') }}" class="mega-card"><strong>Sale &amp; Purchase Return</strong><small>Credit/Debit notes &amp; reversals</small></a>
                    <a href="{{ route('vouchers.index') }}" class="mega-card"><strong>Vouchers</strong><small>Journal, Contra, Receipt &amp; Payment</small></a>
                    <a href="{{ route('brs.index') }}" class="mega-card"><strong>Bank Reconciliation</strong><small>Match bank statements &amp; BRS</small></a>
                    <a href="#" class="mega-card"><strong>Financial Reports</strong><small>Trial Balance, P&amp;L, Balance Sheet</small></a>
                </div>
            </div>
        </div>

        <div class="mega-item">
            <button type="button" class="nav-link mega-trigger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                <span>Inventory &amp; Production</span>
                <span class="chev">&#8250;</span>
            </button>
            <div class="mega-panel">
                <div class="mega-title">Inventory &amp; Manufacturing</div>
                <div class="mega-grid">
                    <a href="{{ route('stock.checker') }}" class="mega-card"><strong>Stock Checker</strong><small>Godown &amp; unit-wise stock</small></a>
                    <a href="{{ route('stock.transfer') }}" class="mega-card"><strong>Stock Transfer</strong><small>Inter-godown distribution</small></a>
                    @php
                        $sbCoId = session('active_company_id');
                        $sbCo = ($sbCoId ? \App\Models\Company::find($sbCoId) : null) ?? \App\Models\Company::where('status', 'Active')->first();
                    @endphp
                    @if ($sbCo && $sbCo->nature === 'Manufacturing')
                        <a href="{{ route('raw-materials.index') }}" class="mega-card"><strong>Raw Materials</strong><small>Stock &amp; warehouse materials</small></a>
                        <a href="{{ route('production.index') }}" class="mega-card"><strong>Production (BOM)</strong><small>Raw material consumption &amp; output</small></a>
                    @endif
                    <a href="{{ route('products.index') }}" class="mega-card"><strong>Products &amp; Godowns</strong><small>Catalog, units &amp; opening stock</small></a>
                </div>
            </div>
        </div>

        <div class="mega-item">
            <button type="button" class="nav-link mega-trigger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                <span>HR, Payroll &amp; Tax</span>
                <span class="chev">&#8250;</span>
            </button>
            <div class="mega-panel">
                <div class="mega-title">HR, Payroll &amp; Compliance</div>
                <div class="mega-grid">
                    <a href="#" class="mega-card"><strong>Employees &amp; Wagers</strong><small>Staff directory &amp; transfers</small></a>
                    <a href="#" class="mega-card"><strong>Attendance &amp; Shifts</strong><small>Register, calendar &amp; shift master</small></a>
                    <a href="#" class="mega-card"><strong>Payroll</strong><small>Salary &amp; wage computation</small></a>
                    <a href="#" class="mega-card"><strong>GST, E-Way, PF, ESIC</strong><small>Statutory compliance returns</small></a>
                </div>
            </div>
        </div>

        <div class="mega-item">
            <button type="button" class="nav-link mega-trigger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Security &amp; Sessions</span>
                <span class="chev">&#8250;</span>
            </button>
            <div class="mega-panel">
                <div class="mega-title">Security &amp; Audit</div>
                <div class="mega-grid">
                    <a href="{{ route('sessions') }}" target="_blank" class="mega-card"><strong>Active JWT Sessions</strong><small>Tokens, expirations &amp; devices</small></a>
                    <a href="{{ route('login-attempts') }}" target="_blank" class="mega-card"><strong>Login Attempts Log</strong><small>IPs, fingerprints &amp; status</small></a>
                </div>
            </div>
        </div>
    </div>
</aside>

<style>
    .sidebar { background: #1e0b09 !important; }
    .nav-link.active { background: #5c1610 !important; border-left: 3px solid #c98e27; }
    .btn-primary { background: #5c1610 !important; }
    .btn-primary:hover { background: #7a1f17 !important; }
    .pill { background: #fdf6ec !important; color: #5c1610 !important; border: 1px solid #e6c896; }
    .mega-card:hover { background: #fdf6ec !important; border-color: #c98e27 !important; }
    .mega-title { color: #5c1610 !important; }
    .pager nav span[aria-current="page"] span { background: #5c1610 !important; border-color: #5c1610 !important; }

    * { scrollbar-width: thin; scrollbar-color: #94a3b8 transparent; }
    *::-webkit-scrollbar { width: 7px; height: 7px; }
    *::-webkit-scrollbar-track { background: transparent; }
    *::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 99px; border: 2px solid transparent; background-clip: content-box; }
    *::-webkit-scrollbar-thumb:hover { background: #64748b; border: 2px solid transparent; background-clip: content-box; }
    .sidebar { scrollbar-color: #334155 #0f172a; }
    .sidebar::-webkit-scrollbar-thumb { background: #334155; }
    .sidebar::-webkit-scrollbar-thumb:hover { background: #475569; }

    .pager { margin-top: 12px; display: flex; justify-content: flex-end; }
    .pager nav { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; font-size: .8rem; }
    .pager nav svg { width: 14px; height: 14px; }
    .pager nav a, .pager nav span[aria-current="page"] span, .pager nav span[aria-disabled="true"] span {
        display: inline-flex; align-items: center; justify-content: center; min-width: 30px; height: 30px;
        padding: 0 8px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; text-decoration: none;
    }
    .pager nav span[aria-current="page"] span { background: #0f5132; border-color: #0f5132; color: #fff; font-weight: 700; }
    .pager nav span[aria-disabled="true"] span { opacity: .45; cursor: not-allowed; }
    .pager nav > div:first-child { display: none; }

    .mega-item { position: relative; }
    .mega-trigger { width: 100%; border: 0; background: transparent; cursor: pointer; text-align: left; }
    .mega-trigger .chev { margin-left: auto; font-size: 1rem; opacity: .7; }
    .mega-panel {
        display: none; position: fixed; left: 256px; top: 64px; width: 460px; max-width: calc(100vw - 270px);
        background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 12px;
        padding: 16px; box-shadow: 0 20px 45px rgba(15,23,42,.22); z-index: 60;
    }
    .mega-item:hover .mega-panel { display: block; }
    .mega-title { font-size: .88rem; font-weight: 800; color: #0f5132; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 1px solid #e2e8f0; }
    .mega-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
    .mega-card {
        display: block; padding: 9px 10px; border-radius: 8px; border: 1px solid #e2e8f0;
        background: #f8fafc; text-decoration: none; color: #0f172a;
    }
    .mega-card:hover { background: #d1e7dd; border-color: #0f5132; }
    .mega-card strong { display: block; font-size: .81rem; margin-bottom: 2px; }
    .mega-card small { display: block; font-size: .72rem; color: #64748b; }

    .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.55); z-index: 35; }
    .sidebar-backdrop.show { display: block; }
    .menu-toggle {
        display: none; align-items: center; justify-content: center; width: 36px; height: 36px;
        border: 1px solid #cbd5e1; background: #fff; border-radius: 8px; cursor: pointer; color: #0f172a;
    }

    @media (max-width: 1024px) {
        .sidebar { transform: translateX(-100%); transition: transform .22s ease; }
        .sidebar.open { transform: translateX(0); }
        .main-area { margin-left: 0 !important; }
        .menu-toggle { display: inline-flex; }
        .mega-panel {
            position: static; width: 100%; max-width: 100%; margin: 4px 0 8px;
            box-shadow: none; padding: 10px; border-radius: 8px;
        }
        .mega-grid { grid-template-columns: 1fr; }
    }
</style>

<script>
function filterSidebarMenu(q) {
    const term = (q || '').trim().toLowerCase();
    const resBox = document.getElementById('sidebarSearchResults');
    const groups = document.querySelectorAll('#appSidebar .nav-group');
    if (!term) {
        resBox.style.display = 'none';
        resBox.innerHTML = '';
        groups.forEach(g => g.style.display = '');
        return;
    }
    groups.forEach(g => g.style.display = 'none');
    const links = Array.from(document.querySelectorAll('#appSidebar .nav-group a.nav-link, #appSidebar .mega-card'));
    const matches = links.filter(a => a.textContent.toLowerCase().includes(term));
    resBox.innerHTML = matches.length
        ? matches.map(a => `<a href="${a.getAttribute('href')}" ${a.target ? 'target="'+a.target+'"' : ''} class="nav-link" style="font-size:.8rem;">${a.querySelector('strong')?.textContent || a.textContent.trim()}</a>`).join('')
        : '<div style="font-size:.76rem;color:#94a3b8;padding:6px 10px;">No matching menu items</div>';
    resBox.style.display = 'block';
}
document.querySelectorAll('.mega-item').forEach(item => {
    item.addEventListener('mouseenter', () => {
        if (window.innerWidth <= 1024) return;
        document.querySelectorAll('.mega-panel').forEach(p => { p.style.display = 'none'; });
        if (document.activeElement && document.activeElement.classList.contains('mega-trigger')) {
            document.activeElement.blur();
        }
        const panel = item.querySelector('.mega-panel');
        if (!panel) return;
        panel.style.display = 'block';
        const rect = item.getBoundingClientRect();
        const maxTop = window.innerHeight - panel.offsetHeight - 12;
        panel.style.top = Math.max(12, Math.min(rect.top, maxTop)) + 'px';
    });
    item.addEventListener('mouseleave', () => {
        if (window.innerWidth <= 1024) return;
        const panel = item.querySelector('.mega-panel');
        if (panel) panel.style.display = 'none';
    });
});
function toggleSidebar(force) {
    const sb = document.getElementById('appSidebar');
    const bd = document.getElementById('sidebarBackdrop');
    const open = typeof force === 'boolean' ? force : !sb.classList.contains('open');
    sb.classList.toggle('open', open);
    bd.classList.toggle('show', open);
}
</script>
