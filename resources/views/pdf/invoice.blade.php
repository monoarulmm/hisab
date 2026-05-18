<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        @font-face {
            font-family: 'HindSiliguri';
            src: url({{ public_path('fonts/HindSiliguri-Regular.ttf') }}) format('truetype');
        }

        @font-face {
            font-family: 'HindSiliguri';
            font-weight: bold;
            src: url({{ public_path('fonts/HindSiliguri-Bold.ttf') }}) format('truetype');
        }

        body {
            font-family: 'HindSiliguri', sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .watermark {
            position: fixed;
            top: 25%;
            left: 25%;
            opacity: 0.05;
            z-index: -100;
            width: 350px;
            transform: rotate(-30deg);
        }

        .container {
            padding: 30px;
        }

        /* Header Styling */
        .header-table {
            width: 100%;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 15px;
        }

        .store-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .store-info h2 {
            margin: 0;
            color: #1e293b;
            font-size: 24px;
            font-weight: bold;
        }

        .store-info p {
            margin: 2px 0;
            color: #64748b;
            font-size: 13px;
        }

        .invoice-title-box {
            text-align: right;
        }

        .invoice-title {
            font-size: 32px;
            font-weight: bold;
            color: #6366f1;
            text-transform: uppercase;
            margin: 0;
        }

        .invoice-meta {
            font-size: 13px;
            color: #475569;
            margin-top: 5px;
        }

        /* Information Section */
        .info-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .info-box {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .info-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        .items-table th {
            background: #6366f1;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }

        .items-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }

        /* Badges for manual details */
        .badge {
            background: #e0e7ff;
            color: #4338ca;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            margin-right: 5px;
        }

        .note-text {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
            font-style: italic;
        }

        /* Totals Area */
        .footer-section {
            margin-top: 30px;
            width: 100%;
        }

        .calculation-table {
            float: right;
            width: 280px;
            border-collapse: collapse;
        }

        .calc-row td {
            padding: 8px 0;
            font-size: 15px;
        }

        .total-bold {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
            border-top: 2px solid #e2e8f0;
            padding-top: 10px !important;
        }

        .due-highlight {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 10px;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }

        .footer {
            position: fixed;
            bottom: 30px;
            width: 100%;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }
    </style>
</head>

<body>

    {{-- লোগো ওয়াটারমার্ক --}}
    @if ($transaction->store->logo)
        <img src="{{ public_path('storage/' . $transaction->store->logo) }}" class="watermark">
    @endif

    <div class="container">
        {{-- হেডার --}}
        <table class="header-table">
            <tr>
                <td width="60%" class="store-info">
                    @if ($transaction->store->logo)
                        <img src="{{ public_path('storage/' . $transaction->store->logo) }}" class="store-logo">
                    @endif
                    <h2>{{ $transaction->store->name }}</h2>
                    <p>{{ $transaction->store->address }}</p>
                    <p>ফোন: {{ $transaction->store->phone }}</p>
                </td>
                <td width="40%" class="invoice-title-box">
                    <h1 class="invoice-title">Voucher</h1>
                    <div class="invoice-meta">
                        ইনভয়েস নং: <b>#{{ $transaction->invoice_no }}</b><br>
                        তারিখ: <b>{{ $transaction->created_at->format('d M, Y') }}</b><br>
                        পেমেন্ট: <b>{{ $transaction->payment_method }}</b>
                    </div>
                </td>
            </tr>
        </table>

        {{-- কাস্টমার তথ্য --}}
        <table class="info-table">
            <tr>
                <td>
                    <div class="info-box">
                        <div class="info-label">বিল গ্রহীতা (Customer)</div>
                        <div style="font-size: 16px; font-weight: bold; color: #1e293b;">
                            {{ $transaction->customer->name }}</div>
                        <div style="color: #64748b;">ফোন: {{ $transaction->customer->phone }}</div>
                        @if ($transaction->customer->address)
                            <div style="color: #64748b;">ঠিকানা: {{ $transaction->customer->address }}</div>
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        {{-- প্রোডাক্ট টেবিল --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th width="70%">বিবরণ (Description)</th>
                    <th width="30%" style="text-align: right;">পরিমাণ (Amount)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: bold; font-size: 15px; color: #1e293b; margin-bottom: 8px;">বিক্রয়কৃত
                            পণ্য বা সেবাসমূহ</div>

                        {{-- ম্যানুয়াল অ্যারে ডাটা প্রদর্শন --}}
                        @php $details = $transaction->product_details; @endphp
                        @if ($details)
                            <div style="margin-top: 5px;">
                                <span class="badge">ধরণ: {{ ucfirst($details['type'] ?? 'সাধারণ') }}</span>

                                @if (!empty($details['warranty']))
                                    <span class="badge">ওয়ারেন্টি: {{ $details['warranty'] }}</span>
                                @endif

                                @if (!empty($details['return_policy']))
                                    <span class="badge">রিটার্ন: {{ $details['return_policy'] }}</span>
                                @endif
                            </div>
                            @if (!empty($details['note']))
                                <div class="note-text"><b>নোট:</b> {{ $details['note'] }}</div>
                            @endif
                        @endif
                    </td>
                    <td style="text-align: right; font-weight: bold; font-size: 16px;">
                        {{ number_format($transaction->total_amount, 2) }} ৳
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- ক্যালকুলেশন --}}
        <div class="footer-section">
            <table class="calculation-table">
                <tr class="calc-row">
                    <td style="color: #64748b;">মোট (Sub-Total):</td>
                    <td style="text-align: right; font-weight: bold;">
                        {{ number_format($transaction->total_amount, 2) }} ৳</td>
                </tr>
                <tr class="calc-row">
                    <td style="color: #10b981;">জমা (Paid):</td>
                    <td style="text-align: right; font-weight: bold; color: #10b981;">
                        {{ number_format($transaction->paid_amount, 2) }} ৳</td>
                </tr>
                <tr class="calc-row">
                    <td colspan="2">
                        <div class="due-highlight">
                            <table width="100%">
                                <tr>
                                    <td align="left">বাকি (Due):</td>
                                    <td align="right">{{ number_format($transaction->due_amount, 2) }} ৳</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>সফটওয়্যার দ্বারা প্রস্তুতকৃত। ভুল-ভ্রান্তি মার্জনীয়। আমাদের সাথে ব্যবসা করার জন্য ধন্যবাদ।</p>
            <div style="font-weight: bold; color: #6366f1; margin-top: 5px;">{{ $transaction->store->name }}</div>
        </div>
    </div>

</body>

</html>
