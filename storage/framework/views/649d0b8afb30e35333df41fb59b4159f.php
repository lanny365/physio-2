<?php $__env->startSection('title', 'New Admission'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">New Admission</div>
            <div class="card-body">
                <form action="<?php echo e(route('admissions.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6 position-relative">
                            <label class="form-label">Patient</label>
                            <input type="hidden" name="patient_id" id="patient_id" required>
                            <input type="text" id="patient_search" class="form-control" autocomplete="off" placeholder="Type patient name or card number" required>
                            <div id="patient_suggestions" class="list-group position-absolute w-100 shadow-sm d-none" style="z-index: 20;"></div>
                            <small id="patient_search_help" class="text-muted">Suggestions appear as you type patient name or card number.</small>
                        </div>
                        <div class="col-md-6"><label class="form-label">Ward</label><select name="ward_id" class="form-select" required><option value="">Select ward</option><?php $__currentLoopData = $wards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ward): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($ward->id); ?>"><?php echo e($ward->ward_name); ?> (<?php echo e($ward->available_beds); ?> bed(s) free)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <div class="col-md-6"><label class="form-label">Admission Type</label><input type="text" class="form-control" value="IN-PATIENT" readonly></div>
                        <div class="col-md-6"><label class="form-label">Admission Date & Time</label><input type="datetime-local" name="admission_date" class="form-control" value="<?php echo e(now()->format('Y-m-d\TH:i')); ?>" required></div>
                        <div class="col-12"><label class="form-label">Notes</label><textarea name="admission_notes" class="form-control" rows="3"></textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Create Admission</button><a href="<?php echo e(route('admissions.index')); ?>" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const searchInput = document.getElementById('patient_search');
        const patientIdInput = document.getElementById('patient_id');
        const suggestionsBox = document.getElementById('patient_suggestions');
        const searchHelp = document.getElementById('patient_search_help');
        const patients = [
            <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                {
                    id: '<?php echo e($patient->id); ?>',
                    label: <?php echo json_encode($patient->patient_name . ($patient->card_number ? ' - ' . $patient->card_number : ''), 15, 512) ?>,
                    search: <?php echo json_encode(strtolower($patient->patient_name . ' ' . ($patient->card_number ?? '')), 15, 512) ?>
                },
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ];

        if (!searchInput || !patientIdInput || !suggestionsBox || !searchHelp) {
            return;
        }

        const hideSuggestions = () => {
            suggestionsBox.innerHTML = '';
            suggestionsBox.classList.add('d-none');
        };

        const selectPatient = (patient) => {
            searchInput.value = patient.label;
            patientIdInput.value = patient.id;
            searchHelp.textContent = 'Selected: ' + patient.label;
            hideSuggestions();
        };

        const renderSuggestions = (matches) => {
            suggestionsBox.innerHTML = '';

            if (!matches.length) {
                suggestionsBox.classList.add('d-none');
                searchHelp.textContent = 'No patient matches your search.';
                return;
            }

            matches.forEach((patient) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'list-group-item list-group-item-action';
                button.textContent = patient.label;
                button.addEventListener('click', () => selectPatient(patient));
                suggestionsBox.appendChild(button);
            });

            suggestionsBox.classList.remove('d-none');
            searchHelp.textContent = matches.length + ' patient(s) found.';
        };

        searchInput.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            patientIdInput.value = '';

            if (!term) {
                hideSuggestions();
                searchHelp.textContent = 'Suggestions appear as you type patient name or card number.';
                return;
            }

            const matches = patients.filter((patient) => patient.search.includes(term)).slice(0, 8);
            renderSuggestions(matches);

            if (matches.length === 1) {
                selectPatient(matches[0]);
            }
        });

        document.addEventListener('click', function (event) {
            if (!suggestionsBox.contains(event.target) && event.target !== searchInput) {
                hideSuggestions();
            }
        });
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views/admissions/create.blade.php ENDPATH**/ ?>