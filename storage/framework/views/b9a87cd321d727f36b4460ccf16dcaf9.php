<?php $__env->startSection('title', 'Make Payment'); ?>

<?php
    $patientLookup = $patients->map(function ($patient) {
        return [
            'id' => $patient->id,
            'label' => $patient->patient_name . ' (' . ($patient->card_number ?: 'No Card') . ')',
            'patient_name' => $patient->patient_name,
            'card_number' => $patient->card_number ?: 'No Card',
            'branch' => $patient->branch->branch_name ?? 'Central Office',
            'patient_type' => $patient->patient_type,
            'in_price' => $patient->in_patient_price,
            'out_price' => $patient->out_patient_price,
            'active_price' => $patient->active_price,
            'discounted' => (bool) $patient->has_discount_override,
            'discount_note' => $patient->discount_override_note,
            'preferred_billing_mode' => $patient->preferred_billing_mode,
            'preferred_billing_range_id' => $patient->preferred_billing_range_id,
        ];
    })->values();
?>

<?php $__env->startPush('styles'); ?>
<style>
    .cashier-payment-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 1.5rem;
        align-items: start;
    }

    .cashier-payment-side {
        position: sticky;
        top: 90px;
    }

    .cashier-payment-card,
    .cashier-payment-summary {
        border: 1px solid #dfe6ee;
        box-shadow: 0 12px 26px rgba(17, 37, 63, 0.06);
    }

    .cashier-section {
        border: 1px solid #e6ecf3;
        border-radius: 0.65rem;
        padding: 1rem;
        background: #fbfcfe;
    }

    .cashier-section-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #47617d;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.9rem;
    }

    .cashier-patient-chip {
        display: grid;
        gap: 0.3rem;
        padding: 0.9rem;
        border: 1px solid #e3e9f1;
        border-radius: 0.65rem;
        background: #f8fafc;
    }

    .cashier-summary-label {
        font-size: 0.75rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #6f7f91;
        font-weight: 700;
    }

    .cashier-summary-value {
        color: #23384f;
        font-weight: 700;
    }

    .cashier-total {
        font-size: 2rem;
        font-weight: 800;
        color: #0d6efd;
        line-height: 1;
    }

    @media (max-width: 1199px) {
        .cashier-payment-shell {
            grid-template-columns: 1fr;
        }

        .cashier-payment-side {
            position: static;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-coins"></i> Make Payment</h1>
        <p class="text-muted mb-0">Record patient payments, apply discount overrides correctly, and review a live payment summary before saving.</p>
    </div>
</div>

<div class="cashier-payment-shell">
    <div>
        <div class="card cashier-payment-card">
            <div class="card-body p-4">
                <form action="<?php echo e(route('cashier.make-payment.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="apply_discount" value="0">

                    <div class="cashier-section mb-4">
                        <div class="cashier-section-title">Patient Selection</div>
                        <div class="position-relative">
                            <label class="form-label">Patient</label>
                            <input type="hidden" name="patient_id" id="patient_id" value="<?php echo e(old('patient_id')); ?>" required>
                            <input
                                type="text"
                                id="patient_search"
                                class="form-control"
                                placeholder="Search patient by name or card number"
                                autocomplete="off"
                                value=""
                                required
                            >
                            <div id="patient_suggestions" class="list-group position-absolute w-100 mt-1 shadow-sm d-none" style="z-index: 1050;"></div>
                            <div class="form-text">Start typing patient name or card number to load billing details.</div>
                        </div>
                    </div>

                    <div class="cashier-section mb-4">
                        <div class="cashier-section-title">Payment Details</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Amount</label>
                                <input type="number" step="0.01" min="0.01" name="amount" id="amount" class="form-control" value="<?php echo e(old('amount')); ?>" required>
                                <small id="amount_help" class="text-muted">Amount can be auto-filled from the configured patient pricing.</small>
                                <div id="pricing_preview" class="small text-primary mt-1"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Payment Type</label>
                                <select name="payment_type" id="payment_type" class="form-select" required>
                                    <option value="cash" <?php if(old('payment_type', 'cash') === 'cash'): echo 'selected'; endif; ?>>Cash</option>
                                    <option value="bank_transfer" <?php if(old('payment_type') === 'bank_transfer'): echo 'selected'; endif; ?>>Bank</option>
                                    <option value="pos" <?php if(old('payment_type') === 'pos'): echo 'selected'; endif; ?>>POS</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Client Billing Option</label>
                                <select name="billing_category" id="billing_category" class="form-select" required>
                                    <option value="in_ward" <?php if(old('billing_category') === 'in_ward'): echo 'selected'; endif; ?>>In-Ward</option>
                                    <option value="out_ward" <?php if(old('billing_category', 'out_ward') === 'out_ward'): echo 'selected'; endif; ?>>Out-Ward</option>
                                    <option value="range_billing" <?php if(old('billing_category') === 'range_billing'): echo 'selected'; endif; ?>>Range Billing</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Transaction Reference</label>
                                <input type="text" name="payment_reference" class="form-control" value="<?php echo e(old('payment_reference')); ?>">
                                <div class="form-text">Leave blank to auto-generate a reference. Format used: <span class="fw-semibold">IN/26/0000001</span>, <span class="fw-semibold">OU/26/0000001</span>, <span class="fw-semibold">BL/26/0000001</span>, or <span class="fw-semibold">DS/26/0000001</span>.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Bank / POS Setup</label>
                                <select name="bank_account_id" id="bank_account_id" class="form-select" required>
                                    <option value="">Select bank or POS GL</option>
                                    <?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($account->id); ?>" <?php if((string) old('bank_account_id') === (string) $account->id): echo 'selected'; endif; ?>>
                                            <?php echo e($account->bank_name ?: $account->account_name); ?> - <?php echo e($account->branch->branch_name ?? 'Central Office'); ?><?php echo e($account->glAccount ? ' | GL: ' . $account->glAccount->account_code : ''); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="form-text">Every cashier deposit debits the selected bank or POS GL and credits 2010101.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Billing Range</label>
                                <select name="billing_range_id" id="billing_range_id" class="form-select">
                                    <option value="">Pick if using range billing</option>
                                    <?php $__currentLoopData = $billingRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $range): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option
                                            value="<?php echo e($range->id); ?>"
                                            data-min="<?php echo e($range->minimum_amount); ?>"
                                            data-max="<?php echo e($range->maximum_amount); ?>"
                                            <?php if((string) old('billing_range_id') === (string) $range->id): echo 'selected'; endif; ?>
                                        >
                                            <?php echo e($range->range_name); ?> - N<?php echo e(number_format($range->minimum_amount, 2)); ?> to N<?php echo e(number_format($range->maximum_amount, 2)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="cashier-section mb-4">
                        <div class="cashier-section-title">Discount Override</div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="apply_discount" id="apply_discount" value="1" <?php if(old('apply_discount')): echo 'checked'; endif; ?>>
                            <label class="form-check-label" for="apply_discount">Apply discount override for this client</label>
                        </div>
                        <div class="form-text mb-3">Use this only for standard in-ward or out-ward billing. Range billing does not accept discount override.</div>

                        <div class="row g-3">
                            <div class="col-md-6 d-none" id="discount_amount_wrapper">
                                <label class="form-label">Discounted Client Price</label>
                                <input type="number" step="0.01" min="0.01" name="discount_amount" id="discount_amount" class="form-control" value="<?php echo e(old('discount_amount')); ?>">
                            </div>

                            <div class="col-md-6 d-none" id="discount_note_wrapper">
                                <label class="form-label">Discount Note</label>
                                <input type="text" name="discount_note" id="discount_note" class="form-control" placeholder="Reason for discount" value="<?php echo e(old('discount_note')); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="cashier-section">
                        <div class="cashier-section-title">Narration</div>
                        <label class="form-label">Notes</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control"><?php echo e(old('notes')); ?></textarea>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Record Payment</button>
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <aside class="cashier-payment-side">
        <div class="card cashier-payment-summary">
            <div class="card-header bg-light">Payment Summary</div>
            <div class="card-body">
                <div class="cashier-patient-chip mb-3">
                    <div class="cashier-summary-label">Selected Patient</div>
                    <div id="summary_patient_name" class="cashier-summary-value">No patient selected</div>
                    <div id="summary_patient_meta" class="text-muted small">Choose a patient to preview pricing and discount state.</div>
                </div>

                <div class="mb-3">
                    <div class="cashier-summary-label">Amount to Record</div>
                    <div id="summary_amount" class="cashier-total">N0.00</div>
                </div>

                <div class="mb-3">
                    <div class="cashier-summary-label">Billing Mode</div>
                    <div id="summary_billing" class="cashier-summary-value">Not set</div>
                </div>

                <div class="mb-3">
                    <div class="cashier-summary-label">Payment Method</div>
                    <div id="summary_payment_type" class="cashier-summary-value">Cash</div>
                </div>

                <div>
                    <div class="cashier-summary-label">Discount Status</div>
                    <div id="summary_discount" class="cashier-summary-value">No discount override</div>
                </div>
            </div>
        </div>
    </aside>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const patientIdInput = document.getElementById('patient_id');
        const patientSearchInput = document.getElementById('patient_search');
        const patientSuggestions = document.getElementById('patient_suggestions');
        const billingCategorySelect = document.getElementById('billing_category');
        const billingRangeSelect = document.getElementById('billing_range_id');
        const paymentTypeSelect = document.getElementById('payment_type');
        const amountInput = document.getElementById('amount');
        const amountHelp = document.getElementById('amount_help');
        const pricingPreview = document.getElementById('pricing_preview');
        const notesInput = document.getElementById('notes');
        const discountToggle = document.getElementById('apply_discount');
        const discountAmountWrapper = document.getElementById('discount_amount_wrapper');
        const discountAmountInput = document.getElementById('discount_amount');
        const discountNoteWrapper = document.getElementById('discount_note_wrapper');
        const discountNoteInput = document.getElementById('discount_note');
        const summaryPatientName = document.getElementById('summary_patient_name');
        const summaryPatientMeta = document.getElementById('summary_patient_meta');
        const summaryAmount = document.getElementById('summary_amount');
        const summaryBilling = document.getElementById('summary_billing');
        const summaryPaymentType = document.getElementById('summary_payment_type');
        const summaryDiscount = document.getElementById('summary_discount');
        const patients = <?php echo json_encode($patientLookup, 15, 512) ?>;
        const initialPatientId = <?php echo json_encode((string) old('patient_id'), 15, 512) ?>;

        let selectedPatient = null;
        let notesManuallyEdited = false;

        if (!patientIdInput || !patientSearchInput || !patientSuggestions || !billingCategorySelect || !billingRangeSelect || !paymentTypeSelect || !amountInput || !amountHelp || !pricingPreview || !notesInput || !discountToggle || !discountAmountWrapper || !discountAmountInput || !discountNoteWrapper || !discountNoteInput) {
            return;
        }

        const getSelectedPatient = () => selectedPatient;

        const setSelectedPatient = (patient) => {
            selectedPatient = patient;
            patientIdInput.value = patient ? patient.id : '';
            patientSearchInput.value = patient ? patient.label : '';
            patientSuggestions.classList.add('d-none');
            renderSummary();
        };

        const renderSuggestions = (matches) => {
            patientSuggestions.innerHTML = '';

            if (!matches.length) {
                patientSuggestions.classList.add('d-none');
                return;
            }

            matches.forEach((patient) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'list-group-item list-group-item-action';
                button.textContent = patient.label;
                button.addEventListener('click', function () {
                    setSelectedPatient(patient);
                    applyPreferredBillingMode();
                    syncDiscountInputsFromPatient();
                    notesManuallyEdited = false;
                    updateAmount();
                    updateNotes();
                });
                patientSuggestions.appendChild(button);
            });

            patientSuggestions.classList.remove('d-none');
        };

        const syncDiscountInputsFromPatient = () => {
            const patient = getSelectedPatient();

            discountToggle.checked = !!(patient && patient.discounted);
            discountAmountInput.value = patient && patient.discounted && patient.active_price
                ? Number(patient.active_price).toFixed(2)
                : '';
            discountNoteInput.value = patient ? (patient.discount_note || '') : '';
        };

        const applyPreferredBillingMode = () => {
            const patient = getSelectedPatient();

            if (!patient) {
                return;
            }

            if (patient.preferred_billing_mode === 'range_billing' && patient.preferred_billing_range_id) {
                billingCategorySelect.value = 'range_billing';
                billingRangeSelect.value = String(patient.preferred_billing_range_id);
                return;
            }

            syncBillingCategoryWithPatient();
            billingRangeSelect.value = '';
        };

        const getPreferredBillingCategory = () => {
            const patient = getSelectedPatient();

            if (!patient) {
                return '';
            }

            return patient.patient_type === 'in_patient' ? 'in_ward' : 'out_ward';
        };

        const syncBillingCategoryWithPatient = () => {
            const preferredBillingCategory = getPreferredBillingCategory();

            if (preferredBillingCategory) {
                billingCategorySelect.value = preferredBillingCategory;
            }
        };

        const renderSummary = () => {
            const patient = getSelectedPatient();
            const amountValue = amountInput.value ? Number(amountInput.value).toFixed(2) : '0.00';
            const selectedRange = billingRangeSelect.options[billingRangeSelect.selectedIndex];
            const billingLabel = billingCategorySelect.value === 'range_billing'
                ? (selectedRange && selectedRange.value ? 'Range Billing - ' + selectedRange.text : 'Range Billing')
                : billingCategorySelect.value.replace('_', ' ').replace(/\b\w/g, (char) => char.toUpperCase());

            summaryPatientName.textContent = patient ? patient.patient_name : 'No patient selected';
            summaryPatientMeta.textContent = patient
                ? patient.card_number + ' | ' + patient.branch + ' | ' + patient.patient_type.replace('_', '-').toUpperCase()
                : 'Choose a patient to preview pricing and discount state.';
            summaryAmount.textContent = 'N' + amountValue;
            summaryBilling.textContent = billingLabel || 'Not set';
            summaryPaymentType.textContent = paymentTypeSelect.value.replace('_', ' ').replace(/\b\w/g, (char) => char.toUpperCase());
            summaryDiscount.textContent = discountToggle.checked
                ? 'Discount override active' + (discountAmountInput.value ? ' at N' + Number(discountAmountInput.value).toFixed(2) : '')
                : 'No discount override';
        };

        const syncDiscountState = () => {
            const patient = getSelectedPatient();
            const discountAllowed = !!patient && billingCategorySelect.value !== 'range_billing';

            discountToggle.disabled = !discountAllowed;
            discountAmountWrapper.classList.toggle('d-none', !discountAllowed || !discountToggle.checked);
            discountNoteWrapper.classList.toggle('d-none', !discountAllowed || !discountToggle.checked);

            if (!discountAllowed) {
                discountToggle.checked = false;
                discountAmountInput.required = false;
                discountAmountInput.value = '';
                discountNoteInput.value = '';
                renderSummary();
                return;
            }

            discountAmountInput.required = discountToggle.checked;

            if (discountToggle.checked && !discountAmountInput.value && amountInput.value) {
                discountAmountInput.value = Number(amountInput.value).toFixed(2);
            }

            renderSummary();
        };

        const applyConfiguredPricing = (patient, billingCategory) => {
            if (discountToggle.checked && discountAmountInput.value) {
                amountInput.readOnly = true;
                amountInput.value = Number(discountAmountInput.value).toFixed(2);
                amountHelp.textContent = 'Amount loaded from the discount override you are about to save.';
                pricingPreview.textContent = 'Discounted price: N' + Number(discountAmountInput.value).toFixed(2);
                renderSummary();
                return;
            }

            const pricing = billingCategory === 'in_ward' ? patient.in_price : patient.out_price;

            if (!pricing) {
                amountInput.readOnly = false;
                amountHelp.textContent = 'No configured client pricing was found for this patient type. Enter amount manually.';
                pricingPreview.textContent = '';
                renderSummary();
                return;
            }

            amountInput.readOnly = true;
            amountInput.value = Number(pricing).toFixed(2);
            amountHelp.textContent = 'Amount loaded from configured client pricing.';
            pricingPreview.textContent = 'Configured price: N' + Number(pricing).toFixed(2);
            renderSummary();
        };

        const updateNotes = () => {
            if (notesManuallyEdited && notesInput.value.trim() !== '') {
                return;
            }

            const patient = getSelectedPatient();

            if (!patient) {
                notesInput.value = '';
                return;
            }

            let note = 'Payment received from ' + patient.label + ' via ' + paymentTypeSelect.value.replace('_', ' ') + '.';

            if (billingCategorySelect.value === 'range_billing') {
                const selectedRange = billingRangeSelect.options[billingRangeSelect.selectedIndex];
                note += selectedRange && selectedRange.value
                    ? ' Billing option: Range Billing (' + selectedRange.text + ').'
                    : ' Billing option: Range Billing.';
            } else if (billingCategorySelect.value === 'in_ward') {
                note += ' Billing option: In-Ward.';
            } else if (billingCategorySelect.value === 'out_ward') {
                note += ' Billing option: Out-Ward.';
            }

            if (discountToggle.checked && discountAmountInput.value) {
                note += ' Discount override saved at N' + Number(discountAmountInput.value).toFixed(2) + '.';
            }

            notesInput.value = note;
        };

        const updateAmount = () => {
            const patient = getSelectedPatient();

            if (!patient) {
                amountHelp.textContent = 'Select a patient to load billing price.';
                pricingPreview.textContent = '';
                amountInput.readOnly = false;
                amountInput.value = '';
                syncDiscountState();
                renderSummary();
                return;
            }

            if (billingCategorySelect.value === 'range_billing') {
                const selectedRange = billingRangeSelect.options[billingRangeSelect.selectedIndex];
                amountInput.readOnly = false;
                syncDiscountState();

                if (selectedRange && selectedRange.value) {
                    amountInput.value = selectedRange.dataset.min || '';
                    amountHelp.textContent = 'Amount starts from the selected billing range minimum.';
                    pricingPreview.textContent = selectedRange.text;
                } else {
                    amountHelp.textContent = 'Select a billing range to guide the amount.';
                    pricingPreview.textContent = '';
                }

                renderSummary();
                return;
            }

            syncDiscountState();
            applyConfiguredPricing(patient, billingCategorySelect.value);
            updateNotes();
        };

        patientSearchInput.addEventListener('input', function () {
            const keyword = patientSearchInput.value.trim().toLowerCase();

            if (!keyword) {
                setSelectedPatient(null);
                billingRangeSelect.value = '';
                renderSuggestions([]);
                updateAmount();
                updateNotes();
                return;
            }

            const matches = patients.filter((patient) => patient.label.toLowerCase().includes(keyword));
            const exactMatch = matches.find((patient) => patient.label.toLowerCase() === keyword);

            if (exactMatch) {
                setSelectedPatient(exactMatch);
                applyPreferredBillingMode();
                syncDiscountInputsFromPatient();
            } else if (!selectedPatient || selectedPatient.label.toLowerCase() !== keyword) {
                setSelectedPatient(null);
            }

            renderSuggestions(matches.slice(0, 8));
            updateAmount();
            updateNotes();
        });

        patientSearchInput.addEventListener('focus', function () {
            const keyword = patientSearchInput.value.trim().toLowerCase();
            const matches = keyword
                ? patients.filter((patient) => patient.label.toLowerCase().includes(keyword))
                : patients.slice(0, 8);

            renderSuggestions(matches.slice(0, 8));
        });

        patientSearchInput.addEventListener('blur', function () {
            window.setTimeout(function () {
                patientSuggestions.classList.add('d-none');
            }, 150);
        });

        billingCategorySelect.addEventListener('change', function () {
            if (billingCategorySelect.value !== 'range_billing') {
                const preferredBillingCategory = getPreferredBillingCategory();

                if (preferredBillingCategory && billingCategorySelect.value !== preferredBillingCategory) {
                    billingCategorySelect.value = preferredBillingCategory;
                }

                billingRangeSelect.value = '';
            }

            updateAmount();
            updateNotes();
            renderSummary();
        });

        billingRangeSelect.addEventListener('change', function () {
            updateAmount();
            updateNotes();
            renderSummary();
        });

        discountToggle.addEventListener('change', function () {
            syncDiscountState();
            updateAmount();
            updateNotes();
            renderSummary();
        });

        discountAmountInput.addEventListener('input', function () {
            if (discountToggle.checked) {
                updateAmount();
                updateNotes();
                renderSummary();
            }
        });

        amountInput.addEventListener('input', renderSummary);

        paymentTypeSelect.addEventListener('change', function () {
            updateNotes();
            renderSummary();
        });

        notesInput.addEventListener('input', function () {
            notesManuallyEdited = notesInput.value.trim() !== '';
        });

        if (initialPatientId) {
            const existingPatient = patients.find((patient) => String(patient.id) === initialPatientId);

            if (existingPatient) {
                setSelectedPatient(existingPatient);
                applyPreferredBillingMode();
                syncDiscountInputsFromPatient();
            }
        }

        updateAmount();
        updateNotes();
        renderSummary();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\cashier\payments\make-payment.blade.php ENDPATH**/ ?>