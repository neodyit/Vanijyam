<?php

namespace App\Http\Controllers;

use App\Models\AccountHead;
use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use App\Models\ReturnEntry;
use App\Models\ReturnItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    private function activeCompanyId(): ?int
    {
        return session('active_company_id') ?? Company::where('status', 'Active')->value('id');
    }

    public function index()
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $returns = ReturnEntry::with(['items.product', 'items.godown'])
            ->where('company_id', $activeCoId)
            ->latest()
            ->paginate(15);

        $products = Product::with('openingGodown')
            ->where('company_id', $activeCoId)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();

        $godowns = Godown::where('company_id', $activeCoId)
            ->where('status', 'Active')
            ->get();

        $parties = AccountHead::where('company_id', $activeCoId)
            ->whereIn('group', ['Debtor', 'Creditor'])
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name', 'group']);

        return view('returns.index', compact('returns', 'products', 'godowns', 'parties'));
    }

    public function store(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $request->merge([
            'items' => array_values(array_filter(
                (array) $request->input('items', []),
                fn ($row) => ! empty($row['product_id'])
            )),
        ]);

        $data = $request->validate([
            'type' => ['required', 'in:sale_return,purchase_return'],
            'return_date' => ['required', 'date'],
            'party_name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.godown_id' => ['nullable', 'exists:godowns,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        try {
            DB::transaction(function () use ($data, $activeCoId) {
                $subtotal = 0;
                $gstTotal = 0;
                $lineRows = [];

                foreach ($data['items'] as $row) {
                    $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                    if ($data['type'] === 'purchase_return' && $product->category !== 'Services' && (float) $product->opening_stock < (float) $row['qty']) {
                        throw new \RuntimeException("Insufficient stock to return {$product->name} (Available: {$product->opening_stock} {$product->unit}).");
                    }

                    $base = round((float) $row['qty'] * (float) $row['rate'], 2);
                    $gstAmt = round($base * ((float) $row['gst_rate'] / 100), 2);
                    $lineTotal = $base + $gstAmt;

                    $subtotal += $base;
                    $gstTotal += $gstAmt;

                    if ($product->category !== 'Services') {
                        if ($data['type'] === 'sale_return') {
                            $product->increment('opening_stock', (float) $row['qty']);
                        } else {
                            $product->decrement('opening_stock', (float) $row['qty']);
                        }
                    }

                    $lineRows[] = [
                        'product_id' => $product->id,
                        'godown_id' => $row['godown_id'] ?? $product->opening_godown_id,
                        'qty' => $row['qty'],
                        'rate' => $row['rate'],
                        'gst_rate' => $row['gst_rate'],
                        'gst_amount' => $gstAmt,
                        'line_total' => $lineTotal,
                    ];
                }

                $prefix = $data['type'] === 'sale_return' ? 'SR' : 'PR';
                $nextNum = ReturnEntry::where('company_id', $activeCoId)->where('type', $data['type'])->count() + 1;

                $entry = ReturnEntry::create([
                    'company_id' => $activeCoId,
                    'return_no' => $prefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT),
                    'type' => $data['type'],
                    'return_date' => $data['return_date'],
                    'party_name' => $data['party_name'],
                    'subtotal' => $subtotal,
                    'gst_total' => $gstTotal,
                    'grand_total' => round($subtotal + $gstTotal, 2),
                    'notes' => $data['notes'] ?? null,
                    'created_by' => Auth::id(),
                ]);

                foreach ($lineRows as $lr) {
                    $lr['return_id'] = $entry->id;
                    ReturnItem::create($lr);
                }
            });
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->withErrors(['stock' => $e->getMessage()])->withInput();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Return recorded and stock updated.'], 201);
        }

        return redirect()->route('returns.index')->with('success', 'Return recorded and stock updated.');
    }

    public function destroy(ReturnEntry $returnEntry)
    {
        DB::transaction(function () use ($returnEntry) {
            $returnEntry->load('items.product');
            foreach ($returnEntry->items as $item) {
                if ($item->product && $item->product->category !== 'Services') {
                    if ($returnEntry->type === 'sale_return') {
                        $newStock = max(0, (float) $item->product->opening_stock - (float) $item->qty);
                        $item->product->update(['opening_stock' => $newStock]);
                    } else {
                        $item->product->increment('opening_stock', (float) $item->qty);
                    }
                }
            }
            $returnEntry->delete();
        });

        return redirect()->route('returns.index')->with('success', 'Return deleted and stock reversed.');
    }
}
