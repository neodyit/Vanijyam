<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Stock Transfer'])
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
        .page-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; }
        .page-head p { font-size: .82rem; color: #64748b; }

        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.06); margin-bottom: 14px; }
        .card-title { font-size: .98rem; font-weight: 700; margin-bottom: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .field label { display: block; font-size: .75rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .85rem; }
        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 7px; font-size: .82rem; font-weight: 600; text-decoration: none; }

        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        .alert-err { background: #fee2e2; color: #b91c1c; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }

        @media (max-width: 1024px) { .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } .wrap { padding: 12px; } }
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
                    <h1>Stock Transfer</h1>
                    <p>Transfer products or raw materials between warehouses.</p>
                </div>
                <a href="{{ route('stock.checker') }}" class="btn-outline">Go to Stock Checker &rarr;</a>
            </div>

            @if (session('success'))
                <div class="alert-ok auto-dismiss">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert-err" style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;">
                    <span><strong>Warning:</strong> {{ $errors->first() }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif
            <div id="apiWarn" class="alert-err" style="display:none;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;">
                <span id="apiWarnText"></span>
                <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
            </div>

            <div class="card">
                <div class="card-title">New Stock Transfer</div>
                <form method="POST" action="{{ route('stock.transfer.store') }}" onsubmit="submitTransferApi(event, this)">
                    @csrf
                    <div class="form-grid" style="grid-template-columns:repeat(4,minmax(0,1fr));margin-bottom:12px;">
                        <div class="field">
                            <label for="trf_date">Transfer Date *</label>
                            <input id="trf_date" name="transfer_date" type="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field">
                            <label for="trf_from">From Warehouse *</label>
                            <select id="trf_from" name="from_godown_id" required>
                                <option value="">-- Select Source --</option>
                                @foreach ($godowns as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="trf_to">To Warehouse *</label>
                            <select id="trf_to" name="to_godown_id" required>
                                <option value="">-- Select Destination --</option>
                                @foreach ($godowns as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="trf_notes">Notes</label>
                            <input id="trf_notes" name="notes" type="text" placeholder="Optional remarks">
                        </div>
                    </div>

                    <div style="margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:.85rem;">Products / Raw Materials to Transfer</strong>
                        <button type="button" onclick="addTrfRow()" class="btn-outline">+ Add Product</button>
                    </div>
                    <div class="table-wrap" style="margin-bottom:12px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product / Raw Material *</th>
                                    <th>Quantity *</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="trfRows">
                                <tr>
                                    <td>
                                        <select name="items[0][product_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Item --</option>
                                            @foreach ($products as $p)
                                                <option value="{{ $p->id }}">{{ $p->name }} (Avail: {{ number_format((float)$p->opening_stock, 2) }} {{ $p->unit }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input name="items[0][qty]" type="number" step="0.001" min="0.001" required style="width:140px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                    </td>
                                    <td>-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn-primary">Transfer Stock</button>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Transfer History ({{ $transfers->total() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Transfer No</th>
                                <th>Date</th>
                                <th>Item</th>
                                <th class="num">Qty</th>
                                <th>From Warehouse</th>
                                <th>To Warehouse</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transfers as $t)
                                <tr>
                                    <td><strong>{{ $t->transfer_no }}</strong></td>
                                    <td>{{ $t->transfer_date->format('d M Y') }}</td>
                                    <td>{{ $t->product->name ?? '-' }}</td>
                                    <td class="num"><strong>{{ number_format((float)$t->qty, 3) }} {{ $t->product->unit ?? '' }}</strong></td>
                                    <td>{{ $t->fromGodown->name ?? '-' }}</td>
                                    <td>{{ $t->toGodown->name ?? '-' }}</td>
                                    <td>{{ $t->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">No stock transfers recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $transfers->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<script>
async function submitTransferApi(e, form) {
    e.preventDefault();
    const warn = document.getElementById('apiWarn');
    const warnText = document.getElementById('apiWarnText');
    warn.style.display = 'none';
    try {
        const res = await fetch('/api/stock-transfer', {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(form)
        });
        const data = await res.json();
        if (!res.ok) {
            warnText.innerHTML = '<strong>Warning:</strong> ' + (data.message || 'Unable to transfer stock.');
            warn.style.display = 'flex';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }
        window.location.reload();
    } catch (err) {
        warnText.innerHTML = '<strong>Warning:</strong> Network error occurred.';
        warn.style.display = 'flex';
    }
}
let trfIdx = 1;
function addTrfRow() {
    const tbody = document.getElementById('trfRows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${trfIdx}][product_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Item --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} (Avail: {{ number_format((float)$p->opening_stock, 2) }} {{ $p->unit }})</option>
                @endforeach
            </select>
        </td>
        <td>
            <input name="items[${trfIdx}][qty]" type="number" step="0.001" min="0.001" required style="width:140px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
        </td>
        <td>
            <button type="button" onclick="this.closest('tr').remove()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button>
        </td>
    `;
    tbody.appendChild(tr);
    trfIdx++;
}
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
