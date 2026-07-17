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
            margin-bottom: 20px;
            padding: 20px;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .header h1 {
            color: #4f46e5;
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #64748b;
            font-weight: bold;
            font-size: 12px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #4f46e5;
            color: white;
            padding: 8px;
            text-align: center;
            text-transform: uppercase;
            font-size: 9px;
            border: 1px solid #4338ca;
        }

        td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .member-name {
            text-align: left;
            font-weight: bold;
            color: #1e293b;
        }

        .date-row {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: left;
        }

        .total-row {
            background-color: #f8fafc;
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

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Quick Hisab - Monthly Meal Log</h1>
        <p>Session: {{ $session->month_name ?? 'N/A' }}</p>
        <p>Generated on: {{ date('d M, Y h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Date</th>
                <th width="25%">Member Name</th>
                <th width="15%">Breakfast</th>
                <th width="15%">Lunch</th>
                <th width="15%">Dinner</th>
                <th width="15%">Daily Total</th>
            </tr>
        </thead>
        <tbody>
            @php $currentDate = null; @endphp
            @foreach ($meals as $meal)
                @if ($currentDate !== $meal->date)
                    <tr class="date-row">
                        <td colspan="6" style="padding-left: 10px; color: #4f46e5;">
                            📅 {{ date('d F, Y (l)', strtotime($meal->date)) }}
                        </td>
                    </tr>
                    @php $currentDate = $meal->date; @endphp
                @endif
                <tr>
                    <td>{{ date('d/m/Y', strtotime($meal->date)) }}</td>
                    <td class="member-name">{{ $meal->user->name }}</td>
                    <td>{{ $meal->breakfast > 0 ? $meal->breakfast : '-' }}</td>
                    <td>{{ $meal->lunch > 0 ? $meal->lunch : '-' }}</td>
                    <td>{{ $meal->dinner > 0 ? $meal->dinner : '-' }}</td>
                    <td style="background-color: #f1f5f9; font-weight: bold;">{{ $meal->count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        This is a system generated report from Quick Hisab. &copy; {{ date('Y') }}
    </div>

</body>

</html>
