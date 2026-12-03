@php
    $isEdit = isset($entry);
    $type = $isEdit ? $entry->entry_type : ($entryType ?? 'purchase');
    $isSale = $type === 'sale';

    $existingItems = old('battery_name')
        ? collect(old('battery_name'))->map(function ($name, $i) {
            return [
                'battery_name' => $name,
                'calc_by'      => old('calc_by.' . $i, 'kg'),
                'qty'          => old('qty.' . $i, 1),
                'weight_kg'    => old('weight_kg.' . $i, 0),
                'rate'         => old('rate.' . $i, 0),
            ];
        })->toArray()
        : ($isEdit && $entry->items->count() ? $entry->items->toArray() : [[
            'battery_name' => '',
            'calc_by'      => 'kg',
            'qty'          => 1,
            'weight_kg'    => 0,
            'rate'         => 0,
        ]]);
@endphp

<style>
    .scp-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06);
    }
    .scp-hdr {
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
    .scp-summary {
        background: linear-gradient(145deg, #fff7ed 0%, #fffbeb 100%) !important;
        border: 1px solid #fed7aa;
        border-radius: 14px;
        padding: 18px;
    }
</style>

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<input type="hidden" name="entry_type" value="{{ $type }}">

<div class="row g-3">
    <div class="col-lg-8">
        <!-- Party & Date -->
        <div class="scp-card p-4 mb-3">
            <div class="scp-hdr">
                <i class="fa-solid {{ $isSale ? 'fa-truck-loading text-success' : 'fa-recycle text-warning' }}"></i>
                {{ $isSale ? 'Scrap Buyer Details' : 'Scrap Seller Details (Cash Purchase)' }}
                <span class="badge bg-dark ms-auto px-3 py-1">
                    Voucher: {{ $isEdit ? $entry->voucher_no : $nextVoucher }}
                </span>
            </div>

            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">{{ $isSale ? 'Buyer / Dealer Name' : 'Seller Name' }} <span class="text-danger">*</span></label>
                    <input type="text" name="party_name" class="form-control" required
                           placeholder="{{ $isSale ? 'e.g. Scrap Dealer / Factory' : 'e.g. Walk-in / Mechanic Name' }}"
                           value="{{ old('party_name', $isEdit ? $entry->party_name : '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Phone Number</label>
                    <input type="text" name="party_phone" class="form-control"
                           placeholder="03XX-XXXXXXX"
                           value="{{ old('party_phone', $isEdit ? $entry->party_phone : '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Date <span class="text-danger">*</span></label>
                    <input type="date" name="entry_date" class="form-control" required
                           value="{{ old('entry_date', $isEdit ? $entry->entry_date->format('Y-m-d') : date('Y-m-d')) }}">
                </div>
            </div>
        </div>

        <!-- Scrap Items -->
        <div class="scp-card p-4">
            <div class="scp-hdr">
                <i class="fa-solid fa-boxes-stacked text-primary"></i>
                Scrap Batteries List
                @if($isSale)
                    <span class="badge bg-info text-dark ms-2">Available Stock: {{ number_format($stats['stock_kg'], 1) }} KG | {{ number_format($stats['stock_qty'], 0) }} Pcs</span>
                @endif
                <button type="button" class="btn btn-sm btn-primary ms-auto" id="addScrapRowBtn">
                    <i class="fa-solid fa-plus me-1"></i> Add Row
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="scrapItemsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Battery Type / Description <span class="text-danger">*</span></th>
                            <th style="width: 105px;">Calc By</th>
                            <th style="width: 80px;" class="text-center">Qty (Pcs)</th>
                            <th style="width: 100px;" class="text-end">Weight (KG)</th>
                            <th style="width: 110px;" class="text-end">Rate (Rs.)</th>
                            <th style="width: 115px;" class="text-end">Amount</th>
                            <th style="width: 50px;" class="text-center">Del</th>
                        </tr>
                    </thead>
                    <tbody id="scrapItemsBody">
                        @foreach($existingItems as $item)
                            <tr class="scrap-row">
                                <td>
                                    <input type="text" name="battery_name[]" class="form-control form-control-sm" required
                                           value="{{ $item['battery_name'] ?? '' }}" placeholder="e.g. XP-200 Scrap, Mix Scrap">
                                </td>
                                <td>
                                    <select name="calc_by[]" class="form-select form-select-sm scp-calc-by">
                                        <option value="kg" {{ ($item['calc_by'] ?? 'kg') === 'kg' ? 'selected' : '' }}>By KG</option>
                                        <option value="piece" {{ ($item['calc_by'] ?? 'kg') === 'piece' ? 'selected' : '' }}>By Piece</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0.01" name="qty[]"
                                           class="form-control form-control-sm text-center scp-qty"
                                           value="{{ $item['qty'] ?? 1 }}" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="weight_kg[]"
                                           class="form-control form-control-sm text-end scp-kg"
                                           value="{{ $item['weight_kg'] ?? 0 }}">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="rate[]"
                                           class="form-control form-control-sm text-end scp-rate"
                                           value="{{ $item['rate'] ?? 0 }}" required>
                                </td>
                                <td class="text-end fw-bold scp-amount">0.00</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-scp-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Payment & Summary -->
    <div class="col-lg-4">
        <div class="scp-card p-4 mb-3">
            <div class="scp-hdr">
                <i class="fa-solid fa-wallet text-success"></i>
                {{ $isSale ? 'Scrap Sale Payment' : 'Cash Payment' }}
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-semibold small mb-0">{{ $isSale ? 'Received Amount (Rs.)' : 'Cash Paid (Rs.)' }}</label>
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" id="payFullScrapBtn">
                        Full Amount
                    </button>
                </div>
                <input type="number" step="0.01" min="0" name="paid_amount" id="scp_paid_amount"
                       class="form-control form-control-lg text-end fw-bold text-success"
                       value="{{ old('paid_amount', $isEdit ? $entry->paid_amount : 0) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Remarks</label>
                <textarea name="remarks" rows="2" class="form-control" placeholder="Optional notes...">{{ old('remarks', $isEdit ? $entry->remarks : '') }}</textarea>
            </div>

            <div class="scp-summary">
                <div class="d-flex justify-content-between py-1 small">
                    <span>Total Pieces</span>
                    <strong id="scp_sum_qty">0</strong>
                </div>
                <div class="d-flex justify-content-between py-1 small">
                    <span>Total Weight</span>
                    <strong><span id="scp_sum_kg">0.00</span> KG</strong>
                </div>
                <div class="d-flex justify-content-between pt-2 mt-2 border-top border-warning-subtle fs-5 fw-bold text-dark">
                    <span>Total Amount</span>
                    <span id="scp_sum_amt">Rs. 0.00</span>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="action" value="save_print" class="btn btn-primary btn-lg fw-bold">
                <i class="fa-solid fa-print me-1"></i> {{ $isEdit ? 'Update & Print Slip' : 'Save & Print Slip' }}
            </button>
            <button type="submit" name="action" value="save" class="btn btn-dark fw-semibold">
                <i class="fa-solid fa-check me-1"></i> {{ $isEdit ? 'Update Only' : 'Save Only' }}
            </button>
            <a href="{{ route('scrap.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Scrap List
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.getElementById('scrapItemsBody');
    const paidInput = document.getElementById('scp_paid_amount');
    let autoSyncPaid = {{ $isEdit ? 'false' : 'true' }};

    document.getElementById('addScrapRowBtn').addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.className = 'scrap-row';
        tr.innerHTML = `
            <td><input type="text" name="battery_name[]" class="form-control form-control-sm" required placeholder="e.g. XP-200 Scrap"></td>
            <td>
                <select name="calc_by[]" class="form-select form-select-sm scp-calc-by">
                    <option value="kg">By KG</option>
                    <option value="piece">By Piece</option>
                </select>
            </td>
            <td><input type="number" step="0.01" min="0.01" name="qty[]" class="form-control form-control-sm text-center scp-qty" value="1" required></td>
            <td><input type="number" step="0.01" min="0" name="weight_kg[]" class="form-control form-control-sm text-end scp-kg" value="0"></td>
            <td><input type="number" step="0.01" min="0" name="rate[]" class="form-control form-control-sm text-end scp-rate" value="0" required></td>
            <td class="text-end fw-bold scp-amount">0.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-scp-btn"><i class="fa-solid fa-trash"></i></button>
            </td>
        `;
        body.appendChild(tr);
        recalc();
    });

    body.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-scp-btn');
        if (btn) {
            if (body.querySelectorAll('tr.scrap-row').length <= 1) {
                alert('At least 1 scrap row is required.');
                return;
            }
            btn.closest('tr').remove();
            recalc();
        }
    });

    paidInput.addEventListener('input', function () {
        autoSyncPaid = false;
    });

    document.getElementById('payFullScrapBtn').addEventListener('click', function () {
        autoSyncPaid = true;
        recalc();
    });

    body.addEventListener('input', recalc);
    body.addEventListener('change', recalc);

    function recalc() {
        let sumQty = 0, sumKg = 0, sumAmt = 0;
        body.querySelectorAll('tr.scrap-row').forEach(tr => {
            const mode = tr.querySelector('.scp-calc-by').value;
            const qty  = parseFloat(tr.querySelector('.scp-qty').value) || 0;
            const kg   = parseFloat(tr.querySelector('.scp-kg').value) || 0;
            const rate = parseFloat(tr.querySelector('.scp-rate').value) || 0;
            const amt  = mode === 'kg' ? (kg * rate) : (qty * rate);
            tr.querySelector('.scp-amount').textContent = amt.toFixed(2);
            sumQty += qty;
            sumKg  += kg;
            sumAmt += amt;
        });

        document.getElementById('scp_sum_qty').textContent = sumQty.toFixed(0);
        document.getElementById('scp_sum_kg').textContent = sumKg.toFixed(2);
        document.getElementById('scp_sum_amt').textContent = 'Rs. ' + sumAmt.toFixed(2);

        if (autoSyncPaid) {
            paidInput.value = sumAmt.toFixed(2);
        }
    }

    recalc();
});
</script>
