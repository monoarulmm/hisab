<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // এই লাইনটি ফাইলের উপরে যুক্ত করুন
use Carbon\Carbon;

class StoreUserController extends Controller
{
    /**
     * শুধুমাত্র রেজিস্ট্রেশন/রিকোয়েস্ট পেজ ভিউ
     */
    public function showRegistrationPage()
    {
        // ড্রপডাউনে সার্চ করার জন্য সব দোকানের লিস্ট
        $all_stores = Store::select('id', 'name')->get();

        return view('content.store_user_req', compact('all_stores'));
    }

    /**
     * স্টোর ড্যাশবোর্ড ভিউ (যেখানে পেন্ডিং রিকোয়েস্টগুলো দেখাবে)
     */
    public function showStoreDashboard($store_id)
    {
        // ১. দোকানটি ডাটাবেজে আছে কিনা তা নিশ্চিত করা
        $store = Store::findOrFail($store_id);

        // ২. বর্তমান ইউজার এই দোকানের ম্যানেজার কিনা (অথবা দোকানের অনার কিনা) তা চেক করা
        $is_manager = DB::table('store_user')
            ->where('store_id', $store_id)
            ->where('user_id', auth()->id())
            ->where('role', 'manager')
            ->where('status', 'active')
            ->exists() || $store->owner_id == auth()->id();

        // ৩. পেন্ডিং রিকোয়েস্টগুলো তুলে আনা (সঠিক Join কুয়েরি)
        $pending_requests = DB::table('store_user')
            ->join('users', 'store_user.user_id', '=', 'users.id') // এখানে ডাবল কোলন (::) বদলে ডট (.) ব্যবহার করা হয়েছে
            ->where('store_user.store_id', $store_id)
            ->where('store_user.status', 'pending') // 'pending' কে স্ট্রিং হিসেবে পাস করা হয়েছে
            ->select('store_user.*', 'users.name as user_name')
            ->get();

        return view('content.store.dashboard', compact('store', 'pending_requests', 'is_manager'));
    }

    /**
     * এক্সেস রিকোয়েস্ট সাবমিট করা
     */
    public function requestAccess(Request $request)
    {
        $request->validate(['store_id' => 'required|exists:stores,id']);
        $user = auth()->user();
        $store_id = $request->store_id;

        if ($user->stores()->where('store_id', $store_id)->exists()) {
            return back()->with('error', 'আপনি ইতিমধ্যে এই দোকানের এক্সেস চেয়েছেন বা যুক্ত আছেন।');
        }

        $user->stores()->attach($store_id, ['role' => 'staff', 'status' => 'pending']);

        return back()->with('success', 'এক্সেস রিকোয়েস্ট পাঠানো হয়েছে। ম্যানেজারের এপ্রুভালের অপেক্ষা করুন।');
    }


    public function approveMember($store_id, $user_id)
    {
        // ১. কারেন্ট ইউজার এই দোকানের ম্যানেজার বা অনার কিনা তা নিশ্চিত করার সিকিউরিটি চেক
        $store = DB::table('stores')->where('id', $store_id)->first();
        if (!$store) {
            return redirect()->back()->with('error', 'দোকানটি খুঁজে পাওয়া যায়নি!');
        }

        $is_manager = DB::table('store_user')
            ->where('store_id', $store_id)
            ->where('user_id', auth()->id())
            ->where('role', 'manager')
            ->where('status', 'active')
            ->exists() || $store->owner_id == auth()->id();

        if (!$is_manager) {
            return redirect()->back()->with('error', 'আপনার এই রিকোয়েস্ট এপ্রুভ করার পারমিশন নেই!');
        }

        // ২. স্ট্যাটাস 'pending' থেকে 'active' এ আপডেট করা
        $updated = DB::table('store_user')
            ->where('store_id', $store_id)
            ->where('user_id', $user_id)
            ->where('status', 'pending')
            ->update([
                'status' => 'active',
                'updated_at' => now()
            ]);

        if ($updated) {
            return redirect()->back()->with('success', 'স্টাফ রিকোয়েস্ট সফলভাবে এপ্রুভ করা হয়েছে!');
        }

        return redirect()->back()->with('error', 'রিকোয়েস্ট এপ্রুভ করা সম্ভব হয়নি। আবার চেষ্টা করুন।');
    }

