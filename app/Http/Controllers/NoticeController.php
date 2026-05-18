<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\NoticePublishedMail;
use Illuminate\Support\Facades\Mail;
use App\Models\User; // আপনার মেম্বার মডেলের নাম অনুযায়ী দিবেন
use App\Services\SmsService2;
use Illuminate\Support\Facades\Log;


class NoticeController extends Controller
{
    /**
     * নোটিশ লিস্ট দেখানো
     */
    public function index()
    {
        // মেসের আইডি অনুযায়ী লেটেস্ট নোটিশগুলো আনা
        $notices = Notice::where('mess_id', Auth::user()->mess_id)
            ->latest() // orderBy('created_at', 'desc') এর সহজ রূপ
            ->get();

        return view('content.manager.notice', compact('notices'));
    }

    /**
     * নতুন নোটিশ সেভ করা
     */


    /**
     * নতুন নোটিশ স্টোর করা এবং ইমেইল ও SMS পাঠানো
     */
    // public function store(Request $request)
    // {
    //     // ১. ভ্যালিডেশন
    //     $validated = $request->validate([
    //         'title' => 'required|string|max:255',
    //         'content' => 'required|string',
    //     ]);

    //     try {
    //         // ২. নোটিশ ডাটাবেজে সেভ করা
    //         $notice = Notice::create([
    //             'mess_id' => Auth::user()->mess_id,
    //             'title'   => $validated['title'],
    //             'content' => $validated['content'],
    //         ]);

    //         // ৩. মেসের নাম সংগ্রহ (User মডেলের mess রিলেশনশিপ ব্যবহার করে)
    //         // আপনার messes টেবিলে 'name' কলাম থেকে ডাটা আসবে
    //         $messName = Auth::user()->mess->name ?? 'Quick-Hisab';

    //         // ৪. মেম্বারদের তথ্য সংগ্রহ
    //         $members = User::where('mess_id', Auth::user()->mess_id)->get();
    //         $phones = $members->pluck('phone')->filter()->toArray();
    //         $emails = $members->pluck('email')->filter();

    //         // ৫. প্রফেশনাল ও সংক্ষিপ্ত SMS পাঠানো (খরচ কমাতে)
    //         if (!empty($phones)) {
    //             // টাইটেল ২৫ ক্যারেক্টারের মধ্যে রাখা হয়েছে যেন SMS ইউনিট ১টির মধ্যে থাকে
    //             $smsTitle = mb_substr(strip_tags($notice->title), 0, 25);

    //             // নির্দিষ্ট নোটিশের ডিটেইলস দেখার লিঙ্ক
    //             $detailsUrl = url("/notices/{$notice->id}");

    //             // SMS ফরম্যাট:
    //             // 🔔 [মেসের নাম]
    //             // নোটিশ: [টাইটেল]
    //             // লিঙ্ক: [ডিটেইলস লিঙ্ক]
    //             $smsMessage = " $messName\nনোটিশ: $smsTitle\nলিঙ্ক: $detailsUrl";

    //             // SMS পাঠানোর সময় Unicode নিশ্চিত করুন SmsService2-এ
    //             $smsResult = SmsService2::sendBulkSms($phones, $smsMessage);

    //             if (!$smsResult['success']) {
    //                 Log::error("SMS Sending Failed: " . $smsResult['message']);
    //             }
    //         }

    //         // ৬. ইমেইল পাঠানো
    //         if ($emails->count() > 0) {
    //             try {
    //                 Mail::to(Auth::user()->email) // ম্যানেজারের কাছে কপি
    //                     ->bcc($emails)            // সব মেম্বারকে গোপন সিসি
    //                     ->send(new NoticePublishedMail($notice));
    //             } catch (\Exception $e) {
    //                 Log::error("Email Sending Failed: " . $e->getMessage());
    //             }
    //         }

    //         return redirect()->route('notices.index')->with('success', 'নোটিশ সফলভাবে পাবলিশ হয়েছে এবং সবাইকে জানানো হয়েছে!');
    //     } catch (\Exception $e) {
    //         Log::error("Notice Store Error: " . $e->getMessage());
    //         return back()->with('error', 'দুঃখিত, কোনো একটি সমস্যা হয়েছে।');
    //     }
    // }

