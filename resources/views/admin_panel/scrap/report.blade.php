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
        width: 44px; height: 44px; border-radius: 11px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 18px; flex-shrink: 0;
    }
    .rep-card {
        background: #ffffff !important; border: 1px solid #e2e8f0;
        border-radius: 14px; box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06); overflow: hidden;
    }
    .print-only-header { display: none; }
    @media print {
        .no-print, .rt_nav_header, .bottom-bar, .bottom-bar-btns { display: none !important; }
        .print-only-header { display: block !important; text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
        body, .main-content, .rep-card { background: #ffffff !important; box-shadow: none !important; border: none !important; }
        .container-fluid { padding: 0 !important; }
        table { font-size: 11px !important; }
    }
</style>

<div class="main-content">
    <div class="container-fluid py-4 px-4">

        <div class="print-only-header">
            <h3 style="margin:0; font-weight:800; text-transform:uppercase;">Kohistan Battery Center</h3>
            <div style="font-size:12px;">Scrap Battery Report ({{ \Carbon\Carbon::parse($dateFrom)->format('d-M-Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('d-M-Y') }})</div>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-chart-column text-warning me-2"></i>Scrap Battery Report
                </h4>
                <small class="text-muted">Complete IN (Sale Trade-In &amp; Cash Buy) vs OUT (Scrap Sale) &amp; Stock Balance</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('scrap.index') }}" class="btn btn-outline-secondary fw-semibold">
                    <i class="fa-solid fa-list me-1"></i> Scrap List
                </a>
                <button type="button" class="btn btn-dark fw-bold" onclick="window.print()">
                    <i class="fa-solid fa-print me-1"></i> Print Report
                </button>
            </div>
        </div>

        <div class="rep-card p-3 mb-4 no-print">
            <form method="GET" action="{{ route('scrap.report') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">From Date</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">To Date</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Type</label>
                    <select name="entry_type" class="form-select form-select-sm">
                        <option value="all" {{ $entryType === 'all' ? 'selected' : '' }}>All</option>
                        <option value="sale_tradein" {{ $entryType === 'sale_tradein' ? 'selected' : '' }}>From Sale</option>
                        <option value="purchase" {{ $entryType === 'purchase' ? 'selected' : '' }}>Cash Buy</option>
                        <option value="sale" {{ $entryType === 'sale' ? 'selected' : '' }}>Scrap Sold</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Search (Voucher / Party / Sale Inv / Battery)</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ $search }}" placeholder="Search...">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold"><i class="fa-solid fa-filter me-1"></i> Generate</button>
                    <a href="{{ route('scrap.report') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- KPIs -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 80%) !important; border-color: #bfdbfe;">
                    <div class="rep-kpi-icon" style="background: #3b82f6;"><i class="fa-solid fa-arrow-down"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Scrap IN (Period)</div>
                        <div class="fs-5 fw-bold text-dark">{{ number_format($summary['in_kg'], 1) }} KG <span class="fs-6 text-muted">({{ number_format($summary['in_qty'], 0) }} pc)</span></div>
                        <div class="small text-muted" style="font-size:11px;">Value: Rs. {{ number_format($summary['in_amount'], 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 80%) !important; border-color: #a7f3d0;">
                    <div class="rep-kpi-icon" style="background: #10b981;"><i class="fa-solid fa-arrow-up"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Scrap Sold (Period)</div>
                        <div class="fs-5 fw-bold text-success">{{ number_format($summary['out_kg'], 1) }} KG <span class="fs-6 text-muted">({{ number_format($summary['out_qty'], 0) }} pc)</span></div>
                        <div class="small text-muted" style="font-size:11px;">Sold: Rs. {{ number_format($summary['out_amount'], 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #fff7ed 0%, #ffffff 80%) !important; border-color: #fed7aa;">
                    <div class="rep-kpi-icon" style="background: #f97316;"><i class="fa-solid fa-weight-scale"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">Current Stock Balance</div>
                        <div class="fs-5 fw-bold text-dark">{{ number_format($stockStats['stock_kg'], 1) }} KG</div>
                        <div class="small text-muted" style="font-size:11px;">{{ number_format($stockStats['stock_qty'], 0) }} Pieces in hand</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="rep-kpi" style="background: linear-gradient(135deg, #fefce8 0%, #ffffff 80%) !important; border-color: #fde047;">
                    <div class="rep-kpi-icon" style="background: #eab308;"><i class="fa-solid fa-scale-balanced"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:10.5px;">IN Breakdown</div>
                        <div class="small fw-bold text-dark">Trade-In: Rs. {{ number_format($summary['tradein_amt'], 0) }}</div>
                        <div class="small fw-bold text-dark">Cash Buy: Rs. {{ number_format($summary['direct_amt'], 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rep-card">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width:40px;">#</th>
                            <th>Voucher</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Party / Sale Inv</th>
                            <th>Scrap Items</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Weight (KG)</th>
                            <th class="text-end">Amount (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $idx => $row)
                            @php
                                $typeBadge = match($row->entry_type) {
                                    'sale_tradein' => ['label' => 'From Sale', 'cls' => 'bg-primary'],
                                    'sale'         => ['label' => 'Scrap Sold', 'cls' => 'bg-success'],
                                    default        => ['label' => 'Cash Buy',   'cls' => 'bg-warning text-dark'],
                                };
                            @endphp
                            <tr>
                                <td class="text-center small">{{ $idx + 1 }}</td>
                                <td><span class="badge bg-dark font-monospace">{{ $row->voucher_no }}</span></td>
                                <td class="small">{{ $row->entry_date ? $row->entry_date->format('d-M-Y') : '-' }}</td>
                                <td><span class="badge {{ $typeBadge['cls'] }}">{{ $typeBadge['label'] }}</span></td>
                                <td class="small">
                                    <div class="fw-semibold">{{ $row->party_name }}</div>
                                    @if($row->sale_invoice_no) <span class="text-primary">Inv: {{ $row->sale_invoice_no }}</span> @endif
                                </td>
                                <td class="small">
                                    @foreach($row->items as $it)
                                        <div>{{ $it->battery_name }} ({{ rtrim(rtrim($it->qty, '0'), '.') }} pc, {{ rtrim(rtrim($it->weight_kg, '0'), '.') }} kg @ {{ number_format($it->rate, 0) }}/{{ $it->calc_by }})</div>
                                    @endforeach
                                </td>
                                <td class="text-center">{{ rtrim(rtrim($row->total_qty, '0'), '.') }}</td>
                                <td class="text-end">{{ number_format($row->total_weight_kg, 2) }}</td>
                                <td class="text-end fw-bold {{ $row->entry_type === 'sale' ? 'text-success' : '' }}">{{ number_format($row->total_amount, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-4 text-muted">No scrap records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
