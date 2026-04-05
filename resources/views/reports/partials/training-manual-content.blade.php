@php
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
@endphp

<div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
    <div class="card-body">
        <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
        <div class="small text-uppercase text-muted mb-2">Software Training Guide</div>
        <h1 class="h2 mb-2">{{ $manualMeta['title'] }}</h1>
        <p class="text-muted mb-3">{{ $manualMeta['subtitle'] }}</p>
        @include('reports.partials.training-manual-illustration', [
            'title' => $manualMeta['title'],
            'subtitle' => 'Beginner guide',
            'items' => [
                $beginnerOverview['heading'],
                'Download from page header',
                'Use role-based chapters',
                'Print page by page',
            ],
            'accent' => '#0d6efd',
        ])

        <div class="alert alert-primary mb-3" role="alert">
            <h2 class="h5 mb-2">{{ $beginnerOverview['heading'] }}</h2>
            <p class="mb-2">{{ $beginnerOverview['intro'] }}</p>
            <p class="mb-0">{{ $beginnerOverview['download_note'] }}</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div><strong>Generated On:</strong> {{ $manualMeta['generated_on'] }}</div>
            </div>
            <div class="col-md-4">
                <div><strong>Scope:</strong> {{ $manualMeta['scope'] }}</div>
            </div>
            <div class="col-md-4">
                <div><strong>Version:</strong> {{ $manualMeta['version'] }}</div>
            </div>
        </div>
    </div>
</div>
@php($pageNumber++)

