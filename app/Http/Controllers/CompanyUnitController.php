<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\FinancialYear;
use App\Models\Godown;
use App\Models\Unit;
use Illuminate\Http\Request;

class CompanyUnitController extends Controller
{
    public function index()
    {
        return response()->json([
            'companies' => Company::with(['units.godowns'])->get(),
            'financial_years' => FinancialYear::orderByDesc('start_date')->get(),
        ]);
    }

    public function storeCompany(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:companies,code'],
            'name' => ['required', 'string', 'max:255'],
            'nature' => ['nullable', 'string', 'max:80'],
            'gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'pan' => ['nullable', 'string', 'max:20'],
            'state' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['nullable', 'in:Active,Closed'],
        ]);

        $company = Company::create($data);
        return response()->json($company, 201);
    }

    public function storeUnit(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'code' => ['required', 'string', 'max:40', 'unique:units,code'],
            'type' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:Active,Closed'],
        ]);

        $unit = Unit::create($data);
        return response()->json($unit, 201);
    }

    public function storeGodown(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'code' => ['required', 'string', 'max:40', 'unique:godowns,code'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'in:Active,Closed'],
        ]);

        $godown = Godown::create($data);
        return response()->json($godown, 201);
    }

    public function storeFinancialYear(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:financial_years,code'],
            'name' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_locked' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $fy = FinancialYear::create($data);
        return response()->json($fy, 201);
    }

    public function showSetup()
    {
        $companies = Company::with(['units.godowns'])
            ->withCount(['units', 'godowns', 'products'])
            ->latest()
            ->paginate(15);
        $financialYears = FinancialYear::orderByDesc('start_date')->get();

        return view('onboarding.company', compact('companies', 'financialYears'));
    }

    public function storeSetup(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nature' => ['required', 'string', 'max:80'],
            'gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'import_coa' => ['nullable', 'string'],
        ]);

        $nextNum = Company::count() + 1;
        $data['code'] = 'CO' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);
        $data['status'] = 'Active';
        unset($data['import_coa']);

        Company::create($data);

        if (! FinancialYear::exists()) {
            $now = now();
            $startYear = $now->month >= 4 ? $now->year : $now->year - 1;
            $fyCode = $startYear . '-' . substr((string) ($startYear + 1), -2);
            FinancialYear::create([
                'code' => $fyCode,
                'name' => $fyCode,
                'start_date' => "{$startYear}-04-01",
                'end_date' => ($startYear + 1) . "-03-31",
                'is_locked' => false,
                'is_active' => true,
            ]);
        }

        return redirect()->route('company.setup')->with('success', 'Company created successfully.');
    }

    public function updateSetupCompany(Request $request, Company $company)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nature' => ['required', 'in:Trading,Manufacturing,Service'],
            'gstin' => ['nullable', 'string', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
            'status' => ['required', 'in:Active,Closed'],
        ]);

        if ($company->hasBoundData() && $data['nature'] !== $company->nature) {
            return back()->withErrors([
                'nature' => 'Cannot change Business Nature because this company already has linked units, warehouses, or products.',
            ]);
        }

        $company->update($data);

        return redirect()->route('company.setup')->with('success', 'Company updated successfully.');
    }

    public function storeSetupUnit(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $company = Company::findOrFail($data['company_id']);
        $natureMap = [
            'Trading' => 'Store',
            'Manufacturing' => 'Factory',
            'Service' => 'Site and Office',
        ];
        $data['type'] = $natureMap[$company->nature] ?? 'Store';

        $nextNum = Unit::count() + 1;
        $data['code'] = 'UN' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $data['status'] = 'Active';

        Unit::create($data);

        return redirect()->route('company.setup')->with('success', 'Unit added successfully.');
    }

    public function storeSetupGodown(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $nextNum = Godown::count() + 1;
        $data['code'] = 'WH' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $data['status'] = 'Active';

        Godown::create($data);

        return redirect()->route('company.setup')->with('success', 'Warehouse created and linked successfully.');
    }

    public function storeSetupFy(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $data['code'] = trim($data['name']);
        $data['is_locked'] = false;
        $data['is_active'] = true;

        FinancialYear::updateOrCreate(['code' => $data['code']], $data);

        return redirect()->route('company.setup')->with('success', 'Financial Year created.');
    }

    public function billSettings()
    {
        $activeCo = session('active_company_id')
            ? Company::find(session('active_company_id'))
            : Company::where('status', 'Active')->first();
        if (! $activeCo) {
            return redirect()->route('company.setup');
        }

        $activeFy = FinancialYear::where('is_active', true)->first() ?? FinancialYear::orderByDesc('start_date')->first();
        $banks = \App\Models\AccountHead::where('company_id', $activeCo->id)
            ->where('group', 'Bank')
            ->latest()
            ->get();

        return view('settings.sales-bill', compact('activeCo', 'activeFy', 'banks'));
    }

    public function updateBillSettings(Request $request)
    {
        $activeCo = session('active_company_id')
            ? Company::find(session('active_company_id'))
            : Company::where('status', 'Active')->first();
        if (! $activeCo) {
            return redirect()->route('company.setup');
        }

        $data = $request->validate([
            'bill_prefix' => ['required', 'string', 'max:20'],
            'bill_padding' => ['required', 'integer', 'min:1', 'max:8'],
            'bill_include_fy' => ['nullable', 'boolean'],
            'bill_terms' => ['nullable', 'string'],
            'bill_footer_note' => ['nullable', 'string', 'max:255'],
            'pur_prefix' => ['required', 'string', 'max:20'],
            'pur_padding' => ['required', 'integer', 'min:1', 'max:8'],
            'pur_include_fy' => ['nullable', 'boolean'],
        ]);

        $data['bill_prefix'] = strtoupper(trim($data['bill_prefix']));
        $data['bill_include_fy'] = $request->boolean('bill_include_fy');
        $data['pur_prefix'] = strtoupper(trim($data['pur_prefix']));
        $data['pur_include_fy'] = $request->boolean('pur_include_fy');

        $activeCo->update($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Sales bill format settings saved.']);
        }

        return redirect()->route('settings.sales-bill')->with('success', 'Sales bill format settings saved.');
    }
}
