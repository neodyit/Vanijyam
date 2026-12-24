<?php

namespace App\Http\Controllers;

use App\Models\AccountHead;
use App\Models\Company;
use App\Models\Voucher;
use App\Models\VoucherEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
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

        $vouchers = Voucher::with('entries.accountHead')
            ->where('company_id', $activeCoId)
            ->latest()
            ->paginate(15);

        $heads = AccountHead::where('company_id', $activeCoId)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name', 'group']);

        return view('vouchers.index', compact('vouchers', 'heads'));
    }

    public function store(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $request->merge([
            'entries' => array_values(array_filter(
                (array) $request->input('entries', []),
                fn ($row) => ! empty($row['account_head_id']) && (float) ($row['amount'] ?? 0) > 0
            )),
        ]);

        $data = $request->validate([
            'type' => ['required', 'in:journal,contra,receipt,payment'],
            'voucher_date' => ['required', 'date'],
            'narration' => ['nullable', 'string', 'max:255'],
            'entries' => ['required', 'array', 'min:2'],
            'entries.*.account_head_id' => ['required', 'exists:account_heads,id'],
            'entries.*.side' => ['required', 'in:dr,cr'],
            'entries.*.amount' => ['required', 'numeric', 'gt:0'],
        ]);

        $drTotal = 0;
        $crTotal = 0;
        foreach ($data['entries'] as $e) {
            if ($e['side'] === 'dr') {
                $drTotal += (float) $e['amount'];
            } else {
                $crTotal += (float) $e['amount'];
            }
        }

        if (abs($drTotal - $crTotal) >= 0.01) {
            $msg = "Debit ({$drTotal}) and Credit ({$crTotal}) totals must match.";
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }
            return back()->withErrors(['balance' => $msg])->withInput();
        }

        DB::transaction(function () use ($data, $activeCoId, $drTotal) {
            $prefixes = ['journal' => 'JRN', 'contra' => 'CON', 'receipt' => 'REC', 'payment' => 'PAY'];
            $pref = $prefixes[$data['type']] ?? 'VCH';
            $nextNum = Voucher::where('company_id', $activeCoId)->where('type', $data['type'])->count() + 1;

            $voucher = Voucher::create([
                'company_id' => $activeCoId,
                'voucher_no' => $pref . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT),
                'type' => $data['type'],
                'voucher_date' => $data['voucher_date'],
                'narration' => $data['narration'] ?? null,
                'total_amount' => round($drTotal, 2),
                'is_reconciled' => false,
                'created_by' => Auth::id(),
            ]);

            foreach ($data['entries'] as $e) {
                VoucherEntry::create([
                    'voucher_id' => $voucher->id,
                    'account_head_id' => $e['account_head_id'],
                    'side' => $e['side'],
                    'amount' => $e['amount'],
                ]);
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Voucher saved successfully.'], 201);
        }

        return redirect()->route('vouchers.index')->with('success', 'Voucher saved successfully.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('vouchers.index')->with('success', 'Voucher deleted.');
    }

    public function brs(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $query = Voucher::with('entries.accountHead')
            ->where('company_id', $activeCoId)
            ->whereHas('entries.accountHead', fn ($q) => $q->where('group', 'Bank'));

        if ($request->input('status') === 'reconciled') {
            $query->where('is_reconciled', true);
        } elseif ($request->input('status') === 'unreconciled') {
            $query->where('is_reconciled', false);
        }

        $vouchers = $query->latest()->paginate(15)->withQueryString();

        return view('brs.index', compact('vouchers'));
    }

    public function reconcile(Request $request, Voucher $voucher)
    {
        if ($voucher->is_reconciled) {
            $voucher->update([
                'is_reconciled' => false,
                'reconciled_at' => null,
                'bank_ref' => null,
            ]);
            return back()->with('success', 'Voucher marked as unreconciled.');
        }

        $data = $request->validate([
            'reconciled_at' => ['required', 'date'],
            'bank_ref' => ['nullable', 'string', 'max:80'],
        ]);

        $voucher->update([
            'is_reconciled' => true,
            'reconciled_at' => $data['reconciled_at'],
            'bank_ref' => $data['bank_ref'] ?? null,
        ]);

        return back()->with('success', 'Voucher reconciled.');
    }
}
