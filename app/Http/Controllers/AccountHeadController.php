<?php

namespace App\Http\Controllers;

use App\Models\AccountHead;
use App\Models\Company;
use Illuminate\Http\Request;

class AccountHeadController extends Controller
{
    private function activeCompanyId(): ?int
    {
        return session('active_company_id') ?? Company::where('status', 'Active')->value('id');
    }

    public function index(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $query = AccountHead::where('company_id', $activeCoId);

        if ($request->filled('group')) {
            $query->where('group', $request->group);
        }
        if ($request->filled('search')) {
            $s = '%' . trim($request->search) . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $s)->orWhere('mobile', 'like', $s)->orWhere('gstin', 'like', $s));
        }

        $heads = $query->latest()->paginate(15)->withQueryString();
        $groups = AccountHead::GROUPS;

        return view('heads.index', compact('heads', 'groups'));
    }

    public function store(Request $request)
    {
        $activeCoId = $this->activeCompanyId();
        if (! $activeCoId) {
            return redirect()->route('company.setup');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'group' => ['required', 'in:' . implode(',', AccountHead::GROUPS)],
            'mobile' => ['nullable', 'string', 'max:20'],
            'gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'address' => ['nullable', 'string'],
            'pincode' => ['nullable', 'string', 'max:15'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'opening_type' => ['nullable', 'in:Dr,Cr'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'credit_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $nextNum = AccountHead::count() + 1;
        $data['company_id'] = $activeCoId;
        $data['code'] = 'ACC' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['opening_type'] = $data['opening_type'] ?? 'Dr';
        $data['status'] = 'Active';

        $head = AccountHead::create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Account / Party created successfully.', 'head' => $head], 201);
        }

        return redirect()->route('heads.index')->with('success', 'Account / Party created successfully.');
    }

    public function update(Request $request, AccountHead $accountHead)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'group' => ['required', 'in:' . implode(',', AccountHead::GROUPS)],
            'mobile' => ['nullable', 'string', 'max:20'],
            'gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'address' => ['nullable', 'string'],
            'pincode' => ['nullable', 'string', 'max:15'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'opening_type' => ['nullable', 'in:Dr,Cr'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'credit_days' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:Active,Closed'],
        ]);

        $accountHead->update($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Account / Party updated successfully.']);
        }

        return redirect()->route('heads.index')->with('success', 'Account / Party updated successfully.');
    }

    public function destroy(AccountHead $accountHead)
    {
        $accountHead->delete();

        return redirect()->route('heads.index')->with('success', 'Account / Party deleted.');
    }
}
