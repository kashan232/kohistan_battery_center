<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Scrap Slip - {{ $entry->voucher_no }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page { size: 80mm auto; margin: 0mm !important; }
        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body { font-family: 'Poppins', Arial, Helvetica, sans-serif; margin: 0; padding: 0; background: #4a4d50; color: #000; }
        .no-print-toolbar {
            position: sticky; top: 0; z-index: 999; display: flex; justify-content: space-between;
            align-items: center; padding: 8px 16px; background: #182235; color: #fff;
        }
        .btn-tb { padding: 6px 14px; border: none; border-radius: 5px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; }
        .btn-print { background: #10b981; color: #fff; }
        .btn-back  { background: #64748b; color: #fff; }
        .thermal-paper {
            width: 76mm; max-width: 100%; margin: 14px auto; background: #fff;
            padding: 3mm 3.5mm; box-shadow: 0 4px 16px rgba(0,0,0,0.35);
            color: #000; font-size: 11px; font-weight: 700;
        }
        .thermal-paper * { color: #000 !important; }
        .center { text-align: center; }
        .co-name { font-size: 14px; font-weight: 800; text-transform: uppercase; margin: 2px 0; }
        .co-sub { font-size: 9px; font-weight: 600; line-height: 1.3; }
        .doc-badge { display: inline-block; margin-top: 4px; border: 1.5px solid #000; padding: 2px 8px; font-size: 10px; font-weight: 800; text-transform: uppercase; }
        .token-box { margin: 5px auto 2px; display: inline-block; background: #000; color: #fff !important; padding: 3px 12px; font-size: 14px; font-weight: 800; border-radius: 3px; }
        .hr-solid { border-top: 1.5px solid #000; margin: 5px 0; }
        .hr-dash { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
        .r { text-align: right !important; }
        .c { text-align: center !important; }
        table.inv-table thead th { border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; padding: 3px 2px; text-align: left; font-size: 9.5px; font-weight: 800; }
        table.inv-table tbody td { padding: 3px 2px; border-bottom: 1px dotted #000; vertical-align: top; }
        table.tot-tbl td { padding: 2px 0; }
        table.tot-tbl tr.net-row td { border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; padding: 4px 0; font-size: 12.5px; font-weight: 800; }
        @media print {
            body { background: #fff; }
            .no-print-toolbar { display: none !important; }
            .thermal-paper { width: 76mm; margin: 0; padding: 2mm 2.5mm; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print-toolbar">
        <span><strong>Scrap Slip</strong> — {{ $entry->voucher_no }}</span>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('scrap.index') }}" class="btn-tb btn-back">Back</a>
            <button type="button" class="btn-tb btn-print" onclick="window.print()">Print Thermal</button>
        </div>
    </div>

    <div class="thermal-paper">
        <div class="center">
            <div class="co-name">Kohistan Battery Center</div>
            <div class="co-sub">
                Shop #2, United Hotel, Qazi Qayoom Rd, Hyd<br>
                Mob: 0312-0252899 | Tel: 022-2780942
            </div>
            <div class="doc-badge">
                {{ $entry->entry_type === 'sale' ? 'Scrap Sale Receipt' : ($entry->entry_type === 'sale_tradein' ? 'Sale Scrap Trade-In' : 'Scrap Purchase Slip') }}
            </div>
            <div><span class="token-box">{{ $entry->voucher_no }}</span></div>
        </div>

        <div class="hr-solid"></div>

        <table>
            <tr><td>Date:</td><td class="r">{{ $entry->entry_date ? $entry->entry_date->format('d-M-Y') : '-' }}</td></tr>
            <tr><td>Party:</td><td class="r">{{ $entry->party_name }}</td></tr>
            @if($entry->party_phone)
            <tr><td>Phone:</td><td class="r">{{ $entry->party_phone }}</td></tr>
            @endif
            @if($entry->sale_invoice_no)
            <tr><td>Sale Inv:</td><td class="r">{{ $entry->sale_invoice_no }}</td></tr>
            @endif
        </table>

        <table class="inv-table" style="margin-top:4px;">
            <thead>
                <tr>
                    <th>Scrap Item</th>
                    <th class="c">Qty</th>
                    <th class="r">KG</th>
                    <th class="r">Amt</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entry->items as $it)
                <tr>
                    <td>{{ $it->battery_name }}<br><span style="font-size:9px;">@ {{ number_format($it->rate, 0) }}/{{ $it->calc_by }}</span></td>
                    <td class="c">{{ rtrim(rtrim($it->qty, '0'), '.') }}</td>
                    <td class="r">{{ rtrim(rtrim($it->weight_kg, '0'), '.') }}</td>
                    <td class="r">{{ number_format($it->amount, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="tot-tbl" style="margin-top:4px;">
            <tr><td>Total Pieces:</td><td class="r">{{ rtrim(rtrim($entry->total_qty, '0'), '.') }}</td></tr>
            <tr><td>Total Weight:</td><td class="r">{{ number_format($entry->total_weight_kg, 2) }} KG</td></tr>
            <tr class="net-row"><td>TOTAL AMOUNT:</td><td class="r">Rs. {{ number_format($entry->total_amount, 0) }}</td></tr>
            <tr><td>{{ $entry->entry_type === 'sale' ? 'Received:' : 'Paid:' }}</td><td class="r">Rs. {{ number_format($entry->paid_amount, 0) }}</td></tr>
        </table>

        <div class="hr-dash"></div>
        <div class="center" style="font-size: 8.5px; line-height: 1.35;">
            Develop By: ProWave Software Solutions<br>
            +92 317 3836 223 | +92 317 3859 647
        </div>
    </div>
</body>
</html>
