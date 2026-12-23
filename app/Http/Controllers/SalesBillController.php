<?php

namespace App\Http\Controllers;

use App\Models\AccountHead;
use App\Models\Company;
use App\Models\Godown;
use App\Models\Product;
use App\Models\SalesBill;
use App\Models\SalesBillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalesBillController extends Controller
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

        $bills = SalesBill::with(['items.product', 'items.godown'])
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
        $nextBillNo = $company->formatBillNo(SalesBill::where('company_id', $activeCoId)->count() + 1, $fyCode);
        $customers = AccountHead::where('company_id', $activeCoId)
            ->where('group', 'Debtor')
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name', 'mobile', 'gstin']);

        $banks = AccountHead::where('company_id', $activeCoId)
            ->where('group', 'Bank')
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $companyGstin = $company->gstin ?? '';

        return view('sales.index', compact('bills', 'products', 'godowns', 'nextBillNo', 'customers', 'banks', 'companyGstin'));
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
            'bank_splits' => array_values(array_filter(
                (array) $request->input('bank_splits', []),
                fn ($b) => ! empty($b['bank_head_id']) && (float) ($b['amount'] ?? 0) > 0
            )),
        ]);

        $data = $request->validate([
            'bill_no' => ['nullable', 'string', 'max:40', 'unique:sales_bills,bill_no'],
            'bill_date' => ['required', 'date'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'pay_cash' => ['nullable', 'numeric', 'min:0'],
            'pay_bank' => ['nullable', 'numeric', 'min:0'],
            'bank_splits' => ['nullable', 'array'],
            'bank_splits.*.bank_head_id' => ['nullable', 'exists:account_heads,id'],
            'bank_splits.*.mode' => ['nullable', 'string', 'max:30'],
            'bank_splits.*.cheque_no' => ['nullable', 'string', 'max:50'],
            'bank_splits.*.cheque_date' => ['nullable', 'date'],
            'bank_splits.*.amount' => ['nullable', 'numeric', 'min:0'],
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

        try {
            DB::transaction(function () use ($data, $activeCoId) {
                $subtotal = 0;
                $gstTotal = 0;
                $lineRows = [];

                foreach ($data['items'] as $row) {
                    $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                    if ($product->category !== 'Services' && (float) $product->opening_stock < (float) $row['qty']) {
                        throw new \RuntimeException("Insufficient stock for {$product->name} (Available: {$product->opening_stock} {$product->unit}).");
                    }

                    $base = round((float) $row['qty'] * (float) $row['rate'], 2);
                    $gstAmt = round($base * ((float) $row['gst_rate'] / 100), 2);
                    $lineTotal = $base + $gstAmt;

                    $subtotal += $base;
                    $gstTotal += $gstAmt;

                    if ($product->category !== 'Services') {
                        $product->decrement('opening_stock', (float) $row['qty']);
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
                $bankSplits = array_values(array_filter(
                    (array) ($data['bank_splits'] ?? []),
                    fn ($b) => ! empty($b['bank_head_id']) && (float) ($b['amount'] ?? 0) > 0
                ));
                $bank = count($bankSplits)
                    ? round(array_sum(array_map(fn ($b) => (float) $b['amount'], $bankSplits)), 2)
                    : (float) ($data['pay_bank'] ?? 0);
                $disc = (float) ($data['pay_discount'] ?? 0);
                $credit = isset($data['pay_credit']) ? (float) $data['pay_credit'] : max(0, round($grandTotal - $cash - $bank - $disc, 2));

                if ($credit > 0) {
                    $customer = AccountHead::where('company_id', $activeCoId)
                        ->where('group', 'Debtor')
                        ->where('name', $data['customer_name'])
                        ->first();
                    if ($customer && $customer->credit_limit !== null) {
                        $existingDue = (float) SalesBill::where('company_id', $activeCoId)
                            ->where('customer_name', $customer->name)
                            ->sum('pay_credit');
                        if (($existingDue + $credit) > (float) $customer->credit_limit) {
                            throw new \RuntimeException("Credit limit exceeded for {$customer->name}. Max allowed: {$customer->credit_limit}, Current due: {$existingDue}.");
                        }
                    }
                }

                $company = Company::findOrFail($activeCoId);
                $fyCode = \App\Models\FinancialYear::where('is_active', true)->value('code');
                $nextNum = SalesBill::where('company_id', $activeCoId)->count() + 1;

                $coState = strlen((string) $company->gstin) >= 2 ? substr(strtoupper((string) $company->gstin), 0, 2) : '';
                $custState = strlen((string) ($data['customer_gstin'] ?? '')) >= 2 ? substr(strtoupper((string) $data['customer_gstin']), 0, 2) : '';
                $isInterState = $coState !== '' && $custState !== '' && $coState !== $custState;
                $igstTotal = $isInterState ? round($gstTotal, 2) : 0;
                $cgstTotal = $isInterState ? 0 : round($gstTotal / 2, 2);
                $sgstTotal = $isInterState ? 0 : round($gstTotal - $cgstTotal, 2);

                $bill = SalesBill::create([
                    'company_id' => $activeCoId,
                    'bill_no' => $data['bill_no'] ?: $company->formatBillNo($nextNum, $fyCode),
                    'bill_date' => $data['bill_date'],
                    'customer_name' => $data['customer_name'],
                    'customer_gstin' => $data['customer_gstin'] ?? null,
                    'subtotal' => $subtotal,
                    'gst_total' => $gstTotal,
                    'cgst_total' => $cgstTotal,
                    'sgst_total' => $sgstTotal,
                    'igst_total' => $igstTotal,
                    'grand_total' => $grandTotal,
                    'pay_cash' => $cash,
                    'pay_bank' => $bank,
                    'bank_splits' => $bankSplits ?: null,
                    'pay_credit' => $credit,
                    'pay_discount' => $disc,
                    'notes' => $data['notes'] ?? null,
                    'created_by' => Auth::id(),
                ]);

                foreach ($lineRows as $lr) {
                    $lr['sales_bill_id'] = $bill->id;
                    SalesBillItem::create($lr);
                }
            });
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->withErrors(['stock' => $e->getMessage()])->withInput();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Sales bill saved successfully.'], 201);
        }

        return redirect()->route('sales.index')->with('success', 'Sales bill saved successfully.');
    }

    public function destroy(SalesBill $salesBill)
    {
        DB::transaction(function () use ($salesBill) {
            $salesBill->load('items.product');
            foreach ($salesBill->items as $item) {
                if ($item->product && $item->product->category !== 'Services') {
                    $item->product->increment('opening_stock', (float) $item->qty);
                }
            }
            $salesBill->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Sales bill deleted and stock restored.');
    }
}
