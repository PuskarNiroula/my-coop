@extends('layouts.app')

@section('title', 'New Purchase')
@section('page-title', 'New Purchase')

@vite('resources/css/purchase.css')

@section('content')

    <style>
        .purchase-page .items-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .purchase-page .items-toolbar .form-card-heading {
            margin-bottom: 0;
        }

        .purchase-page .items-scroll {
            overflow: auto;
            max-height: 460px;
            border: 1px solid #d5dbe5;
            border-radius: 6px;
            background: #fff;
        }

        .purchase-page .items-table {
            width: 100%;
            min-width: 1360px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        .purchase-page .items-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 10px 8px;
            background: #f1f3f7;
            border-bottom: 1px solid #d5dbe5;
            border-right: 1px solid #e4e8ef;
            font-weight: 600;
            font-size: 12.5px;
            color: #344054;
            text-align: left;
            white-space: nowrap;
        }

        .purchase-page .items-table thead th:last-child,
        .purchase-page .items-table tbody td:last-child {
            border-right: none;
        }

        .purchase-page .items-table thead th span {
            color: #d92d20;
        }

        .purchase-page .items-table tbody td {
            padding: 8px;
            border-bottom: 1px solid #e4e8ef;
            border-right: 1px solid #eef0f5;
            vertical-align: top;
        }

        .purchase-page .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .purchase-page .items-table tbody tr:hover td {
            background: #fafbfc;
        }

        .purchase-page .items-table .col-no {
            width: 44px;
            text-align: center;
            color: #667085;
            padding-top: 15px;
        }

        .purchase-page .items-table .col-num {
            text-align: right;
        }

        .purchase-page .items-table .col-net {
            text-align: right;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            padding-top: 15px;
            white-space: nowrap;
        }

        .purchase-page .items-table .col-actions {
            width: 84px;
            white-space: nowrap;
            text-align: center;
        }

        .purchase-page .items-table input,
        .purchase-page .items-table select {
            width: 100%;
            height: 36px;
            padding: 0 8px;
            border: 1px solid #cfd6e0;
            border-radius: 4px;
            background: #fff;
            font: inherit;
            color: inherit;
        }

        .purchase-page .items-table input[type="number"] {
            text-align: right;
        }

        .purchase-page .items-table input:focus,
        .purchase-page .items-table select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .15);
        }

        .purchase-page .items-table select:disabled,
        .purchase-page .items-table input:read-only {
            background: #f4f6f9;
            color: #667085;
        }

        .purchase-page .items-table td.has-error input,
        .purchase-page .items-table td.has-error select {
            border-color: #d92d20;
        }

        .purchase-page .items-table td .field-error {
            display: block;
            margin-top: 4px;
            font-size: 11.5px;
            line-height: 1.3;
            white-space: normal;
        }

        .purchase-page .row-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #cfd6e0;
            border-radius: 4px;
            background: #fff;
            color: #667085;
            cursor: pointer;
        }

        .purchase-page .row-btn:hover:not(:disabled) {
            background: #f1f3f7;
            color: #1d2939;
        }

        .purchase-page .row-btn.danger:hover:not(:disabled) {
            background: #fdecec;
            color: #d92d20;
            border-color: #d92d20;
        }

        .purchase-page .row-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .purchase-page .table-footer {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .purchase-page .table-totals {
            width: 340px;
            max-width: 100%;
            border: 1px solid #d5dbe5;
            border-radius: 6px;
            background: #fff;
        }

        .purchase-page .table-totals .totals-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            border-bottom: 1px solid #e4e8ef;
            font-size: 13.5px;
        }

        .purchase-page .table-totals .totals-row:last-child {
            border-bottom: none;
            background: #f1f3f7;
            font-weight: 700;
        }

        .purchase-page .table-totals .totals-row strong {
            font-variant-numeric: tabular-nums;
        }

        .purchase-page .table-totals .totals-row input {
            width: 130px;
            height: 34px;
            padding: 0 8px;
            border: 1px solid #cfd6e0;
            border-radius: 4px;
            font: inherit;
            text-align: right;
        }

        .purchase-page .table-totals .totals-row input:read-only {
            background: #f4f6f9;
            color: #667085;
        }

        .purchase-page .table-totals .totals-row.has-error input {
            border-color: #d92d20;
        }

        .purchase-page .table-totals .totals-note {
            padding: 8px 14px 10px;
            border-bottom: 1px solid #e4e8ef;
            font-size: 12px;
            color: #667085;
        }

        .purchase-page .table-totals .totals-note .field-error {
            display: block;
            margin-top: 4px;
        }

        .purchase-page .summary-items {
            list-style: none;
            margin: 0 0 12px;
            padding: 0;
            max-height: 200px;
            overflow-y: auto;
        }

        .purchase-page .summary-items li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px solid #eef0f5;
            font-size: 13px;
        }

        .purchase-page .summary-items li span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .purchase-page .summary-items li strong {
            font-variant-numeric: tabular-nums;
        }

        .purchase-page .summary-items li.is-empty {
            color: #667085;
            justify-content: flex-start;
        }

        .purchase-page .form-alert {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 6px;
            background: #fdecec;
            color: #b42318;
            font-size: 13.5px;
        }
    </style>

    <div class="purchase-page">

        <div class="page-heading">
            <div>
                <span class="page-eyebrow">Inventory Management</span>
                <h1>New Purchase</h1>
                <p>Record purchases, manage supplier payments and update inventory.</p>
            </div>

            <a href="{{ route('purchases.index') }}" class="btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Purchases
            </a>
        </div>

        <form id="purchaseForm" action="{{ route('purchases.store') }}" method="POST" novalidate>
            @csrf

            <div class="purchase-layout">

                <div class="purchase-main-column">

                    <div class="form-card">

                        <div class="form-card-heading">
                            <div class="section-icon">
                                <i class="fa-solid fa-truck-field"></i>
                            </div>
                            <div>
                                <h2>Vendor</h2>
                                <p>Select the vendor for this purchase.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="vendor_id">Vendor <span>*</span></label>
                                <select name="vendor_id" id="vendor_id" required>
                                    <option value="">Select vendor</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->supplier_id }}"
                                            {{ old('vendor_id') == $supplier->supplier_id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="form-card">

                        <div class="items-toolbar">
                            <div class="form-card-heading">
                                <div class="section-icon">
                                    <i class="fa-solid fa-table-list"></i>
                                </div>
                                <div>
                                    <h2>Purchase Items (<span id="items-count">0</span>)</h2>
                                    <p>Add each product purchased from this vendor.</p>
                                </div>
                            </div>

                            <button type="button" class="btn-secondary" id="addRowTop">
                                <i class="fa-solid fa-plus"></i>
                                Add Row
                            </button>
                        </div>

                        @error('items')
                        <div class="form-alert">{{ $message }}</div>
                        @enderror

                        <div class="items-scroll">
                            <table class="items-table">
                                <thead>
                                <tr>
                                    <th class="col-no">#</th>
                                    <th style="min-width:220px">Product <span>*</span></th>
                                    <th style="min-width:140px">Purchase Unit <span>*</span></th>
                                    <th style="min-width:110px">Quantity <span>*</span></th>
                                    <th style="min-width:140px">Purchase Price <span>*</span></th>
                                    <th style="min-width:130px">Rate / Unit <span>*</span></th>
                                    <th style="min-width:110px">Discount</th>
                                    <th style="min-width:130px">Selling Rate <span>*</span></th>
                                    <th style="min-width:140px">Selling Unit <span>*</span></th>
                                    <th style="min-width:120px; text-align:right">Line Net</th>
                                    <th class="col-actions"></th>
                                </tr>
                                </thead>
                                <tbody id="items-body"></tbody>
                            </table>
                        </div>

                        <div class="table-footer">

                            <button type="button" class="btn-secondary" id="addRowBottom">
                                <i class="fa-solid fa-plus"></i>
                                Add Row
                            </button>

                            <div class="table-totals">
                                <div class="totals-row">
                                    <span>Items Total</span>
                                    <strong id="foot-subtotal">0.00</strong>
                                </div>
                                <div class="totals-row" id="overall-discount-row">
                                    <label for="discount">Overall Discount</label>
                                    <input type="number"
                                           name="discount"
                                           id="discount"
                                           value="{{ old('discount', 0) }}"
                                           min="0"
                                           step="0.01">
                                </div>
                                <div class="totals-note">
                                    <span id="discount-hint">Use either item discounts or one overall discount.</span>
                                    @error('discount')
                                    <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="totals-row">
                                    <span>Net Payable</span>
                                    <strong id="foot-net">0.00</strong>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="form-card">

                        <div class="form-card-heading">
                            <div class="section-icon">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </div>
                            <div>
                                <h2>Payment Information</h2>
                                <p>Choose payment type and payment method.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-group full-width">
                                <div class="credit-option">
                                    <label for="is_credit">
                                        <input type="checkbox"
                                               name="is_credit"
                                               id="is_credit"
                                               value="1"
                                            {{ old('is_credit') ? 'checked' : '' }}
                                            {{ old('vendor_id') ? '' : 'disabled' }}>

                                        <span>
                                        <strong>Credit Purchase</strong>
                                        <small>Record this purchase as a credit transaction.</small>
                                    </span>
                                    </label>
                                </div>
                                <small id="credit-hint" class="field-hint">
                                    Select a vendor to enable credit purchases.
                                </small>
                                @error('is_credit')
                                <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group" id="payment-method-group">
                                <label for="payment_method_id">Payment Method <span>*</span></label>
                                <select name="payment_method_id" id="payment_method_id" required>
                                    <option value="">Select payment method</option>
                                    @foreach($paymentMethods as $method)
                                        <option value="{{ $method->payment_method_id }}"
                                            {{ old('payment_method_id') == $method->payment_method_id ? 'selected' : '' }}>
                                            {{ $method->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_method_id')
                                <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group" id="paid-amount-group">
                                <label for="paid_amount">Paid Amount</label>
                                <input type="number"
                                       name="paid_amount"
                                       id="paid_amount"
                                       value="{{ old('paid_amount', 0) }}"
                                       placeholder="Enter paid amount"
                                       min="0"
                                       step="0.01">
                                <small class="field-hint">Enter the amount paid now.</small>
                                @error('paid_amount')
                                <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="payment-status-preview" id="payment-status-preview">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Select a vendor and payment type.</span>
                        </div>

                    </div>

                    <div class="form-card">

                        <div class="form-card-heading">
                            <div class="section-icon">
                                <i class="fa-solid fa-align-left"></i>
                            </div>
                            <div>
                                <h2>Additional Information</h2>
                                <p>Provide any additional purchase details.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="description">Description</label>
                                <textarea name="description"
                                          id="description"
                                          rows="4"
                                          placeholder="Enter purchase description (optional)">{{ old('description') }}</textarea>
                                @error('description')
                                <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                    </div>

                </div>

                <div class="purchase-side-column">

                    <div class="form-card summary-card">

                        <div class="form-card-heading">
                            <div class="section-icon">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <div>
                                <h2>Purchase Summary</h2>
                                <p>Review your purchase before saving.</p>
                            </div>
                        </div>

                        <div class="summary-row">
                            <span>Vendor</span>
                            <strong id="summary-vendor">Not selected</strong>
                        </div>

                        <div class="summary-row">
                            <span>Items</span>
                            <strong id="summary-items-count">0</strong>
                        </div>

                        <ul class="summary-items" id="summary-items"></ul>

                        <div class="summary-divider"></div>

                        <div class="summary-row">
                            <span>Gross Amount</span>
                            <strong id="summary-gross">0.00</strong>
                        </div>

                        <div class="summary-row">
                            <span>Item Discounts</span>
                            <strong id="summary-item-discount">0.00</strong>
                        </div>

                        <div class="summary-row">
                            <span>Overall Discount</span>
                            <strong id="summary-overall-discount">0.00</strong>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total">
                            <span>Net Payable</span>
                            <strong id="summary-total">0.00</strong>
                        </div>

                        <div class="summary-row">
                            <span>Paid Amount</span>
                            <strong id="summary-paid">0.00</strong>
                        </div>

                        <div class="summary-row">
                            <span>Outstanding</span>
                            <strong id="summary-outstanding">0.00</strong>
                        </div>

                        <div class="summary-info">
                            <i class="fa-solid fa-shield-halved"></i>
                            Verify vendor, payment and pricing details before saving.
                        </div>

                    </div>

                    <div class="form-card tips-card">

                        <div class="tips-title">
                            <i class="fa-solid fa-circle-info"></i>
                            Purchase Guidelines
                        </div>

                        <ul>
                            <li>Select a vendor before choosing credit purchase.</li>
                            <li>Credit purchases do not require a payment method.</li>
                            <li>Purchase price and rate calculate each other automatically.</li>
                            <li>Apply discounts per item, or one overall discount.</li>
                            <li>Enter discounts as a monetary amount.</li>
                            <li>Paid amount cannot exceed the net payable amount.</li>
                            <li>Verify all prices before submission.</li>
                        </ul>

                    </div>

                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('purchases.index') }}" class="btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn-primary" id="submitPurchase">
                    <i class="fa-solid fa-check"></i>
                    Save Purchase
                </button>
            </div>

        </form>

    </div>

    <template id="item-template">
        <tr data-item>

            <td class="col-no" data-number>1</td>

            <td>
                <select data-field="product_id" aria-label="Product" required>
                    <option value="">Select product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->getId() }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </td>

            <td>
                <select data-field="purchase_unit_id" aria-label="Purchase unit" required disabled>
                    <option value="">Select product first</option>
                </select>
            </td>

            <td>
                <input type="number"
                       data-field="quantity"
                       aria-label="Purchase quantity"
                       placeholder="0"
                       min="0.001"
                       step="any"
                       required>
            </td>

            <td>
                <input type="number"
                       data-field="purchase_price"
                       aria-label="Purchase price"
                       placeholder="0.00"
                       min="0"
                       step="any"
                       required>
            </td>

            <td>
                <input type="number"
                       data-field="purchase_rate"
                       aria-label="Purchase rate per unit"
                       placeholder="0.00"
                       min="0"
                       step="any"
                       required>
            </td>

            <td>
                <input type="number"
                       data-field="discount"
                       aria-label="Item discount"
                       value="0"
                       min="0"
                       step="0.01">
            </td>

            <td>
                <input type="number"
                       data-field="selling_rate"
                       aria-label="Selling rate"
                       placeholder="0.00"
                       min="0"
                       step="any"
                       required>
            </td>

            <td>
                <select data-field="selling_unit_id" aria-label="Selling unit" required disabled>
                    <option value="">Select product first</option>
                </select>
            </td>

            <td class="col-net" data-line-net>0.00</td>

            <td class="col-actions">
                <button type="button" class="row-btn" data-action="duplicate" title="Duplicate row" aria-label="Duplicate row">
                    <i class="fa-solid fa-copy"></i>
                </button>
                <button type="button" class="row-btn danger" data-action="remove" title="Remove row" aria-label="Remove row">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>

        </tr>
    </template>

@endsection

@push('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const MAX_ITEMS = 100;

            const form = document.getElementById('purchaseForm');
            const vendor = document.getElementById('vendor_id');
            const isCredit = document.getElementById('is_credit');
            const paymentMethod = document.getElementById('payment_method_id');
            const paidAmount = document.getElementById('paid_amount');
            const paymentMethodGroup = document.getElementById('payment-method-group');
            const paidAmountGroup = document.getElementById('paid-amount-group');
            const paymentPreview = document.getElementById('payment-status-preview');
            const submitButton = document.getElementById('submitPurchase');

            const itemsBody = document.getElementById('items-body');
            const itemTemplate = document.getElementById('item-template');
            const itemsCount = document.getElementById('items-count');
            const itemsScroll = document.querySelector('.items-scroll');
            const addButtons = [
                document.getElementById('addRowTop'),
                document.getElementById('addRowBottom')
            ];

            const overallDiscount = document.getElementById('discount');
            const overallRow = document.getElementById('overall-discount-row');
            const discountHint = document.getElementById('discount-hint');
            const summaryItems = document.getElementById('summary-items');

            const serverErrors = @json($errors->messages());
            const oldItems = @json(old('items', []));

            const ITEM_FIELDS = [
                'product_id',
                'purchase_unit_id',
                'quantity',
                'purchase_price',
                'purchase_rate',
                'discount',
                'selling_rate',
                'selling_unit_id'
            ];

            const unitCache = new Map();

            let rowSequence = 0;
            let isSubmitting = false;

            const money = value => Number(value || 0).toFixed(2);
            const num = value => parseFloat(value) || 0;

            const rows = () => Array.from(itemsBody.querySelectorAll('tr[data-item]'));
            const field = (row, name) => row.querySelector(`[data-field="${name}"]`);

            function errorHost(element) {
                return element.closest('td') || element.closest('.form-group') || element.closest('.totals-row');
            }

            function showError(element, message) {

                const host = errorHost(element);

                if (!host) return;

                host.classList.add('has-error');

                let hint = host.querySelector('.field-error');

                if (!hint) {
                    hint = document.createElement('small');
                    hint.className = 'field-error';
                    host.appendChild(hint);
                }

                hint.textContent = message;
            }

            function clearError(element) {

                const host = errorHost(element);

                if (!host) return;

                host.classList.remove('has-error');

                const hint = host.querySelector('.field-error');

                if (hint) hint.remove();
            }

            function clearAllErrors() {

                form.querySelectorAll('.has-error').forEach(host => {

                    host.classList.remove('has-error');

                    const hint = host.querySelector('.field-error');

                    if (hint) hint.remove();
                });
            }

            function getLine(row) {

                const price = num(field(row, 'purchase_price').value);
                const discount = num(field(row, 'discount').value);

                return {
                    qty: num(field(row, 'quantity').value),
                    price,
                    discount,
                    net: Math.max(0, price - discount)
                };
            }

            function getTotals() {

                let gross = 0;
                let itemDiscount = 0;
                let lineNet = 0;

                rows().forEach(row => {

                    const line = getLine(row);

                    gross += line.price;
                    itemDiscount += line.discount;
                    lineNet += line.net;
                });

                const overall = num(overallDiscount.value);

                return {
                    gross,
                    itemDiscount,
                    lineNet,
                    overall,
                    net: Math.max(0, lineNet - overall)
                };
            }

            function syncDiscountMode() {

                const all = rows();
                const hasItemDiscount = all.some(row => num(field(row, 'discount').value) > 0);
                const hasOverall = num(overallDiscount.value) > 0;

                if (hasItemDiscount) {

                    if (hasOverall) {
                        overallDiscount.value = '0';
                    }

                    overallDiscount.readOnly = true;
                    discountHint.textContent = 'Overall discount is disabled while item discounts are applied.';

                } else {

                    overallDiscount.readOnly = false;

                    discountHint.textContent = hasOverall
                        ? 'Item discounts are disabled while an overall discount is applied.'
                        : 'Use either item discounts or one overall discount.';
                }

                all.forEach(row => {
                    field(row, 'discount').readOnly = !hasItemDiscount && hasOverall;
                });
            }

            function renumber() {

                const all = rows();

                all.forEach((row, position) => {
                    row.querySelector('[data-number]').textContent = position + 1;
                    row.querySelector('[data-action="remove"]').disabled = all.length === 1;
                });

                itemsCount.textContent = all.length;

                addButtons.forEach(button => {
                    button.disabled = all.length >= MAX_ITEMS;
                });
            }

            function updateRow(row) {
                row.querySelector('[data-line-net]').textContent = money(getLine(row).net);
            }

            function updateSummary() {

                syncDiscountMode();

                const totals = getTotals();
                const credit = isCredit.checked;

                if (!credit) {
                    paidAmount.value = money(totals.net);
                }

                const paid = credit ? num(paidAmount.value) : totals.net;

                const selectedVendor = vendor.options[vendor.selectedIndex];

                document.getElementById('summary-vendor').textContent =
                    selectedVendor && vendor.value ? selectedVendor.text : 'Not selected';

                document.getElementById('summary-items-count').textContent = rows().length;
                document.getElementById('summary-gross').textContent = money(totals.gross);
                document.getElementById('summary-item-discount').textContent = money(totals.itemDiscount);
                document.getElementById('summary-overall-discount').textContent = money(totals.overall);
                document.getElementById('summary-total').textContent = money(totals.net);
                document.getElementById('summary-paid').textContent = money(paid);
                document.getElementById('summary-outstanding').textContent = money(Math.max(0, totals.net - paid));

                document.getElementById('foot-subtotal').textContent = money(totals.lineNet);
                document.getElementById('foot-net').textContent = money(totals.net);

                summaryItems.innerHTML = '';

                const filled = rows().filter(row => field(row, 'product_id').value);

                if (!filled.length) {

                    const empty = document.createElement('li');
                    empty.className = 'is-empty';
                    empty.textContent = 'No products added';
                    summaryItems.appendChild(empty);

                    return;
                }

                filled.forEach(row => {

                    const productField = field(row, 'product_id');
                    const item = document.createElement('li');
                    const name = document.createElement('span');
                    const amount = document.createElement('strong');

                    name.textContent = productField.options[productField.selectedIndex].text;
                    amount.textContent = money(getLine(row).net);

                    item.appendChild(name);
                    item.appendChild(amount);
                    summaryItems.appendChild(item);
                });
            }

            function updatePaymentFields() {

                const credit = isCredit.checked;

                paymentMethodGroup.hidden = credit;
                paymentMethod.disabled = credit;
                paymentMethod.required = !credit;

                if (credit) {
                    paymentMethod.value = '';
                }

                paidAmountGroup.hidden = !credit;
                paidAmount.required = credit;

                paymentPreview.innerHTML = credit
                    ? '<i class="fa-solid fa-clock"></i><span>Credit purchase: Outstanding balance will be recorded against this vendor.</span>'
                    : '<i class="fa-solid fa-circle-check"></i><span>Regular purchase: Payment method is required.</span>';

                updateSummary();
            }

            function updateCreditAvailability() {

                const hasVendor = Boolean(vendor.value);

                isCredit.disabled = !hasVendor;

                if (!hasVendor) {
                    isCredit.checked = false;
                }

                document.getElementById('credit-hint').textContent =
                    hasVendor
                        ? 'You can record this purchase as a credit transaction.'
                        : 'Select a vendor to enable credit purchases.';

                updatePaymentFields();
            }

            async function fetchUnits(productId) {

                if (unitCache.has(productId)) {
                    return unitCache.get(productId);
                }

                const response = await fetch(`/inventory/products/${productId}/units`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Unable to load units.');
                }

                const units = Array.isArray(data) ? data : data.units;

                if (!Array.isArray(units)) {
                    throw new Error('Invalid unit response.');
                }

                unitCache.set(productId, units);

                return units;
            }

            function resetUnits(row) {

                ['purchase_unit_id', 'selling_unit_id'].forEach(name => {
                    const select = field(row, name);
                    select.innerHTML = '<option value="">Select product first</option>';
                    select.disabled = true;
                });
            }

            async function loadUnits(row, productId, selected = {}) {

                const purchaseUnit = field(row, 'purchase_unit_id');
                const sellingUnit = field(row, 'selling_unit_id');

                const token = (row._unitToken = (row._unitToken || 0) + 1);

                if (!productId) {
                    resetUnits(row);
                    return;
                }

                purchaseUnit.innerHTML = '<option value="">Loading...</option>';
                sellingUnit.innerHTML = '<option value="">Loading...</option>';

                purchaseUnit.disabled = true;
                sellingUnit.disabled = true;

                try {

                    const units = await fetchUnits(productId);

                    if (token !== row._unitToken) return;

                    purchaseUnit.innerHTML = '<option value="">Select unit</option>';
                    sellingUnit.innerHTML = '<option value="">Select unit</option>';

                    units.forEach(unit => {
                        purchaseUnit.add(new Option(unit.name, unit.unit_id));
                        sellingUnit.add(new Option(unit.name, unit.unit_id));
                    });

                    purchaseUnit.disabled = false;
                    sellingUnit.disabled = false;

                    if (selected.purchase_unit_id) purchaseUnit.value = String(selected.purchase_unit_id);
                    if (selected.selling_unit_id) sellingUnit.value = String(selected.selling_unit_id);

                    if (units.length === 1) {
                        if (!purchaseUnit.value) purchaseUnit.value = String(units[0].unit_id);
                        if (!sellingUnit.value) sellingUnit.value = String(units[0].unit_id);
                    }

                } catch (error) {

                    if (token !== row._unitToken) return;

                    purchaseUnit.innerHTML = '<option value="">Unable to load</option>';
                    sellingUnit.innerHTML = '<option value="">Unable to load</option>';

                    Swal.fire({
                        icon: 'error',
                        title: 'Unit Loading Failed',
                        text: error.message
                    });
                }
            }

            function recalculatePricing(row, source) {

                const qty = num(field(row, 'quantity').value);
                const price = field(row, 'purchase_price');
                const rate = field(row, 'purchase_rate');

                if (qty <= 0) {

                    if (source === 'price') rate.value = '';
                    if (source === 'rate') price.value = '';

                    return;
                }

                if (source === 'price') {

                    const value = parseFloat(price.value);

                    rate.value = price.value === '' || !Number.isFinite(value)
                        ? ''
                        : (value / qty).toFixed(4);

                } else if (source === 'rate') {

                    const value = parseFloat(rate.value);

                    price.value = rate.value === '' || !Number.isFinite(value)
                        ? ''
                        : (value * qty).toFixed(2);
                }
            }

            function addItem(values = {}, index = null) {

                if (rows().length >= MAX_ITEMS) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Row Limit Reached',
                        text: `A purchase can contain up to ${MAX_ITEMS} items.`
                    });
                    return null;
                }

                const idx = index !== null ? index : rowSequence;

                rowSequence = Math.max(rowSequence, Number(idx) + 1);

                const row = itemTemplate.content.firstElementChild.cloneNode(true);

                row.dataset.index = idx;

                row.querySelectorAll('[data-field]').forEach(element => {
                    element.name = `items[${idx}][${element.dataset.field}]`;
                    element.id = `item_${idx}_${element.dataset.field}`;
                });

                ['product_id', 'quantity', 'purchase_price', 'purchase_rate', 'discount', 'selling_rate'].forEach(name => {
                    if (values[name] !== undefined && values[name] !== null) {
                        field(row, name).value = values[name];
                    }
                });

                if (values.purchase_price !== undefined && values.purchase_price !== null && values.purchase_price !== '') {
                    row.dataset.source = 'price';
                } else if (values.purchase_rate !== undefined && values.purchase_rate !== null && values.purchase_rate !== '') {
                    row.dataset.source = 'rate';
                }

                ITEM_FIELDS.forEach(name => {

                    const messages = serverErrors[`items.${idx}.${name}`];

                    if (messages && messages.length) {
                        showError(field(row, name), messages[0]);
                    }
                });

                itemsBody.appendChild(row);

                renumber();
                updateRow(row);

                if (field(row, 'product_id').value) {
                    loadUnits(row, field(row, 'product_id').value, values);
                }

                updateSummary();

                return row;
            }

            function readRowValues(row) {

                const values = {};

                ITEM_FIELDS.forEach(name => {
                    values[name] = field(row, name).value;
                });

                return values;
            }

            function focusRow(row) {

                if (!row) return;

                itemsScroll.scrollTop = itemsScroll.scrollHeight;
                field(row, 'product_id').focus({preventScroll: true});
            }

            addButtons.forEach(button => {
                button.addEventListener('click', function () {
                    focusRow(addItem());
                });
            });

            itemsBody.addEventListener('click', function (event) {

                const button = event.target.closest('[data-action]');

                if (!button) return;

                const row = button.closest('[data-item]');

                if (button.dataset.action === 'remove') {

                    if (rows().length <= 1) return;

                    row.remove();
                    renumber();
                    updateSummary();
                }

                if (button.dataset.action === 'duplicate') {

                    const copy = addItem(readRowValues(row));

                    if (copy) {
                        copy.dataset.source = row.dataset.source || '';
                        focusRow(copy);
                    }
                }
            });

            itemsBody.addEventListener('input', function (event) {

                const target = event.target;
                const name = target.dataset.field;

                if (!name) return;

                const row = target.closest('[data-item]');

                clearError(target);

                if (name === 'purchase_price') {
                    row.dataset.source = 'price';
                    recalculatePricing(row, 'price');
                }

                if (name === 'purchase_rate') {
                    row.dataset.source = 'rate';
                    recalculatePricing(row, 'rate');
                }

                if (name === 'quantity' && row.dataset.source) {
                    recalculatePricing(row, row.dataset.source);
                }

                updateRow(row);
                updateSummary();
            });

            itemsBody.addEventListener('change', function (event) {

                const target = event.target;
                const name = target.dataset.field;

                if (!name) return;

                const row = target.closest('[data-item]');

                clearError(target);

                if (name === 'product_id') {
                    loadUnits(row, target.value);
                }

                updateRow(row);
                updateSummary();
            });

            overallDiscount.addEventListener('input', function () {
                clearError(overallDiscount);
                updateSummary();
            });

            vendor.addEventListener('change', function () {
                clearError(vendor);
                updateCreditAvailability();
            });

            isCredit.addEventListener('change', updatePaymentFields);

            paymentMethod.addEventListener('change', function () {
                clearError(paymentMethod);
            });

            paidAmount.addEventListener('input', function () {
                clearError(paidAmount);
                updateSummary();
            });

            function validateForm() {

                clearAllErrors();

                const problems = [];

                const flag = (element, message) => {
                    showError(element, message);
                    problems.push(element);
                };

                if (!vendor.value) {
                    flag(vendor, 'Select a vendor.');
                }

                const all = rows();

                if (!all.length) {
                    return {problems, empty: true};
                }

                all.forEach(row => {

                    const product = field(row, 'product_id');
                    const purchaseUnit = field(row, 'purchase_unit_id');
                    const quantity = field(row, 'quantity');
                    const price = field(row, 'purchase_price');
                    const rate = field(row, 'purchase_rate');
                    const discount = field(row, 'discount');
                    const sellingRate = field(row, 'selling_rate');
                    const sellingUnit = field(row, 'selling_unit_id');

                    if (!product.value) flag(product, 'Select a product.');
                    if (!purchaseUnit.value) flag(purchaseUnit, 'Select a unit.');

                    if (quantity.value === '' || num(quantity.value) < 0.001) {
                        flag(quantity, 'Must be above 0.');
                    }

                    if (price.value === '' || num(price.value) < 0) {
                        flag(price, 'Enter a valid price.');
                    }

                    if (rate.value === '' || num(rate.value) < 0) {
                        flag(rate, 'Enter a valid rate.');
                    }

                    if (num(discount.value) < 0) {
                        flag(discount, 'Cannot be negative.');
                    } else if (num(discount.value) > num(price.value)) {
                        flag(discount, 'Exceeds price.');
                    }

                    if (sellingRate.value === '' || num(sellingRate.value) < 0) {
                        flag(sellingRate, 'Enter a valid rate.');
                    }

                    if (!sellingUnit.value) flag(sellingUnit, 'Select a unit.');
                });

                const totals = getTotals();

                if (totals.overall < 0) {
                    flag(overallDiscount, 'Discount cannot be negative.');
                } else if (totals.overall > totals.lineNet) {
                    flag(overallDiscount, 'Overall discount cannot exceed the items total.');
                }

                if (isCredit.checked) {

                    if (!vendor.value) {
                        flag(vendor, 'Select a vendor before recording a credit purchase.');
                    }

                    if (num(paidAmount.value) < 0) {
                        flag(paidAmount, 'Paid amount cannot be negative.');
                    } else if (num(paidAmount.value) > totals.net) {
                        flag(paidAmount, 'Paid amount cannot exceed the net payable amount.');
                    }

                } else if (!paymentMethod.value) {
                    flag(paymentMethod, 'Select a payment method.');
                }

                return {problems, empty: false};
            }

            form.addEventListener('submit', function (event) {

                event.preventDefault();

                if (isSubmitting) return;

                const result = validateForm();

                if (result.empty) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Added',
                        text: 'Add at least one product to this purchase.'
                    });
                    return;
                }

                if (result.problems.length) {

                    const first = result.problems[0];

                    first.scrollIntoView({behavior: 'smooth', block: 'center', inline: 'center'});
                    first.focus({preventScroll: true});

                    Swal.fire({
                        icon: 'warning',
                        title: 'Please Review the Form',
                        text: `${result.problems.length} ${result.problems.length === 1 ? 'field needs' : 'fields need'} attention. Correct the highlighted fields and try again.`
                    });

                    return;
                }

                const totals = getTotals();
                const count = rows().length;

                Swal.fire({
                    title: 'Confirm Purchase',
                    text: `Save ${count} ${count === 1 ? 'item' : 'items'} with a net payable of Rs. ${money(totals.net)}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Save Purchase',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#198754',
                    reverseButtons: true
                }).then(result => {

                    if (result.isConfirmed && !isSubmitting) {

                        isSubmitting = true;

                        submitButton.disabled = true;

                        submitButton.innerHTML = `
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    Saving...
                `;

                        form.submit();
                    }
                });
            });

            const oldEntries = Object.entries(oldItems || {});

            if (oldEntries.length) {
                oldEntries.forEach(([key, values]) => addItem(values || {}, key));
            } else {
                addItem();
            }

            updateCreditAvailability();

        });
    </script>

@endpush
