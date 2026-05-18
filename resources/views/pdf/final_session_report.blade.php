<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: 'bangla', sans-serif;
        }

        /* বাংলা ফন্ট সেটআপ থাকলে */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>ফাইনাল রিপোর্ট: {{ $session->session_title }}</h2>
        <p>ম্যানেজার: {{ $session->manager->name ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>নাম</th>
                <th>মোট মিল</th>
                <th>বাজার খরচ</th>
                <th>জমা</th>
                <th>ব্যালেন্স</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->total_meals ?? 0 }}</td>
                    <td>{{ $member->total_expense ?? 0 }}</td>
                    <td>{{ $member->total_deposit ?? 0 }}</td>
                    <td>{{ $member->balance ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
