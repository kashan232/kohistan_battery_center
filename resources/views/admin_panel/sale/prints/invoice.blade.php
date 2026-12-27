<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sale Invoice - {{ $sale->invoice_no }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        @page {
            size: a5 portrait;
            margin: 4mm;
        }
        :root {
            --brand-orange: #d9532f;
            --brand-dark: #2f2f2f;
            --black: #111111;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
            font-size: 9pt;
            color: var(--black);
            background: #525659;
        }

        /* Screen Toolbar */
        .no-print-toolbar {
            position: sticky;
            top: 0;
            z-index: 9999;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 16px;
            background: #182235;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .toolbar-info {
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }
        .toolbar-actions {
            display: flex;
            gap: 8px;
        }
        .btn-toolbar {
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print { background: #10b981; color: #fff; }
        .btn-dc { background: #0d6efd; color: #fff; }
        .btn-close-tb { background: #6c757d; color: #fff; }

        /* A5 Bill / Cashmemo Sheet */
        .invoice-sheet {
            width: 140mm;
            min-height: 198mm;
            margin: 12px auto;
            background: #ffffff;
            padding: 4mm 5mm;
            box-shadow: 0 6px 22px rgba(0,0,0,0.35);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Header */
        .top-cashmemo {
            text-align: center;
            font-size: 8pt;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #111;
            margin-bottom: 2px;
        }
        .pad-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 6px;
        }
        .hdr-left {
            width: 31%;
            font-size: 7.8pt;
            line-height: 1.25;
        }
        .dealer-pill {
            display: inline-block;
            background: var(--brand-orange);
            color: #fff;
            font-size: 7pt;
            font-weight: 700;
            padding: 1.5px 6px;
            border-radius: 3px;
            margin-bottom: 2px;
        }
        .prop-line {
            font-size: 7.2pt;
            color: var(--brand-orange);
            font-weight: 700;
        }
        .prop-name {
            font-size: 9pt;
            font-weight: 800;
            color: var(--brand-orange);
            letter-spacing: 0.2px;
        }
        .phone-list {
            font-size: 8pt;
            font-weight: 700;
            color: #111;
            margin-top: 1px;
        }

        .hdr-center {
            width: 44%;
            text-align: center;
            position: relative;
            padding-top: 2px;
        }
        .kbc-ring-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 2px;
        }
        .kbc-title {
            font-size: 13.5pt;
            font-weight: 800;
            color: #222;
            letter-spacing: 0.3px;
            line-height: 1.1;
            text-transform: uppercase;
            position: relative;
            z-index: 2;
        }
        .kbc-title span {
            color: var(--brand-orange);
        }

        .hdr-right {
            width: 25%;
            text-align: right;
            font-size: 8pt;
            line-height: 1.3;
        }
        .talha-name {
            font-size: 8.5pt;
            font-weight: 800;
            color: var(--brand-orange);
        }
        .talha-phone {
            font-size: 8pt;
            font-weight: 700;
            color: #111;
        }

        /* Address Bar */
        .address-bar {
            background: var(--brand-dark);
            color: #fff;
            padding: 3px 10px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 7.8pt;
            font-weight: 600;
            margin: 4px 0 6px;
            border-left: 5px solid var(--brand-orange);
            border-right: 5px solid var(--brand-orange);
        }
        .address-bar .urdu-addr {
            font-family: 'Noto Nastaliq Urdu', 'Tahoma', sans-serif;
            font-size: 8pt;
            line-height: 1.4;
        }

        /* Invoice Meta Lines */
        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 5px;
            font-size: 9pt;
            font-weight: 700;
        }
        .meta-field {
            display: flex;
            align-items: baseline;
            gap: 5px;
        }
        .meta-line {
            border-bottom: 1px solid #222;
            padding: 0 8px 1px;
            min-width: 30mm;
            font-weight: 700;
            color: #000;
        }
        .ms-row {
            display: flex;
            align-items: baseline;
            gap: 6px;
            font-size: 9pt;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .ms-line {
            flex: 1;
            border-bottom: 1px solid #222;
            padding: 0 6px 1px;
            font-weight: 700;
            color: #000;
        }

        /* Main Table Box */
        .bill-box {
            border: 1.5px solid #222;
            border-radius: 6px;
            overflow: hidden;
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .bill-watermark {
            position: absolute;
            left: 50%;
            top: 46%;
            transform: translate(-50%, -50%);
            width: 55%;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
        }

        table.bill-table {
            width: 100%;
            border-collapse: collapse;
            flex: 1;
            position: relative;
            z-index: 1;
        }
        table.bill-table thead th {
            background: var(--brand-orange);
            color: #fff;
            font-size: 9pt;
            font-weight: 700;
            padding: 4px 6px;
            border-right: 1.5px solid #fff;
            text-align: center;
        }
        table.bill-table thead th:last-child {
            border-right: none;
        }
        table.bill-table tbody td {
            padding: 4px 6px;
            border-right: 1.5px solid #222;
            vertical-align: top;
            font-size: 8.8pt;
            font-weight: 600;
        }
        table.bill-table tbody td:last-child {
            border-right: none;
        }
        table.bill-table tbody tr.item-row td {
            border-bottom: 1px dashed #cbd5e1;
        }
        table.bill-table tbody tr.spacer-row td {
            height: 100%;
            border-bottom: none;
        }
        .c { text-align: center !important; }
        .r { text-align: right !important; }

        /* Warranty / Claim Strip + Totals at Bottom of Table */
        .bill-bottom-grid {
            display: flex;
            border-top: 1.5px solid #222;
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.92);
        }
        .bill-warranty-notes {
            flex: 1;
            padding: 5px 8px;
            border-right: 1.5px solid #222;
            direction: rtl;
            text-align: right;
            font-family: 'Noto Nastaliq Urdu', 'Tahoma', sans-serif;
            font-size: 7.5pt;
            line-height: 1.7;
            color: #111;
        }
        .claim-highlight {
            color: var(--brand-orange);
            font-weight: 800;
            font-family: 'Poppins', sans-serif;
            font-size: 9.5pt;
        }
        .bill-totals-box {
            width: 44mm;
            display: flex;
            flex-direction: column;
        }
        .tot-line {
            display: flex;
            border-bottom: 1.5px solid #222;
            font-size: 9pt;
            font-weight: 800;
        }
        .tot-line:last-child {
            border-bottom: none;
        }
        .tot-lbl {
            width: 17mm;
            padding: 4px 5px;
            border-right: 1.5px solid #222;
            background: #f8fafc;
        }
        .tot-val {
            flex: 1;
            padding: 4px 6px;
            text-align: right;
        }

        /* Bottom Urdu Disclaimer Box + Signature */
        .pad-footer {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            margin-top: 6px;
        }
        .urdu-box {
            flex: 1;
            border: 1.5px solid var(--brand-orange);
            border-radius: 6px;
            padding: 4px 8px;
            direction: rtl;
            text-align: right;
            font-family: 'Noto Nastaliq Urdu', 'Tahoma', sans-serif;
            font-size: 7pt;
            line-height: 1.65;
            color: #222;
        }
        .sig-area {
            width: 30mm;
            text-align: center;
            font-size: 9pt;
            font-weight: 700;
            padding-top: 18px;
            border-top: 1px solid #222;
        }

        @media print {
            body { background: #fff; }
            .no-print-toolbar { display: none !important; }
            .invoice-sheet {
                width: 100%;
                min-height: 196mm;
                margin: 0;
                padding: 2mm 3mm;
                box-shadow: none;
            }
        }
    </style>
</head>
<body onload="initPrint()">

    <div class="no-print-toolbar">
        <div class="toolbar-info">
            <i class="fa fa-file-text-o"></i> Sale Invoice #{{ $sale->invoice_no }} &bull; A5 Bill / Cashmemo
            <span id="qzPrintBadge" class="badge" style="background:#495057; font-size:11px; padding:3px 8px; border-radius:4px; margin-left:8px; font-weight:normal;">
                <i class="fa fa-circle-o-notch fa-spin"></i> Checking Printer...
            </span>
        </div>
        <div class="toolbar-actions">
            <button class="btn-toolbar btn-print" onclick="triggerInvoicePrint()">
                <i class="fa fa-print"></i> Print Invoice
            </button>
            <button class="btn-toolbar" id="btnExportPDF" onclick="exportInvoiceToPDF()" style="background: #c2185b; color: #fff;">
                <i class="fa fa-file-pdf-o"></i> Export PDF
            </button>
            <a href="{{ route('sale.dc', $sale->id) }}" class="btn-toolbar btn-dc">
                <i class="fa fa-truck"></i> Delivery Challan
            </a>
            <button class="btn-toolbar btn-close-tb" onclick="window.close()">
                <i class="fa fa-times"></i> Close
            </button>
        </div>
    </div>

@php
    use App\Models\Account;
    use App\Models\ScrapEntry;

    $pType = strtolower($sale->partyType ?? ($sale->party_type ?? 'customer'));
    if ($pType === 'cash') {
        $partyName = $sale->walkin_name ? 'Cash - ' . $sale->walkin_name : 'Cash Sale';
        $partyPhone = trim($sale->walkin_phone ?? ($sale->tel ?? ''));
        $partyAddress = '';
    } else {
        $partyName = $pType === 'vendor'
            ? ($sale->vendor->name ?? 'N/A')
            : ($sale->customer->customer_name ?? 'Walk-in Customer');
        $partyPhone = trim($sale->tel ?? ($sale->customer->mobile ?? ''));
        $partyAddress = trim($sale->address ?? ($sale->customer->address ?? ''));
    }

    $entryDate = $sale->entry_date
        ? \Carbon\Carbon::parse($sale->entry_date)
        : ($sale->created_at ?? now());
    $saleDate = $entryDate->format('d-M-Y');

    if (!empty($sale->manual_invoice)) {
        $invDisplay = $sale->manual_invoice;
    } else {
        $invNo = trim((string)$sale->invoice_no);
        $invDisplay = str_starts_with(strtoupper($invNo), 'KBC-') ? $invNo : ('KBC-' . $invNo);
    }

    $sumItemsAmount = (float)$sale->items->sum('amount');
    $amountTotal = ((float)$sale->sub_total2 > 0) ? (float)$sale->sub_total2 : $sumItemsAmount;
    $prevBal = (float)($sale->previous_balance ?? 0);
    $orderDisc = (float)($sale->discount_amount ?? 0);
    $invoiceTotal = $amountTotal + $prevBal - $orderDisc;

    // Receipts / Advance
    $amts = json_decode($sale->receipt_amounts_json ?? '[]', true) ?: [];
    $receiptTotal = array_sum(array_map('floatval', $amts));
    if ($receiptTotal <= 0 && !empty($sale->receipt1) && (float)$sale->receipt1 > 0) {
        $receiptTotal = (float)$sale->receipt1;
    }

    // Linked Scrap Trade-In
    $scrapEntry = ScrapEntry::with('items')->where('sale_id', $sale->id)->first();
    $scrapAmt = $scrapEntry ? (float)$scrapEntry->total_amount : 0;

    $advTotal = $receiptTotal;
    $amountPayable = $invoiceTotal - $advTotal;
@endphp

<div class="invoice-sheet">
    <div>
        <div class="top-cashmemo">BILL / CASHMEMO</div>

        <!-- Pad Header -->
        <div class="pad-header">
            <div class="hdr-left">
                <div class="dealer-pill">Main Dealer Jamshoro</div>
                <div class="prop-line">Prop: <span class="prop-name">KHALIL SHAIKH</span></div>
                <div class="phone-list">
                    0300-9374885<br>
                    0332-3652016
                </div>
            </div>

            <div class="hdr-center">
                <div class="kbc-ring-wrap">
                    <div class="kbc-title">
                        KOHISTAN <span>⚡</span> BATTERY<br>
                        <span>CENTRE</span>
                    </div>
                </div>
            </div>

            <div class="hdr-right">
                <div class="talha-name">TALHA AHMED</div>
                <div class="talha-phone">0336-3924505</div>
            </div>
        </div>

        <!-- Address Bar -->
        <div class="address-bar">
            <span>Main Chowk Kotri, Jamshoro.</span>
            <span class="urdu-addr">مین چوک کوٹڑی جامشورو</span>
        </div>

        <!-- Invoice No & Date -->
        <div class="meta-row">
            <div class="meta-field">
                <span>No.</span>
                <span class="meta-line">{{ $invDisplay }}</span>
            </div>
            <div class="meta-field">
                <span>Date</span>
                <span class="meta-line">{{ $saleDate }}</span>
            </div>
        </div>

        <!-- M/s Customer -->
        <div class="ms-row">
            <span>M/s.</span>
            <span class="ms-line">
                {{ $partyName }}
                @if($partyPhone) ({{ $partyPhone }}) @endif
                @if($partyAddress) — {{ $partyAddress }} @endif
            </span>
        </div>
    </div>

    <!-- Main Bill Table Box -->
    <div class="bill-box">
        <img class="bill-watermark" src="{{ asset('kbc-watermark.png') }}" alt="">

        <table class="bill-table">
            <thead>
                <tr>
                    <th style="width: 10%;">Qty.</th>
                    <th style="width: 46%;">PARTICULARS</th>
                    <th style="width: 14%;">Rate</th>
                    <th style="width: 12%;">Disc.</th>
                    <th style="width: 18%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                @php
                    $rate = $item->sales_rate > 0
                        ? $item->sales_rate
                        : ($item->sales_qty > 0 ? ($item->amount / $item->sales_qty) : $item->sales_price);
                    $itemDiscAmt = (float)($item->discount_amount ?? 0);
                    $itemDiscPct = (float)($item->discount_percent ?? 0);
                    $productName = $item->product->name ?? 'Product #' . $item->product_id;
                    $brandName = $item->product->brandRelation->name ?? '';
                    if ($brandName && str_starts_with(strtolower($productName), strtolower($brandName))) {
                        $productName = trim(substr($productName, strlen($brandName)));
                    }
                @endphp
                <tr class="item-row">
                    <td class="c">{{ number_format($item->sales_qty, 0) }}</td>
                    <td>{{ trim($brandName . ' ' . $productName) }}</td>
                    <td class="r">{{ number_format($rate, 0) }}</td>
                    <td class="r">
                        @if($itemDiscAmt > 0)
                            {{ number_format($itemDiscAmt, 0) }}
                        @elseif($itemDiscPct > 0)
                            {{ rtrim(rtrim(number_format($itemDiscPct, 2), '0'), '.') }}%
                        @else
                            -
                        @endif
                    </td>
                    <td class="r">{{ number_format($item->amount, 0) }}</td>
                </tr>
                @endforeach

                @if($scrapEntry && $scrapEntry->items->count())
                    @foreach($scrapEntry->items as $sit)
                    <tr class="item-row" style="color: #b45309;">
                        <td class="c">-</td>
                        <td>Scrap Trade-In: {{ $sit->battery_name }} ({{ rtrim(rtrim($sit->weight_kg, '0'), '.') }} KG @ {{ number_format($sit->rate, 0) }})</td>
                        <td class="r">{{ number_format($sit->rate, 0) }}</td>
                        <td class="r">-</td>
                        <td class="r">({{ number_format($sit->amount, 0) }})</td>
                    </tr>
                    @endforeach
                @endif

                <tr class="spacer-row">
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            </tbody>
        </table>

        <!-- Warranty Notes + Totals Box -->
        <div class="bill-bottom-grid">
            <div class="bill-warranty-notes">
                <div>بیٹری کوڈ نمبر: ............................ <span class="claim-highlight">6 ماہ</span></div>
                <div>گارنٹی کی مدت: ............................ کارڈ کے مطابق گارنٹی کارڈ ضرور پڑھیں۔</div>
                <div style="display:flex; justify-content:space-between;">
                    <span>گارنٹی، گارنٹی کارڈ کی ہدایت کے مطابق ہوگی۔</span>
                    <span style="font-weight:700;">کلیم چارجز 10% ہونگے۔</span>
                </div>
            </div>
            <div class="bill-totals-box">
                <div class="tot-line">
                    <div class="tot-lbl">Sub Tot</div>
                    <div class="tot-val">{{ number_format($amountTotal, 0) }}</div>
                </div>
                <div class="tot-line">
                    <div class="tot-lbl">Disc:</div>
                    <div class="tot-val" style="color:#b91c1c;">{{ $orderDisc > 0 ? '-' . number_format($orderDisc, 0) : '0' }}</div>
                </div>
                @if($prevBal != 0)
                <div class="tot-line">
                    <div class="tot-lbl">Prev Bal</div>
                    <div class="tot-val">{{ number_format($prevBal, 0) }}</div>
                </div>
                @endif
                <div class="tot-line">
                    <div class="tot-lbl">Total</div>
                    <div class="tot-val">{{ number_format($invoiceTotal, 0) }}</div>
                </div>
                <div class="tot-line">
                    <div class="tot-lbl">Adv:</div>
                    <div class="tot-val">{{ $advTotal > 0 ? number_format($advTotal, 0) : '-' }}</div>
                </div>
                <div class="tot-line">
                    <div class="tot-lbl">Bal:</div>
                    <div class="tot-val">{{ number_format($amountPayable, 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Urdu Disclaimer + Signature -->
    <div class="pad-footer">
        <div class="urdu-box">
            • پرانی بیٹری کی رقم بیٹری لے کر آنے پر رقم کم کی جائے گی۔<br>
            • نوٹ: بیٹری چارجنگ گارنٹی میں شامل نہیں ہے چارجنگ کی رقم ادا کرنا پڑے گی۔<br>
            • نوٹ: بیٹری اور چارجنگ اور پھولنے سلفیڈ اور ٹوٹنے کی کوئی گارنٹی نہیں ہے۔<br>
            • چارجنگ پر دی ہوئی بیٹری 10 دن کے اندر اُٹھا لیں ہماری کوئی ذمہ داری نہیں ہوگی۔ بیٹری پر نام ضرور لکھوائیں۔
        </div>
        <div class="sig-area">Signature</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.min.js"></script>
<script src="{{ asset('js/qz-print-service.js') }}"></script>
<script>
function initPrint() {
    if (typeof QzPrintService !== 'undefined') {
        QzPrintService.updateToolbarBadge('sale_invoice');
    }
    setTimeout(function() {
        triggerInvoicePrint();
    }, 400);
}
function triggerInvoicePrint() {
    if (typeof QzPrintService !== 'undefined') {
        QzPrintService.updateToolbarBadge('sale_invoice');
    }
    printWithQzOrBrowser('sale_invoice', '.invoice-sheet', function() { window.print(); });
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function exportInvoiceToPDF() {
    var element = document.querySelector(".invoice-sheet");
    if (!element) return;
    var opt = {
        margin:       [3, 4, 3, 4],
        filename:     "Sale_Invoice_{{ $sale->invoice_no }}.pdf",
        image:        { type: "jpeg", quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: "mm", format: "a5", orientation: "portrait" }
    };
    html2pdf().set(opt).from(element).save();
}
</script>
</body>
</html>
