<?php $__env->startSection('title', 'Communication Dispatch Log'); ?>

<?php
    $pageTitle = 'Communication Dispatch Log';
    $pageSubtitle = 'Track birthday and referral appreciation messages by recipient, status, and delivery channel.';
    $pageIcon = 'fas fa-paper-plane';
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1"><i class="fas fa-paper-plane"></i> Communication Dispatch Log</h1>
        <p class="text-muted mb-0">Review queued, sent, and failed patient communication activity in one place.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('superadmin.setup.index')); ?>#communication-setup" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Setup
        </a>
    </div>
</div>

<div class="alert alert-light border shadow-sm mb-4">
    <div class="fw-semibold mb-2">
        <i class="fas fa-circle-check text-success me-1"></i> Check Successful Delivery Here
    </div>
    <div class="small text-muted mb-3">
        A message is successfully delivered when the log shows <strong>SENT</strong> and a real value in <strong>Sent Time</strong>. Use the quick buttons below to jump straight to successful records.
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent'])); ?>" class="btn btn-success btn-sm">
            <i class="fas fa-check me-1"></i> All Successful Deliveries
        </a>
        <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent', 'channel_type' => 'sms'])); ?>" class="btn btn-outline-success btn-sm">
            <i class="fas fa-message me-1"></i> Successful SMS
        </a>
        <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent', 'channel_type' => 'email'])); ?>" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-envelope me-1"></i> Successful Email
        </a>
        <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent', 'message_type' => 'test_message'])); ?>" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-vial-circle-check me-1"></i> Successful Test Messages
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Dispatches</div>
                <div class="display-6 fw-bold"><?php echo e(number_format($summary['total'])); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Queued</div>
                <div class="display-6 fw-bold text-warning"><?php echo e(number_format($summary['queued'])); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Sent</div>
                <div class="display-6 fw-bold text-success"><?php echo e(number_format($summary['sent'])); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Failed</div>
                <div class="display-6 fw-bold text-danger"><?php echo e(number_format($summary['failed'])); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('superadmin.setup.communication.log')); ?>" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="<?php echo e($filters['search']); ?>"
                    placeholder="Recipient, patient, card number"
                >
            </div>
            <div class="col-md-3">
                <label class="form-label">Channel</label>
                <select name="channel_type" class="form-select">
                    <option value="">All Channels</option>
                    <option value="sms" <?php if($filters['channel_type'] === 'sms'): echo 'selected'; endif; ?>>SMS</option>
                    <option value="email" <?php if($filters['channel_type'] === 'email'): echo 'selected'; endif; ?>>Email</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Message Type</label>
                <select name="message_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="birthday" <?php if($filters['message_type'] === 'birthday'): echo 'selected'; endif; ?>>Birthday</option>
                    <option value="referral_appreciation" <?php if($filters['message_type'] === 'referral_appreciation'): echo 'selected'; endif; ?>>Referral Appreciation</option>
                    <option value="test_message" <?php if($filters['message_type'] === 'test_message'): echo 'selected'; endif; ?>>Test Message</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="queued" <?php if($filters['status'] === 'queued'): echo 'selected'; endif; ?>>Queued</option>
                    <option value="pending" <?php if($filters['status'] === 'pending'): echo 'selected'; endif; ?>>Pending</option>
                    <option value="sent" <?php if($filters['status'] === 'sent'): echo 'selected'; endif; ?>>Sent</option>
                    <option value="failed" <?php if($filters['status'] === 'failed'): echo 'selected'; endif; ?>>Failed</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i> Apply Filter
                </button>
                <a href="<?php echo e(route('superadmin.setup.communication.log')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Recipient</th>
                    <th>Message</th>
                    <th>Patient</th>
                    <th>Setup</th>
                    <th>Status</th>
                    <th>Timeline</th>
                    <th>Provider Details</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dispatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dispatch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $statusClass = match ($dispatch->status) {
                            'sent' => 'bg-success',
                            'failed' => 'bg-danger',
                            'pending' => 'bg-secondary',
                            default => 'bg-warning text-dark',
                        };
                    ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($dispatch->recipient_name ?: 'Unknown Recipient'); ?></div>
                            <div class="text-muted small"><?php echo e($dispatch->recipient_contact ?: '-'); ?></div>
                            <div class="small text-muted text-uppercase mt-1"><?php echo e(strtoupper($dispatch->channel_type)); ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?php echo e($dispatch->subject ?: ucfirst(str_replace('_', ' ', $dispatch->message_type))); ?></div>
                            <div class="text-muted small"><?php echo e(\Illuminate\Support\Str::limit($dispatch->message, 120)); ?></div>
                        </td>
                        <td>
                            <?php if($dispatch->patient): ?>
                                <div class="fw-semibold"><?php echo e($dispatch->patient->patient_name); ?></div>
                                <div class="text-muted small"><?php echo e($dispatch->patient->card_number ?: 'No card number'); ?></div>
                                <div class="text-muted small"><?php echo e($dispatch->patient->branch->branch_name ?? 'Central Office'); ?></div>
                            <?php else: ?>
                                <span class="text-muted">No patient linked</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="small fw-semibold"><?php echo e($dispatch->communicationSetup->provider_name ?? 'Manual / Missing Setup'); ?></div>
                            <div class="text-muted small"><?php echo e($dispatch->communicationSetup->sender_name ?: 'No sender name'); ?></div>
                            <div class="text-muted small"><?php echo e(strtoupper(str_replace('_', ' ', $dispatch->message_type))); ?></div>
                        </td>
                        <td>
                            <span class="badge <?php echo e($statusClass); ?>"><?php echo e(strtoupper($dispatch->status)); ?></span>
                            <?php if($dispatch->error_message): ?>
                                <div class="text-danger small mt-2"><?php echo e(\Illuminate\Support\Str::limit($dispatch->error_message, 90)); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="small"><span class="text-muted">Created:</span> <?php echo e(optional($dispatch->created_at)->format('M d, Y h:i A') ?: '-'); ?></div>
                            <div class="small"><span class="text-muted">Sent:</span> <?php echo e(optional($dispatch->sent_at)->format('M d, Y h:i A') ?: '-'); ?></div>
                        </td>
                        <td>
                            <?php
                                $smsResponse = $dispatch->payload['sms_response'] ?? null;
                            ?>
                            <?php if($dispatch->status === 'sent'): ?>
                                <div class="small text-success fw-semibold">
                                    <i class="fas fa-circle-check me-1"></i> Delivery recorded as successful
                                </div>
                            <?php endif; ?>
                            <?php if($dispatch->communicationSetup?->provider_name): ?>
                                <div class="small text-muted"><?php echo e($dispatch->communicationSetup->provider_name); ?></div>
                            <?php endif; ?>
                            <?php if(is_array($smsResponse) && !empty($smsResponse['gateway'])): ?>
                                <div class="small text-muted">Gateway: <?php echo e($smsResponse['gateway']); ?></div>
                            <?php endif; ?>
                            <?php if(is_array($smsResponse) && !empty($smsResponse['provider_message'])): ?>
                                <div class="small text-muted"><?php echo e($smsResponse['provider_message']); ?></div>
                            <?php endif; ?>
                            <?php if($dispatch->status !== 'sent' && !$dispatch->error_message): ?>
                                <div class="small text-muted">No provider response saved yet.</div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No communication dispatches found for the current filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($dispatches->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\superadmin\communication-log.blade.php ENDPATH**/ ?>