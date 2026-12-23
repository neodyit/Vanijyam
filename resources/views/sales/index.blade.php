<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Sales Bill Entry'])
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
        .card-title { font-size: .98rem; font-weight: 700; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        .form-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 12px; }
        .field label { display: block; font-size: .75rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .85rem; }

        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 6px 11px; border-radius: 7px; font-size: .78rem; font-weight: 600; cursor: pointer; text-decoration: none; }

        .totals-bar { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; display: flex; gap: 18px; flex-wrap: wrap; justify-content: flex-end; margin-bottom: 12px; font-size: .86rem; }
        .totals-bar b { color: #0f5132; font-size: 1.02rem; }
        .pay-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; margin-bottom: 12px; }

        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }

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
                    <h1>Sales Bill Entry</h1>
                    <p>Create GST sales invoices with automatic stock deduction and split payments.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="alert-ok auto-dismiss">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif

            <div class="card">
                <div class="card-title">New Sales Bill</div>
                <form method="POST" action="/api/sales" data-api>
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="sal_no">Invoice No *</label>
                            <input id="sal_no" name="bill_no" type="text" value="{{ $nextBillNo }}" required>
                        </div>
                        <div class="field">
                            <label for="sal_date">Bill Date *</label>
                            <input id="sal_date" name="bill_date" type="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field" style="position:relative;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                                <label for="sal_cust" style="margin-bottom:0;">Customer Name *</label>
                                <button type="button" onclick="openQuickCust()" style="background:none;border:0;color:#0f5132;font-size:.73rem;font-weight:700;cursor:pointer;">+ Quick Add</button>
                            </div>
                            <input id="sal_cust" name="customer_name" type="text" autocomplete="off" placeholder="Type customer name..." required oninput="filterCustomers(this.value)" onfocus="filterCustomers(this.value)">
                            <input id="sal_gstin" name="customer_gstin" type="hidden" value="">
                            <div id="custAcList" style="display:none;position:absolute;top:100%;left:0;right:0;z-index:50;background:#fff;border:1px solid #0f5132;border-top:0;border-radius:0 0 7px 7px;max-height:190px;overflow-y:auto;box-shadow:0 10px 24px rgba(15,23,42,.16);"></div>
                        </div>
                        <div class="field">
                            <label for="sal_notes">Notes</label>
                            <input id="sal_notes" name="notes" type="text" placeholder="Optional remarks">
                        </div>
                    </div>

                    <div style="margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:.85rem;">Bill Items</strong>
                        <button type="button" onclick="addSaleRow()" class="btn-outline">+ Add Item</button>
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
                            <tbody id="saleRows">
                                <tr>
                                    <td>
                                        <select name="items[0][product_id]" required onchange="fillProductRow(this)" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Product --</option>
                                            @foreach ($products as $p)
                                                <option value="{{ $p->id }}" data-rate="{{ $p->sale_rate }}" data-gst="{{ $p->gst_rate }}" data-gd="{{ $p->opening_godown_id }}">
                                                    {{ $p->name }} ({{ $p->category === 'Services' ? 'Service' : 'Avail: ' . number_format((float)$p->opening_stock, 2) . ' ' . $p->unit }})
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
                                    <td><input name="items[0][qty]" type="number" step="0.001" min="0.001" value="1" required oninput="calcSaleTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td><input name="items[0][rate]" type="number" step="0.01" min="0" value="0" required oninput="calcSaleTotals()" style="width:100px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td><input name="items[0][gst_rate]" type="number" step="0.01" min="0" max="100" value="0" required oninput="calcSaleTotals()" style="width:80px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
                                    <td class="num line-total">0.00</td>
                                    <td><button type="button" onclick="if(document.querySelectorAll('#saleRows tr').length>1){this.closest('tr').remove();calcSaleTotals();}" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="totals-bar">
                        <span>Subtotal: <strong id="lblSub">0.00</strong></span>
                        <span>CGST: <strong id="lblCgst">0.00</strong></span>
                        <span>SGST: <strong id="lblSgst">0.00</strong></span>
                        <span>IGST: <strong id="lblIgst">0.00</strong></span>
                        <span>Grand Total: <b id="lblGrand">0.00</b></span>
                    </div>

                    <div class="pay-box">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px;">
                            <span style="font-size:.82rem;font-weight:700;">Split Payment</span>
                            <button type="button" onclick="addBankRow()" class="btn-outline">+ Add Bank / Cheque</button>
                        </div>
                        <div class="form-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:10px;">
                            <div class="field"><label>Cash</label><input id="pay_cash" name="pay_cash" type="number" step="0.01" min="0" value="0"></div>
                            <div class="field"><label>Credit (Receivable)</label><input id="pay_credit" name="pay_credit" type="number" step="0.01" min="0" value="0"></div>
                            <div class="field"><label>Cash Discount</label><input id="pay_discount" name="pay_discount" type="number" step="0.01" min="0" value="0"></div>
                        </div>
                        <div id="bankRows" style="display:grid;gap:8px;"></div>
                    </div>

                    <button type="submit" class="btn-primary">Save Sales Bill</button>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Sales Bills History ({{ $bills->total() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Bill No</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th class="num">Subtotal</th>
                                <th class="num">GST</th>
                                <th class="num">Grand Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bills as $b)
                                <tr>
                                    <td><strong>{{ $b->bill_no }}</strong></td>
                                    <td>{{ $b->bill_date->format('d M Y') }}</td>
                                    <td>{{ $b->customer_name }}</td>
                                    <td class="num">{{ number_format((float)$b->subtotal, 2) }}</td>
                                    <td class="num">{{ number_format((float)$b->gst_total, 2) }}</td>
                                    <td class="num"><strong>{{ number_format((float)$b->grand_total, 2) }}</strong></td>
                                    <td>
                                        <form method="POST" action="{{ route('sales.destroy', $b->id) }}" onsubmit="return confirm('Delete this sales bill and restore stock?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">No sales bills recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $bills->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<div id="quickCustModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:70;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this)closeQuickCust()">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:520px;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="font-size:1.02rem;">Quick Create Party / Customer</strong>
            <button type="button" onclick="closeQuickCust()" style="background:none;border:0;font-size:1.2rem;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <div id="qcErr" style="display:none;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;padding:8px 10px;border-radius:7px;font-size:.8rem;margin-bottom:10px;"></div>
        <form id="quickCustForm" onsubmit="submitQuickCust(event, this)">
            @csrf
            <input type="hidden" name="group" value="Debtor">
            <div class="form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
                <div class="field"><label>Name *</label><input name="name" type="text" placeholder="Customer Name" required></div>
                <div class="field"><label>Mobile / WhatsApp No</label><input name="mobile" type="text" placeholder="10-digit number"></div>
                <div class="field"><label>GSTIN</label><input name="gstin" type="text"></div>
                <div class="field"><label>Pincode</label><input name="pincode" type="text"></div>
                <div class="field"><label>Max Credit Limit (Blank = Unlimited)</label><input name="credit_limit" type="number" step="0.01" min="0" placeholder="Unlimited"></div>
                <div class="field"><label>Credit Days (Blank = Unlimited)</label><input name="credit_days" type="number" min="0" placeholder="Unlimited"></div>
                <div class="field" style="grid-column:1/-1;"><label>Address</label><input name="address" type="text"></div>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px;">
                <button type="button" onclick="closeQuickCust()" class="btn-outline">Cancel</button>
                <button type="submit" class="btn-primary">Create &amp; Select</button>
            </div>
        </form>
    </div>
</div>

<script>
const CUSTOMERS = @json($customers);
function filterCustomers(q) {
    const list = document.getElementById('custAcList');
    const term = (q || '').trim().toLowerCase();
    const matches = term ? CUSTOMERS.filter(c => c.name.toLowerCase().includes(term)) : CUSTOMERS.slice(0, 10);
    if (!matches.length) { list.style.display = 'none'; return; }
    list.innerHTML = matches.slice(0, 12).map(c =>
        `<div onclick="selectCustomer(${c.id})" style="padding:7px 10px;cursor:pointer;font-size:.82rem;border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#d1e7dd'" onmouseout="this.style.background='#fff'">
            <strong>${c.name}</strong>${c.gstin ? ` <small style="color:#64748b;">(${c.gstin})</small>` : ''}
        </div>`
    ).join('');
    list.style.display = 'block';
}
function selectCustomer(id) {
    const c = CUSTOMERS.find(x => x.id === id);
    if (!c) return;
    document.getElementById('sal_cust').value = c.name;
    document.getElementById('sal_gstin').value = c.gstin || '';
    document.getElementById('custAcList').style.display = 'none';
    calcSaleTotals();
}
document.addEventListener('click', (e) => {
    if (!e.target.closest('#sal_cust') && !e.target.closest('#custAcList')) {
        document.getElementById('custAcList').style.display = 'none';
    }
});
function openQuickCust() {
    document.getElementById('qcErr').style.display = 'none';
    document.getElementById('quickCustModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeQuickCust() {
    document.getElementById('quickCustModal').style.display = 'none';
    document.body.style.overflow = '';
}
async function submitQuickCust(e, form) {
    e.preventDefault();
    const err = document.getElementById('qcErr');
    err.style.display = 'none';
    const res = await fetch('/api/heads', {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: new FormData(form)
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        err.textContent = data.message || 'Unable to create customer.';
        err.style.display = 'block';
        return;
    }
    if (data.head) {
        CUSTOMERS.unshift(data.head);
        selectCustomer(data.head.id);
    }
    form.reset();
    closeQuickCust();
}
let bankIdx = 0;
function addBankRow() {
    const wrap = document.getElementById('bankRows');
    const row = document.createElement('div');
    row.style.cssText = 'display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr 1fr auto;gap:8px;align-items:end;background:#fff;padding:8px;border:1px solid #cbd5e1;border-radius:7px;';
    row.innerHTML = `
        <div class="field"><label>Bank</label><select name="bank_splits[${bankIdx}][bank_head_id]"><option value="">-- Select Bank --</option>@foreach ($banks as $bk)<option value="{{ $bk->id }}">{{ $bk->name }}</option>@endforeach</select></div>
        <div class="field"><label>Mode</label><select name="bank_splits[${bankIdx}][mode]" onchange="toggleChequeFields(this)"><option value="UPI / NEFT">UPI / NEFT</option><option value="Cheque">Cheque</option></select></div>
        <div class="field chq-field" style="display:none;"><label>Cheque No</label><input name="bank_splits[${bankIdx}][cheque_no]" type="text" placeholder="Cheque No"></div>
        <div class="field chq-field" style="display:none;"><label>Cheque Date</label><input name="bank_splits[${bankIdx}][cheque_date]" type="date"></div>
        <div class="field"><label>Amount</label><input name="bank_splits[${bankIdx}][amount]" type="number" step="0.01" min="0" value="0"></div>
        <button type="button" onclick="this.parentElement.remove()" style="background:#fee2e2;color:#b91c1c;border:0;padding:7px 10px;border-radius:6px;cursor:pointer;font-size:.76rem;font-weight:600;">Remove</button>
    `;
    wrap.appendChild(row);
    bankIdx++;
}
function toggleChequeFields(sel) {
    const isChq = sel.value === 'Cheque';
    sel.closest('div[style*="grid-template-columns"]').querySelectorAll('.chq-field').forEach(el => {
        el.style.display = isChq ? 'block' : 'none';
    });
}
let saleIdx = 1;
function fillProductRow(sel) {
    const opt = sel.options[sel.selectedIndex];
    const tr = sel.closest('tr');
    if (!opt || !opt.value) return;
    tr.querySelector('input[name$="[rate]"]').value = opt.dataset.rate || 0;
    tr.querySelector('input[name$="[gst_rate]"]').value = opt.dataset.gst || 0;
    if (opt.dataset.gd) {
        tr.querySelector('select[name$="[godown_id]"]').value = opt.dataset.gd;
    }
    calcSaleTotals();
}
const COMPANY_GSTIN = @json($companyGstin ?? '');
function calcSaleTotals() {
    let sub = 0, gst = 0;
    document.querySelectorAll('#saleRows tr').forEach(tr => {
        const qty = parseFloat(tr.querySelector('input[name$="[qty]"]').value) || 0;
        const rate = parseFloat(tr.querySelector('input[name$="[rate]"]').value) || 0;
        const gRate = parseFloat(tr.querySelector('input[name$="[gst_rate]"]').value) || 0;
        const base = qty * rate;
        const gAmt = base * (gRate / 100);
        tr.querySelector('.line-total').textContent = (base + gAmt).toFixed(2);
        sub += base;
        gst += gAmt;
    });
    const coState = COMPANY_GSTIN.length >= 2 ? COMPANY_GSTIN.slice(0, 2).toUpperCase() : '';
    const custGstin = document.getElementById('sal_gstin').value || '';
    const custState = custGstin.length >= 2 ? custGstin.slice(0, 2).toUpperCase() : '';
    const isInter = coState !== '' && custState !== '' && coState !== custState;
    const igst = isInter ? gst : 0;
    const cgst = isInter ? 0 : gst / 2;
    const sgst = isInter ? 0 : gst - cgst;
    const grand = sub + gst;
    document.getElementById('lblSub').textContent = sub.toFixed(2);
    document.getElementById('lblCgst').textContent = cgst.toFixed(2);
    document.getElementById('lblSgst').textContent = sgst.toFixed(2);
    document.getElementById('lblIgst').textContent = igst.toFixed(2);
    document.getElementById('lblGrand').textContent = grand.toFixed(2);
    document.getElementById('pay_cash').value = grand.toFixed(2);
}
function addSaleRow() {
    const tbody = document.getElementById('saleRows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${saleIdx}][product_id]" required onchange="fillProductRow(this)" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Product --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" data-rate="{{ $p->sale_rate }}" data-gst="{{ $p->gst_rate }}" data-gd="{{ $p->opening_godown_id }}">
                        {{ $p->name }} ({{ $p->category === 'Services' ? 'Service' : 'Avail: ' . number_format((float)$p->opening_stock, 2) . ' ' . $p->unit }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <select name="items[${saleIdx}][godown_id]" style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Auto --</option>
                @foreach ($godowns as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                @endforeach
            </select>
        </td>
        <td><input name="items[${saleIdx}][qty]" type="number" step="0.001" min="0.001" value="1" required oninput="calcSaleTotals()" style="width:90px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td><input name="items[${saleIdx}][rate]" type="number" step="0.01" min="0" value="0" required oninput="calcSaleTotals()" style="width:100px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td><input name="items[${saleIdx}][gst_rate]" type="number" step="0.01" min="0" max="100" value="0" required oninput="calcSaleTotals()" style="width:80px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;"></td>
        <td class="num line-total">0.00</td>
        <td><button type="button" onclick="this.closest('tr').remove();calcSaleTotals()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button></td>
    `;
    tbody.appendChild(tr);
    saleIdx++;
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
