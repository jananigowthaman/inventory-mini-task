@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)
@section('page_title', $order->order_number)
@section('page_subtitle', 'Placed on ' . $order->created_at->format('d M Y, h:i A'))

@section('topbar_actions')
    <a href="{{ route('orders.invoice', $order) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-printer me-1"></i> View / Print Invoice
    </a>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Orders
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Customer</div>
                    <div class="fw-semibold">
                        <a href="{{ route('customers.show', $order->customer) }}" class="text-decoration-none text-dark">
                            {{ $order->customer->name }}
                        </a>
                    </div>
                    <div class="small text-muted">{{ $order->customer->email }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Billing Counter &amp; Biller</div>
                    <div class="fw-semibold">{{ $order->billingCounter->name }}</div>
                    <div class="small text-muted">
                        {{ $order->billingCounter->counter_code }}{{ $order->billingCounter->location ? ' · ' . $order->billingCounter->location : '' }}
                    </div>
                    <div class="small mt-1">
                        Billed by: <strong>{{ $order->biller?->name ?? 'Direct REST API' }}</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Order Total &amp; Payment Status</div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge {{ $order->paymentStatusBadgeClass() }} text-uppercase">{{ $order->payment_status }}</span>
                        <span class="fs-4 fw-bold" style="color: var(--brand-navy);">{{ $currency }}{{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mt-2 text-muted">
                        <span>Paid ({{ strtoupper($order->payment_method) }}): <strong class="text-success">{{ $currency }}{{ number_format((float) $order->paid_amount, 2) }}</strong></span>
                        @if ((float) $order->due_amount > 0)
                            <span>Due: <strong class="text-danger">{{ $currency }}{{ number_format((float) $order->due_amount, 2) }}</strong></span>
                        @elseif ((float) $order->change_amount > 0)
                            <span>Change: <strong>{{ $currency }}{{ number_format((float) $order->change_amount, 2) }}</strong></span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h2 class="h6 fw-semibold mb-0">Order Items (Historical Pricing Snapshot)</h2>
            <span class="badge badge-soft-secondary">{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'items' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Tax %</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Tax</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td><span class="badge badge-soft-secondary">{{ $item->product_code }}</span></td>
                            <td class="fw-medium">{{ $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format((float) $item->tax_percentage, 2) }}%</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $item->subtotal, 2) }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $item->tax_amount, 2) }}</td>
                            <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) $item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="7" class="text-end fw-medium">Subtotal</td>
                        <td class="text-end fw-medium">{{ $currency }}{{ number_format((float) $order->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-end fw-medium">Total Tax</td>
                        <td class="text-end fw-medium">{{ $currency }}{{ number_format((float) $order->tax_amount, 2) }}</td>
                    </tr>
                    @if ((float) $order->discount_amount > 0)
                        <tr>
                            <td colspan="7" class="text-end fw-medium text-danger">Discount</td>
                            <td class="text-end fw-medium text-danger">-{{ $currency }}{{ number_format((float) $order->discount_amount, 2) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="7" class="text-end fw-bold fs-6">Grand Total</td>
                        <td class="text-end fw-bold fs-6" style="color: var(--brand-navy);">{{ $currency }}{{ number_format((float) $order->grand_total, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-end small text-muted">Amount Paid ({{ strtoupper($order->payment_method) }})</td>
                        <td class="text-end small fw-semibold text-success">{{ $currency }}{{ number_format((float) $order->paid_amount, 2) }}</td>
                    </tr>
                    @if ((float) $order->due_amount > 0)
                        <tr>
                            <td colspan="7" class="text-end small fw-semibold text-danger">Due / Pending Balance</td>
                            <td class="text-end small fw-bold text-danger">{{ $currency }}{{ number_format((float) $order->due_amount, 2) }}</td>
                        </tr>
                    @endif
                    @if ((float) $order->change_amount > 0)
                        <tr>
                            <td colspan="7" class="text-end small text-muted">Change Returned</td>
                            <td class="text-end small fw-medium">{{ $currency }}{{ number_format((float) $order->change_amount, 2) }}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
    </div>

    @if ($order->notes)
        <div class="card mt-3">
            <div class="card-body py-2 px-3 small">
                <span class="fw-semibold text-muted me-2">Notes:</span>
                <span>{{ $order->notes }}</span>
            </div>
        </div>
    @endif

    @if ((float) $order->due_amount > 0)
        <div class="card mt-4 border-warning">
            <div class="card-header bg-warning bg-opacity-10 d-flex align-items-center justify-content-between">
                <h2 class="h6 fw-semibold mb-0 text-dark">
                    <i class="bi bi-cash-coin me-1 text-warning"></i> Record Remaining Payment
                </h2>
                <span class="badge bg-danger">Due: {{ $currency }}{{ number_format((float) $order->due_amount, 2) }}</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('orders.payments.store', $order) }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-3">
                        <label for="payment_amount" class="form-label small fw-medium">Amount Received ({{ $currency }}) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="payment_amount" id="payment_amount" value="{{ $order->due_amount }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3">
                        <label for="payment_method" class="form-label small fw-medium">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" id="payment_method" class="form-select form-select-sm" required>
                            <option value="cash">Cash</option>
                            <option value="upi">UPI</option>
                            <option value="card">Card</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="notes" class="form-label small fw-medium">Payment Note</label>
                        <input type="text" name="notes" id="notes" class="form-control form-control-sm" placeholder="Optional note">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i> Save Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
