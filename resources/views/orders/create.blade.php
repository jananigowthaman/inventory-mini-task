@extends('layouts.app')

@section('title', 'POS / Billing')
@section('page_title', 'POS / Billing')
@section('page_subtitle', 'Visual point-of-sale billing with real-time shared stock validation')

@section('topbar_actions')
    <span class="badge {{ auth()->user()->roleBadgeClass() }} px-2 py-2">
        <i class="bi bi-person-badge me-1"></i> {{ auth()->user()->name }}
    </span>
    @if (! auth()->user()->isBiller())
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-bag-check me-1"></i> All Orders
        </a>
    @endif
@endsection

@push('styles')
<style>
    .pos-product-card {
        border: 1px solid var(--brand-border);
        border-radius: 10px;
        overflow: hidden;
        background: #FFFFFF;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.12s ease;
        cursor: pointer;
    }
    .pos-product-card:hover:not(.pos-out) {
        border-color: var(--brand-primary);
        box-shadow: 0 4px 12px rgba(74, 44, 29, 0.14);
        transform: translateY(-1px);
    }
    .pos-product-card.pos-out {
        opacity: 0.65;
        cursor: not-allowed;
    }
    .pos-img-wrap {
        position: relative;
        height: 96px;
        background: #FAF6F2;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pos-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .pos-stock-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        font-size: 0.68rem;
        padding: 0.25em 0.55em;
    }
    .pos-cart-thumb {
        width: 36px;
        height: 36px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--brand-border);
        flex-shrink: 0;
    }
    .add-to-cart-btn {
        width: 30px;
        height: 30px;
        padding: 0;
    }
    .pos-cart-panel {
        position: sticky;
        top: 76px;
    }
