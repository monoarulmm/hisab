<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense;
use App\Models\MonthSession;

class HomeController extends Controller
{

    public function edit()
    {
        return view('profile.update'); // নিশ্চিত করুন আপনার ব্লেড ফাইলটি resources/views/profile/edit.blade.php তে আছে
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|unique:users,phone,' . $user->id,
            'address' => 'nullable|string|max:500',
            'mess_id' => 'nullable|exists:messes,invite_code', // ইনভাইট কোড ভ্যালিডেশন
        ], [
            'mess_id.exists' => 'এই মেস ইনভাইট কোডটি সঠিক নয়।',
        ]);

        // ডাটা আপডেট
        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'mess_id' => $request->mess_id,
            // যদি ইউজার আগে unassigned থাকে এবং এখন সঠিক কোড দেয়, তবে তাকে মেম্বার করে দেওয়া
            'role'    => ($user->role == 'unassigned' && $request->mess_id) ? 'member' : $user->role,
        ]);

        return back()->with('success', 'প্রোফাইল সফলভাবে আপডেট হয়েছে!');
    }



    public function expenseHistory()
    {
        $user = Auth::user();

        // ১. মেস এবং একটিভ সেশন চেক
        if (!$user->mess_id) {
            return redirect()->back()->with('error', 'আপনি কোনো মেসে যুক্ত নেই।');
        }

        $activeMonth = MonthSession::where('mess_id', $user->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeMonth) {
            return view('content.member.expenses', [
                'meal_expenses' => collect(),
                'fixed_expenses' => collect(),
                'message' => 'বর্তমানে কোনো একটিভ সেশন নেই।'
            ]);
        }

        // ২. বাজারের খরচ (Meal Related)
        $meal_expenses = Expense::where('month_session_id', $activeMonth->id)
            ->where('type', 'meal_related')
            ->with('user') // কে বাজার করেছে তার নাম
            ->orderBy('date', 'desc')
            ->get();

        // ৩. ফিক্সড খরচ (Fixed Cost - ঘর ভাড়া, বিদ্যুৎ বিল ইত্যাদি)
        $fixed_expenses = Expense::where('month_session_id', $activeMonth->id)
            ->where('type', 'fixed_cost')
            ->orderBy('date', 'desc')
            ->get();

        return view('content.member.expenses', compact('meal_expenses', 'fixed_expenses', 'activeMonth'));
    }

    public function expenseDetails($id)
    {
        // monthSession সহ ডাটা লোড করুন
        $expense = Expense::with('monthSession', 'user')->findOrFail($id);

        // নিরাপত্তা চেক: monthSession না থাকলে বা আইডি না মিললে অ্যাক্সেস বন্ধ
        if (!$expense->monthSession || $expense->monthSession->mess_id != auth()->user()->mess_id) {
            abort(403, 'আপনার এই তথ্য দেখার অনুমতি নেই।');
        }

        return view('content.member.expense_details', compact('expense'));
    }


    public function allDeposits()
    {
        $user = auth()->user();

        // একটিভ সেশন খুঁজে বের করা
        $activeMonth = \App\Models\MonthSession::where('mess_id', $user->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeMonth) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি।');
        }

        // সকল মেম্বারের জমার লিস্ট (ইউজার রিলেশনসহ)
        $deposits = \App\Models\Deposit::with('user')
            ->where('month_session_id', $activeMonth->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('content.deposits_all_list', compact('deposits', 'activeMonth'));
    }
}
