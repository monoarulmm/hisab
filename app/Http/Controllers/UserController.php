<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\mess;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\MonthSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\UserCreatedMail;

class UserController extends Controller
{
    /**
     * মেম্বারের টাকা জমা (Deposit) এন্ট্রি করা
     */
    public function d_store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount'  => 'required|numeric|min:1',
            'date'    => 'nullable|date',
        ]);

        $user = Auth::user();

        // শুধুমাত্র নিজের মেসের একটিভ সেশন খুঁজে বের করা
        $activeSession = MonthSession::where('mess_id', $user->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি!');
        }

        Deposit::create([
            'user_id'          => $request->user_id,
            'month_session_id' => $activeSession->id,
            'amount'           => $request->amount,
            'date'             => $request->date ?? now()->toDateString(),
        ]);

        return back()->with('success', 'টাকা জমা সফলভাবে এন্ট্রি হয়েছে।');
    }

    /**
     * ব্যক্তিগত বা মেম্বার ভিত্তিক বাজার খরচ (Expense) এন্ট্রি করা
     */
    public function ex_store(Request $request)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'amount'      => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'type'        => 'nullable|in:meal_related,fixed_cost',
            'date'        => 'nullable|date',
        ]);

        $activeSession = MonthSession::where('mess_id', Auth::user()->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি!');
        }

        Expense::create([
            'user_id'          => $request->user_id,
            'month_session_id' => $activeSession->id,
            'category'         => $request->category ?? 'Bazar',
            'amount'           => $request->amount,
            'date'             => $request->date ?? now()->toDateString(),
            'description'      => $request->description,
            'type'             => $request->type ?? 'meal_related',
        ]);

        return back()->with('success', 'বাজার খরচ সফলভাবে এন্ট্রি হয়েছে।');
    }

    /**
     * কমন খরচের তালিকা দেখা
     */
    public function commonExpenses()
    {
        $user = Auth::user();
        $activeSession = MonthSession::where('mess_id', $user->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি।');
        }

        $commonExpenses = Expense::where('month_session_id', $activeSession->id)
            ->orderBy('date', 'desc')
            ->get();

        return view('content.users.expense', compact('commonExpenses', 'activeSession'));
    }

    /**
     * মেসের কমন খরচ (যেমন: খালার বিল, ময়লা বিল) এন্ট্রি করা
     */
    public function storeCommonExpense(Request $request)
    {
        $request->validate([
            'amount'      => 'required|numeric',
            'description' => 'required|string',
            'type'        => 'required|in:fixed_cost,meal_related',
        ]);

        $activeSession = MonthSession::where('mess_id', Auth::user()->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeSession) return back()->with('error', 'সেশন পাওয়া যায়নি।');

        Expense::create([
            'user_id'          => Auth::id(),
            'month_session_id' => $activeSession->id,
            'category'         => 'General',
            'amount'           => $request->amount,
            'date'             => now()->toDateString(),
            'description'      => $request->description,
            'type'             => $request->type,
        ]);

        return back()->with('success', 'খরচটি সফলভাবে যোগ করা হয়েছে।');
    }

    /**
     * খরচ ডিলিট করা
     */
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        // ডিলিট করার পারমিশন চেক (ঐচ্ছিক নিরাপত্তা)
        if (Auth::user()->role !== 'manager') {
            return back()->with('error', 'আপনার ডিলিট করার অনুমতি নেই।');
        }

        $expense->delete();
        return back()->with('success', 'খরচটি ডিলিট করা হয়েছে।');
    }

    /**
     * মেম্বারের প্রোফাইল আপডেট
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|unique:users,phone,' . $user->id,
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'address']));

        return back()->with('success', 'প্রোফাইল সফলভাবে আপডেট হয়েছে!');
    }

    /**
     * ম্যানেজারের আন্ডারে থাকা মেম্বারদের লিস্ট
     */
    public function index()
    {
        $users = User::where('mess_id', Auth::user()->mess_id)
            ->where('id', '!=', Auth::id())
            ->latest()
            ->get();

        return view('content.manager.users', compact('users'));
    }

    /**
     * নতুন মেম্বার তৈরি এবং ইমেইলে পাসওয়ার্ড পাঠানো
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|numeric|digits_between:10,15',
        ], [
            'email.unique' => 'এই ইমেইলটি ইতিমধ্যে সিস্টেমে আছে।',
        ]);

        $randomPassword = Str::random(8);

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($randomPassword),
                'mess_id'  => Auth::user()->mess_id,
                'role'     => 'member',
            ]);

            // ইমেইল পাঠানোর চেষ্টা
            Mail::to($user->email)->send(new UserCreatedMail($user, $randomPassword));

            return back()->with('success', 'মেম্বার ' . $user->name . ' যুক্ত হয়েছে। পাসওয়ার্ড ইমেইল করা হয়েছে।');
        } catch (\Exception $e) {
            return back()->with('error', 'ইউজার তৈরি হয়েছে কিন্তু ইমেইল পাঠানো যায়নি। পাসওয়ার্ডটি হলো: ' . $randomPassword);
        }
    }


    // ১. জমা ডিলিট করা
    public function destroyDeposit($id)
    {
        try {
            $deposit = Deposit::findOrFail($id);
            // নিরাপত্তা: চেক করুন ইউজারটি একই মেসের কি না (ঐচ্ছিক কিন্তু ভালো)
            $deposit->delete();
            return back()->with('success', 'জমার হিসাবটি সফলভাবে ডিলিট হয়েছে।');
        } catch (\Exception $e) {
            return back()->with('error', 'ডিলিট করা যায়নি। আবার চেষ্টা করুন।');
        }
    }

    // ২. বাজার খরচ ডিলিট করা
    public function destroyExpense($id)
    {
        try {
            $expense = Expense::findOrFail($id);
            $expense->delete();
            return back()->with('success', 'বাজার খরচটি সফলভাবে ডিলিট হয়েছে।');
        } catch (\Exception $e) {
            return back()->with('error', 'ডিলিট করতে সমস্যা হয়েছে।');
        }
    }

    // ৩. মিল এন্ট্রি ডিলিট করা
    public function destroyMeal($id)
    {
        try {
            $meal = Meal::findOrFail($id);
            $meal->delete();
            return back()->with('success', 'মিলের রেকর্ডটি সফলভাবে ডিলিট হয়েছে।');
        } catch (\Exception $e) {
            return back()->with('error', 'ডিলিট করা সম্ভব হয়নি।');
        }
    }
    public function suspend($id)
    {
        // ইউজারটিকে খুঁজে বের করা এবং নিশ্চিত করা যে সে একই মেসের মেম্বার
        $user = User::where('id', $id)
            ->where('mess_id', Auth::user()->mess_id)
            ->firstOrFail();

        // mess_id নাল করে দেওয়া (সাসপেন্ড/রিমুভ করা)
        $user->update([
            'mess_id' => null
        ]);

        return back()->with('success', $user->name . '-কে সফলভাবে মেস থেকে রিমুভ করা হয়েছে।');
    }
}
