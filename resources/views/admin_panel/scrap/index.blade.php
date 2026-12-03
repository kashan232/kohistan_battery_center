@extends('admin_panel.layout.app')

@section('content')
<style>
    .scp-kpi {
        display: flex;
        align-items: center;
        gap: 14px;
        border-radius: 14px;
        padding: 16px 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.05);
        height: 100%;
    }
    .scp-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .scp-table-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
</style>

<div class="main-content">
    <div class="container-fluid py-4 px-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-recycle text-warning me-2"></i>Scrap Battery Management
                </h4>
                <small class="text-muted">Manage scrap from Sales (Trade-in), Direct Cash Purchases &amp; Scrap Sales</small>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('scrap.create', ['type' => 'purchase']) }}" class="btn btn-warning fw-bold text-dark">
                    <i class="fa-solid fa-plus me-1"></i> Add / Buy Scrap
                </a>
                <a href="{{ route('scrap.create', ['type' => 'sale']) }}" class="btn btn-success fw-bold">
                    <i class="fa-solid fa-truck-loading me-1"></i> Sell Scrap
                </a>
                <a href="{{ route('scrap.report') }}" class="btn btn-dark fw-semibold">
                    <i class="fa-solid fa-chart-column me-1"></i> Scrap Report
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- KPI Summary -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="scp-kpi" style="background: linear-gradient(135deg, #fff7ed 0%, #ffffff 80%) !important; border-color: #fed7aa;">
                    <div class="scp-kpi-icon" style="background: #f97316;"><i class="fa-solid fa-weight-scale"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">Available Scrap Stock</div>
                        <div class="fs-5 fw-bold text-dark">{{ number_format($stats['stock_kg'], 1) }} KG</div>
                        <small class="text-muted">{{ number_format($stats['stock_qty'], 0) }} Pieces</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="scp-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 80%) !important; border-color: #bfdbfe;">
                    <div class="scp-kpi-icon" style="background: #3b82f6;"><i class="fa-solid fa-cash-register"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">From Sales (Trade-In)</div>
                        <div class="fs-5 fw-bold text-dark">Rs. {{ number_format($stats['tradein_amt'], 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="scp-kpi" style="background: linear-gradient(135deg, #fefce8 0%, #ffffff 80%) !important; border-color: #fde047;">
                    <div class="scp-kpi-icon" style="background: #eab308;"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">Direct Cash Bought</div>
                        <div class="fs-5 fw-bold text-dark">Rs. {{ number_format($stats['direct_amt'], 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="scp-kpi" style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 80%) !important; border-color: #a7f3d0;">
                    <div class="scp-kpi-icon" style="background: #10b981;"><i class="fa-solid fa-truck"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">Total Scrap Sold</div>
                        <div class="fs-5 fw-bold text-success">Rs. {{ number_format($stats['sold_amt'], 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="scp-table-card p-3 mb-3">
            <form method="GET" action="{{ route('scrap.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Search (Voucher / Party / Sale Inv / Battery)</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="e.g. SCP-0001, INV-..., XP-200...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Entry Type</label>
                    <select name="entry_type" class="form-select form-select-sm">
                        <option value="all" {{ request('entry_type', 'all') === 'all' ? 'selected' : '' }}>All Entries</option>
                        <option value="sale_tradein" {{ request('entry_type') === 'sale_tradein' ? 'selected' : '' }}>From Sale (Trade-In)</option>
                        <option value="purchase" {{ request('entry_type') === 'purchase' ? 'selected' : '' }}>Direct Cash Buy</option>
                        <option value="sale" {{ request('entry_type') === 'sale' ? 'selected' : '' }}>Scrap Sale (Out)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">From Date</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">To Date</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-dark w-100 fw-semibold">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('scrap.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Entries Table -->
        <div class="scp-table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Voucher</th>
                            <th>Date</th>
                            <th>Type / Source</th>
                            <th>Party / Customer</th>
                            <th>Scrap Batteries</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Weight (KG)</th>
                            <th class="text-end">Amount</th>
                            <th class="text-center" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $row)
                            @php
                                $typeBadge = match($row->entry_type) {
                                    'sale_tradein' => ['label' => 'From Sale', 'cls' => 'bg-primary'],
                                    'sale'         => ['label' => 'Scrap Sold', 'cls' => 'bg-success'],
                                    default        => ['label' => 'Cash Buy',   'cls' => 'bg-warning text-dark'],
                                };
                            @endphp
                            <tr>
                                <td><span class="badge bg-dark font-monospace">{{ $row->voucher_no }}</span></td>
                                <td class="small">{{ $row->entry_date ? $row->entry_date->format('d-M-Y') : '-' }}</td>
                                <td>
                                    <span class="badge {{ $typeBadge['cls'] }}">{{ $typeBadge['label'] }}</span>
                                    @if($row->sale_invoice_no)
                                        <div class="small text-primary fw-semibold mt-1">Inv: {{ $row->sale_invoice_no }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $row->party_name }}</div>
                                    @if($row->party_phone)
                                        <small class="text-muted">{{ $row->party_phone }}</small>
                                    @endif
                                </td>
                                <td class="small">
                                    @foreach($row->items as $it)
                                        <div>
                                            <strong>{{ $it->battery_name }}</strong>
                                            ({{ rtrim(rtrim($it->qty, '0'), '.') }} pc, {{ rtrim(rtrim($it->weight_kg, '0'), '.') }} kg @ {{ number_format($it->rate, 0) }}/{{ $it->calc_by }})
                                        </div>
                                    @endforeach
                                </td>
                                <td class="text-center fw-semibold">{{ rtrim(rtrim($row->total_qty, '0'), '.') }}</td>
                                <td class="text-end fw-semibold">{{ number_format($row->total_weight_kg, 2) }}</td>
                                <td class="text-end fw-bold {{ $row->entry_type === 'sale' ? 'text-success' : 'text-dark' }}">
                                    Rs. {{ number_format($row->total_amount, 0) }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('scrap.print', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Print Thermal Slip">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                        @if($row->entry_type !== 'sale_tradein')
                                            <a href="{{ route('scrap.edit', $row->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form action="{{ route('scrap.destroy', $row->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                                        onclick="return confirm('Delete scrap entry {{ $row->voucher_no }}?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-light text-muted border align-self-center">Via Sale</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-recycle fa-2x mb-2 d-block"></i>
                                    No scrap entries found. Add scrap directly or via a Sale invoice.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($entries->hasPages())
                <div class="p-3 border-top">
                    {{ $entries->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
