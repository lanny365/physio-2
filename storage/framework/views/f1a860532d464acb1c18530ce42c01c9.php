<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Physio Fit - Physiotherapy Management System'); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <style>
        .success-popup-modal .modal-dialog {
            max-width: 28rem;
        }

        .success-popup-modal .modal-content {
            border: 0;
            border-radius: 1.25rem;
            overflow: hidden;
            background: transparent;
            box-shadow: 0 1.25rem 2.75rem rgba(15, 69, 38, 0.18);
        }

        .success-popup-modal .modal-body {
            padding: 0;
        }

        .success-popup-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(34, 197, 94, 0.18);
            background:
                radial-gradient(circle at top right, rgba(134, 239, 172, 0.28), transparent 32%),
                radial-gradient(circle at bottom left, rgba(187, 247, 208, 0.3), transparent 28%),
                linear-gradient(180deg, #fdfefe 0%, #f4fbf6 100%);
            color: #163222;
        }

        .success-popup-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(140deg, rgba(22, 163, 74, 0.12), transparent 56%);
            pointer-events: none;
        }

        .success-popup-shell {
            position: relative;
            z-index: 1;
        }

        .success-popup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            padding: 0.9rem 1rem;
            border-bottom: 1px solid rgba(22, 163, 74, 0.1);
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(8px);
        }

        .success-popup-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 0;
        }

        .success-popup-brand-icon {
            width: 2.35rem;
            height: 2.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.8rem;
            background: linear-gradient(145deg, #0f766e 0%, #16a34a 100%);
            color: #fff;
            font-size: 0.95rem;
            box-shadow: 0 0.55rem 1rem rgba(22, 163, 74, 0.18);
        }

        .success-popup-brand-label {
            display: block;
            font-size: 0.86rem;
            font-weight: 700;
            color: #163222;
            letter-spacing: 0.01em;
        }

        .success-popup-brand-meta {
            display: block;
            font-size: 0.69rem;
            color: #5d7b69;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .success-popup-close {
            flex-shrink: 0;
            padding: 0.5rem;
            border-radius: 999px;
            background-color: rgba(22, 163, 74, 0.08);
        }

        .success-popup-content {
            position: relative;
            padding: 1.15rem 1rem 1rem;
        }

        .success-popup-kicker {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 0.85rem;
        }

        .success-popup-badge,
        .success-popup-state {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.38rem 0.72rem;
            border-radius: 999px;
            font-size: 0.69rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .success-popup-badge {
            background: rgba(13, 148, 136, 0.12);
            color: #0f766e;
        }

        .success-popup-state {
            background: rgba(22, 163, 74, 0.12);
            color: #166534;
        }

        .success-popup-main {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            margin-bottom: 0.9rem;
        }

        .success-popup-icon {
            width: 3.2rem;
            height: 3.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(145deg, #16a34a 0%, #22c55e 100%);
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 0.8rem 1.4rem rgba(34, 197, 94, 0.2);
            flex-shrink: 0;
        }

        .success-popup-copy {
            min-width: 0;
        }

        .success-popup-title {
            font-size: 1.2rem;
            line-height: 1.15;
            font-weight: 700;
            color: #163222;
            margin-bottom: 0.3rem;
        }

        .success-popup-message {
            font-size: 0.9rem;
            color: #40624f;
            margin-bottom: 0;
        }

        .success-popup-note {
            padding: 0.8rem 0.9rem;
            border-radius: 0.9rem;
            background: rgba(22, 163, 74, 0.08);
            color: #335745;
            font-size: 0.84rem;
        }

        .success-popup-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 0.85rem;
        }

        .success-popup-actions small {
            font-size: 0.76rem;
            color: #6a8575;
        }

        .success-popup-btn {
            min-width: 7.5rem;
            padding: 0.58rem 1rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 0.7rem 1.25rem rgba(34, 197, 94, 0.18);
        }

        .success-popup-progress {
            height: 0.42rem;
            background: rgba(22, 163, 74, 0.12);
            overflow: hidden;
        }

        .success-popup-progress-bar {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #0f766e 0%, #22c55e 55%, #86efac 100%);
            transform-origin: left center;
            animation: successPopupCountdown 4.8s linear forwards;
        }

        .warning-popup-modal .modal-dialog {
            max-width: 28rem;
        }

        .warning-popup-modal .modal-content {
            border: 0;
            border-radius: 1.25rem;
            overflow: hidden;
            background: transparent;
            box-shadow: 0 1.25rem 2.75rem rgba(146, 64, 14, 0.18);
        }

        .warning-popup-modal .modal-body {
            padding: 0;
        }

        .warning-popup-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(245, 158, 11, 0.24);
            background:
                radial-gradient(circle at top right, rgba(253, 224, 71, 0.22), transparent 34%),
                radial-gradient(circle at bottom left, rgba(251, 191, 36, 0.2), transparent 28%),
                linear-gradient(180deg, #fffdf7 0%, #fff8eb 100%);
            color: #5b3414;
        }

        .warning-popup-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(140deg, rgba(245, 158, 11, 0.14), transparent 56%);
            pointer-events: none;
        }

        .warning-popup-shell {
            position: relative;
            z-index: 1;
        }

        .warning-popup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            padding: 0.9rem 1rem;
            border-bottom: 1px solid rgba(245, 158, 11, 0.14);
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(8px);
        }

        .warning-popup-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 0;
        }

        .warning-popup-brand-icon {
            width: 2.35rem;
            height: 2.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.8rem;
            background: linear-gradient(145deg, #d97706 0%, #f59e0b 100%);
            color: #fff;
            font-size: 0.95rem;
            box-shadow: 0 0.55rem 1rem rgba(245, 158, 11, 0.18);
        }

        .warning-popup-brand-label {
            display: block;
            font-size: 0.86rem;
            font-weight: 700;
            color: #5b3414;
            letter-spacing: 0.01em;
        }

        .warning-popup-brand-meta {
            display: block;
            font-size: 0.69rem;
            color: #a16207;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .warning-popup-close {
            flex-shrink: 0;
            padding: 0.5rem;
            border-radius: 999px;
            background-color: rgba(245, 158, 11, 0.08);
        }

        .warning-popup-content {
            position: relative;
            padding: 1.15rem 1rem 1rem;
        }

        .warning-popup-kicker {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 0.85rem;
        }

        .warning-popup-badge,
        .warning-popup-state {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.38rem 0.72rem;
            border-radius: 999px;
            font-size: 0.69rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .warning-popup-badge {
            background: rgba(245, 158, 11, 0.14);
            color: #b45309;
        }

        .warning-popup-state {
            background: rgba(217, 119, 6, 0.12);
            color: #92400e;
        }

        .warning-popup-main {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            margin-bottom: 0.9rem;
        }

        .warning-popup-icon {
            width: 3.2rem;
            height: 3.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background: linear-gradient(145deg, #f59e0b 0%, #fbbf24 100%);
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 0.8rem 1.4rem rgba(245, 158, 11, 0.22);
            flex-shrink: 0;
        }

        .warning-popup-copy {
            min-width: 0;
        }

        .warning-popup-title {
            font-size: 1.2rem;
            line-height: 1.15;
            font-weight: 700;
            color: #5b3414;
            margin-bottom: 0.3rem;
        }

        .warning-popup-message {
            font-size: 0.9rem;
            color: #7c4a1d;
            margin-bottom: 0;
        }

        .warning-popup-note {
            padding: 0.8rem 0.9rem;
            border-radius: 0.9rem;
            background: rgba(245, 158, 11, 0.1);
            color: #7c4a1d;
            font-size: 0.84rem;
        }

        .warning-popup-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 0.85rem;
        }

        .warning-popup-actions small {
            font-size: 0.76rem;
            color: #a16207;
        }

        .warning-popup-btn {
            min-width: 9.5rem;
            padding: 0.58rem 1rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 0.7rem 1.25rem rgba(245, 158, 11, 0.18);
        }

        .warning-popup-progress {
            height: 0.42rem;
            background: rgba(245, 158, 11, 0.14);
            overflow: hidden;
        }

        .warning-popup-progress-bar {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #d97706 0%, #f59e0b 55%, #fde047 100%);
            transform-origin: left center;
            animation: successPopupCountdown 6.2s linear forwards;
        }

        @keyframes successPopupCountdown {
            from {
                transform: scaleX(1);
            }
            to {
                transform: scaleX(0);
            }
        }

        @media (max-width: 576px) {
            .success-popup-header {
                padding: 0.85rem 0.95rem;
            }

            .success-popup-content {
                padding: 1rem 0.95rem 0.95rem;
            }

            .success-popup-title {
                font-size: 1.08rem;
            }

            .success-popup-icon {
                width: 3rem;
                height: 3rem;
                font-size: 1.05rem;
            }

            .success-popup-main {
                flex-direction: column;
            }
        }

        .sidebar .nav-item.dropdown-sidebar {
            position: relative;
        }

        .sidebar .dropdown-sidebar .dropdown-menu {
            position: static;
            transform: none !important;
            float: none;
            width: calc(100% - 1.5rem);
            margin: 0.35rem 0 0.5rem 1.5rem;
            border: 0;
            border-radius: 0.75rem;
            box-shadow: none;
            background-color: #eef4ff;
        }

        .sidebar .dropdown-sidebar .dropdown-item {
            border-radius: 0.5rem;
            padding: 0.45rem 0.9rem;
            color: #2c3e50;
        }

        .sidebar .dropdown-sidebar .dropdown-item:hover,
        .sidebar .dropdown-sidebar .dropdown-item:focus {
            background-color: #dbe8ff;
            color: #0d6efd;
        }

        .messenger-alert-stack {
            position: fixed;
            top: 5.5rem;
            right: 1rem;
            z-index: 1090;
            width: min(24rem, calc(100vw - 1.5rem));
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            pointer-events: none;
        }

        .messenger-alert-toast {
            pointer-events: auto;
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.16);
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.96);
        }

        .messenger-alert-toast.local {
            border-left: 0.35rem solid #16a34a;
        }

        .messenger-alert-toast.other {
            border-left: 0.35rem solid #0d6efd;
        }

        .messenger-alert-header {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.95rem 1rem 0.85rem;
        }

        .messenger-alert-icon {
            width: 2.65rem;
            height: 2.65rem;
            flex-shrink: 0;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
            background: linear-gradient(135deg, #0d6efd 0%, #0f766e 100%);
        }

        .messenger-alert-toast.local .messenger-alert-icon {
            background: linear-gradient(135deg, #16a34a 0%, #0f766e 100%);
        }

        .messenger-alert-copy {
            min-width: 0;
            flex: 1;
        }

        .messenger-alert-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.45rem;
            padding: 0.28rem 0.62rem;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: rgba(13, 110, 253, 0.12);
            color: #0d6efd;
        }

        .messenger-alert-toast.local .messenger-alert-badge {
            background: rgba(22, 163, 74, 0.12);
            color: #15803d;
        }

        .messenger-alert-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #17324d;
            margin-bottom: 0.2rem;
        }

        .messenger-alert-meta {
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 0.4rem;
        }

        .messenger-alert-preview {
            font-size: 0.88rem;
            color: #334155;
            margin-bottom: 0;
            word-break: break-word;
        }

        .messenger-alert-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0 1rem 0.95rem;
        }

        .messenger-alert-time {
            font-size: 0.74rem;
            color: #94a3b8;
        }

        .messenger-alert-open {
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.45rem 0.9rem;
        }

        .messenger-alert-toast.is-clickable {
            cursor: pointer;
        }

        .messenger-preview-modal .modal-dialog {
            max-width: 34rem;
        }

        .messenger-preview-modal .modal-content {
            border: 0;
            border-radius: 1.15rem;
            overflow: hidden;
            box-shadow: 0 1.4rem 2.9rem rgba(15, 23, 42, 0.2);
        }

        .messenger-preview-header {
            padding: 1rem 1.1rem;
            background: linear-gradient(135deg, #0d6efd 0%, #0f766e 100%);
            color: #fff;
        }

        .messenger-preview-title {
            font-size: 1.02rem;
            font-weight: 700;
            margin-bottom: 0.15rem;
        }

        .messenger-preview-subtitle {
            font-size: 0.82rem;
            opacity: 0.88;
            margin-bottom: 0;
        }

        .messenger-preview-body {
            background: #f8fafc;
            padding: 1rem;
            max-height: 24rem;
            overflow-y: auto;
        }

        .messenger-preview-state {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 9rem;
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
            padding: 1rem;
        }

        .messenger-preview-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .messenger-preview-item {
            max-width: 85%;
            padding: 0.8rem 0.9rem;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 0.45rem 1rem rgba(15, 23, 42, 0.06);
        }

        .messenger-preview-item.is-mine {
            margin-left: auto;
            background: #dbeafe;
        }

        .messenger-preview-item-header {
            font-size: 0.74rem;
            color: #64748b;
            margin-bottom: 0.32rem;
            font-weight: 600;
        }

        .messenger-preview-item-body {
            font-size: 0.88rem;
            color: #1e293b;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .messenger-preview-item-attachment {
            margin-top: 0.45rem;
            font-size: 0.82rem;
            color: #0f766e;
            font-weight: 600;
        }

        .messenger-preview-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.9rem 1rem 1rem;
            background: #fff;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 576px) {
            .messenger-alert-stack {
                top: 4.85rem;
                right: 0.75rem;
                left: 0.75rem;
                width: auto;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo e(route('dashboard')); ?>">
                <i class="fas fa-heartbeat"></i> Physio Fit
            </a>
            <div class="d-flex align-items-center gap-2 ms-auto ms-lg-0">
                <button class="btn btn-outline-light btn-sm d-md-none sidebar-toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation menu">
                    <i class="fas fa-bars"></i>
                    <span class="ms-1">Menu</span>
                </button>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle account menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user"></i> <?php echo e(auth()->user()->name); ?>

                            <span class="badge bg-success"><?php echo e(auth()->user()->role->name); ?></span>
                            <span class="badge bg-light text-dark">
                                <?php echo e(auth()->user()->branch->branch_name ?? 'Central Office'); ?>

                            </span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('password.edit')); ?>">
                            <i class="fas fa-key"></i> Password Manager
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('messenger.index')); ?>">
                            <i class="fas fa-comments"></i> Messenger
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('logout')); ?>" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
    </form>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-12 col-md-3 col-lg-2 bg-light sidebar collapse d-md-block" id="sidebarMenu">
                <?php echo $__env->make('layouts.partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </nav>

            <!-- Main Content -->
            <main class="col-12 col-md-9 col-lg-10 ms-sm-auto px-md-4 main-content">
                <!-- Alerts -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <strong><i class="fas fa-exclamation-circle"></i> Errors:</strong>
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('success') && !isset($setupPopup)): ?>
                    <?php
                        $globalSuccessPopup = session('success_popup', []);
                    ?>
                    <div class="modal fade success-popup-modal" id="globalSuccessPopup" tabindex="-1" aria-labelledby="globalSuccessPopupLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <div class="success-popup-card">
                                        <div class="success-popup-shell">
                                            <div class="success-popup-header">
                                                <div class="success-popup-brand">
                                                    <span class="success-popup-brand-icon">
                                                        <i class="fas fa-heartbeat"></i>
                                                    </span>
                                                    <div>
                                                        <span class="success-popup-brand-label">Physio Fit</span>
                                                        <span class="success-popup-brand-meta">Application Message</span>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close success-popup-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="success-popup-content">
                                                <div class="success-popup-kicker">
                                                    <span class="success-popup-badge">
                                                        <i class="<?php echo e($globalSuccessPopup['badge_icon'] ?? 'fas fa-check-circle'); ?>"></i>
                                                        <?php echo e($globalSuccessPopup['badge'] ?? 'Action Completed'); ?>

                                                    </span>
                                                    <span class="success-popup-state">
                                                        <i class="fas fa-check-circle"></i>
                                                        Successful
                                                    </span>
                                                </div>
                                                <div class="success-popup-main">
                                                    <div class="success-popup-icon">
                                                        <i class="<?php echo e($globalSuccessPopup['icon'] ?? 'fas fa-check'); ?>"></i>
                                                    </div>
                                                    <div class="success-popup-copy">
                                                        <div class="success-popup-title" id="globalSuccessPopupLabel"><?php echo e($globalSuccessPopup['title'] ?? 'Success'); ?></div>
                                                        <p class="success-popup-message"><?php echo e($globalSuccessPopup['message'] ?? session('success')); ?></p>
                                                    </div>
                                                </div>
                                                <div class="success-popup-note"><?php echo e($globalSuccessPopup['note'] ?? 'The system has finished your request and you can keep working.'); ?></div>
                                                <div class="success-popup-actions">
                                                    <small>This message will close automatically in a few seconds.</small>
                                                    <button type="button" class="btn btn-success success-popup-btn" data-bs-dismiss="modal"><?php echo e($globalSuccessPopup['button_label'] ?? 'Continue'); ?></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="success-popup-progress" aria-hidden="true">
                                            <div class="success-popup-progress-bar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if(session('password_expiry_popup')): ?>
                    <?php
                        $passwordExpiryPopup = session('password_expiry_popup', []);
                    ?>
                    <div class="modal fade warning-popup-modal" id="passwordExpiryWarningPopup" tabindex="-1" aria-labelledby="passwordExpiryWarningPopupLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <div class="warning-popup-card">
                                        <div class="warning-popup-shell">
                                            <div class="warning-popup-header">
                                                <div class="warning-popup-brand">
                                                    <span class="warning-popup-brand-icon">
                                                        <i class="fas fa-key"></i>
                                                    </span>
                                                    <div>
                                                        <span class="warning-popup-brand-label">Physio Fit</span>
                                                        <span class="warning-popup-brand-meta">Password Reminder</span>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close warning-popup-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="warning-popup-content">
                                                <div class="warning-popup-kicker">
                                                    <span class="warning-popup-badge">
                                                        <i class="fas fa-hourglass-half"></i>
                                                        <?php echo e(($passwordExpiryPopup['days_remaining'] ?? 0) === 1 ? '1 Day Left' : (($passwordExpiryPopup['days_remaining'] ?? 0) . ' Days Left')); ?>

                                                    </span>
                                                    <span class="warning-popup-state">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        Action Needed
                                                    </span>
                                                </div>
                                                <div class="warning-popup-main">
                                                    <div class="warning-popup-icon">
                                                        <i class="fas fa-shield-alt"></i>
                                                    </div>
                                                    <div class="warning-popup-copy">
                                                        <div class="warning-popup-title" id="passwordExpiryWarningPopupLabel"><?php echo e($passwordExpiryPopup['title'] ?? 'Password Expiry Warning'); ?></div>
                                                        <p class="warning-popup-message"><?php echo e($passwordExpiryPopup['message'] ?? 'Your password is close to expiry. Please change it soon.'); ?></p>
                                                    </div>
                                                </div>
                                                <div class="warning-popup-note">Open Password Manager now so your access is not interrupted while working.</div>
                                                <div class="warning-popup-actions">
                                                    <small>This reminder appears on login during the last 10 days before expiry.</small>
                                                    <a href="<?php echo e(route('password.manager')); ?>" class="btn btn-warning warning-popup-btn"><?php echo e($passwordExpiryPopup['button_label'] ?? 'Open Password Manager'); ?></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="warning-popup-progress" aria-hidden="true">
                                            <div class="warning-popup-progress-bar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if(session('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo e(session('warning')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('info')): ?>
                    <div class="alert alert-info alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-info-circle"></i> <?php echo e(session('info')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(auth()->check() && auth()->user()->shouldShowPasswordCountdown()): ?>
                    <?php
                        $passwordDaysRemaining = auth()->user()->passwordDaysRemaining();
                        $passwordExpired = auth()->user()->hasPasswordExpired();
                    ?>
                    <div class="alert <?php echo e($passwordExpired ? 'alert-danger' : 'alert-warning'); ?> alert-dismissible fade show mt-3 password-countdown-alert" role="alert">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <?php if($passwordExpired): ?>
                                    <strong><i class="fas fa-key"></i> Password expired.</strong>
                                    Change your password now to continue using Physio Fit.
                                <?php else: ?>
                                    <strong><i class="fas fa-hourglass-half"></i> Password countdown:</strong>
                                    You have <?php echo e($passwordDaysRemaining); ?> day<?php echo e($passwordDaysRemaining === 1 ? '' : 's'); ?> left before your password must be changed.
                                <?php endif; ?>
                            </div>
                            <a href="<?php echo e(route('password.edit')); ?>" class="btn btn-sm <?php echo e($passwordExpired ? 'btn-danger' : 'btn-outline-dark'); ?>">
                                <i class="fas fa-key"></i> Password Manager
                            </a>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <?php if(isset($pageTitle)): ?>
                    <div class="page-header mt-4 mb-4">
                        <h1><i class="<?php echo e($pageIcon ?? 'fas fa-chart-pie'); ?>"></i> <?php echo e($pageTitle); ?></h1>
                        <?php if(isset($pageSubtitle)): ?>
                            <p class="text-muted"><?php echo e($pageSubtitle); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Content -->
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <?php if(auth()->guard()->check()): ?>
        <div
            id="messengerAlertStack"
            class="messenger-alert-stack"
            data-alerts-url="<?php echo e(route('messenger.alerts')); ?>"
            data-thread-url="<?php echo e(route('messenger.fetch')); ?>"
            data-user-id="<?php echo e(auth()->id()); ?>"
            aria-live="polite"
            aria-atomic="true"
        ></div>

        <div class="modal fade messenger-preview-modal" id="messengerConversationPreview" tabindex="-1" aria-labelledby="messengerConversationPreviewLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="messenger-preview-header">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="messenger-preview-title" id="messengerConversationPreviewLabel">Conversation Preview</div>
                                <p class="messenger-preview-subtitle" id="messengerConversationPreviewMeta">Open a message alert to see the conversation here.</p>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="messenger-preview-body" id="messengerConversationPreviewBody">
                        <div class="messenger-preview-state">Waiting for a conversation preview.</div>
                    </div>
                    <div class="messenger-preview-footer">
                        <small class="text-muted">You can continue the full chat from Messenger.</small>
                        <a href="<?php echo e(route('messenger.index')); ?>" class="btn btn-primary btn-sm" id="messengerConversationPreviewLink">Open Full Messenger</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer bg-light text-center py-3 mt-5">
        <div class="container">
            <p class="text-muted mb-1">
                &copy; 2026 Physio Fit - Physiotherapy Organization Management System. All rights reserved.
            </p>
            <p class="text-muted small mb-0">
                Trademark. Developed by App-Gate Nigeria.
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="<?php echo e(asset('js/script.js')); ?>"></script>
    <script>
        (() => {
            const successPopupElement = document.getElementById('globalSuccessPopup');

            if (!successPopupElement) {
                return;
            }

            const successPopup = new bootstrap.Modal(successPopupElement);
            successPopup.show();

            window.setTimeout(() => {
                successPopup.hide();
            }, 4800);
        })();

        (() => {
            const warningPopupElement = document.getElementById('passwordExpiryWarningPopup');

            if (!warningPopupElement) {
                return;
            }

            const warningPopup = new bootstrap.Modal(warningPopupElement);
            warningPopup.show();

            window.setTimeout(() => {
                warningPopup.hide();
            }, 6200);
        })();

        (() => {
            const alertStack = document.getElementById('messengerAlertStack');

            if (!alertStack) {
                return;
            }

            const alertsUrl = alertStack.dataset.alertsUrl;
            const threadUrl = alertStack.dataset.threadUrl;
            const userId = alertStack.dataset.userId;
            const storageKey = `physio-fit-messenger-last-alert-${userId}`;
            const bootstrapKey = `physio-fit-messenger-bootstrap-${userId}`;
            const storage = window.sessionStorage;
            const conversationPreviewElement = document.getElementById('messengerConversationPreview');
            const conversationPreviewMeta = document.getElementById('messengerConversationPreviewMeta');
            const conversationPreviewBody = document.getElementById('messengerConversationPreviewBody');
            const conversationPreviewLink = document.getElementById('messengerConversationPreviewLink');
            const conversationPreviewModal = conversationPreviewElement ? new bootstrap.Modal(conversationPreviewElement) : null;
            let lastAlertId = Number(storage.getItem(storageKey) || 0);
            let isPolling = false;

            const saveLastAlertId = (value) => {
                const numericValue = Number(value || 0);

                if (!Number.isFinite(numericValue) || numericValue < 0) {
                    return;
                }

                lastAlertId = numericValue;
                storage.setItem(storageKey, String(numericValue));
            };

            const escapeHtml = (value) => String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\"/g, '&quot;')
                .replace(/'/g, '&#039;');

            const showAlertToast = (alert) => {
                const toastElement = document.createElement('div');
                toastElement.className = `toast messenger-alert-toast is-clickable ${escapeHtml(alert.scope || 'other')}`;
                toastElement.setAttribute('role', 'alert');
                toastElement.setAttribute('aria-live', 'assertive');
                toastElement.setAttribute('aria-atomic', 'true');

                toastElement.innerHTML = `
                    <div class="messenger-alert-header">
                        <div class="messenger-alert-icon">
                            <i class="fas ${alert.thread_type === 'branch' ? 'fa-building' : 'fa-comments'}"></i>
                        </div>
                        <div class="messenger-alert-copy">
                            <div class="messenger-alert-badge">
                                <i class="fas fa-bell"></i>
                                ${escapeHtml(alert.scope_label)}
                            </div>
                            <div class="messenger-alert-title">${escapeHtml(alert.sender_name)}</div>
                            <div class="messenger-alert-meta">${escapeHtml(alert.thread_label)} - ${escapeHtml(alert.sender_branch)}</div>
                            <p class="messenger-alert-preview">${escapeHtml(alert.preview)}</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="messenger-alert-actions">
                        <span class="messenger-alert-time">${escapeHtml(alert.created_at || 'Just now')}</span>
                        <button type="button" class="btn btn-primary btn-sm messenger-alert-open">View Chat</button>
                    </div>
                `;

                alertStack.appendChild(toastElement);

                const toast = new bootstrap.Toast(toastElement, {
                    autohide: true,
                    delay: 9000,
                });

                toastElement.addEventListener('hidden.bs.toast', () => {
                    toastElement.remove();
                });

                const openButton = toastElement.querySelector('.messenger-alert-open');
                openButton?.addEventListener('click', (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    openConversationPreview(alert);
                });

                toastElement.addEventListener('click', (event) => {
                    if (event.target.closest('.btn-close')) {
                        return;
                    }

                    openConversationPreview(alert);
                });

                toast.show();
            };

            const renderConversationPreview = (messages = []) => {
                if (!messages.length) {
                    conversationPreviewBody.innerHTML = '<div class="messenger-preview-state">No conversation messages were found yet.</div>';
                    return;
                }

                const recentMessages = messages.slice(-8);

                conversationPreviewBody.innerHTML = `
                    <div class="messenger-preview-list">
                        ${recentMessages.map((message) => {
                            const attachment = message.has_attachment
                                ? `<div class="messenger-preview-item-attachment">${message.is_voice ? 'Voice note attached' : `Attachment: ${escapeHtml(message.attachment_name || 'File')}`}</div>`
                                : '';
                            const body = message.body
                                ? `<div class="messenger-preview-item-body">${escapeHtml(message.body)}</div>`
                                : '';

                            return `
                                <div class="messenger-preview-item ${message.is_mine ? 'is-mine' : ''}">
                                    <div class="messenger-preview-item-header">${escapeHtml(message.sender_name)} - ${escapeHtml(message.created_at || 'Just now')}</div>
                                    ${body || '<div class="messenger-preview-item-body">Attachment message</div>'}
                                    ${attachment}
                                </div>
                            `;
                        }).join('')}
                    </div>
                `;
            };

            const openConversationPreview = async (alert) => {
                if (!conversationPreviewModal) {
                    window.location.href = alert.open_url;
                    return;
                }

                conversationPreviewMeta.textContent = `${alert.thread_label} - ${alert.sender_branch}`;
                conversationPreviewBody.innerHTML = '<div class="messenger-preview-state">Loading conversation...</div>';
                conversationPreviewLink.href = alert.open_url;
                conversationPreviewModal.show();

                try {
                    const url = new URL(threadUrl, window.location.origin);
                    url.searchParams.set('type', alert.thread_type);

                    if (alert.thread_type === 'direct' && alert.recipient_user_id) {
                        url.searchParams.set('user', String(alert.recipient_user_id));
                    }

                    if (alert.thread_type === 'branch' && alert.recipient_branch_id) {
                        url.searchParams.set('branch', String(alert.recipient_branch_id));
                    }

                    const response = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    if (!response.ok) {
                        conversationPreviewBody.innerHTML = '<div class="messenger-preview-state">Unable to load this conversation right now.</div>';
                        return;
                    }

                    const payload = await response.json();
                    renderConversationPreview(payload.messages || []);
                } catch (error) {
                    conversationPreviewBody.innerHTML = '<div class="messenger-preview-state">Unable to load this conversation right now.</div>';
                    console.debug('Messenger conversation preview failed.', error);
                }
            };

            const pollAlerts = async (bootstrapOnly = false) => {
                if (isPolling) {
                    return;
                }

                isPolling = true;

                try {
                    const url = new URL(alertsUrl, window.location.origin);
                    url.searchParams.set('after_id', String(lastAlertId));

                    if (bootstrapOnly) {
                        url.searchParams.set('bootstrap', '1');
                        url.searchParams.set('include_existing', '1');
                    }

                    const response = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    if (!response.ok) {
                        return;
                    }

                    const payload = await response.json();

                    if (Number(payload.latest_id || 0) < lastAlertId) {
                        saveLastAlertId(payload.latest_id || 0);
                    }

                    if (bootstrapOnly) {
                        (payload.alerts || []).forEach((alert) => showAlertToast(alert));
                        saveLastAlertId(payload.latest_id || 0);
                        storage.setItem(bootstrapKey, '1');
                        return;
                    }

                    (payload.alerts || []).forEach((alert) => showAlertToast(alert));
                    saveLastAlertId(payload.latest_id || 0);
                } catch (error) {
                    console.debug('Messenger alert polling failed.', error);
                } finally {
                    isPolling = false;
                }
            };

            const startPolling = () => {
                pollAlerts(false);
                window.setInterval(() => pollAlerts(false), 8000);
            };

            if (lastAlertId > 0) {
                storage.setItem(bootstrapKey, '1');
                startPolling();
                return;
            }

            if (storage.getItem(bootstrapKey) === '1') {
                startPolling();
                return;
            }

            pollAlerts(true).finally(startPolling);
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>




<?php /**PATH C:\physio-fit2\resources\views\layouts\app.blade.php ENDPATH**/ ?>