<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Login Attempts Log'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif; background: #f1f5f9; color: #0f172a; font-size: 14px; }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar { width: 256px; background: #0f172a; color: #cbd5e1; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; z-index: 40; }
        .sidebar-header { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; gap: 10px; }
        .brand-badge { width: 32px; height: 32px; border-radius: 8px; background: #0f5132; color: #fff; display: grid; place-items: center; font-weight: 800; }
        .brand-title { color: #fff; font-weight: 800; font-size: 1.05rem; }
        .nav-group { padding: 8px 10px 2px; }
        .nav-label { font-size: .67rem; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; padding: 5px 10px; font-weight: 700; }
        .nav-link { display: flex; align-items: center; gap: 8px; padding: 7px 11px; border-radius: 7px; color: #cbd5e1; text-decoration: none; font-size: .84rem; margin-bottom: 2px; }
        .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .nav-link.active { background: #0f5132; color: #fff; font-weight: 600; }

        .main-area { flex: 1; margin-left: 256px; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid #cbd5e1; padding: 10px 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 30; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .pill { padding: 3px 9px; border-radius: 99px; font-size: .72rem; font-weight: 700; background: #d1e7dd; color: #0f5132; text-transform: uppercase; }
        .btn-logout { background: #dc2626; color: #fff; border: 0; padding: 6px 12px; border-radius: 7px; font-size: .8rem; font-weight: 600; cursor: pointer; }

        .wrap { max-width: 1360px; width: 100%; margin: 0 auto; padding: 18px; }
        .page-head { margin-bottom: 14px; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; }
        .page-head p { font-size: .82rem; color: #64748b; }

        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.06); margin-bottom: 14px; }
        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .mono { font-family: ui-monospace, monospace; font-size: .75rem; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; }
        .badge-green { background: #d1fae5; color: #059669; }
        .badge-amber { background: #fef3c7; color: #d97706; }
        .badge-red { background: #fee2e2; color: #dc2626; }
        @media (max-width: 640px) { .wrap { padding: 12px; } }
    </style>
</head>
<body>
<div class="app-shell">
    @include('partials.sidebar')

    <div class="main-area">
        @include('partials.topbar')

        <div class="wrap">
            <div class="page-head" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div>
                    <h1>Login Attempts Log</h1>
                    <p>Audit trail of successful, failed, and blocked login attempts with IP and device fingerprint.</p>
                </div>
                <form method="POST" action="{{ route('login-attempts.clear') }}" onsubmit="return confirm('Clear all login attempts?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:7px 14px;border-radius:7px;font-size:.8rem;font-weight:700;cursor:pointer;">Clear All</button>
                </form>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Identifier</th>
                                <th>IP Address</th>
                                <th>Device Fingerprint</th>
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attempts as $a)
                                <tr>
                                    <td>{{ $a->attempted_at->format('d M Y, H:i') }}</td>
                                    <td><strong>{{ $a->identifier }}</strong></td>
                                    <td>{{ $a->ip_address ?? 'N/A' }}</td>
                                    <td class="mono">{{ substr($a->device_fingerprint, 0, 18) }}...</td>
                                    <td>
                                        @if ($a->status === 'success')
                                            <span class="badge badge-green">Success</span>
                                        @elseif ($a->status === 'blocked')
                                            <span class="badge badge-amber">Blocked</span>
                                        @else
                                            <span class="badge badge-red">Failed</span>
                                        @endif
                                    </td>
                                    <td>{{ $a->failure_reason ?? '-' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('login-attempts.destroy', $a->id) }}" onsubmit="return confirm('Delete this login attempt?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.75rem;font-weight:600;cursor:pointer;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">No login attempts recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $attempts->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>
</body>
</html>
