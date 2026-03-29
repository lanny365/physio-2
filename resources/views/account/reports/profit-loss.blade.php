@extends('layouts.app')

@section('title', 'Profit & Loss')

@php
    $pageTitle = 'Profit & Loss';
    $pageSubtitle = 'Standard income and expense report from ' . \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' to ' . \Carbon\Carbon::parse($endDate)->format('M d, Y');
    $pageIcon = 'fas fa-chart-line';
@endphp

@push('styles')
<style>
    .profit-filter-card,
    .profit-panel {
        border: 1px solid #e4ebf3;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .profit-note-card {
        border: 1px solid #dce8dd;
        background: linear-gradient(180deg, #f8fffa 0%, #ffffff 100%);
    }
</style>
@endpush

@section('content')
<div class="card shadow-sm border-0 profit-filter-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('account.reports.profit-loss') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-5">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i> Refresh
                </button>
            </div>
        </form>
        <div class="d-flex gap-2 mt-3">
            <a
                href="{{ route('account.reports.profit-loss.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                class="btn btn-success"
            >
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
            <a
                href="{{ route('account.reports.profit-loss.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                class="btn btn-danger"
                target="_blank"
            >
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Income</div>
                <div class="display-6 fw-bold text-success">N{{ number_format($income, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Other Income</div>
                <div class="display-6 fw-bold text-success">N{{ number_format($otherIncome ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Expenses</div>
                <div class="display-6 fw-bold text-danger">N{{ number_format($expenses, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Net Profit</div>
                <div class="display-6 fw-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $netProfit >= 0 ? 'N' . number_format($netProfit, 2) : '-N' . number_format(abs($netProfit), 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 profit-note-card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="fw-semibold">Recognized Other Income</div>
            <div class="text-muted small">Patient auto-debit recognition from the ledger is posted into `Other Income` and included in this report.</div>
        </div>
        <div class="h4 mb-0 text-success">N{{ number_format($otherIncome ?? 0, 2) }}</div>
    </div>
</div>

@endsection
