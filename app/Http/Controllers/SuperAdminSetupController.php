<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BillingRange;
use App\Models\Branch;
use App\Models\ClientPricing;
use App\Models\CommunicationSetup;
use App\Models\GlAccount;
use App\Models\Ward;
use Illuminate\Http\Request;

class SuperAdminSetupController extends Controller
{
    public function index()
    {
        return view('superadmin.setup', [
            'branches' => Branch::orderBy('branch_name')->get(),
            'clientPricings' => ClientPricing::with('branch')->latest()->get(),
            'wards' => Ward::orderBy('ward_name')->get(),
            'bankAccounts' => BankAccount::with('branch')->latest()->get(),
            'communicationSetups' => CommunicationSetup::latest()->get(),
            'billingRanges' => BillingRange::with('branch')->latest()->get(),
            'glAccounts' => GlAccount::with('branch')->orderBy('account_code')->get(),
        ]);
    }

    public function storeBranch(Request $request)
    {
        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'branch_code' => 'required|string|max:50|unique:branches,branch_code',
            'address' => 'required|string|max:500',
            'manager_name' => 'required|string|max:255',
        ]);

        Branch::create($validated);

        return back()->with('success', 'Branch setup saved successfully.');
    }

    public function storeClientPricing(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'patient_type' => 'required|in:in_patient,out_patient',
            'price' => 'required|numeric|min:0',
            'billing_cycle_days' => 'required|integer|min:1|max:365',
            'expires_after_cycle' => 'nullable|boolean',
            'description' => 'nullable|string|max:255',
        ]);

        $validated['expires_after_cycle'] = $request->boolean('expires_after_cycle');

        ClientPricing::create($validated);

        return back()->with('success', 'Client price setup saved successfully.');
    }

    public function storeBankAccount(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'payment_channel' => 'required|in:bank,pos',
            'account_name' => 'required|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'account_identifier' => 'nullable|string|max:255',
        ]);

        BankAccount::create($validated);

        return back()->with('success', 'Bank/POS setup saved successfully.');
    }

    public function storeCommunicationSetup(Request $request)
    {
        $validated = $request->validate([
            'channel_type' => 'required|in:sms,email',
            'provider_name' => 'required|string|max:255',
            'sender_name' => 'nullable|string|max:255',
            'configuration' => 'nullable|string',
        ]);

        CommunicationSetup::create($validated);

        return back()->with('success', 'Communication setup saved successfully.');
    }

    public function storeBillingRange(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'range_name' => 'required|string|max:255',
            'minimum_amount' => 'required|numeric|min:0',
            'maximum_amount' => 'required|numeric|gte:minimum_amount',
        ]);

        BillingRange::create($validated);

        return back()->with('success', 'Billing range saved successfully.');
    }

    public function storeGlAccount(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'account_code' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'account_type' => 'required|in:asset,liability,equity,income,expense',
            'description' => 'nullable|string',
        ]);

        if (!empty($validated['branch_id'])) {
            $branch = Branch::findOrFail($validated['branch_id']);
            $prefix = strtoupper($branch->branch_code);
            $normalizedCode = strtoupper(trim($validated['account_code']));

            if (!str_starts_with($normalizedCode, $prefix . '-')) {
                $validated['account_code'] = $prefix . '-' . ltrim($normalizedCode, '-');
            } else {
                $validated['account_code'] = $normalizedCode;
            }
        } else {
            $validated['account_code'] = strtoupper(trim($validated['account_code']));
        }

        $request->validate([
            'account_code' => 'unique:gl_accounts,account_code,' . ($request->id ?? 'NULL') . ',id',
        ], [], [
            'account_code' => 'account code',
        ]);

        if (GlAccount::where('account_code', $validated['account_code'])->exists()) {
            return back()
                ->withErrors(['account_code' => 'The generated account code already exists.'])
                ->withInput();
        }

        GlAccount::create($validated);

        return back()->with('success', 'GL account saved successfully.');
    }
}
