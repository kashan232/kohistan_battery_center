@php
    $servicesByBattery = $charging->services->groupBy(function ($s) {
        return $s->battery_label ? strtolower(trim($s->battery_label)) : '__general__';
    });
    $usedKeys = [];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Thermal Receipt - {{ $charging->token_no }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@500;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page {
            size: 80mm auto;
            margin: 0mm !important;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background: #4a4d50;
            color: #000;
        }
        .no-print-toolbar {
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 16px;
            background: #182235;
            color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .btn-tb {
            padding: 6px 14px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-print { background: #10b981; color: #fff; }
        .btn-back  { background: #64748b; color: #fff; }

        /* 80mm Thermal Roll Container */
        .thermal-paper {
            width: 76mm;
            max-width: 100%;
            margin: 14px auto;
            background: #fff;
            padding: 3mm 3.5mm;
            box-shadow: 0 4px 16px rgba(0,0,0,0.35);
            color: #000;
            font-size: 11px;
            font-weight: 700;
        }
        .thermal-paper * {
            color: #000 !important;
        }

        .center { text-align: center; }
        .co-name {
            font-size: 14.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin: 3px 0 1px;
        }
        .co-sub {
            font-size: 9.5px;
            font-weight: 600;
            line-height: 1.3;
        }
        .doc-badge {
            display: inline-block;
            margin-top: 4px;
            border: 1.5px solid #000;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .token-box {
            margin: 5px auto 2px;
            display: inline-block;
            background: #000;
            color: #fff !important;
            padding: 3px 12px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1px;
            border-radius: 3px;
        }

        .hr-solid { border-top: 1.5px solid #000; margin: 5px 0; }
        .hr-dash  { border-top: 1px dashed #000; margin: 5px 0; }

        table.meta-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }
        table.meta-tbl td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .r { text-align: right !important; }
        .c { text-align: center !important; }

        table.inv-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            margin-top: 3px;
        }
        table.inv-table thead th {
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 3px 2px;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }
        table.inv-table tbody td {
            padding: 3px 2px;
            border-bottom: 1px dotted #000;
            vertical-align: top;
        }
        table.inv-table tr.bat-row td {
            font-weight: 800;
            padding-top: 4px;
        }
        table.inv-table tr.srv-row td {
            font-size: 9.8px;
            font-weight: 700;
        }
        table.inv-table tr.srv-row td.desc-cell {
            padding-left: 8px;
        }
        .sub-note {
            font-size: 9px;
            font-weight: 600;
            margin-top: 1px;
        }

        table.tot-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-top: 4px;
        }
        table.tot-tbl td {
            padding: 2px 0;
        }
        table.tot-tbl tr.net-row td {
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 4px 0;
            font-size: 13px;
            font-weight: 800;
        }
        table.tot-tbl tr.bal-row td {
            padding-top: 3px;
            font-size: 12px;
            font-weight: 800;
        }

        .footer-note {
            text-align: center;
            font-size: 9.5px;
            font-weight: 700;
            line-height: 1.35;
            margin-top: 4px;
        }

        .thermal-back {
            direction: rtl;
            text-align: right;
            font-family: 'Noto Sans Arabic', 'Tahoma', Arial, sans-serif !important;
            line-height: 1.65;
        }
        .terms-title {
            text-align: center;
            font-size: 13px;
            font-weight: 800;
            border-bottom: 1.5px solid #000;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .terms-list {
            margin: 0;
            padding-right: 16px;
            padding-left: 0;
            font-size: 10px;
            font-weight: 700;
        }
        .terms-list li {
            margin-bottom: 4px;
        }
        .terms-footer {
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            border-top: 1.5px dashed #000;
            margin-top: 8px;
            padding-top: 6px;
        }

        @media print {
            body {
                background: #fff;
                margin: 0;
                padding: 0;
            }
            .no-print-toolbar { display: none !important; }
            .thermal-paper {
                width: 76mm;
                margin: 0;
                padding: 2mm 2.5mm;
                box-shadow: none;
            }
            .page-break-back {
                page-break-before: always;
                break-before: page;
            }
        }
    </style>
</head>
<body>
    <div class="no-print-toolbar">
        <span><strong>80mm Thermal Slip</strong> — {{ $charging->token_no }}</span>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('battery-charging.index') }}" class="btn-tb btn-back">Back</a>
            <button type="button" class="btn-tb btn-print" onclick="window.print()">Print Thermal</button>
        </div>
    </div>

    <div class="thermal-paper">
        <!-- Header -->
        <div class="center">
            <div class="co-name">Kohistan Battery Center</div>
            <div class="co-sub">
                Shop #2, United Hotel, Qazi Qayoom Rd, Hyd<br>
                Mob: 0312-0252899 | Tel: 022-2780942
            </div>
            <div class="doc-badge">Battery Charging DC / Slip</div>
            <div><span class="token-box">{{ $charging->token_no }}</span></div>
        </div>

        <div class="hr-solid"></div>

        <!-- Customer & Job Meta -->
        <table class="meta-tbl">
            <tr>
                <td>Date:</td>
                <td class="r">{{ $charging->received_at ? $charging->received_at->format('d-M-y h:i A') : now()->format('d-M-y h:i A') }}</td>
            </tr>
            <tr>
                <td>Customer:</td>
                <td class="r">{{ $charging->customer_name }}</td>
            </tr>
            @if($charging->customer_phone)
            <tr>
                <td>Phone:</td>
                <td class="r">{{ $charging->customer_phone }}</td>
            </tr>
            @endif
            <tr>
                <td>Batteries:</td>
                <td class="r">{{ $charging->qty }} {{ $charging->qty == 1 ? 'Battery' : 'Batteries' }} | {{ strtoupper(str_replace('_', ' ', $charging->status)) }}</td>
            </tr>
        </table>

        <!-- Itemized Batteries + Per-Battery Services -->
        <table class="inv-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="c" style="width:24px;">Qty</th>
                    <th class="r" style="width:36px;">Rate</th>
                    <th class="r" style="width:42px;">Amt</th>
                </tr>
            </thead>
            <tbody>
                @php $sr = 1; @endphp
                @if($charging->batteries->count())
                    @foreach($charging->batteries as $bat)
                        @php
                            $bKey = strtolower(trim($bat->battery_name));
                            $batServices = $servicesByBattery->get($bKey, collect());
                            $usedKeys[] = $bKey;
                        @endphp
                        <tr class="bat-row">
                            <td>
                                {{ $sr++ }}. {{ $bat->battery_name }}
                                @if($bat->serial_no || $bat->condition_notes)
                                    <div class="sub-note">
                                        {{ trim(($bat->serial_no ? '['.$bat->serial_no.'] ' : '') . ($bat->condition_notes ?? '')) }}
                                    </div>
                                @endif
                            </td>
                            <td class="c">{{ $bat->qty }}</td>
                            <td class="r">{{ number_format($bat->rate, 0) }}</td>
                            <td class="r">{{ number_format($bat->amount, 0) }}</td>
                        </tr>
                        @foreach($batServices as $srv)
                            <tr class="srv-row">
                                <td class="desc-cell">↳ {{ $srv->service_name }} ({{ $bat->battery_name }})</td>
                                <td class="c">{{ rtrim(rtrim($srv->qty, '0'), '.') }}</td>
                                <td class="r">{{ number_format($srv->rate, 0) }}</td>
                                <td class="r">{{ number_format($srv->amount, 0) }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                @else
                    <tr class="bat-row">
                        <td>1. {{ $charging->battery_name }}</td>
                        <td class="c">{{ $charging->qty }}</td>
                        <td class="r">{{ number_format($charging->qty > 0 ? $charging->charging_fee / $charging->qty : $charging->charging_fee, 0) }}</td>
                        <td class="r">{{ number_format($charging->charging_fee, 0) }}</td>
                    </tr>
                @endif

                @foreach($charging->services as $srv)
                    @php $sKey = $srv->battery_label ? strtolower(trim($srv->battery_label)) : '__general__'; @endphp
                    @if(!in_array($sKey, $usedKeys, true))
                        <tr class="srv-row">
                            <td class="desc-cell">• {{ $srv->service_name }} @if($srv->battery_label)({{ $srv->battery_label }})@endif</td>
                            <td class="c">{{ rtrim(rtrim($srv->qty, '0'), '.') }}</td>
                            <td class="r">{{ number_format($srv->rate, 0) }}</td>
                            <td class="r">{{ number_format($srv->amount, 0) }}</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <table class="tot-tbl">
            <tr>
                <td>Charging Charges:</td>
                <td class="r">Rs. {{ number_format($charging->charging_fee, 0) }}</td>
            </tr>
            <tr>
                <td>Extra Services:</td>
                <td class="r">Rs. {{ number_format($charging->services_total, 0) }}</td>
            </tr>
            @if($charging->discount > 0)
            <tr>
                <td>Discount:</td>
                <td class="r">-Rs. {{ number_format($charging->discount, 0) }}</td>
            </tr>
            @endif
            <tr class="net-row">
                <td>NET TOTAL:</td>
                <td class="r">Rs. {{ number_format($charging->net_total, 0) }}</td>
            </tr>
            <tr>
                <td>Paid Amount:</td>
                <td class="r">Rs. {{ number_format($charging->paid_amount, 0) }}</td>
            </tr>
            <tr class="bal-row">
                <td>BALANCE DUE:</td>
                <td class="r">Rs. {{ number_format($charging->balance_amount, 0) }}</td>
            </tr>
        </table>

        @if($charging->remarks)
            <div class="hr-dash"></div>
            <div style="font-size:9.5px;">Note: {{ $charging->remarks }}</div>
        @endif

        <div class="hr-dash"></div>
        <div class="footer-note">
            Bring this DC / Token slip on battery pickup.<br>
            Once DELIVERED, this DC cannot be claimed again.<br>
            Thank you! — Kohistan Battery Center
        </div>
        <div class="hr-dash"></div>
        <div class="center" style="font-size: 8.5px; font-weight: 700; line-height: 1.35;">
            Develop By: ProWave Software Solutions<br>
            +92 317 3836 223 | +92 317 3859 647
        </div>
    </div>

    <!-- Back Side / Page 2: Sindhi Terms & Conditions -->
    <div class="thermal-paper thermal-back page-break-back" dir="rtl">
        <div class="terms-title">بيٽري چارجنگ جون شرطون ۽ ضابطا</div>
        <ol class="terms-list">
            <li>بيٽري چارجنگ سروس بابت ڪنهن به شڪايت يا دعويٰ لاءِ صرف 2 ڏينهن جي مهلت هوندي.</li>
            <li>بجلي بند ٿيڻ يا لوڊشيڊنگ جي صورت ۾ بيٽري چارج ٿيڻ ۾ دير ٿي سگهي ٿي، جنهن جي ذميواري ڪوھستان بيٽري سينٽر تي نه هوندي.</li>
            <li>بيٽري جي چارجنگ ۽ ڪارڪردگي ان جي موجوده حالت ۽ صحت تي منحصر هوندي.</li>
            <li>چارجنگ کان پوءِ بيٽري جي ڪارڪردگي جي مڪمل ضمانت نه ڏني ويندي.</li>
            <li>بيٽري واپس وٺڻ وقت رهيل رقم ادا ڪرڻ لازمي آهي.</li>
            <li>بيٽري وصول ڪرڻ وقت گراهڪ لاءِ اصل رسيد دڪان تي واپس جمع ڪرائڻ لازمي آهي.</li>
            <li>گراهڪن کي گذارش آهي ته چارجنگ مڪمل ٿيڻ کان پوءِ پنهنجي بيٽري وقت سر وصول ڪن.</li>
        </ol>
        <div class="terms-footer">
            ڪوھستان بيٽري سينٽر<br>
            ڪوٽڙي مين چوڪ
        </div>
    </div>
</body>
</html>
