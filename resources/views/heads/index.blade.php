<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Accounts & Parties'])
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
        .form-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
        .field label { display: block; font-size: .75rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .85rem; }
        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 9px 15px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 7px; font-size: .82rem; font-weight: 600; text-decoration: none; }

        .alert-ok { background: #d1fae5; color: #065f46; padding: 9px 12px; border-radius: 7px; font-size: .82rem; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }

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
                    <h1>Accounts &amp; Parties</h1>
                    <!-- <p>Manage customers, suppliers, banks, and ledger heads.</p> -->
                </div>
            </div>

            @if (session('success'))
                <div class="alert-ok auto-dismiss">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;font-size:1.1rem;cursor:pointer;">&times;</button>
                </div>
            @endif

            <div class="card">
                <div class="card-title">Create Party / Account Head</div>
                <form method="POST" action="/api/heads" data-api>
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="hd_name">Name *</label>
                            <input id="hd_name" name="name" type="text" placeholder="Party / Customer / Supplier Name" required>
                        </div>
                        <div class="field">
                            <label for="hd_group">Group *</label>
                            <select id="hd_group" name="group" required>
                                @foreach ($groups as $g)
                                    <option value="{{ $g }}" {{ $g === 'Debtor' ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="hd_mobile">Mobile / WhatsApp No</label>
                            <input id="hd_mobile" name="mobile" type="text" placeholder="10-digit WhatsApp number">
                        </div>
                        <div class="field">
                            <label for="hd_gstin">GSTIN</label>
                            <input id="hd_gstin" name="gstin" type="text">
                        </div>
                        <div class="field">
                            <label for="hd_addr">Address</label>
                            <input id="hd_addr" name="address" type="text">
                        </div>
                        <div class="field">
                            <label for="hd_pin">Pincode</label>
                            <input id="hd_pin" name="pincode" type="text">
                        </div>
                        <div class="field">
                            <label for="hd_open">Opening Balance</label>
                            <input id="hd_open" name="opening_balance" type="number" step="0.01" min="0" value="0">
                        </div>
                        <div class="field">
                            <label for="hd_type">Dr / Cr</label>
                            <select id="hd_type" name="opening_type">
                                <option value="Dr">Dr</option>
                                <option value="Cr">Cr</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="hd_climit">Max Credit Limit (Blank = Unlimited)</label>
                            <input id="hd_climit" name="credit_limit" type="number" step="0.01" min="0" placeholder="Unlimited">
                        </div>
                        <div class="field">
                            <label for="hd_cdays">Credit Days (Blank = Unlimited)</label>
                            <input id="hd_cdays" name="credit_days" type="number" min="0" placeholder="Unlimited">
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <button type="submit" class="btn-primary">+ Create Party / Head</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <form method="GET" action="{{ route('heads.index') }}" class="form-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));align-items:end;margin-bottom:12px;">
                    <div class="field">
                        <label for="f_search">Search Name / Mobile / GSTIN</label>
                        <input id="f_search" name="search" type="text" value="{{ request('search') }}" placeholder="Search...">
                    </div>
                    <div class="field">
                        <label for="f_group">Filter by Group</label>
                        <select id="f_group" name="group">
                            <option value="">All Groups</option>
                            @foreach ($groups as $g)
                                <option value="{{ $g }}" {{ request('group') === $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="submit" class="btn-primary">Filter</button>
                        <a href="{{ route('heads.index') }}" class="btn-outline">Reset</a>
                    </div>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Group</th>
                                <th>Mobile</th>
                                <th>GSTIN</th>
                                <th class="num">Opening Bal</th>
                                <th>Credit Limit / Days</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($heads as $h)
                                <tr>
                                    <td><strong>{{ $h->code }}</strong></td>
                                    <td>{{ $h->name }}</td>
                                    <td><span class="badge">{{ $h->group }}</span></td>
                                    <td>{{ $h->mobile ?? '-' }}</td>
                                    <td>{{ $h->gstin ?? '-' }}</td>
                                    <td class="num">{{ number_format((float)$h->opening_balance, 2) }} {{ $h->opening_type }}</td>
                                    <td>
                                        {{ $h->credit_limit !== null ? number_format((float)$h->credit_limit, 2) : 'Unlimited' }}
                                        / {{ $h->credit_days !== null ? $h->credit_days . 'd' : 'Unlimited' }}
                                    </td>
                                    <td>{{ $h->status }}</td>
                                    <td>
                                        <div style="display:flex;gap:6px;align-items:center;">
                                            <button type="button"
                                                onclick="openEditHead({{ $h->id }}, @js($h->name), @js($h->group), @js($h->mobile ?? ''), @js($h->gstin ?? ''), @js($h->address ?? ''), @js($h->pincode ?? ''), {{ (float)$h->opening_balance }}, @js($h->opening_type), @js($h->credit_limit ?? ''), @js($h->credit_days ?? ''), @js($h->status))"
                                                style="background:#fff;border:1px solid #cbd5e1;color:#0f172a;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">Edit</button>
                                            <form method="POST" action="{{ route('heads.destroy', $h->id) }}" onsubmit="return confirm('Delete this account head?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;padding:4px 10px;border-radius:6px;font-size:.76rem;font-weight:600;cursor:pointer;">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" style="text-align:center;color:#64748b;padding:18px;">No parties or account heads found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $heads->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>

<div id="editHeadModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:70;align-items:center;justify-content:center;padding:16px;" onclick="if(event.target===this)closeEditHead()">
    <div style="background:#fff;border-radius:12px;width:100%;max-width:580px;max-height:92vh;overflow-y:auto;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="font-size:1.02rem;">Edit Party / Account Head</strong>
            <button type="button" onclick="closeEditHead()" style="background:none;border:0;font-size:1.2rem;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <form id="editHeadForm" method="POST" action="" data-api>
            @csrf
            @method('PUT')
            <div class="form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));">
                <div class="field"><label>Name *</label><input id="eh_name" name="name" type="text" required></div>
                <div class="field">
                    <label>Group *</label>
                    <select id="eh_group" name="group" required>
                        @foreach ($groups as $g)<option value="{{ $g }}">{{ $g }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Mobile</label><input id="eh_mobile" name="mobile" type="text"></div>
                <div class="field"><label>GSTIN</label><input id="eh_gstin" name="gstin" type="text"></div>
                <div class="field"><label>Address</label><input id="eh_addr" name="address" type="text"></div>
                <div class="field"><label>Pincode</label><input id="eh_pin" name="pincode" type="text"></div>
                <div class="field"><label>Opening Balance</label><input id="eh_open" name="opening_balance" type="number" step="0.01" min="0"></div>
                <div class="field">
                    <label>Dr / Cr</label>
                    <select id="eh_type" name="opening_type"><option value="Dr">Dr</option><option value="Cr">Cr</option></select>
                </div>
                <div class="field"><label>Max Credit Limit (Blank = Unlimited)</label><input id="eh_climit" name="credit_limit" type="number" step="0.01" min="0" placeholder="Unlimited"></div>
                <div class="field"><label>Credit Days (Blank = Unlimited)</label><input id="eh_cdays" name="credit_days" type="number" min="0" placeholder="Unlimited"></div>
                <div class="field">
                    <label>Status *</label>
                    <select id="eh_status" name="status" required><option value="Active">Active</option><option value="Closed">Closed</option></select>
                </div>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:14px;">
                <button type="button" onclick="closeEditHead()" class="btn-outline">Cancel</button>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditHead(id, name, group, mobile, gstin, addr, pin, open, type, climit, cdays, status) {
    document.getElementById('editHeadForm').action = '/api/heads/' + id;
    document.getElementById('eh_name').value = name;
    document.getElementById('eh_group').value = group;
    document.getElementById('eh_mobile').value = mobile;
    document.getElementById('eh_gstin').value = gstin;
    document.getElementById('eh_addr').value = addr;
    document.getElementById('eh_pin').value = pin;
    document.getElementById('eh_open').value = open;
    document.getElementById('eh_type').value = type;
    document.getElementById('eh_climit').value = climit;
    document.getElementById('eh_cdays').value = cdays;
    document.getElementById('eh_status').value = status;
    document.getElementById('editHeadModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeEditHead() {
    document.getElementById('editHeadModal').style.display = 'none';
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
