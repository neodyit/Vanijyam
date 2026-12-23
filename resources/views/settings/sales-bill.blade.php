<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Settings'])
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

        .wrap { max-width: 1040px; width: 100%; margin: 0 auto; padding: 18px; }
        .page-head { margin-bottom: 14px; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; color: #5c1610; }
        .page-head p { font-size: .82rem; color: #64748b; }

        .tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; border-bottom: 1px solid #cbd5e1; padding-bottom: 10px; }
        .tab-btn {
            padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff;
            color: #334155; font-weight: 600; font-size: .84rem; cursor: pointer; transition: all .15s;
        }
        .tab-btn:hover { background: #fdf6ec; border-color: #c98e27; color: #5c1610; }
        .tab-btn.active { background: #5c1610; border-color: #5c1610; color: #fff; }

        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(15,23,42,.06); margin-bottom: 14px; }
        .card-title { font-size: 1.02rem; font-weight: 800; color: #0f172a; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .field { margin-bottom: 8px; }
        .field.full { grid-column: 1 / -1; }
        .field label { display: block; font-size: .76rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select, .field textarea { width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .86rem; }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: #5c1610; box-shadow: 0 0 0 2px #fdf6ec; }

        .preview-box { background: #fdf6ec; border: 1px dashed #c98e27; border-radius: 8px; padding: 12px 16px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        .preview-val { font-size: 1.15rem; font-weight: 800; color: #5c1610; font-family: ui-monospace, monospace; }
        .btn-primary { background: #5c1610; color: #fff; border: 0; padding: 9px 16px; border-radius: 7px; font-size: .85rem; font-weight: 700; cursor: pointer; }
        .btn-primary:hover { background: #7a1f17; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 9px 11px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }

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
                <h1>Settings</h1>
                <p>Manage bill numbering formats, invoice notes, and bank accounts for {{ $activeCo->name }}.</p>
            </div>

            <div class="tabs">
                <button type="button" class="tab-btn active" onclick="switchTab('sales', this)">Sales Bill Format</button>
                <button type="button" class="tab-btn" onclick="switchTab('purchase', this)">Purchase Bill Format</button>
                <button type="button" class="tab-btn" onclick="switchTab('banks', this)">Bank Accounts ({{ $banks->count() }})</button>
            </div>

            <form method="POST" action="{{ route('settings.sales-bill.update') }}" data-api>
                @csrf
                <div id="tab-sales" class="tab-panel">
                    <div class="card">
                        <div class="card-title">Sales Bill Numbering &amp; Invoice Details</div>
                        <div class="preview-box">
                            <span style="font-size:.82rem;color:#5c1610;font-weight:600;">Sales Invoice Preview:</span>
                            <span id="billPreview" class="preview-val">{{ $activeCo->formatBillNo(1, $activeFy?->code) }}</span>
                        </div>
                        <div class="form-grid">
                            <div class="field">
                                <label for="bill_prefix">Invoice Prefix *</label>
                                <input id="bill_prefix" name="bill_prefix" type="text" value="{{ $activeCo->bill_prefix ?? 'SAL' }}" required oninput="updatePreview()">
                            </div>
                            <div class="field">
                                <label for="bill_padding">Number Padding (Digits) *</label>
                                <input id="bill_padding" name="bill_padding" type="number" min="1" max="8" value="{{ $activeCo->bill_padding ?? 4 }}" required oninput="updatePreview()">
                            </div>
                            <div class="field full">
                                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-size:.84rem;color:#0f172a;">
                                    <input id="bill_include_fy" name="bill_include_fy" type="checkbox" value="1" {{ $activeCo->bill_include_fy ? 'checked' : '' }} onchange="updatePreview()" style="width:auto;">
                                    Include Financial Year in Sales Invoice Number (e.g. {{ $activeCo->bill_prefix ?? 'SAL' }}/{{ $activeFy?->code ?? '2026-27' }}/0001)
                                </label>
                            </div>
                            <div class="field full">
                                <label for="bill_terms">Default Terms &amp; Conditions</label>
                                <textarea id="bill_terms" name="bill_terms" rows="3" placeholder="e.g. Goods once sold will not be taken back.">{{ $activeCo->bill_terms }}</textarea>
                            </div>
                            <div class="field full">
                                <label for="bill_footer_note">Invoice Footer Note</label>
                                <input id="bill_footer_note" name="bill_footer_note" type="text" value="{{ $activeCo->bill_footer_note }}" placeholder="e.g. Thank you for your business!">
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <button type="submit" class="btn-primary">Save Sales Bill Settings</button>
                        </div>
                    </div>
                </div>

                <div id="tab-purchase" class="tab-panel" style="display:none;">
                    <div class="card">
                        <div class="card-title">Purchase Bill Numbering</div>
                        <div class="preview-box">
                            <span style="font-size:.82rem;color:#5c1610;font-weight:600;">Purchase Bill Preview:</span>
                            <span id="purPreview" class="preview-val">{{ $activeCo->formatPurchaseBillNo(1, $activeFy?->code) }}</span>
                        </div>
                        <div class="form-grid">
                            <div class="field">
                                <label for="pur_prefix">Purchase Prefix *</label>
                                <input id="pur_prefix" name="pur_prefix" type="text" value="{{ $activeCo->pur_prefix ?? 'PUR' }}" required oninput="updatePreview()">
                            </div>
                            <div class="field">
                                <label for="pur_padding">Purchase Padding (Digits) *</label>
                                <input id="pur_padding" name="pur_padding" type="number" min="1" max="8" value="{{ $activeCo->pur_padding ?? 4 }}" required oninput="updatePreview()">
                            </div>
                            <div class="field full">
                                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-size:.84rem;color:#0f172a;">
                                    <input id="pur_include_fy" name="pur_include_fy" type="checkbox" value="1" {{ $activeCo->pur_include_fy ? 'checked' : '' }} onchange="updatePreview()" style="width:auto;">
                                    Include Financial Year in Purchase Bill Number (e.g. {{ $activeCo->pur_prefix ?? 'PUR' }}/{{ $activeFy?->code ?? '2026-27' }}/0001)
                                </label>
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <button type="submit" class="btn-primary">Save Purchase Bill Settings</button>
                        </div>
                    </div>
                </div>
            </form>

            <div id="tab-banks" class="tab-panel" style="display:none;">
                <div class="card">
                    <div class="card-title">Add Bank Account</div>
                    <form method="POST" action="/api/heads" data-api>
                        @csrf
                        <input type="hidden" name="group" value="Bank">
                        <div class="form-grid" style="grid-template-columns:2fr 1fr 1fr;align-items:end;">
                            <div class="field" style="margin-bottom:0;">
                                <label for="bk_name">Bank / Account Name *</label>
                                <input id="bk_name" name="name" type="text" placeholder="e.g. HDFC Current Account" required>
                            </div>
                            <div class="field" style="margin-bottom:0;">
                                <label for="bk_open">Opening Balance</label>
                                <input id="bk_open" name="opening_balance" type="number" step="0.01" min="0" value="0">
                            </div>
                            <div class="field" style="margin-bottom:0;">
                                <label for="bk_type">Dr / Cr</label>
                                <select id="bk_type" name="opening_type">
                                    <option value="Dr">Dr</option>
                                    <option value="Cr">Cr</option>
                                </select>
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <button type="submit" class="btn-primary">+ Add Bank Account</button>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-title">Registered Bank Accounts</div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Bank Name</th>
                                    <th style="text-align:right;">Opening Bal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($banks as $bk)
                                    <tr>
                                        <td><strong>{{ $bk->code }}</strong></td>
                                        <td>{{ $bk->name }}</td>
                                        <td style="text-align:right;">{{ number_format((float)$bk->opening_balance, 2) }} {{ $bk->opening_type }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('heads.destroy', $bk->id) }}" onsubmit="return confirm('Delete this bank account?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.75rem;font-weight:600;cursor:pointer;">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" style="padding:18px;text-align:center;color:#64748b;">No bank accounts added yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<script>
const FY_CODE = @json($activeFy?->code ?? '2026-27');
function switchTab(name, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    const panel = document.getElementById('tab-' + name);
    if (panel) panel.style.display = 'block';
    if (btn) btn.classList.add('active');
    const url = new URL(window.location.href);
    url.searchParams.set('tab', name);
    history.replaceState(null, '', url.toString());
}
document.addEventListener('DOMContentLoaded', () => {
    const tab = new URLSearchParams(window.location.search).get('tab');
    if (tab && ['sales', 'purchase', 'banks'].includes(tab)) {
        const btn = document.querySelector(`.tab-btn[onclick*="'${tab}'"]`);
        switchTab(tab, btn);
    }
});
function updatePreview() {
    const prefix = (document.getElementById('bill_prefix').value || 'SAL').toUpperCase().trim();
    const pad = Math.max(1, Math.min(8, parseInt(document.getElementById('bill_padding').value, 10) || 4));
    const incFy = document.getElementById('bill_include_fy').checked;
    const num = '1'.padStart(pad, '0');
    document.getElementById('billPreview').textContent = incFy ? `${prefix}/${FY_CODE}/${num}` : `${prefix}${num}`;

    const pPrefix = (document.getElementById('pur_prefix').value || 'PUR').toUpperCase().trim();
    const pPad = Math.max(1, Math.min(8, parseInt(document.getElementById('pur_padding').value, 10) || 4));
    const pIncFy = document.getElementById('pur_include_fy').checked;
    const pNum = '1'.padStart(pPad, '0');
    document.getElementById('purPreview').textContent = pIncFy ? `${pPrefix}/${FY_CODE}/${pNum}` : `${pPrefix}${pNum}`;
}
</script>
</body>
</html>
