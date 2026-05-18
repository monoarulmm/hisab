<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Expense;
use App\Models\MonthSession;
use App\Models\Meal;
use App\Models\Deposit;
use Illuminate\Http\Request;

class CalculationController extends Controller
{
    public function calculateFinalHishab($sessionId)
    {
        // ১. সেশনটি খুঁজে বের করা এবং নিরাপত্তা নিশ্চিত করা
        $activeSession = MonthSession::findOrFail($sessionId);
        $messId = $activeSession->mess_id; // সরাসরি সেশন থেকে মেস আইডি নেওয়া ভালো

        // ২. মেসের মেম্বার সংখ্যা (যারা ওই নির্দিষ্ট মেসের সদস্য)
        $totalMembers = User::where('mess_id', $messId)->count();

        // ৩. মিল রেট ক্যালকুলেশন
        $totalMealsCount = Meal::where('month_session_id', $sessionId)->sum('count');

        // মিল সম্পর্কিত মোট বাজার খরচ
        $totalBazarCost = Expense::where('month_session_id', $sessionId)
            ->where('type', 'meal_related')
            ->sum('amount');

        // মিল রেট (০ দিয়ে ভাগ হওয়া রোধ করতে)
        $mealRate = $totalMealsCount > 0 ? ($totalBazarCost / $totalMealsCount) : 0;

        // ৪. ফিক্সড খরচ ক্যালকুলেশন (যেমন: খালার বিল, কারেন্ট বিল)
        $totalFixedCost = Expense::where('month_session_id', $sessionId)
            ->where('type', 'fixed_cost')
            ->sum('amount');

        // প্রত্যেক মেম্বার কত টাকা করে ফিক্সড খরচ দিবে
        $perMemberFixedCost = $totalMembers > 0 ? ($totalFixedCost / $totalMembers) : 0;

        // ৫. প্রতিটি মেম্বারের আলাদা আলাদা হিসাব (ঐচ্ছিক কিন্তু ফাইনাল শীটের জন্য জরুরি)
        $memberSummaries = User::where('mess_id', $messId)
            ->get()
            ->map(function ($user) use ($sessionId, $mealRate, $perMemberFixedCost) {
                $userMeals = Meal::where('month_session_id', $sessionId)
                    ->where('user_id', $user->id)
                    ->sum('count');

                $userDeposit = Deposit::where('month_session_id', $sessionId)
                    ->where('user_id', $user->id)
                    ->sum('amount');

                $mealCost = $userMeals * $mealRate;
                $totalCost = $mealCost + $perMemberFixedCost;
                $balance = $userDeposit - $totalCost;

                return [
                    'name' => $user->name,
                    'meals' => $userMeals,
                    'deposit' => $userDeposit,
                    'meal_cost' => $mealCost,
                    'total_cost' => $totalCost,
                    'balance' => $balance, // পজিটিভ হলে পাবে, নেগেটিভ হলে দিবে
                ];
            });

        return view('content.final_sheet', compact(
            'activeSession',
            'mealRate',
            'perMemberFixedCost',
            'totalBazarCost',
            'totalFixedCost',
            'totalMealsCount',
            'memberSummaries'
        ));
    }
}
