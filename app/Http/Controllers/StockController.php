<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    private function activeCompanyId(): ?int
    {
        return session('active_company_id') ?? Company::where('status', 'Active')->value('id');
    }

    public function checker(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $query = Product::with('openingGodown')
            ->where('company_id', $activeCoId)
            ->where('category', '!=', 'Services');

        if ($request->filled('unit_id')) {
            $query->whereHas('openingGodown', fn ($q) => $q->where('unit_id', $request->unit_id));
        }
        if ($request->filled('godown_id')) {
            $query->where('opening_godown_id', $request->godown_id);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $s = '%' . trim($request->search) . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $s)->orWhere('code', 'like', $s));
        }

        $products = $query->orderBy('name')->paginate(15)->withQueryString();
        $godowns = Godown::where('company_id', $activeCoId)->where('status', 'Active')->get();
        $units = Unit::where('company_id', $activeCoId)->where('status', 'Active')->get();
        $categories = Product::where('company_id', $activeCoId)->distinct()->pluck('category')->filter();

        return view('stock.checker', compact('products', 'godowns', 'units', 'categories'));
    }

    public function transfers()
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $products = Product::with('openingGodown')
            ->where('company_id', $activeCoId)
            ->where('category', '!=', 'Services')
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();

        $godowns = Godown::where('company_id', $activeCoId)->where('status', 'Active')->get();
        $transfers = StockTransfer::with(['product', 'fromGodown', 'toGodown'])
            ->where('company_id', $activeCoId)
            ->latest()
            ->paginate(15);

        return view('stock.transfer', compact('products', 'godowns', 'transfers'));
    }

    public function storeTransfer(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $data = $request->validate([
            'transfer_date' => ['required', 'date'],
            'from_godown_id' => ['required', 'exists:godowns,id'],
            'to_godown_id' => ['required', 'exists:godowns,id', 'different:from_godown_id'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
        ]);

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($data, $activeCoId) {
                $nextNum = StockTransfer::count() + 1;
                foreach ($data['items'] as $row) {
                    $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                    if ((float) $product->opening_stock < (float) $row['qty']) {
                        throw new \RuntimeException("Insufficient stock for {$product->name} (Available: {$product->opening_stock} {$product->unit}).");
                    }

                    StockTransfer::create([
                        'company_id' => $activeCoId,
                        'transfer_no' => 'TRF' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT),
                        'transfer_date' => $data['transfer_date'],
                        'product_id' => $product->id,
                        'from_godown_id' => $data['from_godown_id'],
                        'to_godown_id' => $data['to_godown_id'],
                        'qty' => $row['qty'],
                        'notes' => $data['notes'] ?? null,
                        'created_by' => Auth::id(),
                    ]);

                    $product->update(['opening_godown_id' => $data['to_godown_id']]);
                    $nextNum++;
                }
            });
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->withErrors(['qty' => $e->getMessage()])->withInput();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Stock transfer recorded successfully.'], 201);
        }

        return redirect()->route('stock.transfer')->with('success', 'Stock transfer recorded successfully.');
    }
}
