<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Sale & Purchase Return'])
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
        .card-title { font-size: .98rem; font-weight: 700; margin-bottom: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 12px; }
        .field label { display: block; font-size: .75rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .85rem; }

        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 6px 11px; border-radius: 7px; font-size: .78rem; font-weight: 600; cursor: pointer; }

        .totals-bar { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; display: flex; gap: 18px; flex-wrap: wrap; justify-content: flex-end; margin-bottom: 12px; font-size: .86rem; }
        .totals-bar b { color: #0f5132; font-size: 1.02rem; }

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
                <h1>Sale &amp; Purchase Return</h1>
                <p>Record customer sale returns (stock in) or supplier purchase returns (stock out).</p>
            </div>

            @if (session('success'))
                <div class="alert-ok auto-dismiss">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif

            <div class="card">
                <div class="card-title">New Return Entry</div>
                <form method="POST" action="/api/returns" data-api>
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="ret_type">Return Type *</label>
                            <select id="ret_type" name="type" required>
                                <option value="sale_return">Sale Return (Credit Note)</option>
                                <option value="purchase_return">Purchase Return (Debit Note)</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="ret_date">Return Date *</label>
                            <input id="ret_date" name="return_date" type="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field" style="position:relative;">
                            <label for="ret_party">Party Name *</label>
                            <input id="ret_party" name="party_name" type="text" autocomplete="off" placeholder="Customer or Supplier..." required oninput="filterParties(this.value)" onfocus="filterParties(this.value)">
                            <div id="partyAcList" style="display:none;position:absolute;top:100%;left:0;right:0;z-index:50;background:#fff;border:1px solid #0f5132;border-top:0;border-radius:0 0 7px 7px;max-height:190px;overflow-y:auto;box-shadow:0 10px 24px rgba(15,23,42,.16);"></div>
                        </div>
                        <div class="field">
                            <label for="ret_notes">Notes</label>
                            <input id="ret_notes" name="notes" type="text" placeholder="Reason / remarks">
                        </div>
                    </div>

                    <div style="margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:.85rem;">Returned Items</strong>
                        <button type="button" onclick="addRetRow()" class="btn-outline">+ Add Item</button>
                    </div>
                    <div class="table-wrap" style="margin-bottom:10px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product *</th>
                                    <th>Warehouse</th>
                                    <th>Qty *</th>
                                    <th>Rate *</th>
                                    <th>GST % *</th>
                                    <th class="num">Line Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="retRows">
                                <tr>
                                    <td>
                                        <select name="items[0][product_id]" required onchange="fillRetRow(this)" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Product --</option>
                                            @foreach ($products as $p)
                                                <option value="{{ $p->id }}" data-rate="{{ $p->sale_rate }}" data-gst="{{ $p->gst_rate }}" data-gd="{{ $p->opening_godown_id }}">
                                                    {{ $p->name }} ({{ $p->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="items[0][godown_id]" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Auto --</option>
                                            @foreach ($godowns as $g)
                                                <option value="{{ $g->id }}">{{ $g->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input name="items[0][qty]" type="number" step="0.001" min="0.001" value="1" required oninput="calcRetTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td><input name="items[0][rate]" type="number" step="0.01" min="0" value="0" required oninput="calcRetTotals()" style="width:100px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td><input name="items[0][gst_rate]" type="number" step="0.01" min="0" max="100" value="0" required oninput="calcRetTotals()" style="width:80px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td class="num line-total">0.00</td>
                                    <td><button type="button" onclick="if(document.querySelectorAll('#retRows tr').length>1){this.closest('tr').remove();calcRetTotals();}" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="totals-bar">
                        <span>Subtotal: <strong id="lblSub">0.00</strong></span>
                        <span>GST: <strong id="lblGst">0.00</strong></span>
                        <span>Grand Total: <b id="lblGrand">0.00</b></span>
                    </div>

                    <button type="submit" class="btn-primary">Save Return</button>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Return History ({{ $returns->total() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Return No</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Party</th>
                                <th class="num">Grand Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($returns as $r)
                                <tr>
                                    <td><strong>{{ $r->return_no }}</strong></td>
                                    <td>
                                        @if ($r->type === 'sale_return')
                                            <span class="badge badge-green">Sale Return</span>
                                        @else
                                            <span class="badge badge-amber">Purchase Return</span>
                                        @endif
                                    </td>
                                    <td>{{ $r->return_date->format('d M Y') }}</td>
                                    <td>{{ $r->party_name }}</td>
                                    <td class="num"><strong>{{ number_format((float)$r->grand_total, 2) }}</strong></td>
                                    <td>
                                        <form method="POST" action="{{ route('returns.destroy', $r->id) }}" onsubmit="return confirm('Delete this return and reverse stock?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">No returns recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $returns->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<script>
const PARTIES = @json($parties);
function filterParties(q) {
    const list = document.getElementById('partyAcList');
    const term = (q || '').trim().toLowerCase();
    const matches = term ? PARTIES.filter(p => p.name.toLowerCase().includes(term)) : PARTIES.slice(0, 10);
    if (!matches.length) { list.style.display = 'none'; return; }
    list.innerHTML = matches.slice(0, 12).map(p =>
        `<div onclick="selectParty('${p.name.replace(/'/g, "\\'")}')" style="padding:7px 10px;cursor:pointer;font-size:.82rem;border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#d1e7dd'" onmouseout="this.style.background='#fff'">
            <strong>${p.name}</strong> <small style="color:#64748b;">(${p.group})</small>
        </div>`
    ).join('');
    list.style.display = 'block';
}
function selectParty(name) {
    document.getElementById('ret_party').value = name;
    document.getElementById('partyAcList').style.display = 'none';
}
document.addEventListener('click', (e) => {
    if (!e.target.closest('#ret_party') && !e.target.closest('#partyAcList')) {
        document.getElementById('partyAcList').style.display = 'none';
    }
});

let retIdx = 1;
function fillRetRow(sel) {
    const opt = sel.options[sel.selectedIndex];
    const tr = sel.closest('tr');
    if (!opt || !opt.value) return;
    tr.querySelector('input[name$="[rate]"]').value = opt.dataset.rate || 0;
    tr.querySelector('input[name$="[gst_rate]"]').value = opt.dataset.gst || 0;
    if (opt.dataset.gd) tr.querySelector('select[name$="[godown_id]"]').value = opt.dataset.gd;
    calcRetTotals();
}
function calcRetTotals() {
    let sub = 0, gst = 0;
    document.querySelectorAll('#retRows tr').forEach(tr => {
        const qty = parseFloat(tr.querySelector('input[name$="[qty]"]').value) || 0;
        const rate = parseFloat(tr.querySelector('input[name$="[rate]"]').value) || 0;
        const gRate = parseFloat(tr.querySelector('input[name$="[gst_rate]"]').value) || 0;
        const base = qty * rate;
        const gAmt = base * (gRate / 100);
        tr.querySelector('.line-total').textContent = (base + gAmt).toFixed(2);
        sub += base;
        gst += gAmt;
    });
    document.getElementById('lblSub').textContent = sub.toFixed(2);
    document.getElementById('lblGst').textContent = gst.toFixed(2);
    document.getElementById('lblGrand').textContent = (sub + gst).toFixed(2);
}
function addRetRow() {
    const tbody = document.getElementById('retRows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${retIdx}][product_id]" onchange="fillRetRow(this)" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Product --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" data-rate="{{ $p->sale_rate }}" data-gst="{{ $p->gst_rate }}" data-gd="{{ $p->opening_godown_id }}">
                        {{ $p->name }} ({{ $p->unit }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <select name="items[${retIdx}][godown_id]" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Auto --</option>
                @foreach ($godowns as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                @endforeach
            </select>
        </td>
        <td><input name="items[${retIdx}][qty]" type="number" step="0.001" min="0.001" value="1" oninput="calcRetTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td><input name="items[${retIdx}][rate]" type="number" step="0.01" min="0" value="0" oninput="calcRetTotals()" style="width:100px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td><input name="items[${retIdx}][gst_rate]" type="number" step="0.01" min="0" max="100" value="0" oninput="calcRetTotals()" style="width:80px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td class="num line-total">0.00</td>
        <td><button type="button" onclick="this.closest('tr').remove();calcRetTotals()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button></td>
    `;
    tbody.appendChild(tr);
    retIdx++;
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
