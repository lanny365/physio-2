<?php
    $chapterEntries = [];
    $chapterNumber = 1;
    $pageNumber = 1;

    if (!empty($roleManuals)) {
        $chapterEntries[] = [
            'number' => $chapterNumber++,
            'title' => 'Role-Based Access Manual',
            'label' => count($roleManuals) . ' role chapters',
        ];
    }

    if (!empty($roleSummary)) {
        $chapterEntries[] = [
            'number' => $chapterNumber++,
            'title' => 'User Access Profile',
            'label' => 'Current user profile',
        ];
    }

    $chapterEntries[] = [
        'number' => $chapterNumber++,
        'title' => 'Quick Start Checklist',
        'label' => count($quickStartChecklist) . ' checklist items',
    ];

    if (!empty($softwareFunctions)) {
        $chapterEntries[] = [
            'number' => $chapterNumber++,
            'title' => 'Software Functions Explained',
            'label' => count($softwareFunctions) . ' beginner function guides',
        ];
    }

    if (!empty($applicationModules)) {
        $chapterEntries[] = [
            'number' => $chapterNumber++,
            'title' => 'How The Application Works',
            'label' => count($applicationModules) . ' module chapters',
        ];
    }

    $chapterEntries[] = [
        'number' => $chapterNumber++,
        'title' => 'Minimum Snapshots',
        'label' => count($snapshotCards) . ' screen snapshots',
    ];

    if (!empty($manualSections)) {
        $chapterEntries[] = [
            'number' => $chapterNumber++,
            'title' => 'Operational Control Notes',
            'label' => count($manualSections) . ' workflow chapters',
        ];
    }
?>

