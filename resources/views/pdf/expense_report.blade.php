<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            padding: 20px;
            background-color: #fcfcfc;
            border-bottom: 2px solid #f59e0b;
            /* Amber color for expense */
        }

        .header h1 {
            color: #d97706;
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #64748b;
            font-weight: bold;
        }

        .container {
            padding: 20px;
        }

        .summary-table {
            width: 100%;
            margin-bottom: 30px;
        }

        .summary-card {
            background-color: #fffbeb;
            padding: 15px;
            border: 1px solid #fef3c7;
            border-radius: 8px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #f59e0b;
            color: white;
            padding: 10px;
            text-align: left;
            text-transform: uppercase;
            font-size: 9px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .type-badge {
            font-size: 8px;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }

        .meal-related {
            background-color: #dcfce7;
            color: #166534;
        }

        .fixed-cost {
            background-color: #e0f2fe;
            color: #075985;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }

        .total-row {
            background-color: #fffbeb;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Quick Hisab - Expense Report</h1>
        <p>Session: {{ $session->month_name ?? 'N/A' }}</p>
        <p>Report Type: Full Expenditure History</p>
    </div>

    <div class="container">
        {{-- খরচ সামারি --}}
        <table class="summary-table">
            <tr>
                <td class="summary-card">
                    <span style="color: #92400e; font-size: 9px; font-weight: bold; text-transform: uppercase;">Total
                        Meal Related</span><br>
                    <span style="font-size: 16px; font-weight: bold; color: #1e293b;">
                        {{ number_format($expenses->where('type', 'meal_related')->sum('amount'), 2) }} TK
                    </span>
                </td>
                <td width="20" style="border:none; background:none;"></td>
                <td class="summary-card">
                    <span style="color: #92400e; font-size: 9px; font-weight: bold; text-transform: uppercase;">Total
                        Fixed Cost</span><br>
                    <span style="font-size: 16px; font-weight: bold; color: #1e293b;">
                        {{ number_format($expenses->where('type', 'fixed_cost')->sum('amount'), 2) }} TK
                    </span>
                </td>
            </tr>
        </table>

        {{-- মেইন টেবিল --}}
        <table>
            <thead>
                <tr>
                    <th width="15%">Date</th>
                    <th width="40%">Description</th>
                    <th width="20%">Type</th>
                    <th width="25%" class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td>{{ date('d/m/Y', strtotime($expense->date)) }}</td>
                        <td class="font-bold">
                            <p class="text-gray-700 font-bold leading-tight text-xs">
                                {!! Str::limit($expense->description, 50, '...') !!}
                            </p>
                        </td>
                        <td>
                            @if ($expense->type == 'meal_related')
                                <span class="type-badge meal-related">Bazar/Meal</span>
                            @else
                                <span class="type-badge fixed-cost">Fixed Bill</span>
                            @endif
                        </td>
                        <td class="text-right font-bold">{{ number_format($expense->amount, 2) }} TK</td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="3" class="text-right font-bold" style="padding: 15px;">Grand Total:</td>
                    <td class="text-right font-bold" style="padding: 15px; color: #b45309;">
                        {{ number_format($expenses->sum('amount'), 2) }} TK
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        Generated on {{ date('d M, Y h:i A') }} • Powered by Quick Hisab Management System
    </div>

</body>

</html>
