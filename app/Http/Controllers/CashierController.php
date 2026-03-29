<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BillingRange;
use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    public function create()
    {
        $patients = Patient::with('branch')
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->orderBy('patient_name')
            ->get();

        $bankAccounts = BankAccount::with('branch')
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_name')
            ->get();

        $billingRanges = BillingRange::with('branch')
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('minimum_amount')
            ->get();

        return view('cashier.payments.make-payment', compact('patients', 'bankAccounts', 'billingRanges'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_type' => 'required|in:cash,bank_transfer,pos',
            'billing_category' => 'required|in:in_ward,out_ward,range_billing',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'billing_range_id' => 'nullable|exists:billing_ranges,id',
            'payment_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'apply_discount' => 'nullable|boolean',
            'discount_amount' => 'nullable|numeric|min:0.01',
            'discount_note' => 'nullable|string|max:255',
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);
        $applyDiscount = $request->boolean('apply_discount');
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        if ($validated['billing_category'] === 'range_billing' && empty($validated['billing_range_id'])) {
            return back()
                ->withErrors(['billing_range_id' => 'Select a billing range for range billing payments.'])
                ->withInput();
        }

        if ($validated['billing_category'] === 'range_billing' && $applyDiscount) {
            return back()
                ->withErrors(['apply_discount' => 'Discount override cannot be combined with range billing payments.'])
                ->withInput();
        }

        if ($validated['payment_type'] !== 'cash' && empty($validated['bank_account_id'])) {
            return back()
                ->withErrors(['bank_account_id' => 'Bank or POS payments require a bank/POS setup selection.'])
                ->withInput();
        }

        if ($applyDiscount) {
            $request->validate([
                'discount_amount' => 'required|numeric|min:0.01',
                'discount_note' => 'nullable|string|max:255',
            ]);
        }

        $paymentReference = filled($validated['payment_reference'] ?? null)
            ? trim($validated['payment_reference'])
            : Payment::generateUniqueReference(
                $patient->branch_id,
                $patient->id,
                $validated['billing_category'],
                $applyDiscount
            );

        $payment = Payment::create([
            'branch_id' => $patient->branch_id,
            'patient_id' => $patient->id,
            'cashier_id' => auth()->id(),
            'bank_account_id' => $validated['bank_account_id'] ?? null,
            'billing_range_id' => $validated['billing_category'] === 'range_billing'
                ? ($validated['billing_range_id'] ?? null)
                : null,
            'amount' => $validated['amount'],
            'billing_category' => $validated['billing_category'],
            'payment_type' => $validated['payment_type'],
            'payment_reference' => $paymentReference,
            'notes' => $validated['notes'] ?? null,
            'status' => 'completed',
        ]);

        if ($applyDiscount) {
            $patient->update([
                'has_discount_override' => true,
                'discount_override_amount' => $request->input('discount_amount'),
                'discount_override_note' => $validated['discount_note'] ?? null,
            ]);
        } else {
            $patient->update([
                'has_discount_override' => false,
                'discount_override_amount' => null,
                'discount_override_note' => null,
            ]);
        }

        return redirect()
            ->route('cashier.payments.receipt', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    public function receipt(Payment $payment)
    {
        abort_if($this->isBranchScoped() && $payment->branch_id !== $this->branchId(), 403);

        $payment->load(['patient.branch', 'branch', 'cashier', 'bankAccount', 'billingRange']);

        return view('cashier.payments.receipt', compact('payment'));
    }

    public function report(Request $request)
    {
        $payments = Payment::with(['patient', 'cashier'])
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($request->filled('payment_type'), fn ($q) => $q->where('payment_type', $request->payment_type))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalAmount = Payment::when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($request->filled('payment_type'), fn ($q) => $q->where('payment_type', $request->payment_type))
            ->sum('amount');

        return view('cashier.reports.payment-report', compact('payments', 'totalAmount'));
    }
}
