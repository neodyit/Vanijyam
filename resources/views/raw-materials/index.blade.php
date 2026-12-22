<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Raw Materials'])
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
        .field input:focus, .field select:focus { outline: none; border-color: #0f5132; box-shadow: 0 0 0 2px #d1e7dd; }
        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-primary:hover { background: #146c43; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 6px 11px; border-radius: 7px; font-size: .78rem; font-weight: 600; text-decoration: none; }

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
                    <h1>Raw Materials</h1>
                    <p>Add raw materials and warehouse stock used in manufacturing.</p>
                </div>
                <a href="{{ route('production.index') }}" class="btn-outline">Go to Production (BOM) &rarr;</a>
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

            <div class="card">
                <div class="card-title">Add Raw Material</div>
                <form method="POST" action="{{ route('raw-materials.store') }}" data-api>
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="rm_name">Raw Material Name *</label>
                            <input id="rm_name" name="name" type="text" placeholder="e.g. Iron Sheet 2mm" required>
                        </div>
                        <div class="field">
                            <label for="rm_hsn">HSN Code</label>
                            <input id="rm_hsn" name="hsn_sac" type="text" placeholder="e.g. 7208">
                        </div>
                        <div class="field">
                            <label for="rm_unit">Unit *</label>
                            <select id="rm_unit" name="unit" required>
                                @foreach (['KG','gms','Pcs','No','Meter','Ltr','ML','Box','Bag','Bundle','Set','Ton','Quintal'] as $u)
                                    <option value="{{ $u }}">{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="rm_rate">Purchase Rate *</label>
                            <input id="rm_rate" name="purchase_rate" type="number" step="0.01" min="0" value="0" required>
                        </div>
                        <div class="field">
                            <label for="rm_stock">Opening Stock *</label>
                            <input id="rm_stock" name="opening_stock" type="number" step="0.001" min="0" value="0" required>
                        </div>
                        <div class="field">
                            <label for="rm_gd">Warehouse *</label>
                            <select id="rm_gd" name="opening_godown_id" required>
                                <option value="">-- Select Warehouse --</option>
                                @foreach ($godowns as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="margin-top:10px;">
                        <button type="submit" class="btn-primary">+ Add Raw Material</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Raw Materials Stock ({{ $rawMaterials->total() }})</div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Raw Material</th>
                                <th>HSN</th>
                                <th>Unit</th>
                                <th class="num">Purchase Rate</th>
                                <th class="num">Available Stock</th>
                                <th>Warehouse</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rawMaterials as $rm)
                                <tr>
                                    <td><strong>{{ $rm->code }}</strong></td>
                                    <td>{{ $rm->name }}</td>
                                    <td>{{ $rm->hsn_sac ?? '-' }}</td>
                                    <td>{{ $rm->unit }}</td>
                                    <td class="num">{{ number_format((float)$rm->purchase_rate, 2) }}</td>
                                    <td class="num"><strong>{{ number_format((float)$rm->opening_stock, 3) }}</strong></td>
                                    <td>{{ $rm->openingGodown ? $rm->openingGodown->name : '-' }}</td>
                                    <td>{{ $rm->status }}</td>
                                    <td>
                                        <div style="display:flex;gap:6px;align-items:center;">
                                            <button type="button"
                                                onclick="openEditRm({{ $rm->id }}, @js($rm->name), @js($rm->hsn_sac ?? ''), @js($rm->unit), {{ (float)$rm->purchase_rate }}, {{ (float)$rm->opening_stock }}, @js($rm->opening_godown_id ?? ''), @js($rm->status))"
                                                style="background:#fff;border:1px solid #cbd5e1;color:#0f172a;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('raw-materials.destroy', $rm->id) }}" onsubmit="return confirm('Delete this raw material?');">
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
                                <tr><td colspan="9" style="text-align:center;color:#64748b;padding:18px;">No raw materials added yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $rawMaterials->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<div id="editRmModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:70;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this)closeEditRm()">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:560px;max-height:92vh;overflow-y:auto;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="font-size:1.02rem;">Edit Raw Material</strong>
            <button type="button" onclick="closeEditRm()" style="background:none;border:0;font-size:1.2rem;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <form id="editRmForm" method="POST" action="" data-api>
            @csrf
            @method('PUT')
            <div class="form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
                <div class="field">
                    <label for="erm_name">Raw Material Name *</label>
                    <input id="erm_name" name="name" type="text" required>
                </div>
                <div class="field">
                    <label for="erm_hsn">HSN Code</label>
                    <input id="erm_hsn" name="hsn_sac" type="text">
                </div>
                <div class="field">
                    <label for="erm_unit">Unit *</label>
                    <select id="erm_unit" name="unit" required>
                        @foreach (['KG','gms','Pcs','No','Meter','Ltr','ML','Box','Bag','Bundle','Set','Ton','Quintal'] as $u)
                            <option value="{{ $u }}">{{ $u }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="erm_rate">Purchase Rate *</label>
                    <input id="erm_rate" name="purchase_rate" type="number" step="0.01" min="0" required>
                </div>
                <div class="field">
                    <label for="erm_stock">Available Stock *</label>
                    <input id="erm_stock" name="opening_stock" type="number" step="0.001" min="0" required>
                </div>
                <div class="field">
                    <label for="erm_gd">Warehouse *</label>
                    <select id="erm_gd" name="opening_godown_id" required>
                        @foreach ($godowns as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="erm_status">Status *</label>
                    <select id="erm_status" name="status" required>
                        <option value="Active">Active</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:14px;">
                <button type="button" onclick="closeEditRm()" style="background:#fff;border:1px solid #cbd5e1;padding:8px 14px;border-radius:7px;font-weight:600;cursor:pointer;">Cancel</button>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditRm(id, name, hsn, unit, rate, stock, gdId, status) {
    document.getElementById('editRmForm').action = '/raw-materials/' + id;
    document.getElementById('erm_name').value = name;
    document.getElementById('erm_hsn').value = hsn;
    document.getElementById('erm_unit').value = unit;
    document.getElementById('erm_rate').value = rate;
    document.getElementById('erm_stock').value = stock;
    document.getElementById('erm_gd').value = gdId;
    document.getElementById('erm_status').value = status;
    document.getElementById('editRmModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeEditRm() {
    document.getElementById('editRmModal').style.display = 'none';
    document.body.style.overflow = '';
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
