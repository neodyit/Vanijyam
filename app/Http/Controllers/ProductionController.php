<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use App\Models\Production;
use App\Models\ProductionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductionController extends Controller
{
    public function index()
    {
        $activeCo = session('active_company_id')
            ? Company::find(session('active_company_id'))
            : Company::where('status', 'Active')->first();
        if (! $activeCo) {
            return redirect()->route('company.setup');
        }
        if ($activeCo->nature !== 'Manufacturing') {
            return redirect()->route('dashboard')->withErrors(['company' => 'Production (BOM) is only available for Manufacturing companies.']);
        }
        $activeCoId = $activeCo->id;

        $productions = Production::with(['finishedProduct', 'outputGodown', 'items.rawMaterial', 'items.godown'])
            ->where('company_id', $activeCoId)
            ->latest()
            ->paginate(15);

        $rawMaterials = Product::with('openingGodown')
            ->where('company_id', $activeCoId)
            ->where('category', 'Raw Material')
            ->where('status', 'Active')
            ->get();

        $finishedProducts = Product::where('company_id', $activeCoId)
            ->where('category', '!=', 'Raw Material')
            ->where('category', '!=', 'Services')
            ->where('status', 'Active')
            ->get();

        $godowns = Godown::where('company_id', $activeCoId)
            ->where('status', 'Active')
            ->get();

        $boms = Bom::with(['finishedProduct', 'items.rawMaterial', 'items.godown'])
            ->where('company_id', $activeCoId)
            ->get()
            ->keyBy('finished_product_id');

        return view('production.index', compact('productions', 'rawMaterials', 'finishedProducts', 'godowns', 'boms'));
    }

    public function store(Request $request)
    {
        $activeCo = session('active_company_id')
            ? Company::find(session('active_company_id'))
            : Company::where('status', 'Active')->first();
        if (! $activeCo) {
            return redirect()->route('company.setup');
        }
        if ($activeCo->nature !== 'Manufacturing') {
            return redirect()->route('dashboard')->withErrors(['company' => 'Production (BOM) is only available for Manufacturing companies.']);
        }
        $activeCoId = $activeCo->id;

        $data = $request->validate([
            'production_date' => ['required', 'date'],
            'finished_product_id' => ['required', 'exists:products,id'],
            'output_godown_id' => ['required', 'exists:godowns,id'],
            'output_qty' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.raw_material_id' => ['required', 'exists:products,id'],
            'items.*.godown_id' => ['required', 'exists:godowns,id'],
            'items.*.qty_used' => ['required', 'numeric', 'gt:0'],
        ]);

        try {
            DB::transaction(function () use ($data, $activeCoId) {
                $nextNum = Production::count() + 1;
                $prodNo = 'PROD' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);

                $production = Production::create([
                    'company_id' => $activeCoId,
                    'production_no' => $prodNo,
                    'production_date' => $data['production_date'],
                    'finished_product_id' => $data['finished_product_id'],
                    'output_godown_id' => $data['output_godown_id'],
                    'output_qty' => $data['output_qty'],
                    'notes' => $data['notes'] ?? null,
                    'status' => 'Completed',
                    'created_by' => Auth::id(),
                ]);

                foreach ($data['items'] as $row) {
                    $raw = Product::lockForUpdate()->findOrFail($row['raw_material_id']);
                    if ((float) $raw->opening_stock < (float) $row['qty_used']) {
                        throw new \RuntimeException("Insufficient stock for {$raw->name} (Available: {$raw->opening_stock} {$raw->unit}).");
                    }

                    $raw->decrement('opening_stock', (float) $row['qty_used']);

                    ProductionItem::create([
                        'production_id' => $production->id,
                        'raw_material_id' => $raw->id,
                        'godown_id' => $row['godown_id'],
                        'qty_used' => $row['qty_used'],
                    ]);
                }

                $finished = Product::lockForUpdate()->findOrFail($data['finished_product_id']);
                $finished->increment('opening_stock', (float) $data['output_qty']);
                if (! $finished->opening_godown_id) {
                    $finished->update(['opening_godown_id' => $data['output_godown_id']]);
                }
            });
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->withErrors(['stock' => $e->getMessage()])->withInput();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Production recorded and warehouse stock updated.'], 201);
        }

        return redirect()->route('production.index')->with('success', 'Production recorded and warehouse stock updated.');
    }

    public function update(Request $request, Production $production)
    {
        $data = $request->validate([
            'production_date' => ['required', 'date'],
            'output_godown_id' => ['required', 'exists:godowns,id'],
            'output_qty' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $production) {
            $diff = (float) $data['output_qty'] - (float) $production->output_qty;
            if ($diff !== 0.0) {
                $finished = Product::lockForUpdate()->findOrFail($production->finished_product_id);
                $finished->increment('opening_stock', $diff);
            }

            $production->update($data);
        });

        return redirect()->route('production.index')->with('success', 'Production updated successfully.');
    }

    public function destroy(Production $production)
    {
        DB::transaction(function () use ($production) {
            $production->load('items');

            foreach ($production->items as $item) {
                $raw = Product::lockForUpdate()->find($item->raw_material_id);
                if ($raw) {
                    $raw->increment('opening_stock', (float) $item->qty_used);
                }
            }

            $finished = Product::lockForUpdate()->find($production->finished_product_id);
            if ($finished) {
                $newStock = max(0, (float) $finished->opening_stock - (float) $production->output_qty);
                $finished->update(['opening_stock' => $newStock]);
            }

            $production->delete();
        });

        return redirect()->route('production.index')->with('success', 'Production deleted and warehouse stock restored.');
    }

    public function storeBom(Request $request)
    {
        $activeCo = session('active_company_id')
            ? Company::find(session('active_company_id'))
            : Company::where('status', 'Active')->first();
        if (! $activeCo || $activeCo->nature !== 'Manufacturing') {
            return redirect()->route('dashboard');
        }

        $data = $request->validate([
            'finished_product_id' => ['required', 'exists:products,id'],
            'base_qty' => ['required', 'numeric', 'gt:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.raw_material_id' => ['required', 'exists:products,id'],
            'items.*.godown_id' => ['required', 'exists:godowns,id'],
            'items.*.qty_per_base' => ['required', 'numeric', 'gt:0'],
        ]);

        DB::transaction(function () use ($data, $activeCo) {
            $bom = Bom::updateOrCreate(
                ['company_id' => $activeCo->id, 'finished_product_id' => $data['finished_product_id']],
                ['base_qty' => $data['base_qty']]
            );

            $bom->items()->delete();
            foreach ($data['items'] as $row) {
                BomItem::create([
                    'bom_id' => $bom->id,
                    'raw_material_id' => $row['raw_material_id'],
                    'godown_id' => $row['godown_id'],
                    'qty_per_base' => $row['qty_per_base'],
                ]);
            }
        });

        return redirect()->route('production.index')->with('success', 'BOM recipe saved. Raw materials will auto-fill during production.');
    }
}
