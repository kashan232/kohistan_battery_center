<?php

namespace App\Http\Controllers;

use App\Models\BatteryCharging;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BatteryChargingController extends Controller
{
    public function index(Request $request)
    {
        $query = BatteryCharging::with(['services', 'batteries'])->orderByDesc('id');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('token_no', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%")
                  ->orWhere('battery_name', 'like', "%{$s}%")
                  ->orWhere('serial_no', 'like', "%{$s}%")
                  ->orWhereHas('batteries', function ($bq) use ($s) {
                      $bq->where('battery_name', 'like', "%{$s}%")
                         ->orWhere('serial_no', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('received_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('received_at', '<=', $request->date_to);
        }

        $chargings = $query->paginate(25)->withQueryString();

        $counts = [
            'on_charging' => BatteryCharging::whereIn('status', ['received', 'on_charging'])->count(),
            'ready'       => BatteryCharging::where('status', 'ready')->count(),
            'overdue_3d'  => BatteryCharging::whereIn('status', ['received', 'on_charging', 'ready'])
                ->where('received_at', '<=', now()->subDays(3))
                ->count(),
            'pending_bal' => BatteryCharging::whereNotIn('status', ['delivered', 'dead'])->sum('balance_amount'),
        ];

        return view('admin_panel.battery_charging.index', compact('chargings', 'counts'));
    }

    public function create()
    {
        $nextToken = $this->generateTokenNo();
        $customers = Customer::orderBy('customer_name')->get(['id', 'customer_name', 'mobile']);

        return view('admin_panel.battery_charging.create', compact('nextToken', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_type'   => 'required|in:walkin,customer',
            'customer_id'     => 'nullable|integer|exists:customers,id',
            'customer_name'   => 'required_if:customer_type,walkin|nullable|string|max:255',
            'customer_phone'  => 'nullable|string|max:40',
            'battery_name'    => 'required|array|min:1',
            'battery_name.*'  => 'required|string|max:255',
            'battery_qty.*'   => 'required|integer|min:1',
            'battery_rate.*'  => 'required|numeric|min:0',
            'discount'        => 'nullable|numeric|min:0',
            'advance_paid'    => 'nullable|numeric|min:0',
            'status'          => 'required|in:received,on_charging,ready,delivered,dead',
        ]);

        $charging = DB::transaction(function () use ($request) {
            $customerName = $request->customer_name;
            $customerPhone = $request->customer_phone;
            $customerId = null;

            if ($request->customer_type === 'customer' && $request->customer_id) {
                $cust = Customer::find($request->customer_id);
                if ($cust) {
                    $customerId = $cust->id;
                    $customerName = $cust->customer_name;
                    $customerPhone = $customerPhone ?: $cust->mobile;
                }
            }

            $batteriesData = $this->parseBatteries($request);
            $servicesData = $this->parseServices($request);

            $chargingFee = array_sum(array_column($batteriesData, 'amount'));
            $totalQty = (int) array_sum(array_column($batteriesData, 'qty'));
            $batterySummary = collect($batteriesData)->map(function ($b) {
                return $b['battery_name'] . ($b['qty'] > 1 ? ' (x' . $b['qty'] . ')' : '');
            })->implode(', ');

            $servicesTotal = array_sum(array_column($servicesData, 'amount'));
            $discount = (float) ($request->discount ?? 0);
            $netTotal = max(0, ($chargingFee + $servicesTotal) - $discount);
            $advancePaid = min($netTotal, (float) ($request->advance_paid ?? 0));
            $paidAmount = $advancePaid;
            $balanceAmount = max(0, $netTotal - $paidAmount);

            $status = $request->status;

            $charging = BatteryCharging::create([
                'token_no'        => $this->generateTokenNo(),
                'customer_type'   => $request->customer_type,
                'customer_id'     => $customerId,
                'customer_name'   => $customerName ?: 'Walk-in Customer',
                'customer_phone'  => $customerPhone,
                'battery_name'    => mb_strimwidth($batterySummary, 0, 250, '...'),
                'qty'             => max(1, $totalQty),
                'serial_no'       => collect($batteriesData)->pluck('serial_no')->filter()->implode(', ') ?: null,
                'condition_notes' => collect($batteriesData)->pluck('condition_notes')->filter()->implode(' | ') ?: null,
                'charging_fee'    => $chargingFee,
                'services_total'  => $servicesTotal,
                'discount'        => $discount,
                'net_total'       => $netTotal,
                'advance_paid'    => $advancePaid,
                'paid_amount'     => $paidAmount,
                'balance_amount'  => $balanceAmount,
                'status'          => $status,
                'received_at'     => now(),
                'expected_at'     => $request->expected_at ?: null,
                'ready_at'        => $status === 'ready' ? now() : null,
                'delivered_at'    => $status === 'delivered' ? now() : null,
                'remarks'         => $request->remarks,
                'created_by'      => Auth::id(),
            ]);

            if (!empty($batteriesData)) {
                $charging->batteries()->createMany($batteriesData);
            }
            if (!empty($servicesData)) {
                $charging->services()->createMany($servicesData);
            }

            return $charging;
        });

        if ($request->input('action') === 'save_print') {
            return redirect()->route('battery-charging.print', $charging->id);
        }

        return redirect()->route('battery-charging.index')
            ->with('success', "Charging job {$charging->token_no} created successfully.");
    }

    public function edit($id)
    {
        $charging = BatteryCharging::with(['services', 'batteries'])->findOrFail($id);
        if ($charging->status === 'delivered') {
            return redirect()->route('battery-charging.index')
                ->with('error', "Token {$charging->token_no} is already Delivered and locked.");
        }
        $customers = Customer::orderBy('customer_name')->get(['id', 'customer_name', 'mobile']);

        return view('admin_panel.battery_charging.edit', compact('charging', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $charging = BatteryCharging::findOrFail($id);
        if ($charging->status === 'delivered') {
            return redirect()->route('battery-charging.index')
                ->with('error', "Token {$charging->token_no} is already Delivered and locked.");
        }

        $request->validate([
            'customer_type'   => 'required|in:walkin,customer',
            'customer_id'     => 'nullable|integer|exists:customers,id',
            'customer_name'   => 'required_if:customer_type,walkin|nullable|string|max:255',
            'customer_phone'  => 'nullable|string|max:40',
            'battery_name'    => 'required|array|min:1',
            'battery_name.*'  => 'required|string|max:255',
            'battery_qty.*'   => 'required|integer|min:1',
            'battery_rate.*'  => 'required|numeric|min:0',
            'discount'        => 'nullable|numeric|min:0',
            'paid_amount'     => 'nullable|numeric|min:0',
            'status'          => 'required|in:received,on_charging,ready,delivered,dead',
        ]);

        DB::transaction(function () use ($request, $charging) {
            $customerName = $request->customer_name;
            $customerPhone = $request->customer_phone;
            $customerId = null;

            if ($request->customer_type === 'customer' && $request->customer_id) {
                $cust = Customer::find($request->customer_id);
                if ($cust) {
                    $customerId = $cust->id;
                    $customerName = $cust->customer_name;
                    $customerPhone = $customerPhone ?: $cust->mobile;
                }
            }

            $batteriesData = $this->parseBatteries($request);
            $servicesData = $this->parseServices($request);

            $chargingFee = array_sum(array_column($batteriesData, 'amount'));
            $totalQty = (int) array_sum(array_column($batteriesData, 'qty'));
            $batterySummary = collect($batteriesData)->map(function ($b) {
                return $b['battery_name'] . ($b['qty'] > 1 ? ' (x' . $b['qty'] . ')' : '');
            })->implode(', ');

            $servicesTotal = array_sum(array_column($servicesData, 'amount'));
            $discount = (float) ($request->discount ?? 0);
            $netTotal = max(0, ($chargingFee + $servicesTotal) - $discount);
            $paidAmount = min($netTotal, (float) ($request->paid_amount ?? $charging->paid_amount));
            $balanceAmount = max(0, $netTotal - $paidAmount);

            $status = $request->status;
            $readyAt = $charging->ready_at;
            $deliveredAt = $charging->delivered_at;

            if ($status === 'ready' && !$readyAt) {
                $readyAt = now();
            }
            if ($status === 'delivered' && !$deliveredAt) {
                $deliveredAt = now();
                if (!$readyAt) {
                    $readyAt = now();
                }
            }

            $charging->update([
                'customer_type'   => $request->customer_type,
                'customer_id'     => $customerId,
                'customer_name'   => $customerName ?: 'Walk-in Customer',
                'customer_phone'  => $customerPhone,
                'battery_name'    => mb_strimwidth($batterySummary, 0, 250, '...'),
                'qty'             => max(1, $totalQty),
                'serial_no'       => collect($batteriesData)->pluck('serial_no')->filter()->implode(', ') ?: null,
                'condition_notes' => collect($batteriesData)->pluck('condition_notes')->filter()->implode(' | ') ?: null,
                'charging_fee'    => $chargingFee,
                'services_total'  => $servicesTotal,
                'discount'        => $discount,
                'net_total'       => $netTotal,
                'paid_amount'     => $paidAmount,
                'balance_amount'  => $balanceAmount,
                'status'          => $status,
                'expected_at'     => $request->expected_at ?: $charging->expected_at,
                'ready_at'        => $readyAt,
                'delivered_at'    => $deliveredAt,
                'remarks'         => $request->remarks,
            ]);

            $charging->batteries()->delete();
            if (!empty($batteriesData)) {
                $charging->batteries()->createMany($batteriesData);
            }

            $charging->services()->delete();
            if (!empty($servicesData)) {
                $charging->services()->createMany($servicesData);
            }
        });

        if ($request->input('action') === 'save_print') {
            return redirect()->route('battery-charging.print', $charging->id);
        }

        return redirect()->route('battery-charging.index')
            ->with('success', "Charging job {$charging->token_no} updated successfully.");
    }

    public function quickStatus(Request $request, $id)
    {
        $charging = BatteryCharging::findOrFail($id);
        if ($charging->status === 'delivered') {
            return back()->with('error', "Token {$charging->token_no} is already Delivered and locked.");
        }

        $status = $request->input('status');

        if (!in_array($status, ['received', 'on_charging', 'ready', 'delivered', 'dead'], true)) {
            return back()->with('error', 'Invalid status.');
        }

        $data = ['status' => $status];
        if ($status === 'ready' && !$charging->ready_at) {
            $data['ready_at'] = now();
        }
        if ($status === 'delivered') {
            $data['ready_at'] = $charging->ready_at ?: now();
            $data['delivered_at'] = now();
            $data['paid_amount'] = $charging->net_total;
            $data['balance_amount'] = 0;
        }

        $charging->update($data);

        return back()->with('success', "Token {$charging->token_no} marked as " . ucwords(str_replace('_', ' ', $status)) . '.');
    }

    public function printThermal($id)
    {
        $charging = BatteryCharging::with(['services', 'batteries'])->findOrFail($id);
        return view('admin_panel.battery_charging.print_thermal', compact('charging'));
    }

    public function report(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->input('date_to', now()->toDateString());
        $status   = $request->input('status', 'all');
        $search   = trim((string) $request->input('search', ''));

        $query = BatteryCharging::with(['services', 'batteries'])->orderByDesc('received_at')->orderByDesc('id');

        if ($dateFrom !== '') {
            $query->whereDate('received_at', '>=', $dateFrom);
        }
        if ($dateTo !== '') {
            $query->whereDate('received_at', '<=', $dateTo);
        }
        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('token_no', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('battery_name', 'like', "%{$search}%")
                  ->orWhereHas('batteries', function ($bq) use ($search) {
                      $bq->where('battery_name', 'like', "%{$search}%");
                  });
            });
        }

        $rows = $query->get();

        $summary = [
            'total_jobs'      => $rows->count(),
            'total_batteries' => $rows->sum('qty'),
            'charging_total'  => $rows->sum('charging_fee'),
            'services_total'  => $rows->sum('services_total'),
            'discount_total'  => $rows->sum('discount'),
            'net_total'       => $rows->sum('net_total'),
            'paid_total'      => $rows->sum('paid_amount'),
            'balance_total'   => $rows->sum('balance_amount'),
            'delivered_count' => $rows->where('status', 'delivered')->count(),
            'active_count'    => $rows->whereIn('status', ['received', 'on_charging', 'ready'])->count(),
        ];

        return view('admin_panel.battery_charging.report', compact(
            'rows',
            'summary',
            'dateFrom',
            'dateTo',
            'status',
            'search'
        ));
    }

    public function destroy($id)
    {
        $charging = BatteryCharging::findOrFail($id);
        if ($charging->status === 'delivered') {
            return redirect()->route('battery-charging.index')
                ->with('error', "Token {$charging->token_no} is Delivered and locked; it cannot be deleted.");
        }
        $token = $charging->token_no;
        $charging->delete();

        return redirect()->route('battery-charging.index')
            ->with('success', "Charging job {$token} deleted.");
    }

    private function generateTokenNo(): string
    {
        $next = (int) (BatteryCharging::max('id') ?? 0) + 1;
        do {
            $token = 'CHG-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (BatteryCharging::where('token_no', $token)->exists());

        return $token;
    }

    private function parseBatteries(Request $request): array
    {
        $names      = $request->input('battery_name', []);
        $qtys       = $request->input('battery_qty', []);
        $serials    = $request->input('battery_serial', []);
        $conditions = $request->input('battery_condition', []);
        $rates      = $request->input('battery_rate', []);

        $rows = [];
        foreach ($names as $i => $name) {
            $name = trim((string) $name);
            if ($name === '') {
                continue;
            }
            $qty  = max(1, (int) ($qtys[$i] ?? 1));
            $rate = max(0, (float) ($rates[$i] ?? 0));
            $rows[] = [
                'battery_name'    => $name,
                'qty'             => $qty,
                'serial_no'       => trim((string) ($serials[$i] ?? '')) ?: null,
                'condition_notes' => trim((string) ($conditions[$i] ?? '')) ?: null,
                'rate'            => $rate,
                'amount'          => round($qty * $rate, 2),
            ];
        }

        return $rows;
    }

    private function parseServices(Request $request): array
    {
        $names   = $request->input('service_name', []);
        $labels  = $request->input('service_battery', []);
        $qtys    = $request->input('service_qty', []);
        $rates   = $request->input('service_rate', []);

        $rows = [];
        foreach ($names as $i => $name) {
            $name = trim((string) $name);
            if ($name === '') {
                continue;
            }
            $qty  = max(0.01, (float) ($qtys[$i] ?? 1));
            $rate = max(0, (float) ($rates[$i] ?? 0));
            $label = trim((string) ($labels[$i] ?? ''));
            $rows[] = [
                'battery_label' => $label !== '' ? $label : null,
                'service_name'  => $name,
                'qty'           => $qty,
                'rate'          => $rate,
                'amount'        => round($qty * $rate, 2),
            ];
        }

        return $rows;
    }
}
