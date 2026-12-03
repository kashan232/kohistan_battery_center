@php
    $isEdit = isset($charging);
    $customerType = old('customer_type', $isEdit ? $charging->customer_type : 'walkin');
    $selectedStatus = old('status', $isEdit ? $charging->status : 'on_charging');

    if (old('battery_name')) {
        $existingBatteries = collect(old('battery_name'))->map(function ($name, $i) {
            return [
                'battery_name'    => $name,
                'serial_no'       => old('battery_serial.' . $i, ''),
                'condition_notes' => old('battery_condition.' . $i, ''),
                'qty'             => old('battery_qty.' . $i, 1),
                'rate'            => old('battery_rate.' . $i, 200),
            ];
        })->toArray();
    } elseif ($isEdit && $charging->batteries->count()) {
        $existingBatteries = $charging->batteries->toArray();
    } elseif ($isEdit) {
        $existingBatteries = [[
            'battery_name'    => $charging->battery_name,
            'serial_no'       => $charging->serial_no,
            'condition_notes' => $charging->condition_notes,
            'qty'             => $charging->qty ?: 1,
            'rate'            => $charging->qty > 0 ? round($charging->charging_fee / $charging->qty, 2) : $charging->charging_fee,
        ]];
    } else {
        $existingBatteries = [[
            'battery_name'    => '',
            'serial_no'       => '',
            'condition_notes' => '',
            'qty'             => 1,
            'rate'            => 200,
        ]];
    }

    $existingServices = old('service_name')
        ? collect(old('service_name'))->map(function ($name, $i) {
            return [
                'battery_label' => old('service_battery.' . $i, ''),
                'service_name'  => $name,
                'qty'           => old('service_qty.' . $i, 1),
                'rate'          => old('service_rate.' . $i, 0),
            ];
        })->toArray()
        : ($isEdit ? $charging->services->toArray() : []);
@endphp

