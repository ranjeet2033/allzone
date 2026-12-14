<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shipping Label - {{ $fo->fulfilment_order_number }}</title>
    <style>
        @page {
            margin: 8px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9.5px;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .label-box {
            border: 2px solid #000;
            width: 100%;
            box-sizing: border-box;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .border-b {
            border-bottom: 1.5px solid #000;
        }
        .border-r {
            border-right: 1.5px solid #000;
        }
        .pad {
            padding: 6px 8px;
        }
        .muted {
            font-size: 7.5px;
            text-transform: uppercase;
            color: #333;
            font-weight: bold;
            letter-spacing: 0.3px;
        }
        .pay-badge {
            background: #000;
            color: #fff;
            font-size: 11px;
            font-weight: 900;
            padding: 4px 8px;
            text-align: center;
            letter-spacing: 0.5px;
        }
        .route-code {
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 1px;
        }
        .barcode-wrap {
            text-align: center;
            padding: 5px 8px;
        }
        .barcode-bars {
            font-family: 'Courier New', monospace;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 20px;
            margin: 2px 0;
        }
        .barcode-text {
            font-family: 'Courier New', monospace;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }
        .items-table th, .items-table td {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 3.5px 5px;
            font-size: 8.5px;
            text-align: left;
        }
        .items-table th {
            background: #f1f5f9;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7.5px;
        }
    </style>
</head>
<body>
@php
    $pmVal = $fo->order?->payment_method;
    $pmStr = $pmVal instanceof \BackedEnum ? (string) $pmVal->value : (string) ($pmVal ?? 'ONLINE');
    $isCod = strtolower($pmStr) === 'cod';
    $isPaid = $fo->order?->payment_status === \App\Enums\PaymentStatus::PAID;
    $payBadgeText = $isCod ? 'COD' : ($isPaid ? 'PREPAID' : 'PAYMENT PENDING');
    $addr = $fo->order?->address_snapshot ?? [];
    $pincode = $addr['pincode'] ?? '000000';
    $awb = $fo->shipment?->awb ?? $fo->fulfilment_order_number;
    $courier = strtoupper($fo->shipment?->courier ?? setting('name', 'ALLZONE') . ' LOGISTICS');
    $fo->loadMissing('items');
@endphp

<div class="label-box">
    <!-- Top Carrier & Payment Mode Header -->
    <table class="border-b">
        <tr>
            <td class="pad border-r" width="60%">
                <div style="font-size: 13px; font-weight: 900; letter-spacing: -0.3px;">
                    {{ strtoupper(setting('name', 'ALLZONE')) }} <span style="font-weight: 400; font-size: 10px;">Surface</span>
                </div>
                <div style="font-size: 8px; font-weight: bold; margin-top: 2px;">
                    {{ $courier }} &bull; {{ $fo->fulfilment_type === \App\Enums\FulfilmentType::PICKUP ? 'PICKUP' : 'STD' }}
                </div>
            </td>
            <td class="pad" width="40%" style="text-align: right; vertical-align: middle;">
                <div class="pay-badge">
                    {{ $payBadgeText }}
                </div>
                @if($isCod)
                    <div style="font-size: 10px; font-weight: 900; margin-top: 3px; text-align: center;">
                        Collect ₹{{ number_format((float) $fo->total_amount, 2) }}
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <!-- Routing Pincode & Tracking Barcode -->
    <table class="border-b">
        <tr>
            <td class="pad border-r" width="32%" style="vertical-align: middle; text-align: center;">
                <div class="muted">DEST PIN</div>
                <div class="route-code">{{ $pincode }}</div>
                <div style="font-size: 7.5px; font-weight: bold;">{{ strtoupper($addr['state'] ?? 'IN') }}</div>
            </td>
            <td class="barcode-wrap" width="68%">
                <div class="muted" style="text-align: left;">TRACKING / AWB</div>
                <div class="barcode-bars">|||| ||| || |||| ||| |||| ||| ||</div>
                <div class="barcode-text">{{ $awb }}</div>
            </td>
        </tr>
    </table>

    <!-- Deliver To (Customer Address) -->
    <div class="pad border-b">
        <div class="muted">DELIVER TO:</div>
        <div style="font-size: 11.5px; font-weight: 900; margin-top: 2px;">
            {{ $addr['name'] ?? 'Customer' }}
        </div>
        <div style="font-size: 9px; line-height: 1.35; margin-top: 2px;">
            {{ $addr['line1'] ?? '' }}@if(!empty($addr['line2'])), {{ $addr['line2'] }}@endif<br>
            {{ $addr['city'] ?? '' }}, {{ $addr['state'] ?? '' }} - <strong style="font-size: 10.5px;">{{ $pincode }}</strong>
        </div>
        <div style="font-size: 8.5px; font-weight: bold; margin-top: 3px;">
            Mob: {{ mask_phone($addr['phone'] ?? null) }}
        </div>
    </div>

    <!-- Sold By & Order Meta -->
    <table class="border-b">
        <tr>
            <td class="pad border-r" width="55%" style="vertical-align: top;">
                <div class="muted">SOLD BY / RETURN ADDRESS:</div>
                <div style="font-size: 9.5px; font-weight: bold; margin-top: 2px;">
                    {{ $fo->store?->name ?? $fo->seller?->business_name ?? setting('name', 'ALLZONE') . ' Seller' }}
                </div>
                <div style="font-size: 8px; color: #333; margin-top: 1px;">
                    @if($fo->seller?->gstin)
                        GSTIN: {{ $fo->seller->gstin }}<br>
                    @endif
                    {{ $fo->seller?->business_address ?? setting('company_name', 'ALLZONE') }}
                </div>
            </td>
            <td class="pad" width="45%" style="vertical-align: top;">
                <div class="muted">ORDER DETAILS:</div>
                <div style="font-size: 8px; margin-top: 2px; line-height: 1.4;">
                    <strong>Order:</strong> #{{ $fo->order?->order_number }}<br>
                    <strong>Pkg:</strong> {{ $fo->fulfilment_order_number }}<br>
                    <strong>Date:</strong> {{ $fo->created_at->format('d M Y') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- SKU / Product Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="26%">SKU</th>
                <th width="56%">Description</th>
                <th width="18%" style="text-align: center;">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fo->items as $item)
                <tr>
                    <td style="font-family: monospace; font-size: 8px;">{{ $item->sku }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->title, 42) }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $item->qty }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer Note & Order Barcode -->
    <div class="pad" style="text-align: center;">
        <div style="font-size: 7.5px; font-weight: bold;">
            HANDOVER TO {{ $courier }} &bull; HANDLE WITH CARE
        </div>
        <div style="font-family: monospace; font-size: 8px; margin-top: 2px; color: #333;">
            Ordered via {{ strtoupper(setting('name', 'ALLZONE')) }} &bull; *{{ $fo->fulfilment_order_number }}*
        </div>
    </div>
</div>

</body>
</html>
