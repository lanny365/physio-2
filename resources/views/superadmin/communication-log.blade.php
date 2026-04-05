@extends('layouts.app')

@section('title', 'Communication Dispatch Log')

@php
    $pageTitle = 'Communication Dispatch Log';
    $pageSubtitle = 'Track birthday and referral appreciation messages by recipient, status, and delivery channel.';
    $pageIcon = 'fas fa-paper-plane';
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-1"><i class="fas fa-paper-plane"></i> Communication Dispatch Log</h1>
        <p class="text-muted mb-0">Review queued, sent, and failed patient communication activity in one place.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('superadmin.setup.index') }}#communication-setup" class="btn btn-outline-secondary">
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
        <a href="{{ route('superadmin.setup.communication.log', ['status' => 'sent']) }}" class="btn btn-success btn-sm">
            <i class="fas fa-check me-1"></i> All Successful Deliveries
        </a>
        <a href="{{ route('superadmin.setup.communication.log', ['status' => 'sent', 'channel_type' => 'sms']) }}" class="btn btn-outline-success btn-sm">
            <i class="fas fa-message me-1"></i> Successful SMS
        </a>
        <a href="{{ route('superadmin.setup.communication.log', ['status' => 'sent', 'channel_type' => 'email']) }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-envelope me-1"></i> Successful Email
        </a>
        <a href="{{ route('superadmin.setup.communication.log', ['status' => 'sent', 'message_type' => 'test_message']) }}" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-vial-circle-check me-1"></i> Successful Test Messages
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Dispatches</div>
                <div class="display-6 fw-bold">{{ number_format($summary['total']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Queued</div>
                <div class="display-6 fw-bold text-warning">{{ number_format($summary['queued']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Sent</div>
                <div class="display-6 fw-bold text-success">{{ number_format($summary['sent']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Failed</div>
                <div class="display-6 fw-bold text-danger">{{ number_format($summary['failed']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('superadmin.setup.communication.log') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="{{ $filters['search'] }}"
                    placeholder="Recipient, patient, card number"
                >
            </div>
            <div class="col-md-3">
                <label class="form-label">Channel</label>
                <select name="channel_type" class="form-select">
                    <option value="">All Channels</option>
                    <option value="sms" @selected($filters['channel_type'] === 'sms')>SMS</option>
                    <option value="email" @selected($filters['channel_type'] === 'email')>Email</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Message Type</label>
                <select name="message_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="birthday" @selected($filters['message_type'] === 'birthday')>Birthday</option>
                    <option value="referral_appreciation" @selected($filters['message_type'] === 'referral_appreciation')>Referral Appreciation</option>
                    <option value="test_message" @selected($filters['message_type'] === 'test_message')>Test Message</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="queued" @selected($filters['status'] === 'queued')>Queued</option>
                    <option value="pending" @selected($filters['status'] === 'pending')>Pending</option>
                    <option value="sent" @selected($filters['status'] === 'sent')>Sent</option>
                    <option value="failed" @selected($filters['status'] === 'failed')>Failed</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i> Apply Filter
                </button>
                <a href="{{ route('superadmin.setup.communication.log') }}" class="btn btn-outline-secondary">Reset</a>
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
                @forelse($dispatches as $dispatch)
                    @php
                        $statusClass = match ($dispatch->status) {
                            'sent' => 'bg-success',
                            'failed' => 'bg-danger',
                            'pending' => 'bg-secondary',
                            default => 'bg-warning text-dark',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $dispatch->recipient_name ?: 'Unknown Recipient' }}</div>
                            <div class="text-muted small">{{ $dispatch->recipient_contact ?: '-' }}</div>
                            <div class="small text-muted text-uppercase mt-1">{{ strtoupper($dispatch->channel_type) }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $dispatch->subject ?: ucfirst(str_replace('_', ' ', $dispatch->message_type)) }}</div>
                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($dispatch->message, 120) }}</div>
                        </td>
                        <td>
                            @if($dispatch->patient)
                                <div class="fw-semibold">{{ $dispatch->patient->patient_name }}</div>
                                <div class="text-muted small">{{ $dispatch->patient->card_number ?: 'No card number' }}</div>
                                <div class="text-muted small">{{ $dispatch->patient->branch->branch_name ?? 'Central Office' }}</div>
                            @else
                                <span class="text-muted">No patient linked</span>
                            @endif
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $dispatch->communicationSetup->provider_name ?? 'Manual / Missing Setup' }}</div>
                            <div class="text-muted small">{{ $dispatch->communicationSetup->sender_name ?: 'No sender name' }}</div>
                            <div class="text-muted small">{{ strtoupper(str_replace('_', ' ', $dispatch->message_type)) }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $statusClass }}">{{ strtoupper($dispatch->status) }}</span>
                            @if($dispatch->error_message)
                                <div class="text-danger small mt-2">{{ \Illuminate\Support\Str::limit($dispatch->error_message, 90) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="small"><span class="text-muted">Created:</span> {{ optional($dispatch->created_at)->format('M d, Y h:i A') ?: '-' }}</div>
                            <div class="small"><span class="text-muted">Sent:</span> {{ optional($dispatch->sent_at)->format('M d, Y h:i A') ?: '-' }}</div>
                        </td>
                        <td>
                            @php
                                $smsResponse = $dispatch->payload['sms_response'] ?? null;
                            @endphp
                            @if($dispatch->status === 'sent')
                                <div class="small text-success fw-semibold">
                                    <i class="fas fa-circle-check me-1"></i> Delivery recorded as successful
                                </div>
                            @endif
                            @if($dispatch->communicationSetup?->provider_name)
                                <div class="small text-muted">{{ $dispatch->communicationSetup->provider_name }}</div>
                            @endif
                            @if(is_array($smsResponse) && !empty($smsResponse['gateway']))
                                <div class="small text-muted">Gateway: {{ $smsResponse['gateway'] }}</div>
                            @endif
                            @if(is_array($smsResponse) && !empty($smsResponse['provider_message']))
                                <div class="small text-muted">{{ $smsResponse['provider_message'] }}</div>
                            @endif
                            @if($dispatch->status !== 'sent' && !$dispatch->error_message)
                                <div class="small text-muted">No provider response saved yet.</div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No communication dispatches found for the current filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $dispatches->links('pagination::bootstrap-5') }}
</div>
@endsection
