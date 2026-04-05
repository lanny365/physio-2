@extends('layouts.app')

@section('title', 'Password Manager')

@section('content')
@php
    $daysRemaining = auth()->user()->passwordDaysRemaining();
@endphp

<div class="row justify-content-center py-3">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-1"><i class="fas fa-key"></i> Password Manager</h4>
                <p class="mb-0 small opacity-75">Every user except the super admin must change their password every 60 days.</p>
            </div>
            <div class="card-body p-4">
                <div class="alert {{ auth()->user()->hasPasswordExpired() ? 'alert-danger' : 'alert-warning' }} mb-4" role="alert">
                    @if(auth()->user()->hasPasswordExpired())
                        <strong>Password expired.</strong> Change your password now to continue using the software.
                    @else
                        <strong>Password countdown:</strong> You have {{ $daysRemaining }} day{{ $daysRemaining === 1 ? '' : 's' }} left before password expiry.
                    @endif
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-12">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save New Password
                        </button>
                        @if(!auth()->user()->hasPasswordExpired())
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