<div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
    <div class="card-body">
        <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
        <h2 class="h4 mb-3">Table of Contents</h2>
        @include('reports.partials.training-manual-illustration', [
            'title' => 'Table of Contents',
            'subtitle' => 'Manual sections',
            'items' => collect($chapterEntries)->pluck('title')->take(4)->all(),
            'accent' => '#198754',
        ])
        <ol class="mb-0">
            @foreach($chapterEntries as $chapter)
                <li class="mb-2">
                    <strong>{{ $chapter['title'] }}</strong><br>
                    <span>{{ $chapter['label'] }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</div>
@php($pageNumber++)

@if(!empty($roleManuals))
    @foreach($roleManuals as $roleManual)
        <div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
                <h2 class="h4 mb-2">Role-Based Access Manual</h2>
                <h3 class="h5 mb-2">{{ $roleManual['role_label'] }}</h3>
                <p>{{ $roleManual['scope'] }}</p>
                @include('reports.partials.training-manual-illustration', [
                    'title' => $roleManual['role_label'],
                    'subtitle' => 'Role access page',
                    'items' => $roleManual['snapshot']['items'],
                    'accent' => '#6f42c1',
                ])

                <h4 class="h6 mt-3">Snapshot</h4>
                <p>{{ $roleManual['snapshot']['caption'] }}</p>
                <ul>
                    @foreach($roleManual['snapshot']['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h4 class="h6 mt-3">Role Access Labels</h4>
                <ul>
                    @foreach($roleManual['access_labels'] as $permission)
                        <li>{{ $permission }}</li>
                    @endforeach
                </ul>

                <h4 class="h6 mt-3">What {{ $roleManual['role_label'] }} Can Access</h4>
                <ol>
                    @foreach($roleManual['screen_access'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>

                <h4 class="h6 mt-3">Navigation Paths</h4>
                <ol>
                    @foreach($roleManual['navigation_paths'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>

                <h4 class="h6 mt-3">What {{ $roleManual['role_label'] }} Does</h4>
                <ol>
                    @foreach($roleManual['daily_tasks'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>

                <h4 class="h6 mt-3">Detailed Permissions Available</h4>
                <ul>
                    @foreach($roleManual['allowed_permissions'] as $permission)
                        <li>{{ $permission }}</li>
                    @endforeach
                </ul>

                <h4 class="h6 mt-3">What {{ $roleManual['role_label'] }} Does Not Control</h4>
                <ul class="mb-0">
                    @foreach($roleManual['restricted_permissions'] as $permission)
                        <li>{{ $permission }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @php($pageNumber++)
    @endforeach
@endif

@if(!empty($roleSummary))
    <div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
        <div class="card-body">
            <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
            <h2 class="h4 mb-2">User Access Profile</h2>
            <p>This training guide is built from the current user account, so the tasks below follow what this person is allowed to do in the software.</p>
            @include('reports.partials.training-manual-illustration', [
                'title' => 'User Access Profile',
                'subtitle' => $roleSummary['role_label'] ?? 'Current user',
                'items' => collect($roleSummary['can_do'] ?? [])->take(4)->all(),
                'accent' => '#fd7e14',
            ])

            <ul>
                <li><strong>Current Role:</strong> {{ $roleSummary['role_label'] }}</li>
                <li><strong>Branch:</strong> {{ $roleSummary['branch_label'] }}</li>
                <li><strong>Working Scope:</strong> {{ $roleSummary['scope_label'] }}</li>
            </ul>

            <h3 class="h6 mt-3">What This User Can Do</h3>
            <ul>
                @forelse($roleSummary['can_do'] as $permission)
                    <li>{{ $permission }}</li>
                @empty
                    <li>No active permission assigned</li>
                @endforelse
            </ul>

            @if(!empty($roleSummary['restricted']))
                <h3 class="h6 mt-3">What This User Cannot Do</h3>
                <ul class="mb-0">
                    @foreach(array_slice($roleSummary['restricted'], 0, 10) as $permission)
                        <li>{{ $permission }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
    @php($pageNumber++)
@endif

<div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
    <div class="card-body">
        <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
        <h2 class="h4 mb-3">Quick Start Checklist</h2>
        @include('reports.partials.training-manual-illustration', [
            'title' => 'Quick Start Checklist',
            'subtitle' => 'First steps',
            'items' => collect($quickStartChecklist)->take(4)->all(),
            'accent' => '#20c997',
        ])
        <ol class="mb-0">
            @foreach($quickStartChecklist as $item)
                <li class="mb-2">{{ $item }}</li>
            @endforeach
        </ol>
    </div>
</div>
@php($pageNumber++)

@if(!empty($softwareFunctions))
    @foreach($softwareFunctions as $function)
        <div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
                <h2 class="h4 mb-2">Software Functions Explained for Beginners</h2>
                <h3 class="h5 mb-2">{{ $function['name'] }}</h3>
                <p><strong>Where to find it:</strong> {{ $function['navigation'] }}</p>
                <p><strong>What it does:</strong> {{ $function['purpose'] }}</p>
                <p><strong>When to use it:</strong> {{ $function['when_to_use'] }}</p>
                @include('reports.partials.training-manual-illustration', [
                    'title' => $function['name'],
                    'subtitle' => 'Function guide',
                    'items' => $function['steps'],
                    'accent' => '#dc3545',
                ])

                <h4 class="h6 mt-3">Basic Steps</h4>
                <ol>
                    @foreach($function['steps'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>

                <h4 class="h6 mt-3">Beginner Tip</h4>
                <p class="mb-0">{{ $function['beginner_tip'] }}</p>
            </div>
        </div>
        @php($pageNumber++)
    @endforeach
@endif

@if(!empty($applicationModules))
    @foreach($applicationModules as $module)
        <div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
                <h2 class="h4 mb-2">How The Application Works</h2>
                <h3 class="h5 mb-2">{{ $module['title'] }}</h3>
                <p><strong>Navigation:</strong> {{ $module['navigation'] }}</p>
                <p><strong>Summary:</strong> {{ $module['summary'] }}</p>
                <p><strong>Best use for beginners:</strong> {{ $module['beginner_use'] }}</p>
                @include('reports.partials.training-manual-illustration', [
                    'title' => $module['title'],
                    'subtitle' => 'Module overview',
                    'items' => $module['items'],
                    'accent' => '#198754',
                ])

                <h4 class="h6 mt-3">How It Works</h4>
                <ol class="mb-0">
                    @foreach($module['items'] as $item)
                        <li class="mb-2">{{ $item }}</li>
                    @endforeach
                </ol>
            </div>
        </div>
        @php($pageNumber++)
    @endforeach
@endif

@foreach($snapshotCards as $snapshot)
    <div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
        <div class="card-body">
            <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
            <h2 class="h4 mb-2">Minimum Snapshots</h2>
            <h3 class="h5 mb-2">{{ $snapshot['title'] }}</h3>
            <p>{{ $snapshot['caption'] }}</p>
            @include('reports.partials.training-manual-illustration', [
                'title' => $snapshot['title'],
                'subtitle' => 'Snapshot page',
                'items' => $snapshot['items'],
                'accent' => '#6610f2',
            ])
            <ul class="mb-0">
                @foreach($snapshot['items'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @php($pageNumber++)
@endforeach

@if(!empty($manualSections))
    @foreach($manualSections as $section)
        <div class="card mb-4 manual-print-page" @if($pageNumber > 1) style="page-break-before: always;" @endif>
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Page {{ $pageNumber }}</div>
                <h2 class="h4 mb-2">Operational Control Notes</h2>
                <h3 class="h5 mb-2">{{ $section['title'] }}</h3>
                <p>{{ $section['summary'] }}</p>
                @include('reports.partials.training-manual-illustration', [
                    'title' => $section['title'],
                    'subtitle' => 'Control notes',
                    'items' => $section['steps'],
                    'accent' => '#0dcaf0',
                ])

                <h4 class="h6 mt-3">Core Steps</h4>
                <ol>
                    @foreach($section['steps'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>

                <h4 class="h6 mt-3">Control Notes</h4>
                <ul class="mb-0">
                    @foreach($section['tips'] as $tip)
                        <li>{{ $tip }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @php($pageNumber++)
    @endforeach
@endif
