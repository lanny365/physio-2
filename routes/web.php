<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareStaffController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessengerController;
use App\Http\Controllers\PhysioAssessmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SuperAdminSetupController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\WardManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost']);
Route::get('/login/password-age', [AuthController::class, 'passwordAgePreview'])->name('login.password-age');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/password/change', [AuthController::class, 'editPassword'])->name('password.edit');
    Route::put('/password/change', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::get('/password-manager', [AuthController::class, 'editPassword'])->name('password.manager');
    Route::put('/password-manager', [AuthController::class, 'updatePassword'])->name('password.manager.update');

    Route::middleware('password.expiry')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/messenger', [MessengerController::class, 'index'])->name('messenger.index');
        Route::get('/messenger/alerts', [MessengerController::class, 'alerts'])->name('messenger.alerts');
        Route::get('/messenger/thread', [MessengerController::class, 'fetch'])->name('messenger.fetch');
        Route::post('/messenger/messages', [MessengerController::class, 'store'])->name('messenger.store');

        Route::resource('users', UserManagementController::class);
        Route::put('/users/{user}/permissions', [UserManagementController::class, 'updatePermissions'])->name('users.permissions.update');
        Route::post('/users/{user}/activate', [UserManagementController::class, 'activate'])->name('users.activate');
        Route::post('/users/{user}/deactivate', [UserManagementController::class, 'deactivate'])->name('users.deactivate');
        Route::get('/users/{user}/audit-trail', [UserManagementController::class, 'auditTrail'])->name('users.audit-trail');
        Route::get('/audit-trails', [UserManagementController::class, 'allAuditTrails'])->name('audit-trails.index');

        Route::resource('wards', WardManagementController::class);

        Route::resource('admissions', AdmissionController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('/admissions/{admission}/discharge', [AdmissionController::class, 'discharge'])->name('admissions.discharge');
        Route::post('/admissions/{admission}/cancel', [AdmissionController::class, 'cancel'])->name('admissions.cancel');

        Route::prefix('care/patients')->name('care.patients.')->group(function () {
            Route::get('/', [CareStaffController::class, 'indexPatients'])->name('index');
            Route::get('/create', [CareStaffController::class, 'createPatient'])->name('create');
            Route::post('/', [CareStaffController::class, 'storePatient'])->name('store');
            Route::get('/{patient}', [CareStaffController::class, 'showPatient'])->name('show');
            Route::get('/{patient}/edit', [CareStaffController::class, 'editPatient'])->name('edit');
            Route::put('/{patient}', [CareStaffController::class, 'updatePatient'])->name('update');
        });
        Route::get('/care/reports/patient-report', [CareStaffController::class, 'patientReport'])->name('care.reports.patient-report');

        Route::prefix('physiotherapy/assessments')->name('physiotherapy.assessments.')->group(function () {
            Route::get('/', [PhysioAssessmentController::class, 'index'])->name('index');
            Route::get('/medical-history', [PhysioAssessmentController::class, 'medicalHistory'])->name('medical-history');
            Route::get('/billing', [PhysioAssessmentController::class, 'billing'])->name('billing');
            Route::post('/{patient}/billing', [PhysioAssessmentController::class, 'assignBilling'])->name('billing.assign');
            Route::get('/{patient}/create', [PhysioAssessmentController::class, 'create'])->name('create');
            Route::post('/{patient}', [PhysioAssessmentController::class, 'store'])->name('store');
            Route::get('/{patient}/edit', [PhysioAssessmentController::class, 'edit'])->name('edit');
            Route::put('/{patient}', [PhysioAssessmentController::class, 'update'])->name('update');
        });

        Route::prefix('cashier')->name('cashier.')->group(function () {
            Route::get('/make-payment', [CashierController::class, 'create'])->name('make-payment');
            Route::post('/make-payment', [CashierController::class, 'store'])->name('make-payment.store');
            Route::get('/payments/{payment}/receipt', [CashierController::class, 'receipt'])->name('payments.receipt');
            Route::get('/reports/payments', [CashierController::class, 'report'])->name('reports.payments');
            Route::get('/patient-wallets', [AccountController::class, 'patientWalletOverview'])->name('patient-wallets');
        });

        Route::prefix('account')->name('account.')->group(function () {
            Route::get('/journal/create', [AccountController::class, 'postJournal'])->name('journal.create');
            Route::post('/journal', [AccountController::class, 'storeJournal'])->name('journal.store');
            Route::get('/journal', [AccountController::class, 'journalIndex'])->name('journal.index');

            Route::get('/expenses/create', [AccountController::class, 'postExpense'])->name('expenses.create');
            Route::post('/expenses', [AccountController::class, 'storeExpense'])->name('expenses.store');
            Route::get('/expenses', [AccountController::class, 'expenseIndex'])->name('expenses.index');

            Route::get('/budgets/create', [AccountController::class, 'createBudget'])->name('budgets.create');
            Route::post('/budgets', [AccountController::class, 'storeBudget'])->name('budgets.store');
            Route::get('/budgets', [AccountController::class, 'budgetIndex'])->name('budgets.index');

            Route::get('/gl-setup', [AccountController::class, 'glSetup'])->name('gl-setup.index');
            Route::post('/gl-setup', [AccountController::class, 'storeGlAccount'])->name('gl-setup.store');
            Route::put('/gl-setup/{glAccount}', [AccountController::class, 'updateGlAccount'])->name('gl-setup.update');
            Route::delete('/gl-setup/{glAccount}', [AccountController::class, 'destroyGlAccount'])->name('gl-setup.destroy');

            Route::get('/cash', [AccountController::class, 'retrieveCash'])->name('cash.index');

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('/patient-wallets', [AccountController::class, 'patientWalletOverview'])->name('patient-wallets');
                Route::get('/patient-ledger', [AccountController::class, 'patientLedger'])->name('patient-ledger');
                Route::get('/patient-ledger/export/excel', [AccountController::class, 'exportPatientLedgerExcel'])->name('patient-ledger.export.excel');
                Route::get('/patient-ledger/export/pdf', [AccountController::class, 'exportPatientLedgerPdf'])->name('patient-ledger.export.pdf');
                Route::get('/account-id', [AccountController::class, 'accountIdReport'])->name('account-id');
                Route::get('/chart-of-accounts', [AccountController::class, 'chartOfAccounts'])->name('chart-of-accounts');
                Route::get('/chart-of-accounts/export/excel', [AccountController::class, 'exportChartOfAccountsExcel'])->name('chart-of-accounts.export.excel');
                Route::get('/chart-of-accounts/export/pdf', [AccountController::class, 'exportChartOfAccountsPdf'])->name('chart-of-accounts.export.pdf');
                Route::get('/balance-sheet', [AccountController::class, 'balanceSheet'])->name('balance-sheet');
                Route::get('/trial-balance', [AccountController::class, 'trialBalance'])->name('trial-balance');
                Route::get('/trial-balance/export/excel', [AccountController::class, 'exportTrialBalanceExcel'])->name('trial-balance.export.excel');
                Route::get('/trial-balance/export/pdf', [AccountController::class, 'exportTrialBalancePdf'])->name('trial-balance.export.pdf');
                Route::get('/profit-loss', [AccountController::class, 'profitLossReport'])->name('profit-loss');
                Route::get('/profit-loss/export/excel', [AccountController::class, 'exportProfitLossExcel'])->name('profit-loss.export.excel');
                Route::get('/profit-loss/export/pdf', [AccountController::class, 'exportProfitLossPdf'])->name('profit-loss.export.pdf');
                Route::get('/cash-flow', [AccountController::class, 'cashFlowReport'])->name('cash-flow');
            });
        });

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/admitted-discharged', [ReportController::class, 'admissionsReport'])->name('admitted-discharged');
            Route::get('/admissions', [ReportController::class, 'admissionsReport'])->name('admissions');
            Route::get('/ward-occupancy', [ReportController::class, 'wardOccupancyReport'])->name('ward-occupancy');
            Route::get('/demographics', [ReportController::class, 'patientDemographicsReport'])->name('demographics');
            Route::get('/revenue', [ReportController::class, 'revenueReport'])->name('revenue');
            Route::get('/training-manual', [ReportController::class, 'trainingManual'])->name('training-manual');
            Route::get('/training-manual/export/pdf', [ReportController::class, 'exportTrainingManualPdf'])->name('training-manual.export.pdf');
            Route::get('/account-id', [AccountController::class, 'accountIdReport'])->name('account-id');
            Route::get('/chart-of-accounts', [AccountController::class, 'chartOfAccounts'])->name('chart-of-accounts');
            Route::get('/chart-of-accounts/export/excel', [AccountController::class, 'exportChartOfAccountsExcel'])->name('chart-of-accounts.export.excel');
            Route::get('/chart-of-accounts/export/pdf', [AccountController::class, 'exportChartOfAccountsPdf'])->name('chart-of-accounts.export.pdf');
            Route::get('/balance-sheet', [AccountController::class, 'balanceSheet'])->name('balance-sheet');
            Route::get('/trial-balance', [AccountController::class, 'trialBalance'])->name('trial-balance');
            Route::get('/profit-loss', [AccountController::class, 'profitLossReport'])->name('profit-loss');
            Route::get('/cash-flow', [AccountController::class, 'cashFlowReport'])->name('cash-flow');
        });

        Route::prefix('superadmin/setup')->name('superadmin.setup.')->group(function () {
            Route::get('/', [SuperAdminSetupController::class, 'index'])->name('index');
            Route::get('/communication-log', [SuperAdminSetupController::class, 'communicationLog'])->name('communication.log');
            Route::post('/branches', [SuperAdminSetupController::class, 'storeBranch'])->name('branches.store');
            Route::put('/branches/{branch}', [SuperAdminSetupController::class, 'updateBranch'])->name('branches.update');
            Route::delete('/branches/{branch}', [SuperAdminSetupController::class, 'destroyBranch'])->name('branches.destroy');
            Route::post('/client-pricing', [SuperAdminSetupController::class, 'storeClientPricing'])->name('client-pricing.store');
            Route::put('/client-pricing/{clientPricing}', [SuperAdminSetupController::class, 'updateClientPricing'])->name('client-pricing.update');
            Route::delete('/client-pricing/{clientPricing}', [SuperAdminSetupController::class, 'destroyClientPricing'])->name('client-pricing.destroy');
            Route::post('/bank-accounts', [SuperAdminSetupController::class, 'storeBankAccount'])->name('bank-accounts.store');
            Route::put('/bank-accounts/{bankAccount}', [SuperAdminSetupController::class, 'updateBankAccount'])->name('bank-accounts.update');
            Route::delete('/bank-accounts/{bankAccount}', [SuperAdminSetupController::class, 'destroyBankAccount'])->name('bank-accounts.destroy');
            Route::post('/cashiers', [SuperAdminSetupController::class, 'storeCashier'])->name('cashiers.store');
            Route::delete('/cashiers/{user}/detach', [SuperAdminSetupController::class, 'detachCashier'])->name('cashiers.detach');
            Route::post('/communication', [SuperAdminSetupController::class, 'storeCommunicationSetup'])->name('communication.store');
            Route::post('/communication/test', [SuperAdminSetupController::class, 'testCommunicationSetup'])->name('communication.test');
            Route::put('/communication/{communication}', [SuperAdminSetupController::class, 'updateCommunicationSetup'])->name('communication.update');
            Route::delete('/communication/{communication}', [SuperAdminSetupController::class, 'destroyCommunicationSetup'])->name('communication.destroy');
            Route::post('/billing-ranges', [SuperAdminSetupController::class, 'storeBillingRange'])->name('billing-ranges.store');
            Route::put('/billing-ranges/{billingRange}', [SuperAdminSetupController::class, 'updateBillingRange'])->name('billing-ranges.update');
            Route::delete('/billing-ranges/{billingRange}', [SuperAdminSetupController::class, 'destroyBillingRange'])->name('billing-ranges.destroy');
            Route::post('/gl-accounts', [SuperAdminSetupController::class, 'storeGlAccount'])->name('gl-accounts.store');
            Route::put('/gl-accounts/{glAccount}', [SuperAdminSetupController::class, 'updateGlAccount'])->name('gl-accounts.update');
            Route::delete('/gl-accounts/{glAccount}', [SuperAdminSetupController::class, 'destroyGlAccount'])->name('gl-accounts.destroy');
        });
    });
});