    /**
     * লগইন করা ইউজার যে যে দোকানে এপ্রুভড (Active) আছেন, তাদের তালিকা (কার্ড আকারে)
     */
    public function myStores()
    {
        $userId = auth()->id();

        // ইউজারের এপ্রুভড হওয়া দোকানগুলোর লিস্ট
        $joined_stores = DB::table('store_user')
            ->join('stores', 'store_user.store_id', '=', 'stores.id')
            ->where('store_user.user_id', $userId)
            ->where('store_user.status', 'active')
            ->select('stores.*', 'store_user.role', 'store_user.status')
            ->get();

        // সঠিক ভেরিয়েবল নাম দিয়ে লিস্ট ভিউ পেজটি রিটার্ন করা হলো
        return view('content.store_user_dashboard', compact('joined_stores'));
    }

    /**
     * সুনির্দিষ্ট কোনো একটি দোকানে ক্লিক করলে তার ভেতরের স্টাফ ড্যাশবোর্ড ভিউ
     */
    /**
     * সুনির্দিষ্ট কোনো একটি দোকানে ক্লিক করলে তার ভেতরের স্টাফ ড্যাশবোর্ড ভিউ (মাইগ্রেশন অনুযায়ী কারেক্টেড)
     */
    public function enterStoreDashboard($store_id)
    {
        $store = Store::findOrFail($store_id);

        // মেম্বারশিপ এবং রোল চেক
        $membership = DB::table('store_user')
            ->where('store_id', $store_id)
            ->where('user_id', auth()->id())
            ->first();

        // ইউজার যদি ওই শপের অনার না হন এবং মেম্বারও না হন, তবে এক্সেস ব্লক
        if (!$membership && $store->owner_id != auth()->id()) {
            abort(403, 'আপনার এই দোকানে প্রবেশের অনুমতি নেই!');
        }

        // রিকোয়েস্ট পেন্ডিং থাকলে ড্যাশবোর্ডে ঢুকতে দেবে না
        if ($membership && $membership->status === 'pending') {
            return redirect()->route('my.stores')->with('error', 'আপনার স্টাফ রিকোয়েস্টটি এখনো পেন্ডিং রয়েছে!');
        }

        // আজকের বিক্রির হিসাব বের করার জন্য সময় নির্ধারণ
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

        // ১. আজকের মোট বিক্রি (মাইগ্রেশনের total_amount কলাম অনুযায়ী)
        // দ্রষ্টব্য: আপনার টেবিলে 'user_id' কলামটি নেই, তাই এটি স্টোর আইডি এবং আজকের তারিখ দিয়ে ফিল্টার করা হয়েছে
        $today_sales = Schema::hasTable('transactions')
            ? DB::table('transactions')
            ->where('store_id', $store_id)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->sum('total_amount')
            : 0;

        // ২. স্টোরের মোট প্রোডাক্ট সংখ্যা
        $total_products = Schema::hasTable('products')
            ? DB::table('products')->where('store_id', $store_id)->count()
            : 0;

        // ৩. সাম্প্রতিক ১০টি ইনভয়েস/লেনদেন রেকর্ড (মাইগ্রেশনের কলাম অনুযায়ী)
        // এখানে কাস্টমার টেবিল জয়েন করা হয়েছে যাতে কাস্টমারের নাম ইনভয়েস লিস্টে সুন্দরভাবে দেখানো যায়
        $recent_transactions = Schema::hasTable('transactions')
            ? DB::table('transactions')
            ->join('customers', 'transactions.customer_id', '=', 'customers.id') // এখানে ডট (.) ব্যবহার করা হয়েছে
            ->where('transactions.store_id', $store_id)
            ->select(
                'transactions.id',
                'transactions.total_amount',
                'transactions.invoice_no',
                'transactions.created_at',
                'customers.name as customer_name'
            )
            ->orderBy('transactions.created_at', 'desc')
            ->limit(10)
            ->get()
            : [];

        // নির্দিষ্ট শপের একক ড্যাশবোর্ড ভিউ রিটার্ন
        return view('content.store_single_dashboard', compact(
            'store',
            'membership',
            'today_sales',
            'total_products',
            'recent_transactions'
        ));
    }
}
