@extends('layouts.app')

@section('title', 'Invoice ' . $order->order_number)
@section('page_title', 'Invoice')
@section('page_subtitle', $order->order_number)

@section('topbar_actions')
    <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-printer me-1"></i> Print Invoice
    </button>
    @if (! auth()->user()->isBiller())
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-receipt me-1"></i> Order Details
        </a>
    @endif
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Next Order
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-inline-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; border-radius: 8px; background: linear-gradient(135deg, #6E422C 0%, #4A2C1D 100%);">
                                    <i class="bi bi-shop"></i>
                                </span>
                                <h2 class="h4 fw-bold mb-0" style="color: var(--brand-primary-dark);">{{ config('inventory.store_name', 'Retail Store') }}</h2>
                            </div>
                            <div class="text-muted small">{{ config('inventory.store_address') }}</div>
                            <div class="text-muted small">Phone: {{ config('inventory.store_phone') }}</div>
                        </div>
                        <div class="text-md-end">
                            <div class="text-uppercase fw-bold small text-muted">Tax Invoice</div>
                            <div class="fs-5 fw-bold" style="color: var(--brand-primary-dark);">{{ $order->order_number }}</div>
                            <div class="small text-muted">Date: {{ $order->created_at->format('d M Y, h:i A') }}</div>
                            <span class="badge {{ $order->paymentStatusBadgeClass() }} mt-1 text-uppercase">{{ $order->payment_status }}</span>
                        </div>
                    </div>

                    <div class="row g-3 py-4 border-bottom">
                        <div class="col-sm-6">
                            <div class="text-uppercase small text-muted fw-semibold mb-1">Billed To</div>
                            <div class="fw-semibold">{{ $order->customer->name }}</div>
                            <div class="text-muted small">{{ $order->customer->email }}</div>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <div class="text-uppercase small text-muted fw-semibold mb-1">Billing Counter</div>
                            <div class="fw-semibold">{{ $order->billingCounter->name }} ({{ $order->billingCounter->counter_code }})</div>
                            @if ($order->billingCounter->location)
                                <div class="text-muted small">{{ $order->billingCounter->location }}</div>
                            @endif
                            <div class="text-muted small mt-1">Billed by: <strong>{{ $order->biller?->name ?? 'Direct REST API' }}</strong></div>
                        </div>
                    </div>

                    <div class="table-responsive my-4">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Tax %</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end">Tax Amount</th>
                                    <th class="text-end">Line Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-medium">{{ $item->product_name }}</div>
                                            <small class="text-muted">{{ $item->product_code }}</small>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ $currency }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="text-end">{{ number_format((float) $item->tax_percentage, 2) }}%</td>
                                        <td class="text-end">{{ $currency }}{{ number_format((float) $item->subtotal, 2) }}</td>
                                        <td class="text-end">{{ $currency }}{{ number_format((float) $item->tax_amount, 2) }}</td>
                                        <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) $item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted">Subtotal</td>
                                    <td class="text-end fw-medium">{{ $currency }}{{ number_format((float) $order->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tax Amount</td>
                                    <td class="text-end fw-medium">{{ $currency }}{{ number_format((float) $order->tax_amount, 2) }}</td>
                                </tr>
                                @if ((float) $order->discount_amount > 0)
                                    <tr>
                                        <td class="text-muted">Discount</td>
                                        <td class="text-end fw-medium text-danger">-{{ $currency }}{{ number_format((float) $order->discount_amount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr class="border-top">
                                    <td class="fw-bold fs-5 pt-2" style="color: var(--brand-primary-dark);">Grand Total</td>
                                    <td class="text-end fw-bold fs-5 pt-2" style="color: var(--brand-primary-dark);">{{ $currency }}{{ number_format((float) $order->grand_total, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted small pt-2">Paid ({{ strtoupper($order->payment_method) }})</td>
                                    <td class="text-end fw-semibold text-success small pt-2">{{ $currency }}{{ number_format((float) $order->paid_amount, 2) }}</td>
                                </tr>
                                @if ((float) $order->due_amount > 0)
                                    <tr>
                                        <td class="text-danger fw-semibold small">Due Balance</td>
                                        <td class="text-end text-danger fw-bold small">{{ $currency }}{{ number_format((float) $order->due_amount, 2) }}</td>
                                    </tr>
                                @endif
                                @if ((float) $order->change_amount > 0)
                                    <tr>
                                        <td class="text-muted small">Change Returned</td>
                                        <td class="text-end fw-medium small">{{ $currency }}{{ number_format((float) $order->change_amount, 2) }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="text-center text-muted small mt-5 pt-3 border-top">
                        Thank you for shopping with {{ config('inventory.store_name', 'Retail Store') }}!
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