<style>
    .chg-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06);
    }
    .chg-section-hdr {
        font-size: 14px;
        font-weight: 700;
        color: #182235;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .preset-btn {
        font-size: 12px;
        font-weight: 600;
        border-radius: 999px;
        padding: 4px 12px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #182235;
        transition: all 0.15s ease;
    }
    .preset-btn:hover {
        background: #182235;
        color: #ffffff;
        border-color: #182235;
    }
    .summary-box {
        background: linear-gradient(145deg, #f8fafc 0%, #eff6ff 100%) !important;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
        padding: 18px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13.5px;
        color: #334155;
    }
    .summary-total {
        border-top: 2px dashed #93c5fd;
        margin-top: 8px;
        padding-top: 10px;
        font-size: 17px;
        font-weight: 800;
        color: #182235;
    }
</style>

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-3">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <!-- Left Column: Customer, Multiple Batteries & Extra Services -->
    <div class="col-lg-8">
        <!-- Customer Details -->
        <div class="chg-card p-4 mb-3">
            <div class="chg-section-hdr">
                <i class="fa-solid fa-user-check text-primary"></i>
                Customer Details
                <span class="badge bg-dark ms-auto px-3 py-1">
                    Token: {{ $isEdit ? $charging->token_no : $nextToken }}
                </span>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Customer Type</label>
                    <select name="customer_type" id="customer_type" class="form-select">
                        <option value="walkin" {{ $customerType === 'walkin' ? 'selected' : '' }}>Walk-in / Random</option>
                        <option value="customer" {{ $customerType === 'customer' ? 'selected' : '' }}>Registered Customer</option>
                    </select>
                </div>

                <div class="col-md-5" id="registered_customer_wrap" style="{{ $customerType === 'customer' ? '' : 'display:none;' }}">
                    <label class="form-label fw-semibold small">Select Customer</label>
                    <select name="customer_id" id="customer_id" class="form-select select2-basic">
                        <option value="">-- Choose Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" data-phone="{{ $c->mobile }}"
                                {{ (string) old('customer_id', $isEdit ? $charging->customer_id : '') === (string) $c->id ? 'selected' : '' }}>
                                {{ $c->customer_name }} {{ $c->mobile ? '('.$c->mobile.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3" id="walkin_name_wrap" style="{{ $customerType === 'walkin' ? '' : 'display:none;' }}">
                    <label class="form-label fw-semibold small">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control"
                           placeholder="e.g. Ali / Walk-in"
                           value="{{ old('customer_name', $isEdit ? $charging->customer_name : '') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Mobile Number</label>
                    <input type="text" name="customer_phone" id="customer_phone" class="form-control"
                           placeholder="03XX-XXXXXXX"
                           value="{{ old('customer_phone', $isEdit ? $charging->customer_phone : '') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Expected Return</label>
                    <input type="datetime-local" name="expected_at" class="form-control"
                           value="{{ old('expected_at', ($isEdit && $charging->expected_at) ? $charging->expected_at->format('Y-m-d\TH:i') : '') }}">
                </div>
            </div>
        </div>

        <!-- Batteries List (Supports 1, 2, 3, ... 10+ batteries per customer) -->
        <div class="chg-card p-4 mb-3">
            <div class="chg-section-hdr">
                <i class="fa-solid fa-battery-three-quarters text-info"></i>
                Batteries for Charging
                <span class="badge bg-info text-dark ms-2" id="totalBatteriesBadge">1 Battery</span>
                <button type="button" class="btn btn-sm btn-primary ms-auto" id="addBatteryRowBtn">
                    <i class="fa-solid fa-plus me-1"></i> Add Battery
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="batteriesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Battery Model / Name <span class="text-danger">*</span></th>
                            <th style="width: 120px;">Serial / Mark</th>
                            <th>Condition Notes</th>
                            <th style="width: 75px;" class="text-center">Qty</th>
                            <th style="width: 110px;" class="text-end">Rate (Rs.)</th>
                            <th style="width: 105px;" class="text-end">Amount</th>
                            <th style="width: 50px;" class="text-center">Del</th>
                        </tr>
                    </thead>
                    <tbody id="batteriesBody">
                        @foreach($existingBatteries as $bat)
                            <tr class="battery-row">
                                <td>
                                    <input type="text" name="battery_name[]" class="form-control form-control-sm" required
                                           value="{{ $bat['battery_name'] ?? '' }}" placeholder="e.g. XP-200, Osaka 180">
                                </td>
                                <td>
                                    <input type="text" name="battery_serial[]" class="form-control form-control-sm"
                                           value="{{ $bat['serial_no'] ?? '' }}" placeholder="Serial/Mark">
                                </td>
                                <td>
                                    <input type="text" name="battery_condition[]" class="form-control form-control-sm"
                                           value="{{ $bat['condition_notes'] ?? '' }}" placeholder="e.g. No cap">
                                </td>
                                <td>
                                    <input type="number" min="1" name="battery_qty[]"
                                           class="form-control form-control-sm text-center bat-qty"
                                           value="{{ $bat['qty'] ?? 1 }}" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="battery_rate[]"
                                           class="form-control form-control-sm text-end bat-rate"
                                           value="{{ $bat['rate'] ?? 200 }}" required>
                                </td>
                                <td class="text-end fw-bold bat-amount">
                                    {{ number_format(((int)($bat['qty'] ?? 1)) * ((float)($bat['rate'] ?? 0)), 2) }}
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-bat-btn" title="Remove battery">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Extra Services & Parts -->
        <div class="chg-card p-4">
            <div class="chg-section-hdr">
                <i class="fa-solid fa-screwdriver-wrench text-warning"></i>
                Extra Services / Items (Acid, Tezaab, Caps, Water, etc.)
                <button type="button" class="btn btn-sm btn-primary ms-auto" id="addServiceRowBtn">
                    <i class="fa-solid fa-plus me-1"></i> Add Row
                </button>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="small text-muted fw-semibold align-self-center me-1">Quick Add:</span>
                <button type="button" class="preset-btn" data-name="Acid Charges" data-rate="100">+ Acid Charges</button>
                <button type="button" class="preset-btn" data-name="Tezaab Charges" data-rate="100">+ Tezaab Charges</button>
                <button type="button" class="preset-btn" data-name="Battery Caps Charges" data-rate="50">+ Battery Caps</button>
                <button type="button" class="preset-btn" data-name="Distilled Water Charges" data-rate="80">+ Distilled Water</button>
                <button type="button" class="preset-btn" data-name="Terminal / Clamp Charges" data-rate="150">+ Terminal / Clamp</button>
                <button type="button" class="preset-btn" data-name="Gravity & Load Check Charges" data-rate="50">+ Gravity Check</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="servicesTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 170px;">For Battery</th>
                            <th>Service / Item Description</th>
                            <th style="width: 85px;" class="text-center">Qty</th>
                            <th style="width: 115px;" class="text-end">Rate (Rs.)</th>
                            <th style="width: 115px;" class="text-end">Amount</th>
                            <th style="width: 50px;" class="text-center">Del</th>
                        </tr>
                    </thead>
                    <tbody id="servicesBody">
                        @forelse($existingServices as $srv)
                            <tr class="service-row">
                                <td>
                                    <select name="service_battery[]" class="form-select form-select-sm srv-battery" data-selected="{{ $srv['battery_label'] ?? '' }}">
                                        <option value="">General / All</option>
                                        @foreach($existingBatteries as $eb)
                                            @if(!empty($eb['battery_name']))
                                                <option value="{{ $eb['battery_name'] }}" {{ ($srv['battery_label'] ?? '') === $eb['battery_name'] ? 'selected' : '' }}>
                                                    {{ $eb['battery_name'] }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="service_name[]" class="form-control form-control-sm"
                                           value="{{ $srv['service_name'] ?? '' }}" placeholder="e.g. Acid / Tezaab Charges">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0.01" name="service_qty[]"
                                           class="form-control form-control-sm text-center srv-qty"
                                           value="{{ $srv['qty'] ?? 1 }}">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="service_rate[]"
                                           class="form-control form-control-sm text-end srv-rate"
                                           value="{{ $srv['rate'] ?? 0 }}">
                                </td>
                                <td class="text-end fw-bold srv-amount">
                                    {{ number_format(((float)($srv['qty'] ?? 1)) * ((float)($srv['rate'] ?? 0)), 2) }}
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-srv-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
                <div id="emptyServicesHint" class="text-center text-muted small py-3" style="{{ count($existingServices) ? 'display:none;' : '' }}">
                    No extra services added yet. Click a quick button above or "Add Row" for Acid, Tezaab, Caps, etc.
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Billing, Payment & Status -->
    <div class="col-lg-4">
        <div class="chg-card p-4 mb-3">
            <div class="chg-section-hdr">
                <i class="fa-solid fa-calculator text-success"></i>
                Billing &amp; Status
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Discount (Rs.)</label>
                <input type="number" step="0.01" min="0" name="discount" id="discount"
                       class="form-control text-end"
                       value="{{ old('discount', $isEdit ? $charging->discount : 0) }}">
            </div>

            @if($isEdit)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold small mb-0">Total Paid (Rs.)</label>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" id="markFullPaidBtn">
                            Pay Full
                        </button>
                    </div>
                    <input type="number" step="0.01" min="0" name="paid_amount" id="paid_input"
                           class="form-control text-end fw-bold text-success"
                           value="{{ old('paid_amount', $charging->paid_amount) }}">
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Advance Paid (Rs.)</label>
                    <input type="number" step="0.01" min="0" name="advance_paid" id="paid_input"
                           class="form-control text-end fw-bold text-success"
                           value="{{ old('advance_paid', 0) }}">
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold small">Job Status</label>
                <select name="status" class="form-select fw-semibold">
                    <option value="on_charging" {{ $selectedStatus === 'on_charging' ? 'selected' : '' }}>On Charging</option>
                    <option value="received" {{ $selectedStatus === 'received' ? 'selected' : '' }}>Received / Pending</option>
                    <option value="ready" {{ $selectedStatus === 'ready' ? 'selected' : '' }}>Ready for Pickup</option>
                    <option value="delivered" {{ $selectedStatus === 'delivered' ? 'selected' : '' }}>Delivered (Lock Record)</option>
                    <option value="dead" {{ $selectedStatus === 'dead' ? 'selected' : '' }}>Dead / Unchargeable</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Remarks</label>
                <textarea name="remarks" rows="2" class="form-control" placeholder="Optional notes...">{{ old('remarks', $isEdit ? $charging->remarks : '') }}</textarea>
            </div>

            <!-- Live Bill Summary -->
            <div class="summary-box">
                <div class="summary-row">
                    <span>Charging Charges</span>
                    <strong id="sum_charging">0.00</strong>
                </div>
                <div class="summary-row">
                    <span>Extra Services</span>
                    <strong id="sum_services">0.00</strong>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <strong class="text-danger" id="sum_discount">-0.00</strong>
                </div>
                <div class="summary-row summary-total">
                    <span>Net Total</span>
                    <span id="sum_net">Rs. 0.00</span>
                </div>
                <div class="summary-row mt-1">
                    <span>Paid</span>
                    <strong class="text-success" id="sum_paid">0.00</strong>
                </div>
                <div class="summary-row">
                    <span class="fw-bold">Remaining Balance</span>
                    <strong class="text-danger fs-6" id="sum_balance">Rs. 0.00</strong>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="action" value="save_print" class="btn btn-primary btn-lg fw-bold">
                <i class="fa-solid fa-print me-1"></i> {{ $isEdit ? 'Update & Print Slip' : 'Save & Print Token' }}
            </button>
            <button type="submit" name="action" value="save" class="btn btn-dark fw-semibold">
                <i class="fa-solid fa-check me-1"></i> {{ $isEdit ? 'Update Only' : 'Save Only' }}
            </button>
            <a href="{{ route('battery-charging.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Charging List
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const custType = document.getElementById('customer_type');
    const regWrap = document.getElementById('registered_customer_wrap');
    const walkinWrap = document.getElementById('walkin_name_wrap');
    const custSelect = document.getElementById('customer_id');
    const phoneInput = document.getElementById('customer_phone');
    const batteriesBody = document.getElementById('batteriesBody');
    const servicesBody = document.getElementById('servicesBody');
    const emptyHint = document.getElementById('emptyServicesHint');

    function toggleCustomerType() {
        if (custType.value === 'customer') {
            regWrap.style.display = '';
            walkinWrap.style.display = 'none';
        } else {
            regWrap.style.display = 'none';
            walkinWrap.style.display = '';
        }
    }

    custType.addEventListener('change', toggleCustomerType);

    if (custSelect) {
        custSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.phone && !phoneInput.value) {
                phoneInput.value = opt.dataset.phone;
            }
        });
    }

    function addBatteryRow() {
        const tr = document.createElement('tr');
        tr.className = 'battery-row';
        tr.innerHTML = `
            <td><input type="text" name="battery_name[]" class="form-control form-control-sm" required placeholder="e.g. XP-200, Osaka 180"></td>
            <td><input type="text" name="battery_serial[]" class="form-control form-control-sm" placeholder="Serial/Mark"></td>
            <td><input type="text" name="battery_condition[]" class="form-control form-control-sm" placeholder="e.g. No cap"></td>
            <td><input type="number" min="1" name="battery_qty[]" class="form-control form-control-sm text-center bat-qty" value="1" required></td>
            <td><input type="number" step="0.01" min="0" name="battery_rate[]" class="form-control form-control-sm text-end bat-rate" value="200" required></td>
            <td class="text-end fw-bold bat-amount">200.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-bat-btn" title="Remove battery"><i class="fa-solid fa-trash"></i></button>
            </td>
        `;
        batteriesBody.appendChild(tr);
        syncBatteryOptions();
    recalc();
    }

    document.getElementById('addBatteryRowBtn').addEventListener('click', addBatteryRow);

    batteriesBody.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-bat-btn');
        if (removeBtn) {
            if (batteriesBody.querySelectorAll('tr.battery-row').length <= 1) {
                alert('At least 1 battery is required.');
                return;
            }
            removeBtn.closest('tr').remove();
            syncBatteryOptions();
    recalc();
        }
    });

    function getBatteryNames() {
        const names = [];
        batteriesBody.querySelectorAll('input[name="battery_name[]"]').forEach(inp => {
            const val = inp.value.trim();
            if (val && !names.includes(val)) {
                names.push(val);
            }
        });
        return names;
    }

    function syncBatteryOptions() {
        const names = getBatteryNames();
        servicesBody.querySelectorAll('select.srv-battery').forEach(sel => {
            const current = sel.value || sel.dataset.selected || '';
            sel.innerHTML = '<option value="">General / All</option>';
            names.forEach(n => {
                const opt = document.createElement('option');
                opt.value = n;
                opt.textContent = n;
                if (n === current) opt.selected = true;
                sel.appendChild(opt);
            });
            sel.dataset.selected = sel.value;
        });
    }

    function addServiceRow(name = '', qty = 1, rate = 0) {
        const tr = document.createElement('tr');
        tr.className = 'service-row';
        tr.innerHTML = `
            <td>
                <select name="service_battery[]" class="form-select form-select-sm srv-battery">
                    <option value="">General / All</option>
                </select>
            </td>
            <td><input type="text" name="service_name[]" class="form-control form-control-sm" value="${name}" placeholder="e.g. Acid / Tezaab Charges"></td>
            <td><input type="number" step="0.01" min="0.01" name="service_qty[]" class="form-control form-control-sm text-center srv-qty" value="${qty}"></td>
            <td><input type="number" step="0.01" min="0" name="service_rate[]" class="form-control form-control-sm text-end srv-rate" value="${rate}"></td>
            <td class="text-end fw-bold srv-amount">${(qty * rate).toFixed(2)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-srv-btn"><i class="fa-solid fa-trash"></i></button>
            </td>
        `;
        servicesBody.appendChild(tr);
        emptyHint.style.display = 'none';
        syncBatteryOptions();
        syncBatteryOptions();
    recalc();
    }

    document.getElementById('addServiceRowBtn').addEventListener('click', function () {
        addServiceRow('', 1, 0);
    });

    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            addServiceRow(this.dataset.name, 1, parseFloat(this.dataset.rate) || 0);
        });
    });

    servicesBody.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.remove-srv-btn');
        if (removeBtn) {
            removeBtn.closest('tr').remove();
            if (servicesBody.querySelectorAll('tr').length === 0) {
                emptyHint.style.display = '';
            }
            syncBatteryOptions();
    recalc();
        }
    });

    batteriesBody.addEventListener('input', function () {
        syncBatteryOptions();
        syncBatteryOptions();
    recalc();
    });
    servicesBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('srv-battery')) {
            e.target.dataset.selected = e.target.value;
        }
    });
    servicesBody.addEventListener('input', recalc);
    document.getElementById('discount').addEventListener('input', recalc);
    document.getElementById('paid_input').addEventListener('input', recalc);

    const markFullBtn = document.getElementById('markFullPaidBtn');
    if (markFullBtn) {
        markFullBtn.addEventListener('click', function () {
            const net = parseFloat(document.getElementById('sum_net').dataset.val || 0);
            document.getElementById('paid_input').value = net.toFixed(2);
            syncBatteryOptions();
    recalc();
        });
    }

    function recalc() {
        let batTotal = 0;
        let totalBatQty = 0;
        batteriesBody.querySelectorAll('tr.battery-row').forEach(tr => {
            const q = parseInt(tr.querySelector('.bat-qty').value, 10) || 0;
            const r = parseFloat(tr.querySelector('.bat-rate').value) || 0;
            const amt = q * r;
            tr.querySelector('.bat-amount').textContent = amt.toFixed(2);
            batTotal += amt;
            totalBatQty += q;
        });

        document.getElementById('totalBatteriesBadge').textContent =
            totalBatQty + (totalBatQty === 1 ? ' Battery' : ' Batteries');

        let srvTotal = 0;
        servicesBody.querySelectorAll('tr.service-row').forEach(tr => {
            const q = parseFloat(tr.querySelector('.srv-qty').value) || 0;
            const r = parseFloat(tr.querySelector('.srv-rate').value) || 0;
            const amt = q * r;
            tr.querySelector('.srv-amount').textContent = amt.toFixed(2);
            srvTotal += amt;
        });

        const disc = parseFloat(document.getElementById('discount').value) || 0;
        const net = Math.max(0, (batTotal + srvTotal) - disc);
        const paid = Math.min(net, parseFloat(document.getElementById('paid_input').value) || 0);
        const bal = Math.max(0, net - paid);

        document.getElementById('sum_charging').textContent = batTotal.toFixed(2);
        document.getElementById('sum_services').textContent = srvTotal.toFixed(2);
        document.getElementById('sum_discount').textContent = '-' + disc.toFixed(2);
        const sumNetEl = document.getElementById('sum_net');
        sumNetEl.textContent = 'Rs. ' + net.toFixed(2);
        sumNetEl.dataset.val = net.toFixed(2);
        document.getElementById('sum_paid').textContent = paid.toFixed(2);
        document.getElementById('sum_balance').textContent = 'Rs. ' + bal.toFixed(2);
    }

    syncBatteryOptions();
    recalc();
});
</script>
