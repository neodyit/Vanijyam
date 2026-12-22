<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Stock Checker'])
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
        .filter-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 10px; align-items: end; }
        .field label { display: block; font-size: .75rem; font-weight: 600; color: #475569; margin-bottom: 4px; }
        .field input, .field select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: .85rem; }
        .btn-primary { background: #0f5132; color: #fff; border: 0; padding: 8px 14px; border-radius: 7px; font-size: .84rem; font-weight: 700; cursor: pointer; }
        .btn-outline { background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 7px; font-size: .82rem; font-weight: 600; text-decoration: none; }

        .table-wrap { overflow-x: auto; border: 1px solid #cbd5e1; border-radius: 7px; }
        table { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        th { background: #f8fafc; font-weight: 700; color: #334155; font-size: .72rem; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: .7rem; font-weight: 700; }
        .badge-green { background: #d1fae5; color: #059669; }
        .badge-red { background: #fee2e2; color: #dc2626; }

        @media (max-width: 1024px) { .filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .filter-grid { grid-template-columns: 1fr; } .wrap { padding: 12px; } }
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
                    <h1>Stock Checker</h1>
                    <p>Check real-time product &amp; raw material stock across warehouses.</p>
                </div>
                <a href="{{ route('stock.transfer') }}" class="btn-outline">Go to Stock Transfer &rarr;</a>
            </div>

            <div class="card">
                <form method="GET" action="{{ route('stock.checker') }}" class="filter-grid">
                    <div class="field">
                        <label for="sc_search">Search Product / Code</label>
                        <input id="sc_search" name="search" type="text" value="{{ request('search') }}" placeholder="Name or Code...">
                    </div>
                    <div class="field">
                        <label for="sc_cat">Category</label>
                        <select id="sc_cat" name="category">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="sc_unit">Unit</label>
                        <select id="sc_unit" name="unit_id">
                            <option value="">All Units</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->id }}" {{ (string) request('unit_id') === (string) $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="sc_gd">Warehouse</label>
                        <select id="sc_gd" name="godown_id">
                            <option value="">All Warehouses</option>
                            @foreach ($godowns as $g)
                                <option value="{{ $g->id }}" {{ (string) request('godown_id') === (string) $g->id ? 'selected' : '' }}>{{ $g->name }} ({{ $g->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="submit" class="btn-primary">Filter</button>
                        <a href="{{ route('stock.checker') }}" class="btn-outline">Reset</a>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Warehouse</th>
                                <th class="num">Available Stock</th>
                                <th>Unit</th>
                                <th>Stock Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $p)
                                <tr>
                                    <td><strong>{{ $p->code }}</strong></td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->category ?? '-' }}</td>
                                    <td>{{ $p->openingGodown ? $p->openingGodown->name : '-' }}</td>
                                    <td class="num"><strong>{{ number_format((float)$p->opening_stock, 3) }}</strong></td>
                                    <td>{{ $p->unit }}</td>
                                    <td>
                                        @if ((float)$p->opening_stock <= 0)
                                            <span class="badge badge-red">Out of Stock</span>
                                        @else
                                            <span class="badge badge-green">In Stock</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" style="text-align:center;color:#64748b;padding:18px;">No stock items found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pager">{{ $products->links() }}</div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>
</body>
</html>
