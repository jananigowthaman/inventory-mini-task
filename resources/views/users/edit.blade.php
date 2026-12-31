@extends('layouts.app')

@section('title', 'Edit User')
@section('page_title', 'Edit User')
@section('page_subtitle', $user->email)

@section('topbar_actions')
    <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h2 class="h6 fw-semibold mb-0">Edit Account Details</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('users.update', $user) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-medium">New Password <small class="text-muted">(leave blank to keep)</small></label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-medium">Confirm New Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label for="role" class="form-label fw-medium">Role <span class="text-danger">*</span></label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" {{ $user->id === auth()->id() ? 'disabled' : '' }} required>
                                    @foreach ($roles as $key => $label)
                                        <option value="{{ $key }}" {{ old('role', $user->role) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($user->id === auth()->id())
                                    <input type="hidden" name="role" value="{{ $user->role }}">
                                    <div class="form-text">You cannot change your own role.</div>
                                @endif
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="billing_counter_id" class="form-label fw-medium">Assigned Billing Counter</label>
                                <select name="billing_counter_id" id="billing_counter_id" class="form-select @error('billing_counter_id') is-invalid @enderror">
                                    <option value="">-- No Assigned Counter --</option>
                                    @foreach ($counters as $counter)
                                        <option value="{{ $counter->id }}" {{ old('billing_counter_id', $user->billing_counter_id) == $counter->id ? 'selected' : '' }}>
                                            {{ $counter->name }} ({{ $counter->counter_code }}) {{ !$counter->is_active ? '[INACTIVE]' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Auto-selected when this biller logs in to POS.</div>
                                @error('billing_counter_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 d-flex align-items-center">
                                <div class="form-check form-switch mt-3">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                        {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    @if ($user->id === auth()->id())
                                        <input type="hidden" name="is_active" value="1">
                                    @endif
                                    <label class="form-check-label fw-medium" for="is_active">Account Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
