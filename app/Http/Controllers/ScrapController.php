<?php

namespace App\Http\Controllers;

use App\Models\ScrapEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ScrapController extends Controller
{
    public function index(Request $request)
    {
        $query = ScrapEntry::with('items')->orderByDesc('entry_date')->orderByDesc('id');

        if ($request->filled('entry_type') && $request->entry_type !== 'all') {
            $query->where('entry_type', $request->entry_type);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('voucher_no', 'like', "%{$s}%")
                  ->orWhere('party_name', 'like', "%{$s}%")
                  ->orWhere('party_phone', 'like', "%{$s}%")
                  ->orWhere('sale_invoice_no', 'like', "%{$s}%")
                  ->orWhereHas('items', function ($iq) use ($s) {
                      $iq->where('battery_name', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('entry_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('entry_date', '<=', $request->date_to);
        }

        $entries = $query->paginate(25)->withQueryString();
        $stats = $this->computeStockStats();

        return view('admin_panel.scrap.index', compact('entries', 'stats'));
    }

    public function create(Request $request)
    {
        $entryType = $request->input('type') === 'sale' ? 'sale' : 'purchase';
        $nextVoucher = $this->generateVoucherNo($entryType);
        $stats = $this->computeStockStats();

        return view('admin_panel.scrap.create', compact('entryType', 'nextVoucher', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entry_type'     => 'required|in:purchase,sale',
            'party_name'     => 'required|string|max:255',
            'party_phone'    => 'nullable|string|max:40',
            'entry_date'     => 'required|date',
            'battery_name'   => 'required|array|min:1',
            'battery_name.*' => 'required|string|max:255',
            'calc_by.*'      => 'required|in:kg,piece',
            'qty.*'          => 'required|numeric|min:0.01',
            'weight_kg.*'    => 'nullable|numeric|min:0',
            'rate.*'         => 'required|numeric|min:0',
            'paid_amount'    => 'nullable|numeric|min:0',
        ]);

        $entry = DB::transaction(function () use ($request) {
            $itemsData = $this->parseItems($request);
            $totalQty = array_sum(array_column($itemsData, 'qty'));
            $totalKg  = array_sum(array_column($itemsData, 'weight_kg'));
            $totalAmt = array_sum(array_column($itemsData, 'amount'));
            $paidAmt  = min($totalAmt, (float) ($request->paid_amount ?? $totalAmt));

            $entry = ScrapEntry::create([
                'voucher_no'      => $this->generateVoucherNo($request->entry_type),
                'entry_type'      => $request->entry_type,
                'party_name'      => $request->party_name,
                'party_phone'     => $request->party_phone,
                'entry_date'      => $request->entry_date,
                'total_qty'       => round($totalQty, 2),
                'total_weight_kg' => round($totalKg, 2),
                'total_amount'    => round($totalAmt, 2),
                'paid_amount'     => round($paidAmt, 2),
                'remarks'         => $request->remarks,
                'created_by'      => Auth::id(),
            ]);

            if (!empty($itemsData)) {
                $entry->items()->createMany($itemsData);
            }

            return $entry;
        });

        if ($request->input('action') === 'save_print') {
            return redirect()->route('scrap.print', $entry->id);
        }

        return redirect()->route('scrap.index')
            ->with('success', "Scrap entry {$entry->voucher_no} saved successfully.");
    }

    public function edit($id)
    {
        $entry = ScrapEntry::with('items')->findOrFail($id);
        if ($entry->entry_type === 'sale_tradein') {
            return redirect()->route('scrap.index')
                ->with('error', "Trade-in scrap {$entry->voucher_no} is linked to Sale {$entry->sale_invoice_no}. Edit it from the Sale invoice.");
        }

        $entryType = $entry->entry_type;
        $stats = $this->computeStockStats();

        return view('admin_panel.scrap.edit', compact('entry', 'entryType', 'stats'));
    }

    public function update(Request $request, $id)
    {
        $entry = ScrapEntry::findOrFail($id);
        if ($entry->entry_type === 'sale_tradein') {
            return redirect()->route('scrap.index')
                ->with('error', "Trade-in scrap {$entry->voucher_no} cannot be edited directly.");
        }

        $request->validate([
            'party_name'     => 'required|string|max:255',
            'party_phone'    => 'nullable|string|max:40',
            'entry_date'     => 'required|date',
            'battery_name'   => 'required|array|min:1',
            'battery_name.*' => 'required|string|max:255',
            'calc_by.*'      => 'required|in:kg,piece',
            'qty.*'          => 'required|numeric|min:0.01',
            'weight_kg.*'    => 'nullable|numeric|min:0',
            'rate.*'         => 'required|numeric|min:0',
            'paid_amount'    => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $entry) {
            $itemsData = $this->parseItems($request);
            $totalQty = array_sum(array_column($itemsData, 'qty'));
            $totalKg  = array_sum(array_column($itemsData, 'weight_kg'));
            $totalAmt = array_sum(array_column($itemsData, 'amount'));
            $paidAmt  = min($totalAmt, (float) ($request->paid_amount ?? $totalAmt));

            $entry->update([
                'party_name'      => $request->party_name,
                'party_phone'     => $request->party_phone,
                'entry_date'      => $request->entry_date,
                'total_qty'       => round($totalQty, 2),
                'total_weight_kg' => round($totalKg, 2),
                'total_amount'    => round($totalAmt, 2),
                'paid_amount'     => round($paidAmt, 2),
                'remarks'         => $request->remarks,
            ]);

            $entry->items()->delete();
            if (!empty($itemsData)) {
                $entry->items()->createMany($itemsData);
            }
        });

        if ($request->input('action') === 'save_print') {
            return redirect()->route('scrap.print', $entry->id);
        }

        return redirect()->route('scrap.index')
            ->with('success', "Scrap entry {$entry->voucher_no} updated successfully.");
    }

    public function printThermal($id)
    {
        $entry = ScrapEntry::with('items')->findOrFail($id);
        return view('admin_panel.scrap.print_thermal', compact('entry'));
    }

    public function report(Request $request)
    {
        $dateFrom  = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo    = $request->input('date_to', now()->toDateString());
        $entryType = $request->input('entry_type', 'all');
        $search    = trim((string) $request->input('search', ''));

        $query = ScrapEntry::with('items')->orderByDesc('entry_date')->orderByDesc('id');

        if ($dateFrom !== '') {
            $query->whereDate('entry_date', '>=', $dateFrom);
        }
        if ($dateTo !== '') {
            $query->whereDate('entry_date', '<=', $dateTo);
        }
        if ($entryType !== '' && $entryType !== 'all') {
            $query->where('entry_type', $entryType);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('voucher_no', 'like', "%{$search}%")
                  ->orWhere('party_name', 'like', "%{$search}%")
                  ->orWhere('sale_invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('items', function ($iq) use ($search) {
                      $iq->where('battery_name', 'like', "%{$search}%");
                  });
            });
        }

        $rows = $query->get();

        $inRows  = $rows->whereIn('entry_type', ['purchase', 'sale_tradein']);
        $outRows = $rows->where('entry_type', 'sale');

        $summary = [
            'in_kg'       => $inRows->sum('total_weight_kg'),
            'in_qty'      => $inRows->sum('total_qty'),
            'in_amount'   => $inRows->sum('total_amount'),
            'out_kg'      => $outRows->sum('total_weight_kg'),
            'out_qty'     => $outRows->sum('total_qty'),
            'out_amount'  => $outRows->sum('total_amount'),
            'tradein_amt' => $rows->where('entry_type', 'sale_tradein')->sum('total_amount'),
            'direct_amt'  => $rows->where('entry_type', 'purchase')->sum('total_amount'),
        ];

        $stockStats = $this->computeStockStats();

        return view('admin_panel.scrap.report', compact(
            'rows',
            'summary',
            'stockStats',
            'dateFrom',
            'dateTo',
            'entryType',
            'search'
        ));
    }

    public function destroy($id)
    {
        $entry = ScrapEntry::findOrFail($id);
        if ($entry->entry_type === 'sale_tradein') {
            return redirect()->route('scrap.index')
                ->with('error', "Trade-in scrap {$entry->voucher_no} is linked to Sale {$entry->sale_invoice_no}.");
        }
        $vno = $entry->voucher_no;
        $entry->delete();

        return redirect()->route('scrap.index')
            ->with('success', "Scrap entry {$vno} deleted.");
    }

    private function computeStockStats(): array
    {
        $inKg   = (float) ScrapEntry::whereIn('entry_type', ['purchase', 'sale_tradein'])->sum('total_weight_kg');
        $outKg  = (float) ScrapEntry::where('entry_type', 'sale')->sum('total_weight_kg');
        $inQty  = (float) ScrapEntry::whereIn('entry_type', ['purchase', 'sale_tradein'])->sum('total_qty');
        $outQty = (float) ScrapEntry::where('entry_type', 'sale')->sum('total_qty');

        $tradeinAmt = (float) ScrapEntry::where('entry_type', 'sale_tradein')->sum('total_amount');
        $directAmt  = (float) ScrapEntry::where('entry_type', 'purchase')->sum('total_amount');
        $soldAmt    = (float) ScrapEntry::where('entry_type', 'sale')->sum('total_amount');

        return [
            'stock_kg'    => max(0, round($inKg - $outKg, 2)),
            'stock_qty'   => max(0, round($inQty - $outQty, 2)),
            'tradein_amt' => $tradeinAmt,
            'direct_amt'  => $directAmt,
            'total_in_amt'=> $tradeinAmt + $directAmt,
            'sold_amt'    => $soldAmt,
        ];
    }

    public static function generateVoucherNo(string $entryType): string
    {
        $prefix = match ($entryType) {
            'sale'         => 'SCS-',
            'sale_tradein' => 'SCT-',
            default        => 'SCP-',
        };
        $next = (int) (ScrapEntry::max('id') ?? 0) + 1;
        do {
            $vno = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (ScrapEntry::where('voucher_no', $vno)->exists());

        return $vno;
    }

    private function parseItems(Request $request): array
    {
        $names   = $request->input('battery_name', []);
        $calcBys = $request->input('calc_by', []);
        $qtys    = $request->input('qty', []);
        $weights = $request->input('weight_kg', []);
        $rates   = $request->input('rate', []);

        $rows = [];
        foreach ($names as $i => $name) {
            $name = trim((string) $name);
            if ($name === '') {
                continue;
            }
            $calcBy = ($calcBys[$i] ?? 'kg') === 'piece' ? 'piece' : 'kg';
            $qty    = max(0.01, (float) ($qtys[$i] ?? 1));
            $weight = max(0, (float) ($weights[$i] ?? 0));
            $rate   = max(0, (float) ($rates[$i] ?? 0));
            $amount = $calcBy === 'kg' ? round($weight * $rate, 2) : round($qty * $rate, 2);

            $rows[] = [
                'battery_name' => $name,
                'calc_by'      => $calcBy,
                'qty'          => $qty,
                'weight_kg'    => $weight,
                'rate'         => $rate,
                'amount'       => $amount,
            ];
        }

        return $rows;
    }
}
