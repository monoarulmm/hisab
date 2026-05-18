<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Expense;
use App\Models\Deposit;
use App\Models\MonthSession;
use App\Models\mess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class DashboardController extends Controller
{

    public function destroy($id)
    {
        // ১. চেক করা হচ্ছে বর্তমান ইউজার অ্যাডমিন কি না
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'আপনার এই কাজটি করার অনুমতি নেই।');
        }

        $user = User::findOrFail($id);

        // ২. অ্যাডমিন নিজেকে নিজে ডিলিট করতে পারবে না
        if ($user->id === auth()->id()) {
            return back()->with('error', 'আপনি নিজেকে নিজে ডিলিট করতে পারবেন না।');
        }

        try {
            // ৩. ইউজারের সাথে সম্পৃক্ত সকল ডাটা আগে ডিলিট করতে হবে
            // আপনার টেবিল অনুযায়ী নিচের রিলেশনগুলো চেক করুন
            $user->deposits()->delete(); // জমার রেকর্ড ডিলিট
            $user->meals()->delete();    // মিলের রেকর্ড ডিলিট

            // মেস ডিলিট (যদি সে ম্যানেজার হয় এবং আপনি মেস ডিলিট করতে চান)
            if ($user->role == 'manager') {
                \App\Models\mess::where('invite_code', $user->mess_id)->delete();
            }

            // ৪. সবশেষে ইউজার ডিলিট
            $user->delete();

            return back()->with('success', 'ইউজার এবং তার সকল রেকর্ড সফলভাবে রিমুভ করা হয়েছে।');
        } catch (\Exception $e) {
            return back()->with('error', 'এরর: ' . $e->getMessage());
        }
    }
    public function index()
    {
        // ১. অথেনটিকেশন চেক
        if (!Auth::check()) {
            $messes = mess::all();
            return View::make('content.main', compact('messes'));
        }

        $user = Auth::user();


        // ২. রোল চেক: যদি অ্যাডমিন হয়
        // ২. রোল চেক: যদি অ্যাডমিন হয়
        if ($user->role == 'admin') {
            $totalUsers = User::count();
            $totalMesses = mess::count();

            // এখানে with('mess') নিশ্চিত করে যে messes টেবিল থেকে ডাটা আসবে
            $managers = User::where('role', 'manager')->with('mess')->get();
            $members = User::where('role', 'member')->with('mess')->get();

            // যারা এখনো কোনো রোল পায়নি বা মেস আইডি নেই
            $unsignedUsers = User::where(function ($query) {
                $query->whereNull('mess_id')->orWhere('role', 'unsigned');
            })->where('role', '!=', 'admin')->get();

            return View::make('content.admin.dashboard', compact('totalUsers', 'totalMesses', 'managers', 'members', 'unsignedUsers'));
        }

        // ২. ইউজারের মেস আইডি চেক
        if (!$user->mess_id) {
            return View::make('dashboard', $this->defaultDashboardData());
        }

        // ৩. মেস খুঁজে বের করা (invite_code দিয়ে)
        $mess = mess::where('invite_code', $user->mess_id)->first();

        if (!$mess) {
            // view()->withErrors এর বদলে back() বা redirect() ব্যবহার করলে এডিটর এরর দেখায় না
            return redirect()->route('home')->withErrors(['error' => 'মেস খুঁজে পাওয়া যায়নি।']);
        }

        // ৪. সেশন এবং মেম্বার লিস্ট লোড
        $allSessions = MonthSession::where('mess_id', $user->mess_id)
            ->with('manager')
            ->orderBy('id', 'desc')
            ->get();

        $activeMonth = $allSessions->where('is_active', true)->first();
        $members = User::where('mess_id', $user->mess_id)->get();

        // ডিফল্ট ভেরিয়েবলসমূহ
        $summary = null;
        $user_summary = null;
        $my_history = collect();
        $mealRate = 0;
        $perMemberFixedCost = 0;
        $current_session_info = 'সেশন বন্ধ আছে';

        // ৫. একটিভ সেশন থাকলে ক্যালকুলেশন শুরু
        if ($activeMonth) {
            $totalMembers = $members->count();

            // মোট মিল ও বাজার খরচ
            $totalMeals = (float) Meal::where('month_session_id', $activeMonth->id)->sum('count');
            $totalBazar = (float) Expense::where('month_session_id', $activeMonth->id)
                ->where('type', 'meal_related')
                ->sum('amount');

            $mealRate = $totalMeals > 0 ? ($totalBazar / $totalMeals) : 0;

            // ফিক্সড কস্ট ও প্রতি মেম্বার খরচ
            $totalFixedCost = (float) Expense::where('month_session_id', $activeMonth->id)
                ->where('type', 'fixed_cost')
                ->sum('amount');

            $perMemberFixedCost = $totalMembers > 0 ? ($totalFixedCost / $totalMembers) : 0;
            $totalDeposit = (float) Deposit::where('month_session_id', $activeMonth->id)->sum('amount');

            // কন্ট্রোলারের ৫ নম্বর সেকশনের ভেতর এই অংশটুকু আপডেট করুন

            $summary = [
                'total_meals'           => $totalMeals,
                'total_expense_meal'    => $totalBazar,      // 'total_bazar' এর পরিবর্তে এটা দিন
                'total_expense_fixed'   => $totalFixedCost,   // 'total_fixed_cost' এর পরিবর্তে এটা দিন
                'meal_rate'             => $mealRate,
                'per_member_fixed_cost' => $perMemberFixedCost,
                'total_deposit'         => $totalDeposit,
            ];
            // লগইন করা ইউজারের ব্যক্তিগত হিসাব
            $my_meals = (float) Meal::where('month_session_id', $activeMonth->id)
                ->where('user_id', $user->id)
                ->sum('count');

            $my_deposit = (float) Deposit::where('month_session_id', $activeMonth->id)
                ->where('user_id', $user->id)
                ->sum('amount');

            $user_summary = [
                'total_meals' => $my_meals,
                'deposit'     => $my_deposit,
                'expense'     => ($my_meals * $mealRate),
                'fixed_bill'  => $perMemberFixedCost,
                'balance'     => $my_deposit - (($my_meals * $mealRate) + $perMemberFixedCost)
            ];

            $my_history = Meal::where('month_session_id', $activeMonth->id)
                ->where('user_id', $user->id)
                ->orderBy('date', 'desc')
                ->take(7)
                ->get();

            // মেম্বার লিস্টের ডাইনামিক প্রপার্টি সেট (এডিটর এরর এড়াতে setAttribute ব্যবহার করা হয়েছে)
            // মেম্বার লিস্টের ডাইনামিক প্রপার্টি সেট
            foreach ($members as $member) {
                $m_meals = (float) Meal::where('month_session_id', $activeMonth->id)
                    ->where('user_id', $member->id)
                    ->sum('count');

                $m_deposit = (float) Deposit::where('month_session_id', $activeMonth->id)
                    ->where('user_id', $member->id)
                    ->sum('amount');

                // ব্লেড ফাইলের ভেরিয়েবল নামের সাথে মিল রেখে সেট করা হলো
                $member->setAttribute('deposit_sum_amount', $m_deposit);
                $member->setAttribute('meals_sum_count', $m_meals);

                // ব্যালেন্স ক্যালকুলেশন
                $total_cost = ($m_meals * $mealRate) + $perMemberFixedCost;
                $member->setAttribute('balance', $m_deposit - $total_cost);
            }

            $current_session_info = $activeMonth->session_title . " (শুরু: " . date('d M', strtotime($activeMonth->start_date)) . ")";
        }

        // ৬. ফাইনাল রিটার্ন (View::make ব্যবহার করা হয়েছে এরর এড়াতে)
        return View::make('dashboard', [
            'view_type'          => ($user->role == 'manager') ? 'manager' : 'member',
            'summary'            => $summary,
            'user_summary'       => $user_summary,
            'my_history'         => $my_history,
            'members'            => $members,
            'mess'               => $mess,
            'activeMonth'        => $activeMonth,
            'allSessions'        => $allSessions,
            'mealRate'           => $mealRate,
            'perMemberFixedCost' => $perMemberFixedCost,
            'current_month'      => $current_session_info,
        ]);
    }

    /**
     * ড্যাশবোর্ডের জন্য ডিফল্ট ডাটা স্ট্রাকচার
     */
    private function defaultDashboardData()
    {
        return [
            'view_type'          => 'none',
            'mess'               => null,
            'members'            => collect(),
            'allSessions'        => collect(),
            'summary'            => null,
            'user_summary'       => null,
            'my_history'         => collect(),
            'mealRate'           => 0,
            'perMemberFixedCost' => 0,
            'current_month'      => 'কোনো মেস নেই',
            'activeMonth'        => null
        ];
    }


    public function memberDetails($id)
    {
        $currentUser = Auth::user();

        // ১. নিরাপত্তা চেক: ইউজারটি একই মেসের কি না নিশ্চিত করা
        $user = User::where('id', $id)
            ->where('mess_id', $currentUser->mess_id)
            ->firstOrFail();

        // বর্তমান একটিভ সেশন খুঁজে বের করা
        $activeSession = MonthSession::where('mess_id', $currentUser->mess_id)
            ->where('is_active', true)
            ->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি।');
        }

        // ২. গ্লোবাল ক্যালকুলেশন (পুরো মেসের ডাটা)
        // মেসের মোট মেম্বার সংখ্যা
        $totalMessMembers = User::where('mess_id', $currentUser->mess_id)->count();
        $deposits = Deposit::where('user_id', $id)->where('month_session_id', $activeSession->id)->get();
        $expenses = Expense::where('user_id', $id)->where('month_session_id', $activeSession->id)->get(); // এটি নিশ্চিত করুন আছে কি না
        $meals = Meal::where('user_id', $id)->where('month_session_id', $activeSession->id)->orderBy('date', 'desc')->get();

        // মেসের মোট মিল সংখ্যা
        $allMessMeals = (float) Meal::where('month_session_id', $activeSession->id)->sum('count');

        // মেসের মোট বাজার খরচ (Meal Related)
        $totalBazarCost = (float) Expense::where('month_session_id', $activeSession->id)
            ->where('type', 'meal_related')
            ->sum('amount');

        // মেসের মোট ফিক্সড কস্ট (খালা বিল, কারেন্ট বিল ইত্যাদি)
        $totalFixedCost = (float) Expense::where('month_session_id', $activeSession->id)
            ->where('type', 'fixed_cost')
            ->sum('amount');

        // মিল রেট ক্যালকুলেশন
        $mealRate = $allMessMeals > 0 ? ($totalBazarCost / $allMessMeals) : 0;

        // মেম্বার প্রতি ফিক্সড খরচ (টাইপো ঠিক করা হয়েছে: $totalMessMembers ব্যবহার করা হয়েছে)
        $perMemberFixedCost = $totalMessMembers > 0 ? ($totalFixedCost / $totalMessMembers) : 0;

        // ৩. নির্দিষ্ট মেম্বারের ব্যক্তিগত ডাটা
        $deposits = Deposit::where('user_id', $id)
            ->where('month_session_id', $activeSession->id)
            ->get();

        $meals = Meal::where('user_id', $id)
            ->where('month_session_id', $activeSession->id)
            ->orderBy('date', 'desc')
            ->get();

        // মেম্বারের মোট মিল ও জমা
        $memberTotalMeals = (float) $meals->sum('count');
        $memberTotalDeposit = (float) $deposits->sum('amount');

        // মেম্বারের মোট খাবার খরচ (মিল সংখ্যা * মিল রেট)
        $memberMealExpense = $memberTotalMeals * $mealRate;

        // বর্তমান ব্যালেন্স: মোট জমা - (খাবার খরচ + ফিক্সড খরচ)
        $currentBalance = $memberTotalDeposit - ($memberMealExpense + $perMemberFixedCost);

        // ৪. সেশন হিস্ট্রি (রিপোর্টের জন্য)
        $allSessions = MonthSession::where('mess_id', $user->mess_id)
            ->with('manager')
            ->orderBy('id', 'desc')
            ->get();

        return view('content.users.member_details', compact(
            'user',
            'deposits',
            'expenses',
            'allSessions',
            'meals',
            'activeSession',
            'mealRate',
            'memberTotalMeals',
            'memberTotalDeposit',
            'memberMealExpense',
            'perMemberFixedCost',
            'currentBalance'
        ));
    }
}
