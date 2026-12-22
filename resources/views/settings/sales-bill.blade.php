<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Sales Bill Format Settings'])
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

        .wrap { max-width: 960px; width: 100%; margin: 0 auto; padding: 18px; }
        .page-head { margin-bottom: 14px; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; }
        .page-head p { font-size: .82rem; color: #64748b; }

        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 18px; box-shadow: 0 1px 3px rgba(15,23,42,.06); margin-bottom: 14px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .field { margin-bottom: 8px; }
        .field.full { grid-column: 1 / -1; }
        .field label { display: block; font-size: .76rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select, .field textarea { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .86rem; }
        .preview-box { background: #f8fafc; border: 1px dashed #94a3b8; border-radius: 8px; padding: 12px 16px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; }
        .preview-val { font-size: 1.15rem; font-weight: 800; color: #0f5132; font-family: ui-monospace, monospace; }
        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 16px; border-radius: 7px; font-size: .85rem; font-weight: 700; cursor: pointer; }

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
                <h1>Sales Bill Format Settings</h1>
                <p>Configure invoice numbering, prefix, zero-padding, and footer notes for {{ $activeCo->name }}.</p>
            </div>

            <div class="card">
                <div class="preview-box">
                    <span style="font-size:.82rem;color:#475569;font-weight:600;">Live Invoice Number Preview:</span>
                    <span id="billPreview" class="preview-val">{{ $activeCo->formatBillNo(1, $activeFy?->code) }}</span>
                </div>

                <form method="POST" action="{{ route('settings.sales-bill.update') }}" data-api>
                    @csrf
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
                                Include Financial Year in Invoice Number (e.g. {{ $activeCo->bill_prefix ?? 'SAL' }}/{{ $activeFy?->code ?? '2026-27' }}/0001)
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

                    <hr style="border:0;border-top:1px solid #e2e8f0;margin:16px 0;">
                    <div class="preview-box">
                        <span style="font-size:.82rem;color:#475569;font-weight:600;">Purchase Bill Number Preview:</span>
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
                    <div style="margin-top:10px;">
                        <button type="submit" class="btn-primary">Save Format Settings</button>
                    </div>
                </form>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<script>
const FY_CODE = @json($activeFy?->code ?? '2026-27');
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