<div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
    <div class="card-body">
        <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
        <div class="small text-uppercase text-muted mb-2">Software Training Guide</div>
        <h1 class="h2 mb-2"><?php echo e($manualMeta['title']); ?></h1>
        <p class="text-muted mb-3"><?php echo e($manualMeta['subtitle']); ?></p>
        <?php echo $__env->make('reports.partials.training-manual-illustration', [
            'title' => $manualMeta['title'],
            'subtitle' => 'Beginner guide',
            'items' => [
                $beginnerOverview['heading'],
                'Download from page header',
                'Use role-based chapters',
                'Print page by page',
            ],
            'accent' => '#0d6efd',
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="alert alert-primary mb-3" role="alert">
            <h2 class="h5 mb-2"><?php echo e($beginnerOverview['heading']); ?></h2>
            <p class="mb-2"><?php echo e($beginnerOverview['intro']); ?></p>
            <p class="mb-0"><?php echo e($beginnerOverview['download_note']); ?></p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div><strong>Generated On:</strong> <?php echo e($manualMeta['generated_on']); ?></div>
            </div>
            <div class="col-md-4">
                <div><strong>Scope:</strong> <?php echo e($manualMeta['scope']); ?></div>
            </div>
            <div class="col-md-4">
                <div><strong>Version:</strong> <?php echo e($manualMeta['version']); ?></div>
            </div>
        </div>
    </div>
</div>
<?php ($pageNumber++); ?>

<div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
    <div class="card-body">
        <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
        <h2 class="h4 mb-3">Table of Contents</h2>
        <?php echo $__env->make('reports.partials.training-manual-illustration', [
            'title' => 'Table of Contents',
            'subtitle' => 'Manual sections',
            'items' => collect($chapterEntries)->pluck('title')->take(4)->all(),
            'accent' => '#198754',
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <ol class="mb-0">
            <?php $__currentLoopData = $chapterEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="mb-2">
                    <strong><?php echo e($chapter['title']); ?></strong><br>
                    <span><?php echo e($chapter['label']); ?></span>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
    </div>
</div>
<?php ($pageNumber++); ?>

<?php if(!empty($roleManuals)): ?>
    <?php $__currentLoopData = $roleManuals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleManual): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
                <h2 class="h4 mb-2">Role-Based Access Manual</h2>
                <h3 class="h5 mb-2"><?php echo e($roleManual['role_label']); ?></h3>
                <p><?php echo e($roleManual['scope']); ?></p>
                <?php echo $__env->make('reports.partials.training-manual-illustration', [
                    'title' => $roleManual['role_label'],
                    'subtitle' => 'Role access page',
                    'items' => $roleManual['snapshot']['items'],
                    'accent' => '#6f42c1',
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <h4 class="h6 mt-3">Snapshot</h4>
                <p><?php echo e($roleManual['snapshot']['caption']); ?></p>
                <ul>
                    <?php $__currentLoopData = $roleManual['snapshot']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($item); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <h4 class="h6 mt-3">Role Access Labels</h4>
                <ul>
                    <?php $__currentLoopData = $roleManual['access_labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($permission); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <h4 class="h6 mt-3">What <?php echo e($roleManual['role_label']); ?> Can Access</h4>
                <ol>
                    <?php $__currentLoopData = $roleManual['screen_access']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($item); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>

                <h4 class="h6 mt-3">Navigation Paths</h4>
                <ol>
                    <?php $__currentLoopData = $roleManual['navigation_paths']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($item); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>

                <h4 class="h6 mt-3">What <?php echo e($roleManual['role_label']); ?> Does</h4>
                <ol>
                    <?php $__currentLoopData = $roleManual['daily_tasks']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($item); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>

                <h4 class="h6 mt-3">Detailed Permissions Available</h4>
                <ul>
                    <?php $__currentLoopData = $roleManual['allowed_permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($permission); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <h4 class="h6 mt-3">What <?php echo e($roleManual['role_label']); ?> Does Not Control</h4>
                <ul class="mb-0">
                    <?php $__currentLoopData = $roleManual['restricted_permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($permission); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
        <?php ($pageNumber++); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<?php if(!empty($roleSummary)): ?>
    <div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
        <div class="card-body">
            <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
            <h2 class="h4 mb-2">User Access Profile</h2>
            <p>This training guide is built from the current user account, so the tasks below follow what this person is allowed to do in the software.</p>
            <?php echo $__env->make('reports.partials.training-manual-illustration', [
                'title' => 'User Access Profile',
                'subtitle' => $roleSummary['role_label'] ?? 'Current user',
                'items' => collect($roleSummary['can_do'] ?? [])->take(4)->all(),
                'accent' => '#fd7e14',
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <ul>
                <li><strong>Current Role:</strong> <?php echo e($roleSummary['role_label']); ?></li>
                <li><strong>Branch:</strong> <?php echo e($roleSummary['branch_label']); ?></li>
                <li><strong>Working Scope:</strong> <?php echo e($roleSummary['scope_label']); ?></li>
            </ul>

            <h3 class="h6 mt-3">What This User Can Do</h3>
            <ul>
                <?php $__empty_1 = true; $__currentLoopData = $roleSummary['can_do']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li><?php echo e($permission); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li>No active permission assigned</li>
                <?php endif; ?>
            </ul>

            <?php if(!empty($roleSummary['restricted'])): ?>
                <h3 class="h6 mt-3">What This User Cannot Do</h3>
                <ul class="mb-0">
                    <?php $__currentLoopData = array_slice($roleSummary['restricted'], 0, 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($permission); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    <?php ($pageNumber++); ?>
<?php endif; ?>

<div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
    <div class="card-body">
        <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
        <h2 class="h4 mb-3">Quick Start Checklist</h2>
        <?php echo $__env->make('reports.partials.training-manual-illustration', [
            'title' => 'Quick Start Checklist',
            'subtitle' => 'First steps',
            'items' => collect($quickStartChecklist)->take(4)->all(),
            'accent' => '#20c997',
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <ol class="mb-0">
            <?php $__currentLoopData = $quickStartChecklist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="mb-2"><?php echo e($item); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
    </div>
</div>
<?php ($pageNumber++); ?>

<?php if(!empty($softwareFunctions)): ?>
    <?php $__currentLoopData = $softwareFunctions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $function): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
                <h2 class="h4 mb-2">Software Functions Explained for Beginners</h2>
                <h3 class="h5 mb-2"><?php echo e($function['name']); ?></h3>
                <p><strong>Where to find it:</strong> <?php echo e($function['navigation']); ?></p>
                <p><strong>What it does:</strong> <?php echo e($function['purpose']); ?></p>
                <p><strong>When to use it:</strong> <?php echo e($function['when_to_use']); ?></p>
                <?php echo $__env->make('reports.partials.training-manual-illustration', [
                    'title' => $function['name'],
                    'subtitle' => 'Function guide',
                    'items' => $function['steps'],
                    'accent' => '#dc3545',
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <h4 class="h6 mt-3">Basic Steps</h4>
                <ol>
                    <?php $__currentLoopData = $function['steps']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($step); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>

                <h4 class="h6 mt-3">Beginner Tip</h4>
                <p class="mb-0"><?php echo e($function['beginner_tip']); ?></p>
            </div>
        </div>
        <?php ($pageNumber++); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<?php if(!empty($applicationModules)): ?>
    <?php $__currentLoopData = $applicationModules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
                <h2 class="h4 mb-2">How The Application Works</h2>
                <h3 class="h5 mb-2"><?php echo e($module['title']); ?></h3>
                <p><strong>Navigation:</strong> <?php echo e($module['navigation']); ?></p>
                <p><strong>Summary:</strong> <?php echo e($module['summary']); ?></p>
                <p><strong>Best use for beginners:</strong> <?php echo e($module['beginner_use']); ?></p>
                <?php echo $__env->make('reports.partials.training-manual-illustration', [
                    'title' => $module['title'],
                    'subtitle' => 'Module overview',
                    'items' => $module['items'],
                    'accent' => '#198754',
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <h4 class="h6 mt-3">How It Works</h4>
                <ol class="mb-0">
                    <?php $__currentLoopData = $module['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="mb-2"><?php echo e($item); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>
            </div>
        </div>
        <?php ($pageNumber++); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<?php $__currentLoopData = $snapshotCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $snapshot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
        <div class="card-body">
            <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
            <h2 class="h4 mb-2">Minimum Snapshots</h2>
            <h3 class="h5 mb-2"><?php echo e($snapshot['title']); ?></h3>
            <p><?php echo e($snapshot['caption']); ?></p>
            <?php echo $__env->make('reports.partials.training-manual-illustration', [
                'title' => $snapshot['title'],
                'subtitle' => 'Snapshot page',
                'items' => $snapshot['items'],
                'accent' => '#6610f2',
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <ul class="mb-0">
                <?php $__currentLoopData = $snapshot['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($item); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
    <?php ($pageNumber++); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php if(!empty($manualSections)): ?>
    <?php $__currentLoopData = $manualSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card mb-4 manual-print-page" <?php if($pageNumber > 1): ?> style="page-break-before: always;" <?php endif; ?>>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page <?php echo e($pageNumber); ?></div>
                <h2 class="h4 mb-2">Operational Control Notes</h2>
                <h3 class="h5 mb-2"><?php echo e($section['title']); ?></h3>
                <p><?php echo e($section['summary']); ?></p>
                <?php echo $__env->make('reports.partials.training-manual-illustration', [
                    'title' => $section['title'],
                    'subtitle' => 'Control notes',
                    'items' => $section['steps'],
                    'accent' => '#0dcaf0',
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <h4 class="h6 mt-3">Core Steps</h4>
                <ol>
                    <?php $__currentLoopData = $section['steps']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($step); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>

                <h4 class="h6 mt-3">Control Notes</h4>
                <ul class="mb-0">
                    <?php $__currentLoopData = $section['tips']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($tip); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
        <?php ($pageNumber++); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php /**PATH C:\physio-fit2\resources\views\reports\partials\training-manual-content.blade.php ENDPATH**/ ?>