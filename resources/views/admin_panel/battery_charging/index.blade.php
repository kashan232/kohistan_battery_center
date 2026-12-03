@extends('admin_panel.layout.app')

@section('content')
<style>
    .chg-kpi {
        display: flex;
        align-items: center;
        gap: 14px;
        border-radius: 14px;
        padding: 16px 18px;
        border: 1px solid #e2e8f0;
        background: #ffffff !important;
        box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.05);
    }
    .chg-kpi-icon {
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
    .chg-table-card {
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
                    <i class="fa-solid fa-battery-three-quarters text-primary me-2"></i>Battery Charging Management
                </h4>
                <small class="text-muted">Track charging jobs, extra services (Tezaab, Caps), tokens &amp; payments</small>
            </div>
            <a href="{{ route('battery-charging.create') }}" class="btn btn-primary fw-bold px-4">
                <i class="fa-solid fa-plus me-1"></i> New Charging Job
            </a>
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

        <!-- KPI Summary Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="chg-kpi" style="background: linear-gradient(135deg, #ecfeff 0%, #ffffff 80%) !important; border-color: #a5f3fc;">
                    <div class="chg-kpi-icon" style="background: #06b6d4;"><i class="fa-solid fa-bolt"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">On Charging</div>
                        <div class="fs-4 fw-bold text-dark">{{ $counts['on_charging'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="chg-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 80%) !important; border-color: #bfdbfe;">
                    <div class="chg-kpi-icon" style="background: #3b82f6;"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">Ready for Pickup</div>
                        <div class="fs-4 fw-bold text-dark">{{ $counts['ready'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="chg-kpi" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 80%) !important; border-color: #fecdd3;">
                    <div class="chg-kpi-icon" style="background: #f43f5e;"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">3+ Days Pending</div>
                        <div class="fs-4 fw-bold text-dark">{{ $counts['overdue_3d'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="chg-kpi" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 80%) !important; border-color: #fde68a;">
                    <div class="chg-kpi-icon" style="background: #f59e0b;"><i class="fa-solid fa-wallet"></i></div>
                    <div>
                        <div class="small text-muted fw-bold text-uppercase" style="font-size:11px;">Pending Balance</div>
                        <div class="fs-5 fw-bold text-dark">Rs. {{ number_format($counts['pending_bal'], 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="chg-table-card p-3 mb-3">
            <form method="GET" action="{{ route('battery-charging.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Search (Name / Battery Type / Phone / Token)</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="e.g. Ali, XP-200, 0300..., CHG-0001">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="on_charging" {{ request('status') === 'on_charging' ? 'selected' : '' }}>On Charging</option>
                        <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received</option>
                        <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="dead" {{ request('status') === 'dead' ? 'selected' : '' }}>Dead</option>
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
                    <a href="{{ route('battery-charging.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Charging Table -->
        <div class="chg-table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Token</th>
                            <th>Date / Time</th>
                            <th>Customer</th>
                            <th>Battery</th>
                            <th>Services / Items</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Balance</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 210px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($chargings as $row)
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
                                <td>
                                    <span class="badge bg-dark font-monospace">{{ $row->token_no }}</span>
                                </td>
                                <td class="small">
                                    <div>{{ $row->received_at ? $row->received_at->format('d-M-Y') : '-' }}</div>
                                    <div class="text-muted">{{ $row->received_at ? $row->received_at->format('h:i A') : '' }}</div>
                                    @if($row->received_at)
                                        @php $daysOld = $row->received_at->diffInDays(now()); @endphp
                                        @if($daysOld >= 3)
                                            <span class="badge bg-danger mt-1">{{ $daysOld }}d pending</span>
                                        @elseif($daysOld >= 1)
                                            <span class="badge bg-warning text-dark mt-1">{{ $daysOld }}d ago</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $row->customer_name }}</div>
                                    @if($row->customer_phone)
                                        <small class="text-muted"><i class="fa-solid fa-phone fa-xs me-1"></i>{{ $row->customer_phone }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($row->batteries->count())
                                        <div class="d-flex flex-column gap-1">
                                            @foreach($row->batteries as $bat)
                                                <div>
                                                    <span class="fw-semibold">{{ $bat->battery_name }}</span>
                                                    <span class="badge bg-light text-dark border">x{{ $bat->qty }}</span>
                                                    @if($bat->serial_no || $bat->condition_notes)
                                                        <small class="text-muted">({{ trim(($bat->serial_no ? $bat->serial_no . ' ' : '') . ($bat->condition_notes ?? '')) }})</small>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                        <span class="badge bg-info-subtle text-info-emphasis mt-1">Total: {{ $row->qty }} {{ $row->qty == 1 ? 'Battery' : 'Batteries' }}</span>
                                    @else
                                        <div class="fw-semibold">{{ $row->battery_name }} <span class="badge bg-light text-dark border">x{{ $row->qty }}</span></div>
                                        @if($row->serial_no || $row->condition_notes)
                                            <small class="text-muted d-block">{{ $row->serial_no }} {{ $row->condition_notes ? '• '.$row->condition_notes : '' }}</small>
                                        @endif
                                    @endif
                                </td>
                                <td class="small">
                                    <div>Charging: <strong>Rs. {{ number_format($row->charging_fee, 0) }}</strong></div>
                                    @if($row->services->count())
                                        <div class="d-flex flex-wrap gap-1 mt-1">
                                            @foreach($row->services as $s)
                                                <span class="badge bg-light text-dark border">
                                                    {{ $s->service_name }}
                                                    @if($s->battery_label) <span class="text-primary">[{{ $s->battery_label }}]</span> @endif
                                                    ({{ number_format($s->amount, 0) }})
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end fw-bold">Rs. {{ number_format($row->net_total, 0) }}</td>
                                <td class="text-end text-success fw-semibold">{{ number_format($row->paid_amount, 0) }}</td>
                                <td class="text-end fw-bold {{ $row->balance_amount > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ number_format($row->balance_amount, 0) }}
                                </td>
                                <td class="text-center">
                                    @if($row->status === 'delivered')
                                        <span class="badge bg-success px-3 py-2">
                                            <i class="fa-solid fa-lock me-1"></i> Delivered
                                        </span>
                                    @else
                                        <form action="{{ route('battery-charging.quick-status', $row->id) }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <select name="status"
                                                    class="form-select form-select-sm fw-semibold"
                                                    style="min-width: 135px; font-size: 12px;"
                                                    onchange="if(this.value === 'delivered'){ if(!confirm('Mark {{ $row->token_no }} as Delivered & Full Paid? Once delivered, it will be locked.')){ this.value='{{ $row->status }}'; return false; } } this.form.submit();">
                                                <option value="received" {{ $row->status === 'received' ? 'selected' : '' }}>Received</option>
                                                <option value="on_charging" {{ $row->status === 'on_charging' ? 'selected' : '' }}>On Charging</option>
                                                <option value="ready" {{ $row->status === 'ready' ? 'selected' : '' }}>Ready</option>
                                                <option value="dead" {{ $row->status === 'dead' ? 'selected' : '' }}>Dead</option>
                                                <option value="delivered">Delivered (Lock)</option>
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap align-items-center">
                                        @if($row->status === 'delivered')
                                            <a href="{{ route('battery-charging.print', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Print Thermal Slip">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                            <span class="badge bg-light text-muted border"><i class="fa-solid fa-lock me-1"></i>Locked</span>
                                        @else
                                            @if(in_array($row->status, ['received', 'on_charging']))
                                                <form action="{{ route('battery-charging.quick-status', $row->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="ready">
                                                    <button type="submit" class="btn btn-xs btn-outline-primary btn-sm" title="Mark Ready">
                                                        <i class="fa-solid fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if($row->status !== 'dead')
                                                <form action="{{ route('battery-charging.quick-status', $row->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="delivered">
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Deliver, Clear Payment &amp; Lock"
                                                            onclick="return confirm('Deliver {{ $row->token_no }} ({{ $row->customer_name }}) &amp; clear payment? Record will be locked.')">
                                                        <i class="fa-solid fa-handshake"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('battery-charging.print', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Print Thermal Slip">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                            <a href="{{ route('battery-charging.edit', $row->id) }}" class="btn btn-sm btn-outline-info" title="Edit / Add Services">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form action="{{ route('battery-charging.destroy', $row->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                                        onclick="return confirm('Delete charging job {{ $row->token_no }}?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-battery-empty fa-2x mb-2 d-block"></i>
                                    No battery charging jobs found. Click <strong>New Charging Job</strong> to add one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($chargings->hasPages())
                <div class="p-3 border-top">
                    {{ $chargings->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
