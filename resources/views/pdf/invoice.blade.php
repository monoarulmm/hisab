<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - #{{ $transaction->invoice_no }}</title>
    <style>
        /* বাংলা ফন্ট ইন্টিগ্রেশন - file:// prefix সহ (dompdf-এর জন্য জরুরি) */
        @font-face {
            font-family: 'HindSiliguri';
            src: url("file://{{ storage_path('fonts/HindSiliguri-Regular.ttf') }}") format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'HindSiliguri';
            src: url("file://{{ storage_path('fonts/HindSiliguri-Bold.ttf') }}") format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'HindSiliguri', Arial, sans-serif;
            font-size: 11px;
            /* ২ কপি এক পাতায় আঁটানোর জন্য সাইজ সামান্য কমানো হয়েছে */
            color: #334155;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        /* হাফ-পেজ কন্টেইনার */
        .invoice-half {
            height: 48%;
            /* ২ কপি যেন ১ পেজে পারফেক্টলি বসে */
            position: relative;
            padding: 10px 20px;
        }

        /* মাঝখানের কাটার দাগ (Divider Line) */
        .page-divider {
            width: 100%;
            text-align: center;
            border-top: 1px dashed #cbd5e1;
            margin: 15px 0;
            position: relative;
            color: #94a3b8;
            font-size: 10px;
        }

        .copy-indicator {
            position: absolute;
            top: 5px;
            right: 20px;
            background: #4f46e5;
            color: #ffffff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* টেবিল এবং লেআউট স্টাইল */
        .header-container {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .brand-section {
            vertical-align: top;
        }

        .store-logo {
            max-height: 40px;
            width: auto;
            margin-bottom: 4px;
        }

        .store-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e1b4b;
            margin: 0 0 2px 0;
        }

        .store-details {
            font-size: 11px;
            color: #64748b;
            margin: 0;
        }

        .invoice-details-section {
            text-align: right;
            vertical-align: top;
        }

        .invoice-badge {
            font-size: 20px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0 0 2px 0;
        }

        .meta-text {
            font-size: 11px;
            color: #475569;
            margin: 1px 0;
        }

        .info-card-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
        }

        .card-title {
            font-size: 10px;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .customer-name {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .items-table th {
            background-color: #4f46e5;
            color: #ffffff;
            font-weight: bold;
            padding: 8px 10px;
            font-size: 11px;
        }

        .items-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .badge {
            display: inline-block;
            background: #e0e7ff;
            color: #4338ca;
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            margin-right: 3px;
        }

        .summary-container {
            width: 100%;
        }

        .summary-table {
            width: 240px;
            float: right;
            border-collapse: collapse;
        }

        .summary-row td {
            padding: 4px 0;
            font-size: 11.5px;
        }

        .grand-total-row td {
            padding-top: 6px;
            border-top: 1px dashed #cbd5e1;
        }

        .due-box {
            background-color: #fef2f2;
            border: 1px dashed #fee2e2;
            border-radius: 4px;
            color: #991b1b;
            font-weight: bold;
            padding: 4px 8px;
            text-align: center;
        }

        .paid-badge {
            background-color: #dcfce7;
            color: #166534;
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
        }

        .signature-row {
            width: 100%;
            margin-top: 18px;
        }

        .signature-box {
            width: 45%;
            display: inline-block;
            text-align: center;
            border-top: 1px solid #94a3b8;
            padding-top: 4px;
            font-size: 10px;
            color: #64748b;
        }

        .invoice-footer {
            margin-top: 15px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>

<body>

    {{-- ১. কাস্টমার কপি (উপরের অংশ) --}}
    <div class="invoice-half">
        <div class="copy-indicator">Customer Copy</div>

        <table class="header-container">
            <tr>
                <td class="brand-section" width="55%">
                    @if ($transaction->store->logo)
                        <img src="{{ public_path('storage/' . $transaction->store->logo) }}" class="store-logo">
                    @endif
                    <h2 class="store-name">{{ $transaction->store->name }}</h2>
                    <p class="store-details">
                        {{ $transaction->store->address }}<br>
                        ফোন: {{ $transaction->store->phone }}
                    </p>
                </td>
                <td class="invoice-details-section" width="45%">
                    <div class="invoice-badge">INVOICE</div>
                    <p class="meta-text">ইনভয়েস নম্বর: <strong>#{{ $transaction->invoice_no }}</strong></p>
                    <p class="meta-text">তারিখ: {{ $transaction->created_at->format('d M, Y') }}</p>
                    <p class="meta-text">পেমেন্ট মেথড: <span class="badge"
                            style="background:#f1f5f9; color:#334155;">{{ $transaction->payment_method }}</span></p>
                </td>
            </tr>
        </table>

        <table class="info-card-table">
            <tr>
                <td>
                    <div class="info-card">
                        <div class="card-title">বিল গ্রহীতা / Customer Info</div>
                        <div class="customer-name">{{ $transaction->customer->name }}</div>
                        <div style="color: #475569;">
                            মোবাইল: {{ $transaction->customer->phone }}
                            @if ($transaction->customer->address)
                                <br>ঠিকানা: {{ $transaction->customer->address }}
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th width="75%" style="text-align: left;">পণ্য বা সেবার বিবরণ (Description)</th>
                    <th width="25%" style="text-align: right;">মোট মূল্য (Amount)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: bold; color: #1e293b;">বিক্রয়কৃত আইটেমসমূহ</div>
                        @php $details = $transaction->product_details; @endphp
                        @if ($details)
                            <div style="margin-top: 2px;">
                                <span class="badge">ধরণ: {{ ucfirst($details['type'] ?? 'সাধারণ') }}</span>
                                @if (!empty($details['warranty']))
                                    <span class="badge">ওয়ারেন্টি: {{ $details['warranty'] }}</span>
                                @endif
                                @if (!empty($details['return_policy']))
                                    <span class="badge">রিটার্ন পলিসি: {{ $details['return_policy'] }}</span>
                                @endif
                            </div>
                            @if (!empty($details['note']))
                                <div style="font-size: 10px; color: #64748b; margin-top: 4px; font-style: italic;">
                                    <strong>নোট:</strong> {{ $details['note'] }}
                                </div>
                            @endif
                        @endif
                    </td>
                    <td style="text-align: right; font-weight: bold; color: #0f172a; font-size: 12px;">
                        {{ number_format($transaction->total_amount, 2) }} ৳
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="summary-container">
            <table class="summary-table">
                <tr class="summary-row">
                    <td style="color: #64748b;">সাব-টোটাল:</td>
                    <td style="text-align: right; font-weight: bold;">
                        {{ number_format($transaction->total_amount, 2) }} ৳</td>
                </tr>
                <tr class="summary-row">
                    <td style="color: #059669;">মোট পরিশোধ:</td>
                    <td style="text-align: right; font-weight: bold; color: #059669;">
                        {{ number_format($transaction->paid_amount, 2) }} ৳</td>
                </tr>
                <tr class="summary-row grand-total-row">
                    <td colspan="2">
                        @if ($transaction->due_amount > 0)
                            <div class="due-box">বাকি (Due): {{ number_format($transaction->due_amount, 2) }} ৳</div>
                        @else
                            <div style="text-align: right; margin-top: 3px;"><span class="paid-badge">সম্পূর্ণ পরিশোধিত
                                    (PAID)</span></div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div style="clear: both;"></div>
        <div class="signature-row">
            <span class="signature-box" style="margin-right: 5%;">গ্রহণকারীর স্বাক্ষর</span>
            <span class="signature-box">কর্তৃপক্ষের স্বাক্ষর</span>
        </div>
    </div>

    {{-- মাঝখানের কাটার দাগ --}}
    <div class="page-divider">✂----------------------------------- এখানে কাটুন (Detach Here)
        -----------------------------------✂</div>

    {{-- ২. শপ কপি (নিচের অংশ) --}}
    <div class="invoice-half">
        <div class="copy-indicator" style="background: #475569;">Store Copy</div>

        <table class="header-container">
            <tr>
                <td class="brand-section" width="55%">
                    @if ($transaction->store->logo)
                        <img src="{{ public_path('storage/' . $transaction->store->logo) }}" class="store-logo">
                    @endif
                    <h2 class="store-name">{{ $transaction->store->name }}</h2>
                    <p class="store-details">
                        {{ $transaction->store->address }}<br>
                        ফোন: {{ $transaction->store->phone }}
                    </p>
                </td>
                <td class="invoice-details-section" width="45%">
                    <div class="invoice-badge">INVOICE</div>
                    <p class="meta-text">ইনভয়েস নম্বর: <strong>#{{ $transaction->invoice_no }}</strong></p>
                    <p class="meta-text">তারিখ: {{ $transaction->created_at->format('d M, Y') }}</p>
                    <p class="meta-text">পেমেন্ট মেথড: <span class="badge"
                            style="background:#f1f5f9; color:#334155;">{{ $transaction->payment_method }}</span></p>
                </td>
            </tr>
        </table>

        <table class="info-card-table">
            <tr>
                <td>
                    <div class="info-card">
                        <div class="card-title">বিল গ্রহীতা / Customer Info</div>
                        <div class="customer-name">{{ $transaction->customer->name }}</div>
                        <div style="color: #475569;">
                            মোবাইল: {{ $transaction->customer->phone }}
                            @if ($transaction->customer->address)
                                <br>ঠিকানা: {{ $transaction->customer->address }}
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th width="75%" style="text-align: left;">পণ্য বা সেবার বিবরণ (Description)</th>
                    <th width="25%" style="text-align: right;">মোট মূল্য (Amount)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: bold; color: #1e293b;">বিক্রয়কৃত আইটেমসমূহ</div>
                        @if ($details)
                            <div style="margin-top: 2px;">
                                <span class="badge">ধরণ: {{ ucfirst($details['type'] ?? 'সাধারণ') }}</span>
                            </div>
                        @endif
                    </td>
                    <td style="text-align: right; font-weight: bold; color: #0f172a; font-size: 12px;">
                        {{ number_format($transaction->total_amount, 2) }} ৳
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="summary-container">
            <table class="summary-table">
                <tr class="summary-row">
                    <td style="color: #64748b;">সাব-টোটাল:</td>
                    <td style="text-align: right; font-weight: bold;">
                        {{ number_format($transaction->total_amount, 2) }} ৳</td>
                </tr>
                <tr class="summary-row">
                    <td style="color: #059669;">মোট পরিশোধ:</td>
                    <td style="text-align: right; font-weight: bold; color: #059669;">
                        {{ number_format($transaction->paid_amount, 2) }} ৳</td>
                </tr>
                <tr class="summary-row grand-total-row">
                    <td colspan="2">
                        @if ($transaction->due_amount > 0)
                            <div class="due-box">বাকি (Due): {{ number_format($transaction->due_amount, 2) }} ৳</div>
                        @else
                            <div style="text-align: right; margin-top: 3px;"><span class="paid-badge">সম্পূর্ণ
                                    পরিশোধিত
                                    (PAID)</span></div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div style="clear: both;"></div>
        <div class="signature-row">
            <span class="signature-box" style="margin-right: 5%;">গ্রহণকারীর স্বাক্ষর</span>
            <span class="signature-box">কর্তৃপক্ষের স্বাক্ষর</span>
        </div>

        <div class="invoice-footer">
            ধন্যবাদ আমাদের সাথে থাকার জন্য — {{ $transaction->store->name }}
        </div>
    </div>

</body>

</html>
