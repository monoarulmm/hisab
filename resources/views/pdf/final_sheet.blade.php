<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        @font-face {
            font-family: 'Bangla';
            src: url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;700&display=swap');
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #4f46e5;
            margin: 0;
            text-transform: uppercase;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0;
            color: #666;
            font-weight: bold;
        }

        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary-box td {
            background: #f8fafc;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #e2e8f0;
        }

        .label {
            font-weight: bold;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
        }

        .value {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #4f46e5;
            color: white;
            text-align: left;
            padding: 10px;
            text-transform: uppercase;
            font-size: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .plus {
            color: #10b981;
            font-weight: bold;
        }

        .minus {
            color: #ef4444;
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
        }

        .signature {
            margin-top: 50px;
            width: 100%;
        }

        .signature td {
            border: none;
            padding-top: 50px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Quick Hisab - Final Report</h1>
        <p>Session: {{ $session->month_name ?? 'Monthly Report' }}</p>
        <p>Date: {{ date('d M, Y') }}</p>
    </div>

    <table class="summary-box">
        <tr>
            <td>
                <span class="label">Total Bazar Cost</span><br>
                <span class="value">{{ number_format($totalBazarCost, 2) }} TK</span>
            </td>
            <td>
                <span class="label">Meal Rate</span><br>
                <span class="value">{{ number_format($mealRate, 4) }} TK</span>
            </td>
            <td>
                <span class="label">Fixed Cost/Person</span><br>
                <span class="value">{{ number_format($perMemberFixedCost, 2) }} TK</span>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Member Name</th>
                <th class="text-center">Meals</th>
                <th class="text-right">Deposit</th>
                <th class="text-right">Total Cost</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($summaries as $member)
                <tr>
                    <td style="font-weight: bold;">{{ $member['name'] }}</td>
                    <td class="text-center">{{ $member['meals'] }}</td>
                    <td class="text-right">{{ number_format($member['deposit'], 2) }}</td>
                    <td class="text-right">{{ number_format($member['total_cost'], 2) }}</td>
                    <td class="text-right">
                        @if ($member['balance'] >= 0)
                            <span class="plus">+{{ number_format($member['balance'], 2) }}</span>
                        @else
                            <span class="minus">{{ number_format($member['balance'], 2) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td class="text-center">
                <div style="border-top: 1px solid #333; width: 150px; margin: 0 auto;"></div>
                Manager Signature
            </td>
            <td class="text-center">
                <div style="border-top: 1px solid #333; width: 150px; margin: 0 auto;"></div>
                Date
            </td>
        </tr>
    </table>

    <div class="footer">
        Generated by Quick Hisab Management System &copy; {{ date('Y') }}
    </div>

</body>

</html>
