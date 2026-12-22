<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $activeCo = session('active_company_id')
            ? Company::find(session('active_company_id'))
            : Company::where('status', 'Active')->first();
        if (! $activeCo) {
            return redirect()->route('company.setup');
        }
        $activeCoId = $activeCo->id;
        $categoriesByNature = [
            'Trading' => ['Trading Goods', 'Hardware', 'Packaging', 'Consumable / Spare parts'],
            'Manufacturing' => ['Raw Material', 'Finished Goods', 'Packaging', 'Consumable / Spare parts'],
            'Service' => ['Services', 'Consumable / Spare parts'],
        ];
        $categories = $categoriesByNature[$activeCo->nature] ?? $categoriesByNature['Trading'];

        $products = Product::with('openingGodown')
            ->where('company_id', $activeCoId)
            ->latest()
            ->paginate(15);

        $godowns = Godown::where('company_id', $activeCoId)
            ->where('status', 'Active')
            ->get();

        return view('products.index', compact('products', 'godowns', 'activeCoId', 'categories'));
    }

    public function store(Request $request)
    {
        $activeCoId = session('active_company_id') ?? Company::where('status', 'Active')->value('id');
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'hsn_sac' => ['nullable', 'string', 'max:20'],
            'unit' => ['required', 'string', 'max:20'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'purchase_rate' => ['required', 'numeric', 'min:0'],
            'sale_rate' => ['required', 'numeric', 'min:0'],
            'opening_stock' => ['nullable', 'numeric', 'min:0'],
            'opening_godown_id' => [
                Rule::requiredIf(fn () => strtolower((string) $request->input('category')) !== 'services'),
                'nullable',
                'exists:godowns,id',
            ],
            'min_stock' => ['nullable', 'numeric', 'min:0'],
        ]);

        $nextNum = Product::count() + 1;
        $data['company_id'] = $activeCoId;
        $data['code'] = 'PRD' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $data['opening_stock'] = $data['opening_stock'] ?? 0;
        $data['min_stock'] = $data['min_stock'] ?? 0;
        $data['status'] = 'Active';

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'hsn_sac' => ['nullable', 'string', 'max:20'],
            'unit' => ['required', 'string', 'max:20'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'purchase_rate' => ['required', 'numeric', 'min:0'],
            'sale_rate' => ['required', 'numeric', 'min:0'],
            'opening_stock' => ['nullable', 'numeric', 'min:0'],
            'opening_godown_id' => [
                Rule::requiredIf(fn () => strtolower((string) $request->input('category')) !== 'services'),
                'nullable',
                'exists:godowns,id',
            ],
            'min_stock' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:Active,Closed'],
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if (\App\Models\Production::where('finished_product_id', $product->id)->exists()
            || \App\Models\ProductionItem::where('raw_material_id', $product->id)->exists()) {
            return back()->withErrors(['delete' => 'Cannot delete product because it is linked to production runs.']);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
