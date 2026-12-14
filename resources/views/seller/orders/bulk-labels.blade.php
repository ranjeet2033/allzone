<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALLZONE Shipping Labels ({{ $orders->count() }})</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f1f5f9;
            color: #000;
        }
        .toolbar {
            max-width: 420px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .btn {
            background: #2874F0;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
        }
        .btn:hover { background: #1e60d5; }
        .label-card {
            width: 4in;
            min-height: 5.6in;
            margin: 0 auto 24px;
            background: #fff;
            border: 2px solid #000;
            page-break-inside: avoid;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .row {
            display: flex;
            border-bottom: 1.5px solid #000;
        }
        .col { padding: 8px 10px; }
        .border-r { border-right: 1.5px solid #000; }
        .muted {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #334155;
            letter-spacing: 0.4px;
        }
        .pay-badge {
            background: #000;
            color: #fff;
            font-size: 13px;
            font-weight: 900;
            padding: 5px 10px;
            text-align: center;
            letter-spacing: 0.6px;
        }
        .barcode-strip {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 2px;
            height: 36px;
            margin: 4px 0;
        }
        .bar { background: #000; height: 100%; }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        .items-table th, .items-table td {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 8px;
            text-align: left;
        }
        .items-table th {
            background: #f8fafc;
            font-size: 9.5px;
            text-transform: uppercase;
            font-weight: 700;
        }
        @media print {
            @page { size: 4in 6in; margin: 0.1in; }
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .label-card {
                width: 100%;
                min-height: auto;
                margin: 0;
                page-break-after: always;
            }
            .label-card:last-child { page-break-after: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div style="font-size: 13px;">
            <strong>{{ strtoupper(setting('name', 'ALLZONE')) }} Seller Hub</strong> &bull; {{ $orders->count() }} Label(s)
        </div>
        <button class="btn" onclick="window.print()">Print All Labels</button>
    </div>

    @forelse($orders as $fo)
        @php
            $pm = $fo->order?->payment_method;
            $pmLabel = $pm instanceof \BackedEnum ? (string) $pm->value : (string) ($pm ?? 'PREPAID');
            $isCod = strtolower($pmLabel) === 'cod';
            $isPaid = $fo->order?->payment_status === \App\Enums\PaymentStatus::PAID;
            $payBadgeText = $isCod ? 'COD' : ($isPaid ? 'PREPAID' : 'PAYMENT PENDING');
            $addr = $fo->order?->address_snapshot ?? [];
            $pincode = $addr['pincode'] ?? '000000';
            $awb = $fo->shipment?->awb ?? $fo->fulfilment_order_number;
            $courier = strtoupper($fo->shipment?->courier ?? setting('name', 'ALLZONE') . ' LOGISTICS');
            $bars = [3,1,2,1,4,1,2,2,1,3,1,1,2,3,1,2,1,4,2,1,2,3,1,2,1,1,3,2,1,2];
        @endphp
        <div class="label-card">
            <div>
                <!-- Carrier & Payment Mode -->
                <div class="row">
                    <div class="col border-r" style="flex: 1.4;">
                        <div style="font-size: 16px; font-weight: 900; letter-spacing: -0.4px;">
                            {{ strtoupper(setting('name', 'ALLZONE')) }} <span style="font-weight: 500; font-size: 12px;">Surface</span>
                        </div>
                        <div style="font-size: 10px; font-weight: 700; margin-top: 2px;">
                            {{ $courier }} &bull; {{ $fo->fulfilment_type === \App\Enums\FulfilmentType::PICKUP ? 'PICKUP' : 'STD' }}
                        </div>
                    </div>
                    <div class="col" style="flex: 1; display: flex; flex-direction: column; justify-content: center;">
                        <div class="pay-badge">{{ $payBadgeText }}</div>
                        @if($isCod)
                            <div style="font-size: 11px; font-weight: 900; text-align: center; margin-top: 3px;">
                                Collect ₹{{ number_format((float) $fo->total_amount, 2) }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Destination Pincode & Barcode -->
                <div class="row">
                    <div class="col border-r" style="width: 34%; text-align: center; display: flex; flex-direction: column; justify-content: center;">
                        <div class="muted">DEST PIN</div>
                        <div style="font-size: 19px; font-weight: 900; letter-spacing: 1px;">{{ $pincode }}</div>
                        <div style="font-size: 9px; font-weight: 700;">{{ strtoupper($addr['state'] ?? 'IN') }}</div>
                    </div>
                    <div class="col" style="width: 66%; text-align: center;">
                        <div class="muted" style="text-align: left;">TRACKING / AWB</div>
                        <div class="barcode-strip">
                            @foreach($bars as $w)
                                <div class="bar" style="width: {{ $w }}px;"></div>
                            @endforeach
                        </div>
                        <div style="font-family: monospace; font-size: 11px; font-weight: 800; letter-spacing: 1px;">{{ $awb }}</div>
                    </div>
                </div>

                <!-- Deliver To -->
                <div class="col" style="border-bottom: 1.5px solid #000;">
                    <div class="muted">DELIVER TO:</div>
                    <div style="font-size: 14px; font-weight: 900; margin-top: 3px;">{{ $addr['name'] ?? 'Customer' }}</div>
                    <div style="font-size: 11px; line-height: 1.4; margin-top: 2px;">
                        {{ $addr['line1'] ?? '' }}@if(!empty($addr['line2'])), {{ $addr['line2'] }}@endif<br>
                        {{ $addr['city'] ?? '' }}, {{ $addr['state'] ?? '' }} - <strong style="font-size: 12.5px;">{{ $pincode }}</strong>
                    </div>
                    <div style="font-size: 10.5px; font-weight: 700; margin-top: 4px;">
                        Mob: {{ mask_phone($addr['phone'] ?? null) }}
                    </div>
                </div>

                <!-- Sold By & Order Meta -->
                <div class="row">
                    <div class="col border-r" style="flex: 1.2;">
                        <div class="muted">SOLD BY / RETURN TO:</div>
                        <div style="font-size: 11.5px; font-weight: 800; margin-top: 2px;">
                            {{ $fo->store?->name ?? $seller->business_name ?? setting('name', 'ALLZONE') . ' Seller' }}
                        </div>
                        <div style="font-size: 9.5px; color: #334155; margin-top: 2px;">
                            @if($seller->gstin) GSTIN: {{ $seller->gstin }}<br> @endif
                            {{ $seller->business_address ?? setting('company_name', 'ALLZONE') }}
                        </div>
                    </div>
                    <div class="col" style="flex: 1; font-size: 10px; line-height: 1.5;">
                        <div class="muted">ORDER DETAILS:</div>
                        <strong>Order:</strong> #{{ $fo->order?->order_number }}<br>
                        <strong>Pkg:</strong> {{ $fo->fulfilment_order_number }}<br>
                        <strong>Date:</strong> {{ $fo->created_at->format('d M Y') }}
                    </div>
                </div>

                <!-- Items -->
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 28%;">SKU</th>
                            <th style="width: 56%;">Item Description</th>
                            <th style="width: 16%; text-align: center;">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fo->items as $item)
                            <tr>
                                <td style="font-family: monospace; font-size: 10px;">{{ $item->sku }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->title, 44) }}</td>
                                <td style="text-align: center; font-weight: 800;">{{ $item->qty }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="col" style="text-align: center; border-top: 1px solid #000; background: #f8fafc;">
                <div style="font-size: 9px; font-weight: 800;">HANDOVER TO {{ $courier }} &bull; HANDLE WITH CARE</div>
                <div style="font-family: monospace; font-size: 9.5px; margin-top: 2px;">
                    Ordered via {{ strtoupper(setting('name', 'ALLZONE')) }} &bull; *{{ $fo->fulfilment_order_number }}*
                </div>
            </div>
        </div>
    @empty
        <div class="label-card" style="padding: 24px; text-align: center;">No orders selected for label printing.</div>
    @endforelse
</body>
</html>