    public function store(Request $request)
    {
        // ১. ভ্যালিডেশন
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        try {
            // ২. নোটিশ ডাটাবেজে সেভ করা
            $notice = Notice::create([
                'mess_id' => Auth::user()->mess_id, // এটি আপনার invite_code হিসেবে কাজ করছে
                'title'   => $validated['title'],
                'content' => $validated['content'],
            ]);

            // ৩. মেসের নাম সংগ্রহ
            // User মডেলে mess() রিলেশনশিপ (invite_code দিয়ে) থাকলে এটি সঠিক নাম আনবে
            $mess = Auth::user()->mess;
            $messName = $mess ? $mess->name : 'আমাদের মেস';

            // ৪. মেম্বারদের তথ্য সংগ্রহ
            $members = User::where('mess_id', Auth::user()->mess_id)->get();
            $phones = $members->pluck('phone')->filter()->toArray();
            $emails = $members->pluck('email')->filter();

            // ৫. প্রফেশনাল ও সংক্ষিপ্ত SMS পাঠানো
            if (!empty($phones)) {
                // টাইটেল সংক্ষিপ্ত করা (SMS খরচ বাঁচাতে)
                $smsTitle = mb_substr(strip_tags($notice->title), 0, 25);

                // নোটিশের ডিটেইলস লিঙ্ক
                $detailsUrl = url("/notices/{$notice->id}");

                // SMS ফরম্যাট (বাংলা ও ইমোজি সাপোর্ট নিশ্চিত করুন)
                $smsMessage = "🔔 $messName\n" .
                    "নোটিশ: $smsTitle\n" .
                    "লিঙ্ক: $detailsUrl";

                // SMS পাঠানো
                $smsResult = SmsService2::sendBulkSms($phones, $smsMessage);

                if (isset($smsResult['success']) && !$smsResult['success']) {
                    Log::error("SMS Sending Failed: " . ($smsResult['message'] ?? 'Unknown error'));
                }
            }

            // ৬. ইমেইল পাঠানো
            if ($emails->count() > 0) {
                try {
                    Mail::to(Auth::user()->email) // ম্যানেজারের কাছে কপি
                        ->bcc($emails)            // সব মেম্বারকে BCC
                        ->send(new NoticePublishedMail($notice, $messName)); // মেস নাম সহ মেইল
                } catch (\Exception $e) {
                    Log::error("Email Sending Failed: " . $e->getMessage());
                }
            }

            return redirect()->route('notices.index')->with('success', 'নোটিশ সফলভাবে পাবলিশ হয়েছে এবং মেস মেম্বারদের জানানো হয়েছে!');
        } catch (\Exception $e) {
            Log::error("Notice Store Error: " . $e->getMessage());
            return back()->with('error', 'দুঃখিত, নোটিশ পাবলিশ করা যায়নি।');
        }
    }
    /**
     * নোটিশ মুছে ফেলা
     */

    public function destroy($id)
    {
        // শুধু নিজের মেসের নোটিশ ডিলিট করার পারমিশন নিশ্চিত করা (Security)
        $notice = Notice::where('id', $id)
            ->where('mess_id', Auth::user()->mess_id)
            ->first();

        if ($notice) {
            $notice->delete();
            return back()->with('success', 'নোটিশটি মুছে ফেলা হয়েছে।');
        }

        return back()->with('error', 'নোটিশটি খুঁজে পাওয়া যায়নি বা আপনার অনুমতি নেই।');
    }

    public function show($id)
    {
        // শুধু নিজের মেসের নোটিশটিই দেখতে পাবে (Security)
        $notice = Notice::where('id', $id)
            ->where('mess_id', auth()->user()->mess_id)
            ->firstOrFail(); // নোটিশ না থাকলে ৪০৪ এরর দেখাবে

        return view('content.manager.notice_details', compact('notice'));
    }
}
