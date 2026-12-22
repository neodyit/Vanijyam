<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Organization Setup'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: #f1f5f9; color: #0f172a; font-size: 14px;
        }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 256px; background: #0f172a; color: #cbd5e1;
            display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; z-index: 40;
        }
        .sidebar-header { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; gap: 10px; }
        .brand-badge { width: 32px; height: 32px; border-radius: 8px; background: #0f5132; color: #fff; display: grid; place-items: center; font-weight: 800; }
        .brand-title { color: #fff; font-weight: 800; font-size: 1.05rem; }
        .nav-group { padding: 8px 10px 2px; }
        .nav-label { font-size: .67rem; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; padding: 5px 10px; font-weight: 700; }
        .nav-link {
            display: flex; align-items: center; gap: 8px; padding: 7px 11px; border-radius: 7px;
            color: #cbd5e1; text-decoration: none; font-size: .84rem; margin-bottom: 2px;
        }
        .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .nav-link.active { background: #0f5132; color: #fff; font-weight: 600; }

        .main-area { flex: 1; margin-left: 256px; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            background: #fff; border-bottom: 1px solid #cbd5e1; padding: 10px 18px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 30;
        }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .pill { padding: 3px 9px; border-radius: 99px; font-size: .72rem; font-weight: 700; background: #d1e7dd; color: #0f5132; text-transform: uppercase; }
        .btn-logout { background: #dc2626; color: #fff; border: 0; padding: 6px 12px; border-radius: 7px; font-size: .8rem; font-weight: 600; cursor: pointer; }

        .wrap { max-width: 1360px; width: 100%; margin: 0 auto; padding: 18px; }
        @media (max-width: 768px) { .grid-3 { grid-template-columns: 1fr; } }
        @media (max-width: 640px) {
            .grid-3 { grid-template-columns: 1fr; }
            .topbar { padding: 10px 12px; flex-wrap: wrap; }
            .wrap { padding: 12px; }
            .page-head { flex-direction: column; }
        }
        .page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .page-head h1 { font-size: 1.35rem; font-weight: 800; color: #0f172a; }
        .page-head p { font-size: .82rem; color: #64748b; margin-top: 2px; }
        .btn-close {
            background: #fff; border: 1px solid #cbd5e1; color: #0f172a; padding: 6px 12px;
            border-radius: 7px; font-size: .82rem; font-weight: 600; text-decoration: none;
        }
        .btn-close:hover { background: #f8fafc; }

        .grid-3 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.06); }
        .card-title { font-size: .98rem; font-weight: 700; margin-bottom: 12px; color: #0f172a; }

        .field { margin-bottom: 11px; }
        .field label { display: block; font-size: .76rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select {
            width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .86rem;
        }
        .field input:focus, .field select:focus { outline: none; border-color: #0f5132; box-shadow: 0 0 0 2px #d1e7dd; }

        .btn-primary {
            background: #0f5132; color: #fff; border: 0; padding: 8px 14px; border-radius: 7px;
            font-size: .84rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-primary:hover { background: #146c43; }

        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; }
        .alert-err { background: #fee2e2; color: #b91c1c; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; background: #d1fae5; color: #059669; margin-right: 4px; }

        @media (max-width: 1024px) { .grid-3 { grid-template-columns: 1fr; } }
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
            <h1>Organization Setup</h1>
            <!-- <p>Factory&rarr;Manufacturing | Store&rarr;Trading | Site/Branch&rarr;Service | Workshop&rarr;Production &amp; Commission</p> -->
        </div>
        
        @if ($companies->count() > 0)
            <a href="{{ route('dashboard') }}" class="btn-close">&times; Close / Exit</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert-ok auto-dismiss" style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Close" style="background:none;border:0;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;">&times;</button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert-err" style="display:flex;align-items:center;justify-content:space-between;gap:10px;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;">
            <span><strong>Warning:</strong> {{ $errors->first() }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Close" style="background:none;border:0;color:inherit;font-size:1.1rem;line-height:1;cursor:pointer;">&times;</button>
        </div>
    @endif

    <div class="grid-3">
        <!-- Create Company -->
        <div class="card">
            <div class="card-title">Create Company</div>
            <form method="POST" action="{{ route('company.setup.post') }}" data-api>
                @csrf
                <div class="field">
                    <label for="co_name">Company Name *</label>
                    <input id="co_name" name="name" type="text" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="co_nature">Business Nature *</label>
                    <select id="co_nature" name="nature" required>
                        <option value="Trading">Trading</option>
                        <option value="Manufacturing">Manufacturing</option>
                        <option value="Service">Service</option>
                    </select>
                </div>
                <div class="field">
                    <label for="co_gstin">GSTIN</label>
                    <input id="co_gstin" name="gstin" type="text" value="{{ old('gstin') }}">
                </div>
                <div class="field">
                    <label for="import_coa">Import Heads from Attached Chart of Accounts?</label>
                    <select id="import_coa" name="import_coa">
                        <option value="yes">Yes - Import all 116 standard accounts</option>
                        <option value="no">No - Start empty</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">+ Create Company</button>
            </form>
        </div>

        <!-- Create Unit -->
        <div class="card">
            <div class="card-title">Create Unit</div>
            <form method="POST" action="{{ route('company.unit.post') }}" data-api>
                @csrf
                <div class="field">
                    <label for="unit_co">Company *</label>
                    <select id="unit_co" name="company_id" required onchange="syncUnitType(this)">
                        <option value="">-- Select Company --</option>
                        @foreach ($companies as $c)
                            <option value="{{ $c->id }}" data-nature="{{ $c->nature }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="unit_type">Unit Type (Auto-matched)</label>
                    <select id="unit_type" name="type" required>
                        <option value="Store">Store</option>
                        <option value="Factory">Factory</option>
                        <option value="Site and Office">Site and Office</option>
                    </select>
                </div>
                <div class="field">
                    <label for="unit_name">Unit Name *</label>
                    <input id="unit_name" name="name" type="text" required>
                </div>
                <button type="submit" class="btn-primary">+ Add Unit</button>
            </form>
        </div>

        <!-- Create Warehouse (Godown) -->
        <div class="card">
            <div class="card-title">Create Warehouse</div>
            <form method="POST" action="{{ route('company.godown.post') }}" data-api>
                @csrf
                <div class="field">
                    <label for="wh_co">Company *</label>
                    <select id="wh_co" name="company_id" required onchange="filterUnitsForWarehouse(this.value)">
                        <option value="">-- Select Company --</option>
                        @foreach ($companies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="wh_unit">Unit *</label>
                    <select id="wh_unit" name="unit_id" required>
                        <option value="">-- Select Company First --</option>
                        @foreach ($companies as $c)
                            @foreach ($c->units as $u)
                                <option value="{{ $u->id }}" data-co="{{ $c->id }}">{{ $u->name }} ({{ $u->type }})</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="wh_name">Warehouse Name *</label>
                    <input id="wh_name" name="name" type="text" placeholder="e.g. Main Warehouse" required>
                </div>
                <button type="submit" class="btn-primary">+ Add Warehouse</button>
            </form>
        </div>

        <!-- Create / Begin Financial Year -->
        <div class="card">
            <div class="card-title">Create Financial Year</div>
            <form method="POST" action="{{ route('company.fy.post') }}" data-api>
                @csrf
                <div class="field">
                    <label for="fy_name">FY Name (e.g. 2027-28) *</label>
                    <input id="fy_name" name="name" type="text" value="2026-27" required>
                </div>
                <div class="field">
                    <label for="fy_start">Start Date *</label>
                    <input id="fy_start" name="start_date" type="date" value="2026-04-01" required>
                </div>
                <div class="field">
                    <label for="fy_end">End Date *</label>
                    <input id="fy_end" name="end_date" type="date" value="2027-03-31" required>
                </div>
                <button type="submit" class="btn-primary">+ Begin Financial Year</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Registered Companies &amp; Units</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>COMPANY</th>
                        <th>NATURE</th>
                        <th>UNITS (ACTIVE / CLOSED)</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $c)
                        <tr style="transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div style="width:34px;height:34px;border-radius:8px;background:#d1e7dd;color:#0f5132;display:grid;place-items:center;font-weight:800;font-size:.85rem;flex-shrink:0;">
                                        {{ strtoupper(substr($c->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:700;color:#0f172a;">{{ $c->name }} <span style="font-size:.72rem;font-weight:600;color:#64748b;background:#f1f5f9;padding:1px 6px;border-radius:4px;margin-left:4px;">{{ $c->code }}</span></div>
                                        <div style="font-size:.73rem;color:#64748b;margin-top:2px;">
                                            <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:{{ $c->status === 'Active' ? '#059669' : '#dc2626' }};margin-right:4px;"></span>{{ $c->status }}
                                            @if ($c->gstin)
                                                &middot; GSTIN: {{ $c->gstin }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="display:inline-block;padding:3px 10px;border-radius:99px;font-size:.73rem;font-weight:700;background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;">
                                    {{ $c->nature }}
                                </span>
                            </td>
                            <td>
                                @forelse ($c->units as $u)
                                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;margin-bottom:5px;">
                                        <span class="badge" style="border:1px solid #a7f3d0;">{{ $u->name }} &middot; {{ $u->type }}</span>
                                        @foreach ($u->godowns as $g)
                                            <span class="badge" style="background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe;">{{ $g->name }} ({{ $g->code }})</span>
                                        @endforeach
                                    </div>
                                @empty
                                    <span style="color:#94a3b8;font-size:.78rem;">No units yet</span>
                                @endforelse
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <button type="button"
                                        onclick="openEditCompany({{ $c->id }}, @js($c->name), @js($c->nature), @js($c->gstin ?? ''), @js($c->status), {{ ($c->units_count + $c->godowns_count + $c->products_count) > 0 ? 'true' : 'false' }})"
                                        style="background:#fff;border:1px solid #cbd5e1;color:#0f172a;padding:5px 11px;border-radius:7px;font-size:.76rem;font-weight:600;cursor:pointer;">
                                        Edit
                                    </button>
                                    <a href="{{ route('dashboard') }}" style="background:#0f5132;color:#fff;padding:5px 11px;border-radius:7px;font-size:.76rem;font-weight:600;text-decoration:none;">
                                        Dashboard &rarr;
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="color:#64748b;text-align:center;padding:20px;">No companies registered yet. Create your first company above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pager">{{ $companies->links() }}</div>
    </div>
    </div>
    @include('partials.footer')
</div>
</div>
</div>

<div id="editCompanyModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:70;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this)closeEditCompany()">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:460px;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="font-size:1.02rem;">Edit Company</strong>
            <button type="button" onclick="closeEditCompany()" style="background:none;border:0;font-size:1.2rem;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <form id="editCompanyForm" method="POST" action="" data-api>
            @csrf
            @method('PUT')
            <div class="field">
                <label for="edit_co_name">Company Name *</label>
                <input id="edit_co_name" name="name" type="text" required>
            </div>
            <div class="field">
                <label for="edit_co_nature">Business Nature *</label>
                <input type="hidden" id="edit_co_nature_hidden" name="nature" value="">
                <select id="edit_co_nature" name="nature" required>
                    <option value="Trading">Trading</option>
                    <option value="Manufacturing">Manufacturing</option>
                    <option value="Service">Service</option>
                </select>
                <small id="edit_co_nature_note" style="display:none;color:#d97706;font-size:.72rem;margin-top:3px;">
                    Nature locked: company has linked units, warehouses, or products.
                </small>
            </div>
            <div class="field">
                <label for="edit_co_gstin">GSTIN</label>
                <input id="edit_co_gstin" name="gstin" type="text">
            </div>
            <div class="field">
                <label for="edit_co_status">Status *</label>
                <select id="edit_co_status" name="status" required>
                    <option value="Active">Active</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px;">
                <button type="button" onclick="closeEditCompany()" style="background:#fff;border:1px solid #cbd5e1;padding:8px 14px;border-radius:7px;font-weight:600;cursor:pointer;">Cancel</button>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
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
function openEditCompany(id, name, nature, gstin, status, hasBoundData) {
    document.getElementById('editCompanyForm').action = '/onboarding/company/' + id;
    document.getElementById('edit_co_name').value = name;
    const natSel = document.getElementById('edit_co_nature');
    const natHidden = document.getElementById('edit_co_nature_hidden');
    const natNote = document.getElementById('edit_co_nature_note');
    natSel.value = nature;
    natHidden.value = nature;
    natSel.disabled = Boolean(hasBoundData);
    natHidden.disabled = !hasBoundData;
    natNote.style.display = hasBoundData ? 'block' : 'none';
    document.getElementById('edit_co_gstin').value = gstin;
    document.getElementById('edit_co_status').value = status;
    document.getElementById('editCompanyModal').style.display = 'flex';
}
function closeEditCompany() {
    document.getElementById('editCompanyModal').style.display = 'none';
}
function filterUnitsForWarehouse(coId) {
    const unitSel = document.getElementById('wh_unit');
    Array.from(unitSel.options).forEach(opt => {
        if (!opt.value) return;
        opt.hidden = coId ? opt.getAttribute('data-co') !== coId : false;
    });
    unitSel.value = '';
}
function syncUnitType(sel) {
    const opt = sel.options[sel.selectedIndex];
    const nature = opt ? opt.getAttribute('data-nature') : '';
    const map = {
        'Trading': 'Store',
        'Manufacturing': 'Factory',
        'Service': 'Site and Office'
    };
    const unitSel = document.getElementById('unit_type');
    const mapped = map[nature];
    unitSel.innerHTML = mapped
        ? `<option value="${mapped}" selected>${mapped}</option>`
        : '<option value="">-- Select Company First --</option>';
}
</script>
</body>
</html>
