<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Production (BOM)'])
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
        .field input:focus, .field select:focus { outline: none; border-color: #0f5132; box-shadow: 0 0 0 2px #d1e7dd; }

        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-primary:hover { background: #146c43; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 6px 11px; border-radius: 7px; font-size: .78rem; font-weight: 600; cursor: pointer; text-decoration: none; }

        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        .alert-err { background: #fee2e2; color: #b91c1c; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; background: #fee2e2; color: #b91c1c; margin-right: 4px; }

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
                    <h1>Production (BOM)</h1>
                    <p>Manufacture finished goods by consuming raw materials from warehouses.</p>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" onclick="openBomModal()" class="btn-primary">+ Setup BOM Recipe</button>
                    <a href="{{ route('raw-materials.index') }}" class="btn-outline">+ Add Raw Material</a>
                </div>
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
                <div class="card-title">New Production Run</div>
                <form id="prodRunForm" method="POST" action="{{ route('production.store') }}" onsubmit="submitProductionApi(event, this)">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="prod_date">Production Date *</label>
                            <input id="prod_date" name="production_date" type="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field">
                            <label for="fin_prod">Finished Product *</label>
                            <select id="fin_prod" name="finished_product_id" required onchange="applyBom()">
                                <option value="">-- Select Finished Product --</option>
                                @foreach ($finishedProducts as $fp)
                                    <option value="{{ $fp->id }}">{{ $fp->name }} ({{ $fp->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="out_gd">Output Warehouse *</label>
                            <select id="out_gd" name="output_godown_id" required>
                                <option value="">-- Select Warehouse --</option>
                                @foreach ($godowns as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="out_qty">Output Quantity *</label>
                            <input id="out_qty" name="output_qty" type="number" step="0.001" min="0.001" placeholder="e.g. 10" required oninput="applyBom()">
                        </div>
                    </div>

                    <div style="margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:.85rem;">Raw Materials Consumed</strong>
                        <button type="button" onclick="addRawRow()" class="btn-outline">+ Add Raw Material</button>
                    </div>

                    <div class="table-wrap" style="margin-bottom:12px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Raw Material *</th>
                                    <th>Warehouse *</th>
                                    <th>Qty Used *</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="rawRows">
                                <tr>
                                    <td>
                                        <select name="items[0][raw_material_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Raw Material --</option>
                                            @foreach ($rawMaterials as $rm)
                                                <option value="{{ $rm->id }}">{{ $rm->name }} (Avail: {{ number_format((float)$rm->opening_stock, 2) }} {{ $rm->unit }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="items[0][godown_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                            <option value="">-- Select Warehouse --</option>
                                            @foreach ($godowns as $g)
                                                <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input name="items[0][qty_used]" type="number" step="0.001" min="0.001" required style="width:120px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                    </td>
                                    <td>-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn-primary">Complete Production &amp; Deduct Stock</button>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Saved BOM Recipes ({{ $boms->count() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Finished Product</th>
                                <th>Base Qty</th>
                                <th>Raw Materials Required</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($boms as $bom)
                                <tr>
                                    <td><strong>{{ $bom->finishedProduct->name ?? '-' }}</strong></td>
                                    <td>{{ number_format((float)$bom->base_qty, 3) }} {{ $bom->finishedProduct->unit ?? '' }}</td>
                                    <td>
                                        @foreach ($bom->items as $bi)
                                            <span class="badge" style="background:#dbeafe;color:#1e40af;">{{ number_format((float)$bi->qty_per_base, 3) }} {{ $bi->rawMaterial->unit ?? '' }} {{ $bi->rawMaterial->name ?? '' }} ({{ $bi->godown->name ?? '' }})</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <button type="button" onclick="editBom({{ $bom->finished_product_id }})" style="background:#fff;border:1px solid #cbd5e1;color:#0f172a;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">Edit</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" style="text-align:center;color:#64748b;padding:18px;">No BOM recipes created yet. Click "+ Setup BOM Recipe" above.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $productions->links() }}</div>
            </div>

            <div class="card">
                <div class="card-title">Production History ({{ $productions->total() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Prod No</th>
                                <th>Date</th>
                                <th>Finished Product</th>
                                <th>Output Qty</th>
                                <th>Output Warehouse</th>
                                <th>Raw Materials Deducted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($productions as $pr)
                                <tr>
                                    <td><strong>{{ $pr->production_no }}</strong></td>
                                    <td>{{ $pr->production_date->format('d M Y') }}</td>
                                    <td>{{ $pr->finishedProduct->name ?? '-' }}</td>
                                    <td><strong>+{{ number_format((float)$pr->output_qty, 3) }} {{ $pr->finishedProduct->unit ?? '' }}</strong></td>
                                    <td>{{ $pr->outputGodown->name ?? '-' }}</td>
                                    <td>
                                        @foreach ($pr->items as $it)
                                            <span class="badge">-{{ number_format((float)$it->qty_used, 3) }} {{ $it->rawMaterial->unit ?? '' }} {{ $it->rawMaterial->name ?? '' }} ({{ $it->godown->name ?? '' }})</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:6px;align-items:center;">
                                            <button type="button"
                                                onclick="openEditProd({{ $pr->id }}, @js($pr->production_date->format('Y-m-d')), {{ $pr->output_godown_id }}, {{ (float)$pr->output_qty }}, @js($pr->notes ?? ''))"
                                                style="background:#fff;border:1px solid #cbd5e1;color:#0f172a;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('production.destroy', $pr->id) }}" onsubmit="return confirm('Delete this production run and restore raw material stock?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">No production runs recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $productions->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<div id="bomModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:70;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this)closeBomModal()">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:720px;max-height:92vh;overflow-y:auto;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="font-size:1.02rem;">Setup BOM Recipe (Raw Materials per Finished Good)</strong>
            <button type="button" onclick="closeBomModal()" style="background:none;border:0;font-size:1.2rem;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <form method="POST" action="{{ route('production.bom.store') }}">
            @csrf
            <div class="form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
                <div class="field">
                    <label for="bom_fin">Finished Product *</label>
                    <select id="bom_fin" name="finished_product_id" required>
                        <option value="">-- Select Finished Product --</option>
                        @foreach ($finishedProducts as $fp)
                            <option value="{{ $fp->id }}">{{ $fp->name }} ({{ $fp->unit }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="bom_base">Base Output Qty (e.g. 1) *</label>
                    <input id="bom_base" name="base_qty" type="number" step="0.001" min="0.001" value="1" required>
                </div>
            </div>
            <div style="margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;">
                <strong style="font-size:.82rem;">Required Raw Materials</strong>
                <button type="button" onclick="addBomRow()" class="btn-outline">+ Add Material</button>
            </div>
            <div class="table-wrap" style="margin-bottom:12px;">
                <table>
                    <thead>
                        <tr>
                            <th>Raw Material *</th>
                            <th>Default Warehouse *</th>
                            <th>Qty Required *</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="bomRows">
                        <tr>
                            <td>
                                <select name="items[0][raw_material_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                    <option value="">-- Select Raw Material --</option>
                                    @foreach ($rawMaterials as $rm)
                                        <option value="{{ $rm->id }}">{{ $rm->name }} ({{ $rm->unit }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="items[0][godown_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                                    <option value="">-- Select Warehouse --</option>
                                    @foreach ($godowns as $g)
                                        <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input name="items[0][qty_per_base]" type="number" step="0.001" min="0.001" required style="width:120px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                            </td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" onclick="closeBomModal()" class="btn-outline">Cancel</button>
                <button type="submit" class="btn-primary">Save BOM Recipe</button>
            </div>
        </form>
    </div>
</div>

<div id="editProdModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:70;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this)closeEditProd()">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:460px;max-height:92vh;overflow-y:auto;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="font-size:1.02rem;">Edit Production Run</strong>
            <button type="button" onclick="closeEditProd()" style="background:none;border:0;font-size:1.2rem;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <form id="editProdForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="field" style="margin-bottom:10px;">
                <label for="epr_date">Production Date *</label>
                <input id="epr_date" name="production_date" type="date" required>
            </div>
            <div class="field" style="margin-bottom:10px;">
                <label for="epr_gd">Output Warehouse *</label>
                <select id="epr_gd" name="output_godown_id" required>
                    @foreach ($godowns as $g)
                        <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin-bottom:10px;">
                <label for="epr_qty">Output Quantity *</label>
                <input id="epr_qty" name="output_qty" type="number" step="0.001" min="0.001" required>
            </div>
            <div class="field" style="margin-bottom:10px;">
                <label for="epr_notes">Notes</label>
                <input id="epr_notes" name="notes" type="text">
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:14px;">
                <button type="button" onclick="closeEditProd()" style="background:#fff;border:1px solid #cbd5e1;padding:8px 14px;border-radius:7px;font-weight:600;cursor:pointer;">Cancel</button>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
async function submitProductionApi(e, form) {
    e.preventDefault();
    const warn = document.getElementById('apiWarn');
    const warnText = document.getElementById('apiWarnText');
    warn.style.display = 'none';
    try {
        const res = await fetch('/api/production', {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(form)
        });
        const data = await res.json();
        if (!res.ok) {
            warnText.innerHTML = '<strong>Warning:</strong> ' + (data.message || 'Unable to save production.');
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
function openBomModal() {
    document.getElementById('bomModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function editBom(finId) {
    const bom = BOMS[finId];
    if (!bom) return;
    document.getElementById('bom_fin').value = bom.finished_product_id;
    document.getElementById('bom_base').value = parseFloat(bom.base_qty);
    const tbody = document.getElementById('bomRows');
    tbody.innerHTML = '';
    bomIdx = 0;
    (bom.items || []).forEach(item => {
        addBomRow();
        const idx = bomIdx - 1;
        tbody.querySelector(`select[name="items[${idx}][raw_material_id]"]`).value = item.raw_material_id;
        tbody.querySelector(`select[name="items[${idx}][godown_id]"]`).value = item.godown_id;
        tbody.querySelector(`input[name="items[${idx}][qty_per_base]"]`).value = parseFloat(item.qty_per_base);
    });
    openBomModal();
}
function closeBomModal() {
    document.getElementById('bomModal').style.display = 'none';
    document.body.style.overflow = '';
}
function openEditProd(id, date, gdId, qty, notes) {
    document.getElementById('editProdForm').action = '/production/' + id;
    document.getElementById('epr_date').value = date;
    document.getElementById('epr_gd').value = gdId;
    document.getElementById('epr_qty').value = qty;
    document.getElementById('epr_notes').value = notes;
    document.getElementById('editProdModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeEditProd() {
    document.getElementById('editProdModal').style.display = 'none';
    document.body.style.overflow = '';
}
let rawIdx = 1;
let bomIdx = 1;
const BOMS = @json($boms);

function applyBom() {
    const finId = document.getElementById('fin_prod').value;
    const outQty = parseFloat(document.getElementById('out_qty').value) || 0;
    const bom = BOMS[finId];
    if (!bom || !bom.items || !bom.items.length || outQty <= 0) return;

    const baseQty = parseFloat(bom.base_qty) || 1;
    const tbody = document.getElementById('rawRows');
    tbody.innerHTML = '';
    rawIdx = 0;

    bom.items.forEach(item => {
        const calcQty = ((outQty / baseQty) * parseFloat(item.qty_per_base)).toFixed(3);
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rawIdx}][raw_material_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                    @foreach ($rawMaterials as $rm)
                        <option value="{{ $rm->id }}">{{ $rm->name }} (Avail: {{ number_format((float)$rm->opening_stock, 2) }} {{ $rm->unit }})</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="items[${rawIdx}][godown_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                    @foreach ($godowns as $g)
                        <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input name="items[${rawIdx}][qty_used]" type="number" step="0.001" min="0.001" value="${calcQty}" required style="width:120px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
            </td>
            <td>
                <button type="button" onclick="this.closest('tr').remove()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button>
            </td>
        `;
        tbody.appendChild(tr);
        tr.querySelector(`select[name="items[${rawIdx}][raw_material_id]"]`).value = item.raw_material_id;
        tr.querySelector(`select[name="items[${rawIdx}][godown_id]"]`).value = item.godown_id;
        rawIdx++;
    });
}

function addBomRow() {
    const tbody = document.getElementById('bomRows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${bomIdx}][raw_material_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Raw Material --</option>
                @foreach ($rawMaterials as $rm)
                    <option value="{{ $rm->id }}">{{ $rm->name }} ({{ $rm->unit }})</option>
                @endforeach
            </select>
        </td>
        <td>
            <select name="items[${bomIdx}][godown_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Warehouse --</option>
                @foreach ($godowns as $g)
                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                @endforeach
            </select>
        </td>
        <td>
            <input name="items[${bomIdx}][qty_per_base]" type="number" step="0.001" min="0.001" required style="width:120px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
        </td>
        <td>
            <button type="button" onclick="this.closest('tr').remove()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button>
        </td>
    `;
    tbody.appendChild(tr);
    bomIdx++;
}
function addRawRow() {
    const tbody = document.getElementById('rawRows');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${rawIdx}][raw_material_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Raw Material --</option>
                @foreach ($rawMaterials as $rm)
                    <option value="{{ $rm->id }}">{{ $rm->name }} (Avail: {{ number_format((float)$rm->opening_stock, 2) }} {{ $rm->unit }})</option>
                @endforeach
            </select>
        </td>
        <td>
            <select name="items[${rawIdx}][godown_id]" required style="width:100%;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="">-- Select Warehouse --</option>
                @foreach ($godowns as $g)
                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                @endforeach
            </select>
        </td>
        <td>
            <input name="items[${rawIdx}][qty_used]" type="number" step="0.001" min="0.001" required style="width:120px;padding:6px;border:1px solid #cbd5e1;border-radius:6px;">
        </td>
        <td>
            <button type="button" onclick="this.closest('tr').remove()" style="background:#fee2e2;color:#b91c1c;border:0;padding:4px 8px;border-radius:5px;cursor:pointer;font-size:.75rem;">Remove</button>
        </td>
    `;
    tbody.appendChild(tr);
    rawIdx++;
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