</style>
@endpush

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <form method="POST" action="{{ route('orders.store') }}" id="billingForm" novalidate>
        @csrf
        <div class="row g-4">
            <!-- Left Column: Visual POS Product Grid -->
            <div class="col-xl-7 col-lg-7">
                <div class="card">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h6 fw-semibold mb-0">Products</h2>
                            <small class="text-muted">Tap any product card to add it to the bill</small>
                        </div>
                        <div class="input-group input-group-sm" style="max-width: 280px;">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="productSearch" class="form-control" placeholder="Search name or code...">
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <div class="row g-3" id="productGrid">
                            @foreach ($products as $product)
                                @php($isOut = $product->stock_quantity === 0)
                                @php($isLow = ! $isOut && $product->stock_quantity < $threshold)
                                <div class="col-6 col-sm-4 col-md-3 product-card-col" data-search="{{ strtolower($product->name . ' ' . $product->code) }}">
                                    <div class="pos-product-card h-100 d-flex flex-column {{ $isOut ? 'pos-out' : '' }}"
                                         data-id="{{ $product->id }}"
                                         data-disabled="{{ $isOut ? '1' : '0' }}">
                                        <div class="pos-img-wrap">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                            @if ($isOut)
                                                <span class="badge bg-danger pos-stock-badge">Out of stock</span>
                                            @elseif ($isLow)
                                                <span class="badge bg-warning text-dark pos-stock-badge">{{ $product->stock_quantity }} left</span>
                                            @else
                                                <span class="badge bg-success pos-stock-badge">{{ $product->stock_quantity }} in stock</span>
                                            @endif
                                        </div>
                                        <div class="p-2.5 p-2 flex-grow-1 d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.88rem;">{{ $product->name }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $product->code }} · Tax {{ number_format((float) $product->tax_percentage, 2) }}%</div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                                <span class="fw-bold" style="color: var(--brand-navy);">{{ $currency }}{{ number_format((float) $product->price, 2) }}</span>
                                                <button type="button"
                                                        class="btn btn-sm btn-primary py-0 px-2 add-to-cart-btn"
                                                        data-id="{{ $product->id }}"
                                                        {{ $isOut ? 'disabled' : '' }}>
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="noProductsMatch" class="text-center py-5 text-muted d-none">
                            <i class="bi bi-search fs-2 d-block mb-1"></i>
                            No products match your search.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Billing Counter, Customer & Cart -->
            <div class="col-xl-5 col-lg-5">
                <div class="pos-cart-panel">
                    <div class="card mb-3">
                        <div class="card-header py-2 px-3">
                            <h2 class="h6 fw-semibold mb-0">Counter &amp; Customer</h2>
                        </div>
                        <div class="card-body p-3">
                            <div class="mb-2">
                                <label for="billing_counter_id" class="form-label fw-medium small mb-1">
                                    Billing Counter <span class="text-danger">*</span>
                                    @if (auth()->user()->isBiller() && $assignedCounterId)
                                        <span class="badge badge-soft-primary ms-1" style="font-size: 0.65rem;">Assigned</span>
                                    @endif
                                </label>
                                @if (auth()->user()->isBiller() && $assignedCounterId)
                                    <input type="hidden" name="billing_counter_id" value="{{ $assignedCounterId }}">
                                    <select id="billing_counter_id" class="form-select form-select-sm" disabled>
                                        @foreach ($counters as $counter)
                                            @if ($counter->id == $assignedCounterId)
                                                <option value="{{ $counter->id }}" selected>
                                                    {{ $counter->name }} ({{ $counter->counter_code }})
                                                    {{ $counter->location ? '— ' . $counter->location : '' }}
                                                    {{ !$counter->is_active ? '[INACTIVE]' : '' }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                @else
                                    <select name="billing_counter_id" id="billing_counter_id" class="form-select form-select-sm @error('billing_counter_id') is-invalid @enderror" required>
                                        <option value="">-- Select Billing Counter --</option>
                                        @foreach ($counters as $counter)
                                            <option value="{{ $counter->id }}"
                                                {{ old('billing_counter_id', $assignedCounterId) == $counter->id ? 'selected' : '' }}
                                                {{ !$counter->is_active ? 'disabled' : '' }}>
                                                {{ $counter->name }} ({{ $counter->counter_code }})
                                                {{ $counter->location ? '— ' . $counter->location : '' }}
                                                {{ !$counter->is_active ? '[INACTIVE]' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            <div class="mb-2">
                                <label for="existingCustomer" class="form-label fw-medium small mb-1">Select Existing Customer</label>
                                <select id="existingCustomer" class="form-select form-select-sm">
                                    <option value="">-- New Customer / Manual Entry --</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" data-name="{{ $customer->name }}" data-email="{{ $customer->email }}">
                                            {{ $customer->name }} ({{ $customer->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <label for="customer_name" class="form-label fw-medium small mb-1">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="customer[name]" id="customer_name" value="{{ old('customer.name') }}" class="form-control form-control-sm" placeholder="John Doe" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="customer_email" class="form-label fw-medium small mb-1">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="customer[email]" id="customer_email" value="{{ old('customer.email') }}" class="form-control form-control-sm" placeholder="john@example.com" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                            <h2 class="h6 fw-semibold mb-0"><i class="bi bi-cart3 me-1"></i> Billing Cart</h2>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-soft-primary" id="cartCount">0 items</span>
                                <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none small d-none" id="clearCartBtn">Clear</button>
                            </div>
                        </div>

                        <div id="clientAlert" class="alert alert-danger mx-3 mt-2 mb-0 py-2 small d-none"></div>

                        <div class="card-body p-0" style="max-height: 290px; overflow-y: auto;">
                            <table class="table table-sm mb-0" id="cartTable">
                                <thead class="sticky-top">
                                    <tr>
                                        <th>Item</th>
                                        <th style="width: 86px;" class="text-center">Qty</th>
                                        <th class="text-end">Total</th>
                                        <th style="width: 30px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="cartBody">
                                    <tr id="emptyCartRow">
                                        <td colspan="4" class="text-center py-4 text-muted small">
                                            <i class="bi bi-bag-plus fs-4 d-block mb-1"></i>
                                            Tap a product card on the left to add items.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-body border-top bg-light rounded-bottom p-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Estimated Subtotal</span>
                                <span class="fw-medium" id="summarySubtotal">{{ $currency }}0.00</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-2">
                                <span class="text-muted">Estimated Tax</span>
                                <span class="fw-medium" id="summaryTax">{{ $currency }}0.00</span>
                            </div>

                            <!-- Discount & Payment Controls -->
                            <div class="row g-2 mb-2 pt-2 border-top">
                                <div class="col-6">
                                    <label for="discount_amount" class="form-label small text-muted mb-1">Discount ({{ $currency }})</label>
                                    <input type="number" step="0.01" min="0" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', '0.00') }}" class="form-control form-control-sm text-end" placeholder="0.00">
                                </div>
                                <div class="col-6">
                                    <label for="payment_method" class="form-label small text-muted mb-1">Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-select form-select-sm">
                                        <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="upi" {{ old('payment_method') === 'upi' ? 'selected' : '' }}>UPI</option>
                                        <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                                        <option value="other" {{ old('payment_method') === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-2">
                                <span class="fw-semibold">Net Grand Total</span>
                                <span class="fs-4 fw-bold" style="color: var(--brand-navy);" id="summaryGrandTotal">{{ $currency }}0.00</span>
                            </div>

                            <div class="mb-2">
                                <label for="paid_amount" class="form-label small text-muted mb-1">Cash / Amount Paid ({{ $currency }})</label>
                                <input type="number" step="0.01" min="0" name="paid_amount" id="paid_amount" value="{{ old('paid_amount', '') }}" class="form-control form-control-sm text-end fw-semibold" placeholder="Enter amount received">
                            </div>

                            <div class="rounded-2 border bg-white p-2 mb-2 small">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Payment Status</span>
                                    <span class="badge badge-soft-secondary text-uppercase" id="summaryPaymentStatus">Pending</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1 d-none" id="dueRow">
                                    <span class="text-danger fw-medium">Due / Pending Balance</span>
                                    <span class="text-danger fw-bold" id="summaryDue">{{ $currency }}0.00</span>
                                </div>
                                <div class="d-flex justify-content-between d-none" id="changeRow">
                                    <span class="text-success fw-medium">Change to Return</span>
                                    <span class="text-success fw-bold" id="summaryChange">{{ $currency }}0.00</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <input type="text" name="notes" id="notes" value="{{ old('notes') }}" class="form-control form-control-sm" placeholder="Optional note (e.g. balance due next week)">
                            </div>

                            <div id="hiddenInputs"></div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="submitOrderBtn">
                                <i class="bi bi-check2-circle me-1"></i> Complete Order
                            </button>
                            <div class="text-center text-muted mt-2" style="font-size: 0.7rem;">
                                Final totals, discount, payment &amp; stock locks are verified server-side.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const currency = @json(config('inventory.currency_symbol', '₹'));
        const products = @json($products->keyBy('id'));
        const cart = new Map();

        const searchInput = document.getElementById('productSearch');
        const productCols = document.querySelectorAll('.product-card-col');
        const noMatchEl = document.getElementById('noProductsMatch');
        const customerSelect = document.getElementById('existingCustomer');
        const customerNameInput = document.getElementById('customer_name');
        const customerEmailInput = document.getElementById('customer_email');
        const cartBody = document.getElementById('cartBody');
        const cartCount = document.getElementById('cartCount');
        const clearCartBtn = document.getElementById('clearCartBtn');
        const hiddenInputs = document.getElementById('hiddenInputs');
        const clientAlert = document.getElementById('clientAlert');
        const billingForm = document.getElementById('billingForm');
        const submitBtn = document.getElementById('submitOrderBtn');
        const discountInput = document.getElementById('discount_amount');
        const paidInput = document.getElementById('paid_amount');
        const paymentStatusBadge = document.getElementById('summaryPaymentStatus');
        const dueRow = document.getElementById('dueRow');
        const changeRow = document.getElementById('changeRow');
        let currentNetTotal = 0;
        let userEditedPaid = paidInput.value !== '';

        function showError(msg) {
            clientAlert.textContent = msg;
            clientAlert.classList.remove('d-none');
        }

        function clearError() {
            clientAlert.textContent = '';
            clientAlert.classList.add('d-none');
        }

        function roundHalfUp(num) {
            return Math.floor((num + 0.0000001) * 100 + 0.5) / 100;
        }

        function formatMoney(num) {
            return currency + num.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function addToCart(id) {
            clearError();
            const product = products[id];
            if (!product || product.stock_quantity <= 0) return;

            const currentQty = cart.get(id) || 0;
            if (currentQty + 1 > product.stock_quantity) {
                showError(`Insufficient stock for ${product.name} (${product.code}). Available: ${product.stock_quantity}.`);
                return;
            }
            cart.set(id, currentQty + 1);
            renderCart();
        }

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            let visible = 0;
            productCols.forEach(col => {
                const hay = col.getAttribute('data-search') || '';
                const show = q === '' || hay.includes(q);
                col.classList.toggle('d-none', !show);
                if (show) visible++;
            });
            noMatchEl.classList.toggle('d-none', visible > 0);
        });

        customerSelect.addEventListener('change', () => {
            const opt = customerSelect.options[customerSelect.selectedIndex];
            if (opt && opt.value) {
                customerNameInput.value = opt.getAttribute('data-name') || '';
                customerEmailInput.value = opt.getAttribute('data-email') || '';
            }
        });

        document.querySelectorAll('.pos-product-card').forEach(card => {
            card.addEventListener('click', (e) => {
                if (card.getAttribute('data-disabled') === '1') return;
                if (e.target.closest('.add-to-cart-btn')) return;
                addToCart(Number(card.getAttribute('data-id')));
            });
        });

        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                addToCart(Number(btn.getAttribute('data-id')));
            });
        });

        clearCartBtn.addEventListener('click', () => {
            clearError();
            cart.clear();
            userEditedPaid = false;
            discountInput.value = '0.00';
            paidInput.value = '';
            renderCart();
        });

        function updatePaymentSummary() {
            const discountVal = Math.max(0, parseFloat(discountInput.value) || 0);
            const subtotalSum = parseFloat(document.getElementById('summarySubtotal').getAttribute('data-raw') || '0');
            const taxSum = parseFloat(document.getElementById('summaryTax').getAttribute('data-raw') || '0');
            const grossTotal = roundHalfUp(subtotalSum + taxSum);
            const clampedDiscount = Math.min(discountVal, grossTotal);
            currentNetTotal = roundHalfUp(grossTotal - clampedDiscount);

            document.getElementById('summaryGrandTotal').textContent = formatMoney(currentNetTotal);

            if (!userEditedPaid) {
                paidInput.value = currentNetTotal > 0 ? currentNetTotal.toFixed(2) : '';
            }

            const paidVal = Math.max(0, parseFloat(paidInput.value) || 0);

            dueRow.classList.add('d-none');
            changeRow.classList.add('d-none');
            paymentStatusBadge.className = 'badge text-uppercase ';

            if (currentNetTotal <= 0) {
                paymentStatusBadge.classList.add('badge-soft-secondary');
                paymentStatusBadge.textContent = 'Empty';
            } else if (paidVal >= currentNetTotal) {
                paymentStatusBadge.classList.add('badge-soft-success');
                paymentStatusBadge.textContent = 'Paid';
                const change = roundHalfUp(paidVal - currentNetTotal);
                if (change > 0) {
                    document.getElementById('summaryChange').textContent = formatMoney(change);
                    changeRow.classList.remove('d-none');
                }
            } else if (paidVal > 0) {
                paymentStatusBadge.classList.add('badge-soft-warning');
                paymentStatusBadge.textContent = 'Partial';
                document.getElementById('summaryDue').textContent = formatMoney(roundHalfUp(currentNetTotal - paidVal));
                dueRow.classList.remove('d-none');
            } else {
                paymentStatusBadge.classList.add('badge-soft-danger');
                paymentStatusBadge.textContent = 'Pending';
                document.getElementById('summaryDue').textContent = formatMoney(currentNetTotal);
                dueRow.classList.remove('d-none');
            }
        }

        discountInput.addEventListener('input', updatePaymentSummary);
        paidInput.addEventListener('input', () => {
            userEditedPaid = true;
            updatePaymentSummary();
        });

        function renderCart() {
            cartBody.innerHTML = '';
            hiddenInputs.innerHTML = '';

            if (cart.size === 0) {
                cartBody.innerHTML = `
                    <tr id="emptyCartRow">
                        <td colspan="4" class="text-center py-4 text-muted small">
                            <i class="bi bi-bag-plus fs-4 d-block mb-1"></i>
                            Tap a product card on the left to add items.
                        </td>
                    </tr>`;
                cartCount.textContent = '0 items';
                clearCartBtn.classList.add('d-none');
                document.getElementById('summarySubtotal').textContent = formatMoney(0);
                document.getElementById('summarySubtotal').setAttribute('data-raw', '0');
                document.getElementById('summaryTax').textContent = formatMoney(0);
                document.getElementById('summaryTax').setAttribute('data-raw', '0');
                updatePaymentSummary();
                return;
            }

            clearCartBtn.classList.remove('d-none');
            let subtotalSum = 0;
            let taxSum = 0;
            let idx = 0;

            cart.forEach((qty, id) => {
                const product = products[id];
                const price = parseFloat(product.price);
                const taxPct = parseFloat(product.tax_percentage);
                const lineSubtotal = roundHalfUp(price * qty);
                const lineTax = roundHalfUp(lineSubtotal * (taxPct / 100));
                const lineTotal = roundHalfUp(lineSubtotal + lineTax);

                subtotalSum = roundHalfUp(subtotalSum + lineSubtotal);
                taxSum = roundHalfUp(taxSum + lineTax);

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="${product.image_url}" alt="${escapeHtml(product.name)}" class="pos-cart-thumb">
                            <div class="lh-sm">
                                <div class="fw-medium small">${escapeHtml(product.name)}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    ${formatMoney(price)} · ${taxPct.toFixed(0)}% tax
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <input type="number" min="1" max="${product.stock_quantity}" value="${qty}"
                               class="form-control form-control-sm text-center qty-input"
                               data-id="${id}">
                    </td>
                    <td class="text-end">
                        <div class="fw-semibold small">${formatMoney(lineTotal)}</div>
                        <div class="text-muted" style="font-size: 0.68rem;">Tax: ${formatMoney(lineTax)}</div>
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 remove-item-btn" data-id="${id}" title="Remove">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </td>
                `;
                cartBody.appendChild(tr);

                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = `items[${idx}][product_id]`;
                idInput.value = id;
                hiddenInputs.appendChild(idInput);

                const qtyInput = document.createElement('input');
                qtyInput.type = 'hidden';
                qtyInput.name = `items[${idx}][quantity]`;
                qtyInput.value = qty;
                hiddenInputs.appendChild(qtyInput);

                idx++;
            });

            cartCount.textContent = `${cart.size} ${cart.size === 1 ? 'item' : 'items'}`;
            document.getElementById('summarySubtotal').textContent = formatMoney(subtotalSum);
            document.getElementById('summarySubtotal').setAttribute('data-raw', subtotalSum.toFixed(2));
            document.getElementById('summaryTax').textContent = formatMoney(taxSum);
            document.getElementById('summaryTax').setAttribute('data-raw', taxSum.toFixed(2));
            updatePaymentSummary();

            cartBody.querySelectorAll('.qty-input').forEach(input => {
                input.addEventListener('change', () => {
                    clearError();
                    const id = Number(input.getAttribute('data-id'));
                    const product = products[id];
                    const nextQty = parseInt(input.value, 10);

                    if (isNaN(nextQty) || nextQty < 1) {
                        showError('Quantity must be at least 1.');
                        input.value = cart.get(id);
                        return;
                    }
                    if (nextQty > product.stock_quantity) {
                        showError(`Insufficient stock for ${product.name} (${product.code}). Available: ${product.stock_quantity}.`);
                        input.value = cart.get(id);
                        return;
                    }
                    cart.set(id, nextQty);
                    renderCart();
                });
            });

            cartBody.querySelectorAll('.remove-item-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    clearError();
                    cart.delete(Number(btn.getAttribute('data-id')));
                    renderCart();
                });
            });
        }

        billingForm.addEventListener('submit', (e) => {
            clearError();
            const counterVal = document.getElementById('billing_counter_id').value;
            if (!counterVal) {
                e.preventDefault();
                showError('Please select an active billing counter.');
                return;
            }
            if (!customerNameInput.value.trim() || !customerEmailInput.value.trim()) {
                e.preventDefault();
                showError('Please enter both customer name and email address.');
                return;
            }
            if (cart.size === 0) {
                e.preventDefault();
                showError('Please add at least one product to the cart before submitting.');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Processing Order...';
        });
    })();
</script>
@endpush
