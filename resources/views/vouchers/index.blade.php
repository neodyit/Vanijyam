<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Vouchers'])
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
        .page-head { margin-bottom: 14px; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; color: #5c1610; }
        .page-head p { font-size: .82rem; color: #64748b; }

        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.06); margin-bottom: 14px; }
        .card-title { font-size: .98rem; font-weight: 700; margin-bottom: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 12px; }
        .field label { display: block; font-size: .75rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .85rem; }

        .btn-primary { background: #5c1610; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 6px 11px; border-radius: 7px; font-size: .78rem; font-weight: 600; cursor: pointer; }

        .totals-bar { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; display: flex; gap: 18px; flex-wrap: wrap; justify-content: flex-end; margin-bottom: 12px; font-size: .86rem; }
        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; background: #fdf6ec; color: #5c1610; border: 1px solid #e6c896; text-transform: uppercase; }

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
                <h1>Vouchers</h1>
                <p>Record Journal, Contra, Receipt, and Payment vouchers with balanced Dr/Cr entries.</p>
            </div>

            @if (session('success'))
                <div class="alert-ok auto-dismiss">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif

            <div class="card">
                <div class="card-title">New Voucher Entry</div>
                <form method="POST" action="/api/vouchers" data-api>
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="vch_type">Voucher Type *</label>
                            <select id="vch_type" name="type" required>
                                <option value="journal">Journal</option>
                                <option value="contra">Contra (Cash/Bank)</option>
                                <option value="receipt">Receipt</option>
                                <option value="payment">Payment</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="vch_date">Date *</label>
                            <input id="vch_date" name="voucher_date" type="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field">
                            <label for="vch_nar">Narration</label>
                            <input id="vch_nar" name="narration" type="text" placeholder="Optional remarks">
                        </div>
                    </div>

                    <div style="margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:.85rem;">Dr / Cr Entries</strong>
                        <button type="button" onclick="addVchRow()" class="btn-outline">+ Add Row</button>
                    </div>
                    <div class="table-wrap" style="margin-bottom:10px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Account Head *</th>
                                    <th>Dr / Cr *</th>
                                    <th>Amount *</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="vchRows">
                                <tr>
                                    <td>
                                        <select name="entries[0][account_head_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Account --</option>
                                            @foreach ($heads as $h)<option value="{{ $h->id }}">{{ $h->name }} ({{ $h->group }})</option>@endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="entries[0][side]" onchange="calcVchTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="dr" selected>Dr</option>
                                            <option value="cr">Cr</option>
                                        </select>
                                    </td>
                                    <td><input name="entries[0][amount]" type="number" step="0.01" min="0.01" required oninput="calcVchTotals()" style="width:130px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td>-</td>
                                </tr>
                                <tr>
                                    <td>
                                        <select name="entries[1][account_head_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Account --</option>
                                            @foreach ($heads as $h)<option value="{{ $h->id }}">{{ $h->name }} ({{ $h->group }})</option>@endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="entries[1][side]" onchange="calcVchTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="dr">Dr</option>
                                            <option value="cr" selected>Cr</option>
                                        </select>
                                    </td>
                                    <td><input name="entries[1][amount]" type="number" step="0.01" min="0.01" required oninput="calcVchTotals()" style="width:130px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td>-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="totals-bar">
                        <span>Total Dr: <strong id="lblDr">0.00</strong></span>
                        <span>Total Cr: <strong id="lblCr">0.00</strong></span>
                        <span>Difference: <strong id="lblDiff" style="color:#dc2626;">0.00</strong></span>
                    </div>

                    <button type="submit" class="btn-primary">Save Voucher</button>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Vouchers History ({{ $vouchers->total() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Voucher No</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Entries</th>
                                <th class="num">Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vouchers as $v)
                                <tr>
                                    <td><strong>{{ $v->voucher_no }}</strong></td>
                                    <td><span class="badge">{{ $v->type }}</span></td>
                                    <td>{{ $v->voucher_date->format('d M Y') }}</td>
                                    <td>
                                        @foreach ($v->entries as $e)
                                            <span style="font-size:.76rem;margin-right:8px;">
                                                <strong>{{ strtoupper($e->side) }}</strong> {{ $e->accountHead->name ?? '-' }} ({{ number_format((float)$e->amount, 2) }})
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="num"><strong>{{ number_format((float)$v->total_amount, 2) }}</strong></td>
                                    <td>
                                        <form method="POST" action="{{ route('vouchers.destroy', $v->id) }}" onsubmit="return confirm('Delete this voucher?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">No vouchers recorded yet.</td></tr>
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
let vchIdx = 2;
function calcVchTotals() {
    let dr = 0, cr = 0;
    document.querySelectorAll('#vchRows tr').forEach(tr => {
        const side = tr.querySelector('select[name$="[side]"]').value;
        const amt = parseFloat(tr.querySelector('input[name$="[amount]"]').value) || 0;
        if (side === 'dr') dr += amt; else cr += amt;
    });
    const diff = Math.abs(dr - cr);
    document.getElementById('lblDr').textContent = dr.toFixed(2);
    document.getElementById('lblCr').textContent = cr.toFixed(2);
    const diffEl = document.getElementById('lblDiff');
    diffEl.textContent = diff.toFixed(2);
    diffEl.style.color = diff < 0.01 ? '#059669' : '#dc2626';
}
function addVchRow() {
    const tbody = document.getElementById('vchRows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="entries[${vchIdx}][account_head_id]" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Account --</option>
                @foreach ($heads as $h)<option value="{{ $h->id }}">{{ $h->name }} ({{ $h->group }})</option>@endforeach
            </select>
        </td>
        <td>
            <select name="entries[${vchIdx}][side]" onchange="calcVchTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="dr">Dr</option>
                <option value="cr">Cr</option>
            </select>
        </td>
        <td><input name="entries[${vchIdx}][amount]" type="number" step="0.01" min="0.01" oninput="calcVchTotals()" style="width:130px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td><button type="button" onclick="this.closest('tr').remove();calcVchTotals()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button></td>
    `;
    tbody.appendChild(tr);
    vchIdx++;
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
