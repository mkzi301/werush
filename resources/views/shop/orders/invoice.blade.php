<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->invoice_number ?? $order->order_number }} — WeRush</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600&family=Montserrat:wght@300;400;500;600;750&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --color-gold-400: #e5b83b;
            --color-gold-500: #d4a017;
            --color-gold-600: #b08210;
            --color-obsidian-900: #111112;
            --color-obsidian-950: #0b0b0c;
            --color-border: rgba(212, 160, 23, 0.15);
        }

        body {
            background-color: var(--color-obsidian-950);
            color: #e4e4e7;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 40px;
            font-size: 13px;
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid var(--color-border);
            background-color: var(--color-obsidian-900);
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid var(--color-border);
            padding-bottom: 30px;
            margin-bottom: 40px;
        }

        .logo-area {
            text-align: left;
        }

        .logo-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 300;
            letter-spacing: 0.2em;
            color: var(--color-gold-500);
            text-transform: uppercase;
            margin: 0;
            line-height: 1.1;
        }

        .logo-subtitle {
            font-size: 9px;
            font-weight: 400;
            letter-spacing: 0.35em;
            color: #a3a3a6;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .invoice-title-area {
            text-align: right;
        }

        .invoice-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 300;
            letter-spacing: 0.15em;
            color: #fff;
            text-transform: uppercase;
            margin: 0;
        }

        .invoice-meta {
            margin-top: 10px;
            font-size: 11px;
            color: #a3a3a6;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            line-height: 1.8;
        }

        .invoice-meta strong {
            color: var(--color-gold-400);
        }

        .address-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .address-col h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            font-weight: 400;
            letter-spacing: 0.1em;
            color: var(--color-gold-500);
            text-transform: uppercase;
            border-bottom: 1px solid rgba(212, 160, 23, 0.1);
            padding-bottom: 8px;
            margin-top: 0;
            margin-bottom: 15px;
        }

        .address-details {
            font-weight: 300;
            color: #a3a3a6;
        }

        .address-details strong {
            color: #fff;
            font-weight: 500;
        }

        .table-area {
            margin-bottom: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--color-gold-500);
            border-bottom: 1px solid var(--color-border);
            padding: 12px 8px;
        }

        td {
            padding: 15px 8px;
            border-bottom: 1px solid rgba(212, 160, 23, 0.08);
            font-weight: 300;
        }

        .item-name {
            font-weight: 500;
            color: #fff;
            text-transform: uppercase;
        }

        .item-variant {
            font-size: 11px;
            color: var(--color-gold-400);
            margin-top: 3px;
        }

        .text-right {
            text-align: right;
        }

        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }

        .totals-table {
            width: 300px;
        }

        .totals-table td {
            padding: 8px;
            border-bottom: none;
        }

        .totals-table tr.grand-total td {
            border-top: 1px solid var(--color-border);
            font-weight: 600;
            color: var(--color-gold-500);
            font-size: 15px;
            padding-top: 12px;
        }

        .footer-note {
            text-align: center;
            border-top: 1px solid rgba(212, 160, 23, 0.1);
            padding-top: 30px;
            color: #71717a;
            font-size: 11px;
            font-weight: 300;
        }

        .action-bar {
            max-width: 800px;
            margin: 20px auto 0;
            display: flex;
            justify-content: space-between;
        }

        .btn {
            background-color: var(--color-gold-500);
            color: #0b0b0c;
            border: none;
            padding: 12px 24px;
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn:hover {
            background-color: var(--color-gold-400);
        }

        .btn-outline {
            background-color: transparent;
            color: var(--color-gold-500);
            border: 1px solid var(--color-gold-500);
        }

        .btn-outline:hover {
            background-color: rgba(212, 160, 23, 0.1);
            color: #fff;
        }

        @media print {
            body {
                background-color: #fff;
                color: #000;
                padding: 0;
            }

            .container {
                border: none;
                box-shadow: none;
                background-color: #fff;
                padding: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }

            .logo-title, .invoice-title, th, .totals-table tr.grand-total td, .address-col h3 {
                color: #000 !important;
            }

            .logo-subtitle, .invoice-meta, .address-details, td, .item-name {
                color: #333 !important;
            }

            .item-variant {
                color: #555 !important;
            }

            tr, td, th {
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 640px) {
            body {
                padding: 15px;
                font-size: 12px;
            }

            .container {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
                padding-bottom: 20px;
                margin-bottom: 25px;
            }

            .invoice-title-area {
                text-align: left;
            }

            .address-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-bottom: 25px;
            }

            .table-area {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin-bottom: 25px;
            }

            table {
                min-width: 600px;
            }

            .totals-section {
                justify-content: flex-end;
                margin-bottom: 25px;
            }

            .totals-table {
                width: 100%;
            }

            .action-bar {
                flex-direction: column;
                gap: 10px;
                padding: 0 15px;
            }

            .btn {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        {{-- Invoice Header --}}
        <div class="header">
            <div class="logo-area">
                <h1 class="logo-title">WeRush</h1>
                <div class="logo-subtitle">Luxury Fragrance House</div>
            </div>
            <div class="invoice-title-area">
                <h2 class="invoice-title">Tax Invoice</h2>
                <div class="invoice-meta">
                    <div>Invoice No: <strong>{{ $order->invoice_number ?? 'N/A (Unpaid)' }}</strong></div>
                    <div>Order Ref: <strong>{{ $order->order_number }}</strong></div>
                    <div>Date: <strong>{{ $order->created_at->format('d M Y') }}</strong></div>
                    <div>Status: <strong>{{ $order->status->label() }}</strong></div>
                </div>
            </div>
        </div>

        {{-- Addresses --}}
        <div class="address-grid">
            <div class="address-col">
                <h3>Sold By</h3>
                <div class="address-details">
                    <strong>WeRush Luxury House</strong><br>
                    100 Pall Mall, St. James's<br>
                    London, SW1Y 5NQ<br>
                    United Kingdom<br>
                    VAT No: GB 123456789
                </div>
            </div>
            <div class="address-col">
                <h3>Billing & Shipping To</h3>
                <div class="address-details">
                    <strong>{{ $order->address_snapshot['recipient_name'] ?? $order->user->name }}</strong><br>
                    {{ $order->address_snapshot['line1'] ?? '' }}<br>
                    @if(!empty($order->address_snapshot['line2']))
                        {{ $order->address_snapshot['line2'] }}<br>
                    @endif
                    {{ $order->address_snapshot['city'] ?? '' }}, {{ $order->address_snapshot['state'] ?? '' }} - {{ $order->address_snapshot['postal_code'] ?? '' }}<br>
                    Tel: {{ $order->address_snapshot['phone'] ?? '' }}<br>
                    Email: {{ $order->user->email }}
                </div>
            </div>
        </div>

        {{-- Table Items --}}
        <div class="table-area">
            <table>
                <thead>
                    <tr>
                        <th style="width: 30%;">Fragrance Description</th>
                        <th class="text-right" style="width: 10%;">Price</th>
                        <th class="text-right" style="width: 8%;">Qty</th>
                        <th class="text-right" style="width: 12%;">Subtotal</th>
                        <th class="text-right" style="width: 12%;">Tax Rate</th>
                        <th class="text-right" style="width: 13%;">Tax Amount</th>
                        <th class="text-right" style="width: 15%;">Item Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="item-name">{{ $item->product_name }}</div>
                                <div class="item-variant">{{ $item->variant_name }}</div>
                                <div class="item-tax" style="font-size: 0.7rem; color: #a1a1a1; margin-top: 2px;">GST / Tax: {{ number_format($item->tax_rate, 2) }}% (₹{{ number_format($item->tax_amount) }})</div>
                            </td>
                            <td class="text-right">₹{{ number_format($item->unit_price) }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">₹{{ number_format($item->subtotal) }}</td>
                            <td class="text-right">{{ number_format($item->tax_rate, 2) }}%</td>
                            <td class="text-right">₹{{ number_format($item->tax_amount) }}</td>
                            <td class="text-right">₹{{ number_format($item->subtotal + $item->tax_amount) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Order Subtotal</td>
                    <td class="text-right">₹{{ number_format($order->subtotal) }}</td>
                </tr>
                <tr>
                    <td>Total Tax (GST / Tax)</td>
                    <td class="text-right">₹{{ number_format($order->tax_amount) }}</td>
                </tr>
                <tr>
                    <td>Shipping (Courier)</td>
                    <td class="text-right">{{ $order->shipping_amount == 0 ? 'Complimentary' : '₹' . number_format($order->shipping_amount) }}</td>
                </tr>
                @if($order->discount_amount > 0)
                    <tr>
                        <td>Discount</td>
                        <td class="text-right">-₹{{ number_format($order->discount_amount) }}</td>
                    </tr>
                @endif
                <tr class="grand-total">
                    <td>Grand Total</td>
                    <td class="text-right">₹{{ number_format($order->total) }}</td>
                </tr>
            </table>
        </div>

        {{-- Note --}}
        <div class="footer-note">
            <p>Thank you for your patronage. This is a computer-generated tax invoice and requires no physical signature.</p>
            <p style="margin-top: 10px; font-size: 9px; letter-spacing: 0.1em; text-transform: uppercase;">WeRush Luxury Fragrance House</p>
        </div>
    </div>

    {{-- Action Buttons (No Print) --}}
    <div class="action-bar no-print">
        <a href="{{ route('shop.orders.show', $order->id) }}" class="btn btn-outline">← Return to Order</a>
        <button onclick="window.print()" class="btn">Print Invoice</button>
    </div>

</body>
</html>
