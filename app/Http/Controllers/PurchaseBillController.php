<?php

namespace App\Http\Controllers;

use App\Models\AccountHead;
use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use App\Models\PurchaseBill;
use App\Models\PurchaseBillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseBillController extends Controller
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

        $bills = PurchaseBill::with(['items.product', 'items.godown'])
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

        $company = Company::findOrFail($activeCoId);
        $fyCode = \App\Models\FinancialYear::where('is_active', true)->value('code');
        $nextBillNo = $company->formatPurchaseBillNo(PurchaseBill::where('company_id', $activeCoId)->count() + 1, $fyCode);

        $suppliers = AccountHead::where('company_id', $activeCoId)
            ->where('group', 'Creditor')
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name', 'mobile', 'gstin']);

        $banks = AccountHead::where('company_id', $activeCoId)
            ->where('group', 'Bank')
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('purchases.index', compact('bills', 'products', 'godowns', 'nextBillNo', 'suppliers', 'banks'));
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
            'bill_no' => ['nullable', 'string', 'max:40', 'unique:purchase_bills,bill_no'],
            'bill_date' => ['required', 'date'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'pay_cash' => ['nullable', 'numeric', 'min:0'],
            'pay_bank' => ['nullable', 'numeric', 'min:0'],
            'pay_credit' => ['nullable', 'numeric', 'min:0'],
            'pay_discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.godown_id' => ['nullable', 'exists:godowns,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($data, $activeCoId) {
            $subtotal = 0;
            $gstTotal = 0;
            $lineRows = [];

            foreach ($data['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $base = round((float) $row['qty'] * (float) $row['rate'], 2);
                $gstAmt = round($base * ((float) $row['gst_rate'] / 100), 2);
                $lineTotal = $base + $gstAmt;

                $subtotal += $base;
                $gstTotal += $gstAmt;

                if ($product->category !== 'Services') {
                    $product->increment('opening_stock', (float) $row['qty']);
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

            $grandTotal = round($subtotal + $gstTotal, 2);
            $cash = (float) ($data['pay_cash'] ?? 0);
            $bank = (float) ($data['pay_bank'] ?? 0);
            $disc = (float) ($data['pay_discount'] ?? 0);
            $credit = isset($data['pay_credit']) ? (float) $data['pay_credit'] : max(0, round($grandTotal - $cash - $bank - $disc, 2));

            $company = Company::findOrFail($activeCoId);
            $fyCode = \App\Models\FinancialYear::where('is_active', true)->value('code');
            $nextNum = PurchaseBill::where('company_id', $activeCoId)->count() + 1;
            $bill = PurchaseBill::create([
                'company_id' => $activeCoId,
                'bill_no' => $data['bill_no'] ?: $company->formatPurchaseBillNo($nextNum, $fyCode),
                'bill_date' => $data['bill_date'],
                'supplier_name' => $data['supplier_name'],
                'supplier_gstin' => $data['supplier_gstin'] ?? null,
                'subtotal' => $subtotal,
                'gst_total' => $gstTotal,
                'grand_total' => $grandTotal,
                'pay_cash' => $cash,
                'pay_bank' => $bank,
                'pay_credit' => $credit,
                'pay_discount' => $disc,
                'notes' => $data['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($lineRows as $lr) {
                $lr['purchase_bill_id'] = $bill->id;
                PurchaseBillItem::create($lr);
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Purchase bill saved and stock added.'], 201);
        }

        return redirect()->route('purchases.index')->with('success', 'Purchase bill saved and stock added.');
    }

    public function destroy(PurchaseBill $purchaseBill)
    {
        DB::transaction(function () use ($purchaseBill) {
            $purchaseBill->load('items.product');
            foreach ($purchaseBill->items as $item) {
                if ($item->product && $item->product->category !== 'Services') {
                    $newStock = max(0, (float) $item->product->opening_stock - (float) $item->qty);
                    $item->product->update(['opening_stock' => $newStock]);
                }
            }
            $purchaseBill->delete();
        });

        return redirect()->route('purchases.index')->with('success', 'Purchase bill deleted and stock reversed.');
    }
}
