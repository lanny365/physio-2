<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Physio Fit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            color: #667eea;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .login-header .logo {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .form-control {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 12px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 5px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #5568d3 0%, #653a96 100%);
            color: white;
        }
        .alert-info {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .password-age-preview {
            display: none;
            margin-top: 10px;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            border: 1px solid #dbeafe;
            background: #f8fbff;
        }
        .password-age-preview.is-visible {
            display: block;
        }
        .password-age-preview.preview-active {
            border-color: #bfdbfe;
            background: #eff6ff;
            color: #1e3a8a;
        }
        .password-age-preview.preview-warning {
            border-color: #fde68a;
            background: #fffbeb;
            color: #92400e;
        }
        .password-age-preview.preview-expired {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }
        .password-age-preview.preview-exempt {
            border-color: #c7d2fe;
            background: #eef2ff;
            color: #4338ca;
        }
        .password-age-preview.preview-not-found {
            border-color: #e5e7eb;
            background: #f9fafb;
            color: #4b5563;
        }
        .password-age-preview-title {
            font-weight: 700;
            margin-bottom: 4px;
        }
        .password-age-preview-meta {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 6px;
        }
        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
            </div>
            <h2>Physio Fit</h2>
            <p class="text-muted">Physiotherapy Management System</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Login Failed!</strong>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="alert alert-info">
            <strong><i class="fas fa-shield-alt"></i> Password Policy:</strong>
            <div class="mt-2 mb-3">
                <small>Every user except the super admin must change their password every 60 days.</small>
            </div>
            <strong><i class="fas fa-info-circle"></i> Demo Credentials:</strong>
            <div class="mt-2">
                <small><strong>Super Admin:</strong> superadmin@physiofit.com / password123</small><br>
                <small><strong>Lagos Super User:</strong> superuser.lagos@physiofit.com / password123</small><br>
                <small><strong>Lagos Care:</strong> care.lagos@physiofit.com / password123</small><br>
                <small><strong>Lagos Cashier:</strong> cashier.lagos@physiofit.com / password123</small><br>
                <small><strong>Lagos Account:</strong> account.lagos@physiofit.com / password123</small><br>
                <small><strong>Abuja Care:</strong> care.abuja@physiofit.com / password123</small><br>
                <small><strong>Abuja Cashier:</strong> cashier.abuja@physiofit.com / password123</small><br>
                <small><strong>Abuja Account:</strong> account.abuja@physiofit.com / password123</small>
            </div>
        </div>

        <form action="<?php echo e(route('login')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="email" class="form-label">Username / Email Address</label>
                <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div id="passwordAgePreview" class="password-age-preview" aria-live="polite"></div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       id="password" name="password" required>
                <?php $__errorArgs = ['password'];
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

            <button type="submit" class="btn btn-primary btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="footer-text">
            <div>&copy; 2026 Physio Fit. All rights reserved.</div>
            <div>Trademark. Developed by App-Gate Nigeria.</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const emailInput = document.getElementById('email');
            const preview = document.getElementById('passwordAgePreview');
            const lookupUrl = <?php echo json_encode(route('login.password-age'), 15, 512) ?>;

            if (!emailInput || !preview) {
                return;
            }

            let debounceTimer = null;
            let activeLookup = 0;

            const resetPreview = () => {
                preview.className = 'password-age-preview';
                preview.innerHTML = '';
            };

            const renderPreview = (payload) => {
                const styleMap = {
                    active: 'preview-active',
                    warning: 'preview-warning',
                    expired: 'preview-expired',
                    exempt: 'preview-exempt',
                    not_found: 'preview-not-found',
                };

                const titleMap = {
                    active: '',
                    warning: 'Password Age Warning',
                    expired: 'Password Expired',
                    exempt: 'Password Age Exempt',
                    not_found: 'User Not Found',
                };

                preview.className = `password-age-preview is-visible ${styleMap[payload.status] || 'preview-active'}`;

                let details = '';

                if (payload.status === 'active' || payload.status === 'warning') {
                    details = `
                        <div><strong>Password age:</strong> ${payload.password_age_days} day${payload.password_age_days === 1 ? '' : 's'}</div>
                        <div><strong>Countdown:</strong> ${payload.expires_in_label}</div>
                    `;
                } else if (payload.status === 'expired') {
                    details = `
                        <div><strong>Password age:</strong> ${payload.password_age_days} day${payload.password_age_days === 1 ? '' : 's'}</div>
                        <div><strong>Countdown:</strong> Expired</div>
                    `;
                }

                const meta = payload.role || payload.branch
                    ? `<div class="password-age-preview-meta">${[payload.role, payload.branch].filter(Boolean).join(' • ')}</div>`
                    : '';

                preview.innerHTML = `
                    ${titleMap[payload.status] ? `<div class="password-age-preview-title">${titleMap[payload.status]}</div>` : ''}
                    ${payload.message ? `<div>${payload.message}</div>` : ''}
                    ${details}
                    ${meta}
                `;
            };

            const lookupPasswordAge = async () => {
                const email = emailInput.value.trim();

                if (email === '') {
                    resetPreview();
                    return;
                }

                activeLookup += 1;
                const lookupId = activeLookup;

                try {
                    const url = new URL(lookupUrl, window.location.origin);
                    url.searchParams.set('email', email);

                    const response = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    if (lookupId !== activeLookup) {
                        return;
                    }

                    if (!response.ok) {
                        resetPreview();
                        return;
                    }

                    const payload = await response.json();
                    renderPreview(payload);
                } catch (error) {
                    resetPreview();
                }
            };

            const scheduleLookup = () => {
                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(lookupPasswordAge, 450);
            };

            emailInput.addEventListener('input', scheduleLookup);
            emailInput.addEventListener('blur', lookupPasswordAge);

            if (emailInput.value.trim() !== '') {
                lookupPasswordAge();
            }
        })();
    </script>
</body>
</html>




<?php /**PATH C:\physio-fit2\resources\views\auth\login.blade.php ENDPATH**/ ?>