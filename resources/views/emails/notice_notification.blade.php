<!DOCTYPE html>
<html>

<head>
    <style>
        .container {
            font-family: Arial, sans-serif;
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
        }

        .header {
            color: #059669;
            font-size: 18px;
            font-weight: bold;
        }

        .content {
            margin-top: 15px;
            line-height: 1.6;
            color: #333;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">নতুন নোটিশ প্রকাশিত হয়েছে</div>
        <div class="content">
            <strong>বিষয়: {{ $notice->title }}</strong>
            <p>{{ Str::limit($notice->content, 200) }}</p>
            <a href="{{ route('notices.show', $notice->id) }}"
                style="background: #059669; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">বিস্তারিত
                দেখুন</a>
        </div>
        <div class="footer">
            ধন্যবাদ, <br> আপনাদের মেস ম্যানেজমেন্ট সিস্টেম।
        </div>
    </div>
</body>

</html>
