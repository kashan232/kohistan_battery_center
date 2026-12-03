@extends('admin_panel.layout.app')

@section('content')
<style>
    .rep-kpi {
        border-radius: 14px;
        padding: 15px 18px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 13px;
        height: 100%;
    }
    .rep-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        flex-shrink: 0;
    }
    .rep-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .print-only-header {
        display: none;
    }
    @media print {
        .no-print,
        .rt_nav_header,
        .bottom-bar,
        .bottom-bar-btns {
            display: none !important;
        }
        .print-only-header {
            display: block !important;
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        body, .main-content, .rep-card {
            background: #ffffff !important;
            box-shadow: none !important;
            border: none !important;
        }
        .container-fluid {
            padding: 0 !important;
        }
        table {
            font-size: 11px !important;
        }
    }
</style>

<div class="main-content">
    <div class="container-fluid py-4 px-4">

        <!-- Print Only Company Header -->
        <div class="print-only-header">
            <h3 style="margin:0; font-weight:800; text-transform:uppercase;">Kohistan Battery Center</h3>
            <div style="font-size:12px;">Battery Charging Report ({{ \Carbon\Carbon::parse($dateFrom)->format('d-M-Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('d-M-Y') }})</div>
        </div>

        <!-- Screen Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-chart-column text-primary me-2"></i>Battery Charging Report
                </h4>
                <small class="text-muted">Complete summary of charging jobs, extra services (Acid, Tezaab, Caps), revenue &amp; balances</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('battery-charging.index') }}" class="btn btn-outline-secondary fw-semibold">
                    <i class="fa-solid fa-list me-1"></i> Charging List
                </a>
                <button type="button" class="btn btn-dark fw-bold" onclick="window.print()">
                    <i class="fa-solid fa-print me-1"></i> Print Report
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="rep-card p-3 mb-4 no-print">
            <form method="GET" action="{{ route('battery-charging.report') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">From Date</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">To Date</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="received" {{ $status === 'received' ? 'selected' : '' }}>Received</option>
                        <option value="on_charging" {{ $status === 'on_charging' ? 'selected' : '' }}>On Charging</option>
                        <option value="ready" {{ $status === 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="delivered" {{ $status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="dead" {{ $status === 'dead' ? 'selected' : '' }}>Dead</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Search (Token / Customer / Battery)</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ $search }}" placeholder="e.g. CHG-0001, Ali, XP-200...">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold">
                        <i class="fa-solid fa-filter me-1"></i> Generate
                    </button>
                    <a href="{{ route('battery-charging.report') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Summary KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 80%) !important; border-color: #bfdbfe;">
                    <div class="rep-kpi-icon" style="background: #3b82f6;"><i class="fa-solid fa-battery-full"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Jobs / Batteries</div>
                        <div class="fs-5 fw-bold text-dark">{{ $summary['total_jobs'] }} <span class="fs-6 text-muted fw-normal">({{ $summary['total_batteries'] }} Bat.)</span></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #ecfeff 0%, #ffffff 80%) !important; border-color: #a5f3fc;">
                    <div class="rep-kpi-icon" style="background: #06b6d4;"><i class="fa-solid fa-bolt"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Charging + Services</div>
                        <div class="fs-5 fw-bold text-dark">Rs. {{ number_format($summary['net_total'], 0) }}</div>
                        <div class="small text-muted" style="font-size:11px;">Chg: {{ number_format($summary['charging_total'], 0) }} | Srv: {{ number_format($summary['services_total'], 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 80%) !important; border-color: #a7f3d0;">
                    <div class="rep-kpi-icon" style="background: #10b981;"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Total Collected</div>
                        <div class="fs-5 fw-bold text-success">Rs. {{ number_format($summary['paid_total'], 0) }}</div>
                        <div class="small text-muted" style="font-size:11px;">Delivered: {{ $summary['delivered_count'] }} | Active: {{ $summary['active_count'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 80%) !important; border-color: #fecdd3;">
                    <div class="rep-kpi-icon" style="background: #f43f5e;"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Pending Balance</div>
                        <div class="fs-5 fw-bold text-danger">Rs. {{ number_format($summary['balance_total'], 0) }}</div>
                        <div class="small text-muted" style="font-size:11px;">Discount: Rs. {{ number_format($summary['discount_total'], 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Table -->
        <div class="rep-card">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width:40px;">#</th>
                            <th>Token</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Batteries</th>
                            <th>Extra Services</th>
                            <th class="text-end">Charging</th>
                            <th class="text-end">Services</th>
                            <th class="text-end">Disc</th>
                            <th class="text-end">Net Total</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Balance</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $idx => $row)
                            @php
                                $statusMap = [
                                    'received'    => ['label' => 'Received',    'cls' => 'bg-secondary'],
                                    'on_charging' => ['label' => 'On Charging', 'cls' => 'bg-info text-dark'],
                                    'ready'       => ['label' => 'Ready',       'cls' => 'bg-primary'],
                                    'delivered'   => ['label' => 'Delivered',   'cls' => 'bg-success'],
                                    'dead'        => ['label' => 'Dead',        'cls' => 'bg-danger'],
                                ];
                                $st = $statusMap[$row->status] ?? ['label' => ucfirst($row->status), 'cls' => 'bg-secondary'];
                            @endphp
                            <tr>
                                <td class="text-center small">{{ $idx + 1 }}</td>
                                <td><span class="badge bg-dark font-monospace">{{ $row->token_no }}</span></td>
                                <td class="small">{{ $row->received_at ? $row->received_at->format('d-M-Y') : '-' }}</td>
                                <td class="small">
                                    <div class="fw-semibold">{{ $row->customer_name }}</div>
                                    @if($row->customer_phone)
                                        <span class="text-muted">{{ $row->customer_phone }}</span>
                                    @endif
                                </td>
                                <td class="small">
                                    @if($row->batteries->count())
                                        @foreach($row->batteries as $bat)
                                            <div>{{ $bat->battery_name }} <strong>(x{{ $bat->qty }})</strong></div>
                                        @endforeach
                                    @else
                                        {{ $row->battery_name }} (x{{ $row->qty }})
                                    @endif
                                </td>
                                <td class="small">
                                    @forelse($row->services as $srv)
                                        <div>
                                            {{ $srv->service_name }}
                                            @if($srv->battery_label) <span class="text-primary">[{{ $srv->battery_label }}]</span> @endif
                                            : <strong>{{ number_format($srv->amount, 0) }}</strong>
                                        </div>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                                <td class="text-end">{{ number_format($row->charging_fee, 0) }}</td>
                                <td class="text-end">{{ number_format($row->services_total, 0) }}</td>
                                <td class="text-end text-danger">{{ number_format($row->discount, 0) }}</td>
                                <td class="text-end fw-bold">{{ number_format($row->net_total, 0) }}</td>
                                <td class="text-end text-success fw-semibold">{{ number_format($row->paid_amount, 0) }}</td>
                                <td class="text-end fw-bold {{ $row->balance_amount > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ number_format($row->balance_amount, 0) }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $st['cls'] }}">{{ $st['label'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-4 text-muted">
                                    No charging records found for the selected filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($rows->count())
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="6" class="text-end">GRAND TOTALS ({{ $summary['total_jobs'] }} Jobs / {{ $summary['total_batteries'] }} Batteries):</td>
                                <td class="text-end">{{ number_format($summary['charging_total'], 0) }}</td>
                                <td class="text-end">{{ number_format($summary['services_total'], 0) }}</td>
                                <td class="text-end text-danger">{{ number_format($summary['discount_total'], 0) }}</td>
                                <td class="text-end text-dark">{{ number_format($summary['net_total'], 0) }}</td>
                                <td class="text-end text-success">{{ number_format($summary['paid_total'], 0) }}</td>
                                <td class="text-end text-danger">{{ number_format($summary['balance_total'], 0) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
