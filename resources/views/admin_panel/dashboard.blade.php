@extends('admin_panel.layout.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --dash-bg: #f1f5f9;
        --card-radius: 16px;
    }

    body,
    .main-content,
    .dashboard-container {
        background-color: var(--dash-bg) !important;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif !important;
    }

    .dashboard-container {
        padding: 22px 24px 70px;
    }

    /* Top Banner / Header */
    .dash-hero-card {
        background: linear-gradient(135deg, #182235 0%, #243554 60%, #1e3a5f 100%);
        border-radius: var(--card-radius);
        padding: 22px 26px;
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: 0 10px 25px -8px rgba(24, 34, 53, 0.35);
        margin-bottom: 22px;
        color: #ffffff;
    }

    .dash-title {
        font-size: 21px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 3px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dash-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        font-weight: 400;
    }

    .period-switcher {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 10px;
        padding: 4px 6px;
    }

    .period-switcher .period-label {
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
    }

    .period-switcher .period-btn {
        color: #ffffff !important;
        background: transparent !important;
        border: none !important;
        font-weight: 500;
        border-radius: 6px !important;
        padding: 4px 12px !important;
    }

    .period-switcher .period-btn:hover {
        background: rgba(255, 255, 255, 0.16) !important;
        color: #ffffff !important;
    }

    .period-switcher .period-btn.active {
        background: #2563eb !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.4);
    }

    /* KPI Summary Cards (Matching Quick Access Module Card Style) */
    .kpi-box {
        display: flex;
        align-items: center;
        gap: 16px;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.06);
        transition: all 0.22s ease;
        height: 100%;
    }

    .kpi-box.kpi-emerald {
        background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
        border-color: #a7f3d0;
    }
    .kpi-box.kpi-blue {
        background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
        border-color: #bfdbfe;
    }
    .kpi-box.kpi-amber {
        background: linear-gradient(135deg, #fffbeb 0%, #fefce8 100%);
        border-color: #fde68a;
    }

    .kpi-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 22px -8px rgba(24, 34, 53, 0.16);
    }

    .kpi-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: 0 6px 14px -4px rgba(0, 0, 0, 0.14);
    }

    .icon-emerald { background: #10b981; color: #ffffff; }
    .icon-blue    { background: #3b82f6; color: #ffffff; }
    .icon-amber   { background: #f59e0b; color: #ffffff; }
    .icon-purple  { background: #8b5cf6; color: #ffffff; }

    .kpi-body {
        flex: 1;
        min-width: 0;
    }

    .kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 3px;
        display: block;
    }

    .kpi-value {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.3px;
        line-height: 1.25;
        margin-bottom: 5px;
    }

    .kpi-foot {
        font-size: 11.5px;
        font-weight: 500;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    /* Section Cards */
    .section-card {
        background: #ffffff;
        border-radius: var(--card-radius);
        padding: 22px 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.05);
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #182235;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* User Cards Grid */
    .user-card {
        background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        transition: all 0.22s ease;
    }

    .user-card:hover {
        background: linear-gradient(145deg, #eff6ff 0%, #ffffff 100%);
        border-color: #93c5fd;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.14);
        transform: translateY(-2px);
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #182235 0%, #2563eb 100%);
        color: white;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .user-revenue-badge {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        margin-top: 12px;
    }

    /* Quick Access Module Cards (Light Pastel Tints) */
    .quick-module-card {
        display: flex;
        align-items: center;
        gap: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        text-decoration: none !important;
        transition: all 0.22s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .quick-module-card.card-sales     { background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%); border-color: #a7f3d0; }
    .quick-module-card.card-purchase  { background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%); border-color: #bfdbfe; }
    .quick-module-card.card-charging  { background: linear-gradient(135deg, #ecfeff 0%, #f0fdfa 100%); border-color: #a5f3fc; }
    .quick-module-card.card-scrap     { background: linear-gradient(135deg, #fff7ed 0%, #fffbeb 100%); border-color: #fed7aa; }
    .quick-module-card.card-customer  { background: linear-gradient(135deg, #f5f3ff 0%, #faf5ff 100%); border-color: #ddd6fe; }
    .quick-module-card.card-products  { background: linear-gradient(135deg, #fff1f2 0%, #fdf2f8 100%); border-color: #fecdd3; }
    .quick-module-card.card-coa       { background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); border-color: #cbd5e1; }
    .quick-module-card.card-warehouse { background: linear-gradient(135deg, #f0fdfa 0%, #ecfdf5 100%); border-color: #99f6e4; }

    .quick-module-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 22px -8px rgba(24, 34, 53, 0.16);
    }

    .quick-module-card.coming-soon {
        cursor: default;
        opacity: 0.92;
    }

    .quick-module-card.coming-soon:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px -6px rgba(15, 23, 42, 0.1);
    }

    .quick-module-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        box-shadow: 0 4px 10px -2px rgba(0, 0, 0, 0.1);
    }

    .qm-sales     { background: #10b981; color: #ffffff; }
    .qm-purchase  { background: #3b82f6; color: #ffffff; }
    .qm-charging  { background: #06b6d4; color: #ffffff; }
    .qm-scrap     { background: #f97316; color: #ffffff; }
    .qm-customer  { background: #8b5cf6; color: #ffffff; }
    .qm-products  { background: #f43f5e; color: #ffffff; }
    .qm-coa       { background: #182235; color: #ffffff; }
    .qm-warehouse { background: #14b8a6; color: #ffffff; }

    .quick-module-title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 2px 0;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .quick-module-sub {
        font-size: 11.5px;
        color: #475569;
        margin: 0;
        line-height: 1.3;
    }

    .quick-module-arrow {
        margin-left: auto;
        color: #64748b;
        font-size: 13px;
        transition: transform 0.2s ease, color 0.2s ease;
    }

    .quick-module-card:hover .quick-module-arrow {
        transform: translateX(3px);
        color: #182235;
    }

    .badge-soon {
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        background: #ffffff;
        color: #b45309;
        border: 1px solid #f59e0b;
        padding: 2px 7px;
        border-radius: 999px;
    }
</style>

<div class="main-content">
    <div class="dashboard-container">
        
        <!-- Header Controls -->
        <div class="dash-hero-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="dash-title">
                        <i class="fa-solid fa-chart-pie text-info"></i>
                        {{ $isAdmin ? 'Kohistan Battery Center — Dashboard' : 'My Performance Dashboard' }}
                    </h3>
                    <span class="dash-subtitle">Real-time overview of sales, quick modules &amp; team performance</span>
                </div>
                
                <div class="d-flex align-items-center gap-2 period-switcher">
                    <span class="period-label ms-2 me-1"><i class="fa-solid fa-calendar-days text-info me-1"></i> Period:</span>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('home', ['period' => 'daily']) }}" class="btn btn-sm period-btn {{ $period === 'daily' ? 'active' : '' }}">Daily</a>
                        <a href="{{ route('home', ['period' => 'weekly']) }}" class="btn btn-sm period-btn {{ $period === 'weekly' ? 'active' : '' }}">Weekly</a>
                        <a href="{{ route('home', ['period' => 'monthly']) }}" class="btn btn-sm period-btn {{ $period === 'monthly' ? 'active' : '' }}">Monthly</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Modules -->
        <div class="section-card">
            <h4 class="section-title mb-3">
                <i class="fa-solid fa-bolt text-warning"></i>
                Quick Access Modules
                <span class="badge bg-light text-dark border ms-auto small">Direct Shortcuts</span>
            </h4>
            <div class="row g-3">
                @can('Sales')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('sale.add') }}" class="quick-module-card card-sales">
                        <div class="quick-module-icon qm-sales">
                            <i class="fa-solid fa-cash-register"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Add Sale</div>
                            <p class="quick-module-sub">Create new sale invoice</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Purchase')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('add_purchase') }}" class="quick-module-card card-purchase">
                        <div class="quick-module-icon qm-purchase">
                            <i class="fa-solid fa-shopping-bag"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Add Purchase</div>
                            <p class="quick-module-sub">Create new purchase bill</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Battery Charging')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('battery-charging.create') }}" class="quick-module-card card-charging">
                        <div class="quick-module-icon qm-charging">
                            <i class="fa-solid fa-battery-three-quarters"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Battery Charging</div>
                            <p class="quick-module-sub">New charging job &amp; token</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Scrap')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('scrap.index') }}" class="quick-module-card card-scrap">
                        <div class="quick-module-icon qm-scrap">
                            <i class="fa-solid fa-recycle"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Scrap</div>
                            <p class="quick-module-sub">Scrap stock, buy &amp; sell</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Customer')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('customers.create') }}" class="quick-module-card card-customer">
                        <div class="quick-module-icon qm-customer">
                            <i class="fa-solid fa-user-friends"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Add Customer</div>
                            <p class="quick-module-sub">Register new customer</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Products')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('products.create') }}" class="quick-module-card card-products">
                        <div class="quick-module-icon qm-products">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Add Item / Product</div>
                            <p class="quick-module-sub">Create new product &amp; price</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Chart Of Accounts')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('view_all') }}" class="quick-module-card card-coa">
                        <div class="quick-module-icon qm-coa">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Chart of Account</div>
                            <p class="quick-module-sub">Account heads &amp; ledgers</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan

                @can('Warehouse Stock')
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ url('warehouse_stocks') }}" class="quick-module-card card-warehouse">
                        <div class="quick-module-icon qm-warehouse">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="quick-module-title">Warehouse Stock</div>
                            <p class="quick-module-sub">Live stock by warehouse</p>
                        </div>
                        <i class="fa-solid fa-chevron-right quick-module-arrow"></i>
                    </a>
                </div>
                @endcan
            </div>
        </div>

        <!-- Top KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="kpi-box kpi-emerald">
                    <div class="kpi-icon icon-emerald">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Total Revenue ({{ ucfirst($period) }})</span>
                        <div class="kpi-value">Rs. {{ number_format($filteredSalesAmount, 2) }}</div>
                        <div class="kpi-foot">
                            <span class="badge bg-success-subtle text-success fw-bold px-2 py-0.5 rounded-pill"><i class="fa-solid fa-arrow-up me-1"></i>Active</span>
                            <span>Live Sync</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kpi-box kpi-blue">
                    <div class="kpi-icon icon-blue">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Total Orders ({{ ucfirst($period) }})</span>
                        <div class="kpi-value">{{ number_format($filteredSalesCount) }} <span class="fs-6 text-muted fw-semibold">Orders</span></div>
                        <div class="kpi-foot">
                            <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-0.5 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i>Completed</span>
                            <span>Invoices recorded</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kpi-box kpi-amber">
                    <div class="kpi-icon icon-amber">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Account Access</span>
                        <div class="kpi-value text-truncate" style="font-size: 18px;">
                            {{ $isAdmin ? 'All Staff Members' : Auth::user()->name }}
                        </div>
                        <div class="kpi-foot">
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold px-2 py-0.5 rounded-pill">{{ $isAdmin ? 'Admin Rights' : 'User Rights' }}</span>
                            <span>{{ $isAdmin ? count($userCards).' Active Users' : 'Personal View' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Sales Breakdown Grid -->
        <div class="section-card">
            <h4 class="section-title">
                <i class="fa-solid fa-users text-primary"></i>
                {{ $isAdmin ? 'User Sales Breakdown' : 'My Performance Overview' }}
                <span class="badge bg-light text-dark border ms-auto small font-monospace">{{ ucfirst($period) }} View</span>
            </h4>

            <div class="row g-3">
                @forelse($userCards as $uc)
                    <div class="col-sm-6 col-md-4 col-xl-3">
                        <div class="user-card">
                            <div class="d-flex align-items-center gap-3">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($uc['name'], 0, 1)) }}
                                </div>
                                <div class="text-truncate">
                                    <h6 class="fw-bold mb-0 text-dark text-truncate">{{ $uc['name'] }}</h6>
                                    <small class="text-muted d-block text-truncate">{{ $uc['email'] }}</small>
                                </div>
                            </div>
                            <div class="user-revenue-badge d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted d-block" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Total Revenue</span>
                                    <strong class="text-success" style="font-size: 15px;">Rs. {{ number_format($uc['total_amount'], 0) }}</strong>
                                </div>
                                <div class="text-end">
                                    <span class="text-muted d-block" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Orders</span>
                                    <span class="badge bg-primary text-white fw-bold px-2 py-1">{{ $uc['total_orders'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="p-4 text-center text-muted">
                            <i class="fa-solid fa-inbox fs-3 mb-2 d-block"></i> No sales activity found for this period.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sales Analytics Chart -->
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="section-title mb-0">
                    <i class="fa-solid fa-chart-column text-primary"></i> Sales Performance Graph
                </h4>
                <span class="text-muted small font-monospace">Revenue (Rs.) over {{ $period }}</span>
            </div>
            <div style="height: 320px;">
                <canvas id="salesAnalyticsChart"></canvas>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesAnalyticsChart').getContext('2d');
    const chartLabels = @json($chartData['labels']);
    const chartSales = @json($chartData['sales']);

    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.85)');
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0.1)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Revenue (Rs.)',
                data: chartSales,
                backgroundColor: gradient,
                borderColor: '#2563eb',
                borderWidth: 2,
                borderRadius: 8,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(ctx) {
                            return ' Sales: Rs. ' + (ctx.raw || 0).toLocaleString();
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        callback: function(v) {
                            if (v >= 1000000) return 'Rs. ' + (v/1000000).toFixed(1) + 'M';
                            if (v >= 1000) return 'Rs. ' + (v/1000).toFixed(0) + 'k';
                            return 'Rs. ' + v;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection
