<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Dashboard'])
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --surface-alt: #f8fafc;
            --border: #cbd5e1;
            --text: #0f172a;
            --text-muted: #64748b;
            --primary: #0f5132;
            --primary-hover: #146c43;
            --primary-soft: #d1e7dd;
            --accent: #1e40af;
            --accent-soft: #dbeafe;
            --sidebar: #0f172a;
            --sidebar-text: #cbd5e1;
            --success: #059669;
            --success-soft: #d1fae5;
            --warning: #d97706;
            --warning-soft: #fef3c7;
            --danger: #dc2626;
            --danger-soft: #fee2e2;
            --radius: 10px;
            --shadow: 0 1px 3px rgba(15,23,42,.08);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif; background: var(--bg); color: var(--text); font-size: 14px; }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 256px; background: var(--sidebar); color: var(--sidebar-text);
            display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; z-index: 40;
        }
        .sidebar-header { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; gap: 10px; }
        .brand-badge { width: 32px; height: 32px; border-radius: 8px; background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 800; }
        .brand-title { color: #fff; font-weight: 800; font-size: 1.05rem; }
        .nav-group { padding: 8px 10px 2px; }
        .nav-label { font-size: .67rem; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; padding: 5px 10px; font-weight: 700; }
        .nav-link {
            display: flex; align-items: center; gap: 8px; padding: 7px 11px; border-radius: 7px;
            color: var(--sidebar-text); text-decoration: none; font-size: .84rem; margin-bottom: 2px;
        }
        .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .nav-link.active { background: var(--primary); color: #fff; font-weight: 600; }

        .main-area { flex: 1; margin-left: 256px; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            background: var(--surface); border-bottom: 1px solid var(--border); padding: 10px 18px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 30;
        }
        .topbar-left { display: flex; align-items: center; gap: 10px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .pill { padding: 3px 9px; border-radius: 99px; font-size: .72rem; font-weight: 700; background: var(--primary-soft); color: var(--primary); text-transform: uppercase; }
        .btn-logout { background: var(--danger); color: #fff; border: 0; padding: 6px 12px; border-radius: 7px; font-size: .8rem; font-weight: 600; cursor: pointer; }

        .content { padding: 18px; max-width: 1400px; width: 100%; margin: 0 auto; }
        .page-header { margin-bottom: 14px; }
        .page-header h1 { font-size: 1.25rem; font-weight: 800; }
        .page-header p { font-size: .82rem; color: var(--text-muted); }

        .grid { display: grid; gap: 12px; margin-bottom: 14px; }
        .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 15px; box-shadow: var(--shadow); }
        .card-title { font-size: .95rem; font-weight: 700; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between; }
        .kpi-label { font-size: .74rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; }
        .kpi-val { font-size: 1.45rem; font-weight: 800; margin-top: 4px; color: var(--primary); }
        .kpi-sub { font-size: .75rem; color: var(--text-muted); margin-top: 2px; }

        .table-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .8rem; background: #fff; }
        th, td { padding: 7px 9px; text-align: left; border-bottom: 1px solid var(--border); white-space: nowrap; }
        th { background: var(--surface-alt); font-weight: 700; color: #334155; font-size: .7rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 99px; font-size: .68rem; font-weight: 700; }
        .badge-green { background: var(--success-soft); color: var(--success); }
        .badge-red { background: var(--danger-soft); color: var(--danger); }
        .badge-amber { background: var(--warning-soft); color: var(--warning); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .74rem; }

        @media (max-width: 1024px) { .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .grid-2 { grid-template-columns: 1fr; } }
        @media (max-width: 640px) {
            .grid-4 { grid-template-columns: 1fr; }
            .topbar { padding: 10px 12px; flex-wrap: wrap; }
            .topbar-left strong { font-size: .85rem; }
            .content { padding: 12px; }
            .page-header { flex-direction: column; align-items: flex-start !important; gap: 10px; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    @include('partials.sidebar')

    <div class="main-area">
        @include('partials.topbar')

        <main class="content">
            <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;background:#fff;border:1px solid #cbd5e1;border-radius:10px;padding:16px 20px;margin-bottom:14px;">
                <div>
                    <h1>Dashboard</h1>
                    <p>Welcome back, {{ auth()->user()->name }}. Your session is secured with HS256 JWT.</p>
                </div>
                <svg width="110" height="56" viewBox="0 0 110 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="4" y="10" width="102" height="40" rx="8" fill="#f1f5f9" stroke="#cbd5e1"/>
                    <rect x="14" y="28" width="12" height="14" rx="2" fill="#0f5132"/>
                    <rect x="32" y="20" width="12" height="22" rx="2" fill="#146c43"/>
                    <rect x="50" y="24" width="12" height="18" rx="2" fill="#1e40af"/>
                    <rect x="68" y="16" width="12" height="26" rx="2" fill="#059669"/>
                    <circle cx="92" cy="22" r="6" fill="#d1e7dd" stroke="#0f5132" stroke-width="2"/>
                </svg>
            </div>

            <div class="grid grid-4">
                <div class="card">
                    <div class="kpi-label">Active JWT Sessions</div>
                    <div class="kpi-val">{{ $sessions->whereNull('revoked_at')->filter(fn($s) => $s->expires_at->isFuture())->count() }}</div>
                    <div class="kpi-sub">Total recorded: {{ $sessions->count() }}</div>
                </div>
                <div class="card">
                    <div class="kpi-label">Successful Logins</div>
                    <div class="kpi-val">{{ $attempts->where('status', 'success')->count() }}</div>
                    <div class="kpi-sub">Recent 10 attempts</div>
                </div>
                <div class="card">
                    <div class="kpi-label">Failed / Blocked</div>
                    <div class="kpi-val" style="color: var(--danger);">{{ $attempts->whereIn('status', ['failed', 'blocked'])->count() }}</div>
                    <div class="kpi-sub">Tracked by IP & fingerprint</div>
                </div>
                <div class="card">
                    <div class="kpi-label">Access Level</div>
                    <div class="kpi-val" style="font-size: 1.15rem; text-transform: uppercase;">{{ auth()->user()->role }}</div>
                    <div class="kpi-sub">Master Edit: {{ auth()->user()->can_modify_masters ? 'Enabled' : 'Restricted' }}</div>
                </div>
            </div>

            <div class="grid grid-2">
                <div class="card">
                    <div class="card-title">
                        <span>Active & Recent JWT Sessions</span>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>IP Address</th>
                                    <th>Device Fingerprint</th>
                                    <th>Expires At</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sessions as $s)
                                    <tr>
                                        <td>{{ $s->ip_address ?? 'N/A' }}</td>
                                        <td class="mono">{{ substr($s->device_fingerprint, 0, 14) }}...</td>
                                        <td>{{ $s->expires_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            @if ($s->revoked_at)
                                                <span class="badge badge-red">Revoked</span>
                                            @elseif ($s->expires_at->isPast())
                                                <span class="badge badge-amber">Expired</span>
                                            @else
                                                <span class="badge badge-green">Active</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4">No sessions found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="pager">{{ $sessions->links() }}</div>
                </div>

                <div class="card">
                    <div class="card-title">
                        <span>Recent Login Attempts</span>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>IP Address</th>
                                    <th>Fingerprint</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attempts as $a)
                                    <tr>
                                        <td>{{ $a->attempted_at->format('Y-m-d H:i') }}</td>
                                        <td>{{ $a->ip_address ?? 'N/A' }}</td>
                                        <td class="mono">{{ substr($a->device_fingerprint, 0, 14) }}...</td>
                                        <td>
                                            @if ($a->status === 'success')
                                                <span class="badge badge-green">Success</span>
                                            @elseif ($a->status === 'blocked')
                                                <span class="badge badge-amber">Blocked</span>
                                            @else
                                                <span class="badge badge-red">Failed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4">No login attempts recorded.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="pager">{{ $attempts->links() }}</div>
                </div>
            </div>
        </main>
        @include('partials.footer')
    </div>
</div>
</body>
</html>
