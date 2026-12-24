<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Bank Reconciliation'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif; background: #f1f5f9; color: #0f172a; font-size: 14px; }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar { width: 256px; background: #0f172a; color: #cbd5e1; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; z-index: 40; }
        .sidebar-header { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; gap: 10px; }
        .nav-group { padding: 8px 10px 2px; }
        .nav-label { font-size: .67rem; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; padding: 5px 10px; font-weight: 700; }
        .nav-link { display: flex; align-items: center; gap: 8px; padding: 7px 11px; border-radius: 7px; color: #cbd5e1; text-decoration: none; font-size: .84rem; margin-bottom: 2px; }
        .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .nav-link.active { background: #5c1610; color: #fff; font-weight: 600; }

        .main-area { flex: 1; margin-left: 256px; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid #cbd5e1; padding: 10px 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 30; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .pill { padding: 3px 9px; border-radius: 99px; font-size: .72rem; font-weight: 700; background: #fdf6ec; color: #5c1610; text-transform: uppercase; }
        .btn-logout { background: #dc2626; color: #fff; border: 0; padding: 6px 12px; border-radius: 7px; font-size: .8rem; font-weight: 600; cursor: pointer; }

        .wrap { max-width: 1360px; width: 100%; margin: 0 auto; padding: 18px; }
        .page-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; color: #5c1610; }
        .page-head p { font-size: .82rem; color: #64748b; }

        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.06); margin-bottom: 14px; }
        .btn-primary { background: #5c1610; color: #fff; border: 0; padding: 6px 12px; border-radius: 7px; font-size: .78rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 7px; font-size: .78rem; font-weight: 600; text-decoration: none; }

        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; }
        .badge-green { background: #d1fae5; color: #059669; }
        .badge-amber { background: #fef3c7; color: #d97706; }

        @media (max-width: 640px) { .wrap { padding: 12px; } }
    </style>
</head>
<body>
<div class="app-shell">
    @include('partials.sidebar')

    <div class="main-area">
        @include('partials.topbar')

        <div class="wrap">
            <div class="page-head">
                <div>
                    <h1>Bank Reconciliation (BRS)</h1>
                    <p>Match bank-related vouchers against your bank statement and track clearance dates.</p>
                </div>
                <div style="display:flex;gap:6px;">
                    <a href="{{ route('brs.index') }}" class="btn-outline" style="{{ !request('status') ? 'background:#5c1610;color:#fff;border-color:#5c1610;' : '' }}">All</a>
                    <a href="{{ route('brs.index', ['status' => 'unreconciled']) }}" class="btn-outline" style="{{ request('status') === 'unreconciled' ? 'background:#5c1610;color:#fff;border-color:#5c1610;' : '' }}">Unreconciled</a>
                    <a href="{{ route('brs.index', ['status' => 'reconciled']) }}" class="btn-outline" style="{{ request('status') === 'reconciled' ? 'background:#5c1610;color:#fff;border-color:#5c1610;' : '' }}">Reconciled</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert-ok auto-dismiss">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif

            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Voucher No</th>
                                <th>Date</th>
                                <th>Bank / Entries</th>
                                <th class="num">Amount</th>
                                <th>Status</th>
                                <th>Bank Ref &amp; Clearance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vouchers as $v)
                                <tr>
                                    <td><strong>{{ $v->voucher_no }}</strong></td>
                                    <td>{{ $v->voucher_date->format('d M Y') }}</td>
                                    <td>
                                        @foreach ($v->entries as $e)
                                            <span style="font-size:.76rem;margin-right:8px;">
                                                <strong>{{ strtoupper($e->side) }}</strong> {{ $e->accountHead->name ?? '-' }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="num"><strong>{{ number_format((float)$v->total_amount, 2) }}</strong></td>
                                    <td>
                                        @if ($v->is_reconciled)
                                            <span class="badge badge-green">Reconciled ({{ $v->reconciled_at?->format('d M Y') }})</span>
                                        @else
                                            <span class="badge badge-amber">Unreconciled</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('brs.reconcile', $v->id) }}" style="display:flex;gap:6px;align-items:center;">
                                            @csrf
                                            @if (!$v->is_reconciled)
                                                <input name="reconciled_at" type="date" value="{{ date('Y-m-d') }}" required style="padding:4px 6px;border:1px solid #cbd5e1;border-radius:6px;font-size:.76rem;">
                                                <input name="bank_ref" type="text" placeholder="UTR / Ref" style="width:110px;padding:4px 6px;border:1px solid #cbd5e1;border-radius:6px;font-size:.76rem;">
                                                <button type="submit" class="btn-primary">Reconcile</button>
                                            @else
                                                <span style="font-size:.76rem;color:#64748b;">Ref: {{ $v->bank_ref ?? '-' }}</span>
                                                <button type="submit" class="btn-outline" style="padding:4px 8px;font-size:.74rem;">Undo</button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">No bank vouchers found. Create a Contra, Receipt, or Payment voucher with a Bank account first.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $vouchers->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>
<script>
setTimeout(() => {
    document.querySelectorAll('.auto-dismiss').forEach(el => {
        el.style.transition = 'opacity .3s ease';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    });
}, 5000);
</script>
</body>
</html>
