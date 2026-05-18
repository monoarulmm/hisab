<div style="font-family: sans-serif; padding: 20px; border: 1px solid #e5e7eb; border-radius: 10px;">
    <h2 style="color: #4f46e5;">Quick-Hisab-তে স্বাগতম, {{ $user->name }}!</h2>
    <p>ম্যানেজার আপনাকে মেস মেম্বার হিসেবে যুক্ত করেছেন। আপনার লগইন ডিটেইলস নিচে দেওয়া হলো:</p>

    <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
        <p><strong>ইমেইল:</strong> {{ $user->email }}</p>
        <p><strong>পাসওয়ার্ড:</strong> <span style="color: #ef4444; font-weight: bold;">{{ $password }}</span></p>
    </div>

    <p style="margin-top: 20px;">দয়া করে লগইন করার পর পাসওয়ার্ডটি পরিবর্তন করে নিন।</p>
    <a href="{{ url('/login') }}"
        style="display: inline-block; padding: 10px 20px; background: #4f46e5; color: white; text-decoration: none; border-radius: 5px;">লগইন
        করুন</a>
</div>
