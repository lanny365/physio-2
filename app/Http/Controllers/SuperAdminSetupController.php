<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BillingRange;
use App\Models\Branch;
use App\Models\ClientPricing;
use App\Models\CommunicationDispatch;
use App\Models\CommunicationSetup;
use App\Models\GlAccount;
use App\Models\Role;
use App\Models\User;
use App\Models\Ward;
use App\Services\KudiSmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SuperAdminSetupController extends Controller
{
    public function communicationLog(Request $request)
    {
        $filters = [
            'channel_type' => trim((string) $request->get('channel_type', '')),
            'message_type' => trim((string) $request->get('message_type', '')),
            'status' => trim((string) $request->get('status', '')),
            'search' => trim((string) $request->get('search', '')),
        ];

        $baseQuery = CommunicationDispatch::with(['patient.branch', 'communicationSetup'])
            ->when($filters['channel_type'] !== '', fn ($query) => $query->where('channel_type', $filters['channel_type']))
            ->when($filters['message_type'] !== '', fn ($query) => $query->where('message_type', $filters['message_type']))
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('recipient_name', 'like', '%' . $search . '%')
                        ->orWhere('recipient_contact', 'like', '%' . $search . '%')
                        ->orWhere('subject', 'like', '%' . $search . '%')
                        ->orWhereHas('patient', function ($patientQuery) use ($search) {
                            $patientQuery->where('patient_name', 'like', '%' . $search . '%')
                                ->orWhere('card_number', 'like', '%' . $search . '%');
                        });
                });
            });

        $dispatches = (clone $baseQuery)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'queued' => (clone $baseQuery)->where('status', 'queued')->count(),
            'sent' => (clone $baseQuery)->where('status', 'sent')->count(),
            'failed' => (clone $baseQuery)->where('status', 'failed')->count(),
        ];

        return view('superadmin.communication-log', compact('dispatches', 'filters', 'summary'));
    }

    public function index(Request $request)
    {
        $glAccounts = GlAccount::with(['branch', 'parent'])
            ->orderByRaw("CASE LENGTH(account_code) WHEN 1 THEN 1 WHEN 3 THEN 2 WHEN 5 THEN 3 WHEN 7 THEN 4 ELSE 5 END")
            ->orderBy('account_code')
            ->get();
        $branches = Branch::orderBy('branch_name')->get();
        $clientPricings = ClientPricing::with('branch')->latest()->get();
        $bankAccounts = BankAccount::with(['branch', 'glAccount'])->latest()->get();
        $communicationSetups = CommunicationSetup::latest()->get();
        $billingRanges = BillingRange::with('branch')->latest()->get();

        $accountIdAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 1)->values();
        $categoryAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 2)->values();
        $subAccountAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 3)->values();
        $editGlAccount = $glAccounts->firstWhere('id', (int) $request->query('edit_gl_account'));
        $cashiers = User::with(['branch', 'glAccount', 'role'])
            ->whereHas('role', fn ($query) => $query->where('name', Role::CASHIER))
            ->orderBy('name')
            ->get();
        $selectedCashier = $cashiers->firstWhere('id', (int) $request->query('cashier_user'));

        return view('superadmin.setup', [
            'branches' => $branches,
            'clientPricings' => $clientPricings,
            'wards' => Ward::orderBy('ward_name')->get(),
            'bankAccounts' => $bankAccounts,
            'communicationSetups' => $communicationSetups,
            'billingRanges' => $billingRanges,
            'glAccounts' => $glAccounts,
            'cashiers' => $cashiers,
            'selectedCashier' => $selectedCashier,
            'editBranch' => $branches->firstWhere('id', (int) $request->query('edit_branch')),
            'editClientPricing' => $clientPricings->firstWhere('id', (int) $request->query('edit_client_pricing')),
            'editBankAccount' => $bankAccounts->firstWhere('id', (int) $request->query('edit_bank_account')),
            'editCommunicationSetup' => $communicationSetups->firstWhere('id', (int) $request->query('edit_communication')),
            'editBillingRange' => $billingRanges->firstWhere('id', (int) $request->query('edit_billing_range')),
            'cashierGlAccounts' => $glAccounts
                ->filter(fn ($account) => $account->account_type === 'asset'
                    && $account->hierarchy_level === 4
                    && str_starts_with((string) $account->account_code, '10202'))
                ->values(),
            'accountIdAccounts' => $accountIdAccounts,
            'categoryAccounts' => $categoryAccounts,
            'subAccountAccounts' => $subAccountAccounts,
            'editGlAccount' => $editGlAccount,
            'hierarchyCounts' => [
                'account_ids' => $accountIdAccounts->count(),
                'account_categories' => $categoryAccounts->count(),
                'sub_accounts' => $subAccountAccounts->count(),
                'account_details' => $glAccounts->filter(fn ($account) => $account->hierarchy_level === 4)->count(),
            ],
        ]);
    }

    public function storeBranch(Request $request)
    {
        $validated = $this->validateBranch($request);

        Branch::create($validated);

        return $this->redirectToSetup('#branch-setup')->with('success', 'Branch setup saved successfully.');
    }

    public function updateBranch(Request $request, Branch $branch)
    {
        $branch->update($this->validateBranch($request, $branch));
        GlAccount::where('branch_id', $branch->id)->update(['branch_code' => $branch->branch_code]);

        return $this->redirectToSetup('#branch-setup')->with('success', 'Branch setup updated successfully.');
    }

    public function destroyBranch(Branch $branch)
    {
        $branch->delete();

        return $this->redirectToSetup('#branch-setup')->with('success', 'Branch setup deleted successfully.');
    }

    public function storeClientPricing(Request $request)
    {
        $validated = $this->validateClientPricing($request);

        $validated['expires_after_cycle'] = $request->boolean('expires_after_cycle');

        ClientPricing::create($validated);

        return $this->redirectToSetup('#client-price-setup')->with('success', 'Client price setup saved successfully.');
    }

    public function updateClientPricing(Request $request, ClientPricing $clientPricing)
    {
        $validated = $this->validateClientPricing($request);
        $validated['expires_after_cycle'] = $request->boolean('expires_after_cycle');

        $clientPricing->update($validated);

        return $this->redirectToSetup('#client-price-setup')->with('success', 'Client price setup updated successfully.');
    }

    public function destroyClientPricing(ClientPricing $clientPricing)
    {
        $clientPricing->delete();

        return $this->redirectToSetup('#client-price-setup')->with('success', 'Client price setup deleted successfully.');
    }

    public function storeBankAccount(Request $request)
    {
        $validated = $this->validateBankAccount($request);

        BankAccount::create($validated);

        return $this->redirectToSetup('#bank-pos-setup')->with('success', 'Bank/POS setup saved successfully.');
    }

    public function updateBankAccount(Request $request, BankAccount $bankAccount)
    {
        $bankAccount->update($this->validateBankAccount($request));

        return $this->redirectToSetup('#bank-pos-setup')->with('success', 'Bank/POS setup updated successfully.');
    }

    public function destroyBankAccount(BankAccount $bankAccount)
    {
        $bankAccount->delete();

        return $this->redirectToSetup('#bank-pos-setup')->with('success', 'Bank/POS setup deleted successfully.');
    }

    public function storeCommunicationSetup(Request $request)
    {
        $validated = $this->prepareCommunicationSetupPayload($request);

        CommunicationSetup::create($validated);

        return $this->redirectToSetup('#communication-setup')->with('success', 'Communication setup saved successfully.');
    }

    public function updateCommunicationSetup(Request $request, CommunicationSetup $communication)
    {
        $communication->update($this->prepareCommunicationSetupPayload($request));

        return $this->redirectToSetup('#communication-setup')->with('success', 'Communication setup updated successfully.');
    }

    public function destroyCommunicationSetup(CommunicationSetup $communication)
    {
        $communication->delete();

        return $this->redirectToSetup('#communication-setup')->with('success', 'Communication setup deleted successfully.');
    }

    public function testCommunicationSetup(Request $request)
    {
        $validated = $request->validate([
            'communication_setup_id' => 'required|exists:communication_setups,id',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_contact' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $setup = CommunicationSetup::findOrFail($validated['communication_setup_id']);
        $subject = trim((string) ($validated['subject'] ?? ''));
        $recipientContact = trim((string) $validated['recipient_contact']);
        $recipientName = trim((string) ($validated['recipient_name'] ?? '')) ?: 'Test Recipient';
        $message = trim((string) $validated['message']);

        if ($setup->channel_type === 'email' && !filter_var($recipientContact, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'recipient_contact' => 'Enter a valid email address for email testing.',
            ]);
        }

        $dispatch = CommunicationDispatch::create([
            'communication_setup_id' => $setup->id,
            'patient_id' => null,
            'channel_type' => $setup->channel_type,
            'message_type' => 'test_message',
            'recipient_name' => $recipientName,
            'recipient_contact' => $recipientContact,
            'subject' => $subject !== '' ? $subject : ($setup->channel_type === 'email' ? 'Test Email from ' . ($setup->provider_name ?: config('app.name')) : 'Test SMS from ' . ($setup->provider_name ?: config('app.name'))),
            'message' => $message,
            'status' => $setup->channel_type === 'email' ? 'pending' : 'queued',
            'payload' => [
                'test_mode' => true,
                'provider_name' => $setup->provider_name,
                'sender_name' => $setup->sender_name,
            ],
        ]);

        if ($setup->channel_type === 'email') {
            try {
                Mail::raw($dispatch->message, function ($mail) use ($dispatch, $recipientContact, $recipientName, $setup) {
                    $mail->to($recipientContact, $recipientName)
                        ->subject($dispatch->subject ?: 'Test Email');

                    if ($setup->sender_name) {
                        $mail->from(config('mail.from.address'), $setup->sender_name);
                    }
                });

                $dispatch->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

                return $this->redirectToSetup('#communication-setup')
                    ->with('success', 'Test email sent successfully and logged in the communication dispatch log.');
            } catch (\Throwable $exception) {
                $dispatch->update([
                    'status' => 'failed',
                    'error_message' => $exception->getMessage(),
                ]);

                return $this->redirectToSetup('#communication-setup')
                    ->withErrors(['communication_test' => 'Test email failed: ' . $exception->getMessage()]);
            }
        }

        try {
            $result = app(KudiSmsService::class)->send($setup, $recipientContact, $dispatch->message);

            $dispatch->update([
                'status' => $result['successful'] ? 'sent' : 'failed',
                'sent_at' => $result['successful'] ? now() : null,
                'error_message' => $result['successful'] ? null : ($result['human_message'] ?? ($result['body'] !== '' ? $result['body'] : 'KudiSMS returned an unsuccessful response.')),
                'payload' => array_merge($dispatch->payload ?? [], [
                    'test_mode' => true,
                    'provider_name' => $setup->provider_name,
                    'sender_name' => $setup->sender_name,
                    'sms_response' => $result,
                ]),
            ]);

            if ($result['successful']) {
                return $this->redirectToSetup('#communication-setup')
                    ->with('success', 'Test SMS sent successfully through KudiSMS and logged in the communication dispatch log.');
            }

            return $this->redirectToSetup('#communication-setup')
                ->withErrors(['communication_test' => 'Test SMS failed: ' . ($result['human_message'] ?? ($result['body'] !== '' ? $result['body'] : 'KudiSMS returned an unsuccessful response.'))]);
        } catch (\Throwable $exception) {
            $dispatch->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
                'payload' => array_merge($dispatch->payload ?? [], [
                    'test_mode' => true,
                    'provider_name' => $setup->provider_name,
                    'sender_name' => $setup->sender_name,
                ]),
            ]);

            return $this->redirectToSetup('#communication-setup')
                ->withErrors(['communication_test' => 'Test SMS failed: ' . $exception->getMessage()]);
        }
    }

    public function storeCashier(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'gl_account_id' => 'nullable|exists:gl_accounts,id',
        ]);

        $cashier = User::with(['role', 'branch'])->findOrFail($validated['user_id']);

        if (!$cashier->hasRole(Role::CASHIER)) {
            throw ValidationException::withMessages([
                'user_id' => 'Select a user with the cashier role.',
            ]);
        }

        if (!empty($validated['gl_account_id'])) {
            $glAccount = GlAccount::find($validated['gl_account_id']);

            if (
                !$glAccount
                || $glAccount->account_type !== 'asset'
                || (int) $glAccount->hierarchy_level !== 4
                || !str_starts_with((string) $glAccount->account_code, '10202')
            ) {
                throw ValidationException::withMessages([
                    'gl_account_id' => 'Cashiers can only be attached to detail-level teller accounts under 10202.',
                ]);
            }

            if ($cashier->branch_id && $glAccount->branch_id && (int) $glAccount->branch_id !== (int) $cashier->branch_id) {
                throw ValidationException::withMessages([
                    'gl_account_id' => 'The selected GL account must belong to the same branch as the cashier or be a central account.',
                ]);
            }

            User::query()
                ->where('id', '!=', $cashier->id)
                ->where('gl_account_id', $glAccount->id)
                ->update(['gl_account_id' => null]);
        }

        $cashier->update([
            'gl_account_id' => $validated['gl_account_id'] ?? null,
        ]);

        return back()->with('success', 'Cashier account attachment saved successfully.');
    }

    public function detachCashier(User $user)
    {
        if (!$user->hasRole(Role::CASHIER)) {
            return back()->withErrors(['cashier' => 'Only cashier users can be detached here.']);
        }

        $user->update(['gl_account_id' => null]);

        return redirect()->route('superadmin.setup.index', ['cashier_user' => $user->id])
            ->with('success', 'Cashier teller attachment removed successfully.');
    }

    public function storeBillingRange(Request $request)
    {
        $validated = $this->validateBillingRange($request);

        BillingRange::create($validated);

        return $this->redirectToSetup('#billing-range-setup')->with('success', 'Billing range saved successfully.');
    }

    public function updateBillingRange(Request $request, BillingRange $billingRange)
    {
        $billingRange->update($this->validateBillingRange($request));

        return $this->redirectToSetup('#billing-range-setup')->with('success', 'Billing range updated successfully.');
    }

    public function destroyBillingRange(BillingRange $billingRange)
    {
        $billingRange->delete();

        return $this->redirectToSetup('#billing-range-setup')->with('success', 'Billing range deleted successfully.');
    }

    public function storeGlAccount(Request $request)
    {
        $glAccount = GlAccount::create($this->validateAndPrepareGlAccount($request));

        return $this->redirectWithGlAccountFeedback($glAccount, 'GL account saved successfully.');
    }

    public function updateGlAccount(Request $request, GlAccount $glAccount)
    {
        $glAccount->update($this->validateAndPrepareGlAccount($request, $glAccount));

        return $this->redirectWithGlAccountFeedback($glAccount, 'GL account updated successfully.');
    }

    public function destroyGlAccount(GlAccount $glAccount)
    {
        if ($glAccount->children()->exists()) {
            return back()->withErrors(['gl_account' => 'Delete lower-level child accounts before deleting this account.']);
        }

        $glAccount->delete();

        return redirect()->route('superadmin.setup.index')->with('success', 'GL account deleted successfully.');
    }

    protected function resolveGlParentId(string $accountLevel, $parentId, string $accountCode, ?string $branchCode = null): int|null|false
    {
        if ($accountLevel === 'account_id') {
            return null;
        }

        if (!$parentId) {
            return false;
        }

        $parent = GlAccount::find($parentId);
        if (!$parent) {
            return false;
        }

        $requiredParentLength = match ($accountLevel) {
            'account_category' => 1,
            'sub_account' => 3,
            'account_detail' => 5,
            default => null,
        };

        if ($requiredParentLength === null || strlen((string) $parent->account_code) !== $requiredParentLength) {
            return false;
        }

        $requiredPrefix = match ($accountLevel) {
            'account_category' => substr($accountCode, 0, 1),
            'sub_account' => substr($accountCode, 0, 3),
            'account_detail' => substr($accountCode, 0, 5),
            default => null,
        };

        if ($requiredPrefix === null || (string) $parent->account_code !== $requiredPrefix) {
            return false;
        }

        $parentBranchCode = $parent->branch_code ?: null;
        if (($parentBranchCode ?: null) !== ($branchCode ?: null)) {
            return false;
        }

        return (int) $parent->id;
    }

    protected function glHierarchyLabel(string $accountLevel): string
    {
        return match ($accountLevel) {
            'account_id' => 'Account ID',
            'account_category' => 'Account Category',
            'sub_account' => 'Sub Account',
            'account_detail' => 'Account Detail',
            default => 'GL Account',
        };
    }

    protected function validateAndPrepareGlAccount(Request $request, ?GlAccount $existing = null): array
    {
        $validated = $request->validate([
            'account_level' => 'required|in:account_id,account_category,sub_account,account_detail',
            'branch_id' => 'nullable|exists:branches,id',
            'parent_id' => 'nullable|exists:gl_accounts,id',
            'account_code' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'account_type' => 'nullable|in:asset,liability,equity,income,expense',
            'description' => 'nullable|string',
        ]);

        if ($validated['account_level'] === 'account_id') {
            $validated['account_code'] = preg_replace('/\D+/', '', (string) ($validated['account_code'] ?? ''));
            $validated['account_type'] = $validated['account_type'] ?: $this->inferAccountTypeFromName($validated['account_name']);
        } elseif (empty($validated['account_type'])) {
            throw ValidationException::withMessages(['account_type' => 'Account type is required.']);
        }

        $validated['account_code'] = preg_replace('/\s+/', '', strtoupper(trim($validated['account_code'])));
        $branch = !empty($validated['branch_id']) ? Branch::find((int) $validated['branch_id']) : null;
        $validated['branch_code'] = $branch?->branch_code;

        if (!preg_match('/^\d+$/', (string) $validated['account_code'])) {
            throw ValidationException::withMessages(['account_code' => 'GL hierarchy codes must contain digits only.']);
        }

        $expectedLength = match ($validated['account_level']) {
            'account_id' => 1,
            'account_category' => 3,
            'sub_account' => 5,
            'account_detail' => 7,
        };

        if (strlen((string) $validated['account_code']) !== $expectedLength) {
            throw ValidationException::withMessages([
                'account_code' => "The {$this->glHierarchyLabel($validated['account_level'])} code must be {$expectedLength} digits.",
            ]);
        }

        $duplicateQuery = GlAccount::where('account_code', $validated['account_code'])
            ->when(
                filled($validated['branch_code']),
                fn ($query) => $query->where('branch_code', $validated['branch_code']),
                fn ($query) => $query->whereNull('branch_code')
            );
        if ($existing) {
            $duplicateQuery->where('id', '!=', $existing->id);
        }

        if ($duplicateQuery->exists()) {
            throw ValidationException::withMessages(['account_code' => 'The generated account code already exists.']);
        }

        $validated['parent_id'] = $this->resolveGlParentId(
            $validated['account_level'],
            $validated['parent_id'] ?? null,
            $validated['account_code'],
            $validated['branch_code'] ?? null
        );
        if ($validated['parent_id'] === false) {
            throw ValidationException::withMessages(['parent_id' => 'The selected parent account does not match this hierarchy code or branch scope.']);
        }

        unset($validated['account_level']);

        return $validated;
    }

    protected function inferAccountTypeFromName(string $accountName): string
    {
        $name = strtolower(trim($accountName));

        return match (true) {
            str_contains($name, 'asset'),
            str_contains($name, 'cash'),
            str_contains($name, 'bank'),
            str_contains($name, 'stock') => 'asset',

            str_contains($name, 'liability'),
            str_contains($name, 'payable'),
            str_contains($name, 'deposit') => 'liability',

            str_contains($name, 'equity'),
            str_contains($name, 'capital'),
            str_contains($name, 'reserve'),
            str_contains($name, 'fund') => 'equity',

            str_contains($name, 'income'),
            str_contains($name, 'revenue'),
            str_contains($name, 'sales'),
            str_contains($name, 'commission'),
            str_contains($name, 'interest') => 'income',

            default => 'expense',
        };
    }

    protected function redirectWithGlAccountFeedback(GlAccount $glAccount, string $defaultMessage)
    {
        $redirect = redirect()->route('superadmin.setup.index');

        if ($this->isTellerDetailAccount($glAccount)) {
            return $redirect
                ->with('success', 'New teller registered successfully.')
                ->with('setup_popup', [
                    'title' => 'Teller Registered',
                    'message' => $glAccount->account_code . ' - ' . $glAccount->account_name . ' has been saved as a teller detail account.',
                ]);
        }

        return $redirect->with('success', $defaultMessage);
    }

    protected function isTellerDetailAccount(GlAccount $glAccount): bool
    {
        return (int) $glAccount->hierarchy_level === 4
            && $glAccount->account_type === 'asset'
            && str_starts_with((string) $glAccount->account_code, '10202');
    }

    protected function validateBranch(Request $request, ?Branch $branch = null): array
    {
        return $request->validate([
            'branch_name' => 'required|string|max:255',
            'branch_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branches', 'branch_code')->ignore($branch?->id),
            ],
            'address' => 'required|string|max:500',
            'manager_name' => 'required|string|max:255',
        ]);
    }

    protected function validateClientPricing(Request $request): array
    {
        return $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'patient_type' => 'required|in:in_patient,out_patient',
            'price' => 'required|numeric|min:0',
            'billing_cycle_days' => 'required|integer|min:1|max:365',
            'expires_after_cycle' => 'nullable|boolean',
            'description' => 'nullable|string|max:255',
        ]);
    }

    protected function validateBankAccount(Request $request): array
    {
        return $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'gl_account_id' => 'nullable|exists:gl_accounts,id',
            'payment_channel' => 'required|in:bank,pos',
            'account_name' => 'required|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'account_identifier' => 'nullable|string|max:255',
        ]);
    }

    protected function validateCommunicationSetup(Request $request): array
    {
        return $request->validate([
            'channel_type' => 'required|in:sms,email',
            'provider_name' => 'required|string|max:255',
            'sender_name' => 'nullable|string|max:255',
            'configuration' => 'nullable|string',
            'birthday_subject' => 'nullable|string|max:255',
            'birthday_message' => 'nullable|string',
            'referral_subject' => 'nullable|string|max:255',
            'referral_message' => 'nullable|string',
        ]);
    }

    protected function prepareCommunicationSetupPayload(Request $request): array
    {
        $validated = $this->validateCommunicationSetup($request);

        $validated['birthday_subject'] = trim((string) ($validated['birthday_subject'] ?? '')) ?: CommunicationSetup::defaultBirthdaySubject();
        $validated['birthday_message'] = trim((string) ($validated['birthday_message'] ?? '')) ?: CommunicationSetup::defaultBirthdayMessage();
        $validated['referral_subject'] = trim((string) ($validated['referral_subject'] ?? '')) ?: CommunicationSetup::defaultReferralSubject();
        $validated['referral_message'] = trim((string) ($validated['referral_message'] ?? '')) ?: CommunicationSetup::defaultReferralMessage();

        return $validated;
    }

    protected function validateBillingRange(Request $request): array
    {
        return $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'range_name' => 'required|string|max:255',
            'minimum_amount' => 'required|numeric|min:0',
            'maximum_amount' => 'required|numeric|gte:minimum_amount',
        ]);
    }

    protected function redirectToSetup(string $anchor = '')
    {
        return redirect()->to(route('superadmin.setup.index') . $anchor);
    }

}
