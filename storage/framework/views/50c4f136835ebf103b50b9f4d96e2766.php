

<?php $__env->startSection('title', 'Make Payment'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1><i class="fas fa-credit-card"></i> Make Payment</h1>
    <p class="text-muted">Process patient payment and wallet transactions</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                Payment Information
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('payments.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label for="patient_id" class="form-label">Patient *</label>
                        <select id="patient_id" name="patient_id" class="form-select <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required onchange="updatePatientWallet(this.value)">
                            <option value="">-- Select Patient --</option>
                            <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($patient->id); ?>" <?php echo e(old('patient_id') == $patient->id ? 'selected' : ''); ?>>
                                    <?php echo e($patient->name); ?> (<?php echo e($patient->card_number); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['patient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method *</label>
                                <select id="payment_method" name="payment_method" class="form-select <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <option value="">-- Select Method --</option>
                                    <option value="cash" <?php echo e(old('payment_method') == 'cash' ? 'selected' : ''); ?>>Cash</option>
                                    <option value="bank_transfer" <?php echo e(old('payment_method') == 'bank_transfer' ? 'selected' : ''); ?>>Bank Transfer</option>
                                    <option value="cheque" <?php echo e(old('payment_method') == 'cheque' ? 'selected' : ''); ?>>Cheque</option>
                                </select>
                                <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount (₦) *</label>
                                <input type="number" id="amount" name="amount" class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       placeholder="0.00" step="0.01" value="<?php echo e(old('amount')); ?>" required>
                                <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <div id="cheque-details" style="display: none;">
                        <div class="mb-3">
                            <label for="cheque_number" class="form-label">Cheque Number</label>
                            <input type="text" id="cheque_number" name="cheque_number" class="form-control" placeholder="CHQ-001234">
                        </div>
                    </div>

                    <div id="bank-details" style="display: none;">
                        <div class="mb-3">
                            <label for="bank_reference" class="form-label">Bank Reference / Transaction ID</label>
                            <input type="text" id="bank_reference" name="bank_reference" class="form-control" placeholder="Bank transaction reference">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Notes / Description</label>
                        <textarea id="description" name="description" class="form-control" rows="2" placeholder="Payment notes or remarks"><?php echo e(old('description')); ?></textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download"></i> Process Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                Patient Wallet
            </div>
            <div class="card-body" id="wallet-info">
                <p class="text-muted">Select a patient to view wallet balance</p>
            </div>
        </div>

        <div class="card bg-light">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Payment Types
            </div>
            <div class="card-body small">
                <p><strong>Cash:</strong> Direct cash payment at hospital.</p>
                <p><strong>Bank Transfer:</strong> Direct bank payment via account transfer.</p>
                <p><strong>Cheque:</strong> Payment via cheque with cheque number.</p>
            </div>
        </div>
    </div>
</div>

<script>
    const paymentMethodSelect = document.getElementById('payment_method');
    paymentMethodSelect.addEventListener('change', function() {
        document.getElementById('cheque-details').style.display = this.value === 'cheque' ? 'block' : 'none';
        document.getElementById('bank-details').style.display = this.value === 'bank_transfer' ? 'block' : 'none';
    });

    // Trigger on load if value exists
    paymentMethodSelect.dispatchEvent(new Event('change'));

    function updatePatientWallet(patientId) {
        if (!patientId) {
            document.getElementById('wallet-info').innerHTML = '<p class="text-muted">Select a patient to view wallet balance</p>';
            return;
        }

        fetch(`/api/patient/${patientId}/wallet`)
            .then(response => response.json())
            .then(data => {
                let html = `
                    <div class="mb-2">
                        <small class="text-muted">Balance</small>
                        <div class="h5">₦${parseFloat(data.balance).toLocaleString()}</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Amount Owed</small>
                        <div class="h5 text-danger">₦${parseFloat(data.amount_owed).toLocaleString()}</div>
                    </div>
                `;
                document.getElementById('wallet-info').innerHTML = html;
            })
            .catch(() => {
                document.getElementById('wallet-info').innerHTML = '<p class="text-muted">Error loading wallet info</p>';
            });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\payments\create.blade.php ENDPATH**/ ?>