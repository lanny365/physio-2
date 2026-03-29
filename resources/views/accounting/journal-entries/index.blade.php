@extends('layouts.app')

@section('title', 'Journal Entries')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-book"></i> Journal Entries</h1>
        <p class="text-muted mb-0">Posted accounting entries with GL accounts.</p>
    </div>
    <a href="{{ route('account.journal.create') }}" class="btn btn-primary">New Entry</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Reference</th>
                    <th>Description</th>
                    <th>Debit</th>
                    <th>Credit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                    <tr>
                        <td>{{ $entry->entry_date->format('M d, Y') }}</td>
                        <td>{{ $entry->reference }}</td>
                        <td>{{ $entry->description }}</td>
                        <td>N{{ number_format($entry->debit, 2) }}</td>
                        <td>N{{ number_format($entry->credit, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted text-center py-4">No journal entries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
