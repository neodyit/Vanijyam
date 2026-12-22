<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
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
            return redirect()->route('dashboard')->withErrors(['company' => 'Raw Materials are only available for Manufacturing companies.']);
        }
        $activeCoId = $activeCo->id;

        $rawMaterials = Product::with('openingGodown')
            ->where('company_id', $activeCoId)
            ->where('category', 'Raw Material')
            ->latest()
            ->paginate(15);

        $godowns = Godown::where('company_id', $activeCoId)
            ->where('status', 'Active')
            ->get();

        return view('raw-materials.index', compact('rawMaterials', 'godowns'));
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
            return redirect()->route('dashboard')->withErrors(['company' => 'Raw Materials are only available for Manufacturing companies.']);
        }
        $activeCoId = $activeCo->id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'hsn_sac' => ['nullable', 'string', 'max:20'],
            'unit' => ['required', 'string', 'max:20'],
            'purchase_rate' => ['required', 'numeric', 'min:0'],
            'opening_stock' => ['required', 'numeric', 'min:0'],
            'opening_godown_id' => ['required', 'exists:godowns,id'],
        ]);

        $nextNum = Product::count() + 1;
        $data['company_id'] = $activeCoId;
        $data['code'] = 'RM' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $data['category'] = 'Raw Material';
        $data['gst_rate'] = 0;
        $data['sale_rate'] = 0;
        $data['min_stock'] = 0;
        $data['status'] = 'Active';

        Product::create($data);

        return redirect()->route('raw-materials.index')->with('success', 'Raw Material added successfully.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'hsn_sac' => ['nullable', 'string', 'max:20'],
            'unit' => ['required', 'string', 'max:20'],
            'purchase_rate' => ['required', 'numeric', 'min:0'],
            'opening_stock' => ['required', 'numeric', 'min:0'],
            'opening_godown_id' => ['required', 'exists:godowns,id'],
            'status' => ['required', 'in:Active,Closed'],
        ]);

        $product->update($data);

        return redirect()->route('raw-materials.index')->with('success', 'Raw Material updated successfully.');
    }

    public function destroy(Product $product)
    {
        if (\App\Models\ProductionItem::where('raw_material_id', $product->id)->exists()) {
            return back()->withErrors(['delete' => 'Cannot delete raw material because it is used in production runs.']);
        }

        $product->delete();

        return redirect()->route('raw-materials.index')->with('success', 'Raw Material deleted.');
    }
}
