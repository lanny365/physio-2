@extends('layouts.app')

@section('title', 'Training Manual')

@push('styles')
<style>
    .manual-page-image {
        border: 1px solid #dbe3ec;
        border-radius: 0.75rem;
        overflow: hidden;
        background: #fff;
    }

    .manual-page-svg {
        display: block;
        width: 100%;
        height: auto;
    }

    .manual-page-img {
        display: block;
        width: 100%;
        height: auto;
    }

    @media print {
        .manual-print-page {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .manual-print-page + .manual-print-page {
            break-before: page;
            page-break-before: always;
        }

        .btn {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <div class="small text-uppercase text-muted mb-1">Beginner Training Manual</div>
                <h1 class="mb-2">{{ $manualMeta['title'] }}</h1>
                <p class="text-muted mb-2">Read this page as a step-by-step beginner guide and download the PDF from the same header whenever you need an offline copy.</p>
                <p class="mb-0"><strong>Prepared for:</strong> {{ $roleSummary['role_label'] ?? 'Current user' }} | <strong>Scope:</strong> {{ $manualMeta['scope'] }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Back to Reports</a>
                <a href="{{ route('reports.training-manual.export.pdf') }}" class="btn btn-danger" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i> Download Beginner PDF
                </a>
            </div>
        </div>
    </div>

    @include('reports.partials.training-manual-content')
</div>
@endsection
