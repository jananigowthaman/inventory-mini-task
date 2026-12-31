@extends('layouts.app')

@section('title', 'Users & Roles')
@section('page_title', 'Users & Roles')
@section('page_subtitle', 'Manage Super Admin, Manager, and Biller accounts and access')

@section('topbar_actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i> Add User
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by name or email...">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">All Roles</option>
                        @foreach (\App\Models\User::roles() as $key => $label)
                            <option value="{{ $key }}" {{ $role === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-navy btn-sm">Filter</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Assigned Counter</th>
                        <th>Status</th>
                        <th class="text-center">Orders Billed</th>
                        <th class="text-end">Total Sales</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    <a href="{{ route('users.show', $user) }}" class="text-decoration-none text-dark">{{ $user->name }}</a>
                                    @if ($user->id === auth()->id())
                                        <span class="badge bg-light text-muted border ms-1" style="font-size: 0.65rem;">You</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $user->email }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $user->roleBadgeClass() }}">{{ $user->roleLabel() }}</span>
                            </td>
                            <td>
                                @if ($user->billingCounter)
                                    <span class="badge badge-soft-primary">{{ $user->billingCounter->name }} ({{ $user->billingCounter->counter_code }})</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge badge-soft-success">Active</span>
                                @else
                                    <span class="badge badge-soft-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center fw-semibold">{{ $user->orders_count }}</td>
                            <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) ($user->total_sales ?? 0), 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Delete user {{ addslashes($user->name) }}? Historical orders remain preserved.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
