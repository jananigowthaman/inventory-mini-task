@extends('layouts.app')

@section('title', 'Customers')
@section('page_title', 'Customers')
@section('page_subtitle', 'Manage customer records and view purchase history')

@section('topbar_actions')
    <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i> Add Customer
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('customers.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search by name or email...">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-navy btn-sm">Search</button>
                    @if ($search !== '')
                        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-center">Orders</th>
                        <th class="text-end">Total Spent</th>
                        <th>Joined</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="fw-medium">
                                <a href="{{ route('customers.show', $customer) }}" class="text-decoration-none text-dark">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td class="text-muted">{{ $customer->email }}</td>
                            <td class="text-center">
                                <span class="badge badge-soft-primary">{{ $customer->orders_count }}</span>
                            </td>
                            <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) ($customer->total_spent ?? 0), 2) }}</td>
                            <td class="text-muted small">{{ $customer->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary" title="View History">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if (auth()->user()->hasRole('superadmin', 'manager'))
                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('Delete customer {{ addslashes($customer->name) }}?');">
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                No customers found{{ $search !== '' ? " matching \"{$search}\"" : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="card-footer bg-white">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
