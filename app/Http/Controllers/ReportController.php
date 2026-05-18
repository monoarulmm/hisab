<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Expense;
use App\Models\Deposit;
use App\Models\MonthSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * রিপোর্ট ডাউনলোড এর মেইন পেজ
     */
    public function index()
    {
        // Auth::user() ব্যবহার করা হয়েছে যেন এডিটর এরর না দেখায়
        $user = Auth::user();
        $messId = $user->mess_id;

        // একটিভ সেশনটি খুঁজে বের করা
        $activeSession = MonthSession::where('mess_id', $messId)
            ->where('is_active', true)
            ->latest()
            ->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি।');
        }

        return view('content.report_index', compact('activeSession'));
    }

    /**
     * ফাইনাল হিসাব শীট ডাউনলোড (PDF)
     */
    public function downloadFinalSheet($sessionId)
    {
        $session = MonthSession::findOrFail($sessionId);
        $messId = $session->mess_id;

        // ১. ক্যালকুলেশন লজিক
        $totalMembers = User::where('mess_id', $messId)->count();
        $totalMealsCount = (float) Meal::where('month_session_id', $sessionId)->sum('count');
        $totalBazarCost = (float) Expense::where('month_session_id', $sessionId)
            ->where('type', 'meal_related')
            ->sum('amount');

        // মিল রেট বের করা
        $mealRate = $totalMealsCount > 0 ? ($totalBazarCost / $totalMealsCount) : 0;

        // ফিক্সড কস্ট ক্যালকুলেশন
        $totalFixedCost = (float) Expense::where('month_session_id', $sessionId)
            ->where('type', 'fixed_cost')
            ->sum('amount');
        $perMemberFixedCost = $totalMembers > 0 ? ($totalFixedCost / $totalMembers) : 0;

        // ২. মেম্বারদের ডাটা প্রসেসিং (map ব্যবহার করে ক্লিন করা হয়েছে)
        $memberSummaries = User::where('mess_id', $messId)->get()->map(function ($user) use ($sessionId, $mealRate, $perMemberFixedCost) {
            $userMeals = (float) Meal::where('month_session_id', $sessionId)
                ->where('user_id', $user->id)
                ->sum('count');

            $userDeposit = (float) Deposit::where('month_session_id', $sessionId)
                ->where('user_id', $user->id)
                ->sum('amount');

            $mealCost = $userMeals * $mealRate;
            $totalCost = $mealCost + $perMemberFixedCost;

            return [
                'name'       => $user->name,
                'meals'      => $userMeals,
                'deposit'    => $userDeposit,
                'total_cost' => $totalCost,
                'balance'    => $userDeposit - $totalCost,
            ];
        });

        $data = [
            'session'            => $session,
            'mealRate'           => $mealRate,
            'totalBazarCost'     => $totalBazarCost,
            'totalFixedCost'     => $totalFixedCost,
            'perMemberFixedCost' => $perMemberFixedCost,
            'summaries'          => $memberSummaries
        ];

        // PDF জেনারেট এবং ডাউনলোড
        $pdf = Pdf::loadView('pdf.final_sheet', $data);
        return $pdf->download('Final_Report_' . $session->session_title . '.pdf');
    }

    /**
     * মাসিক মিল রিপোর্ট ডাউনলোড (PDF)
     */
    public function downloadMealReport($sessionId)
    {
        $session = MonthSession::findOrFail($sessionId);

        $meals = Meal::with('user')
            ->where('month_session_id', $sessionId)
            ->orderBy('date', 'asc')
            ->get();

        $pdf = Pdf::loadView('pdf.meal_report', compact('session', 'meals'));
        return $pdf->download('Meal_Report_' . $session->session_title . '.pdf');
    }

    /**
     * বাজার খরচ রিপোর্ট ডাউনলোড (PDF)
     */
    public function downloadExpenseReport($sessionId)
    {
        $session = MonthSession::findOrFail($sessionId);

        $expenses = Expense::where('month_session_id', $sessionId)
            ->orderBy('date', 'asc')
            ->get();

        $pdf = Pdf::loadView('pdf.expense_report', compact('session', 'expenses'));
        return $pdf->download('Expense_Report_' . $session->session_title . '.pdf');
    }



    public function downloadFinalSheeS($id)
    {
        $session = MonthSession::findOrFail($id);

        // এখানে আপনার ক্যালকুলেশন লজিক অনুযায়ী ডাটা গেট করবেন
        // উদাহরণস্বরূপ:
        $data = [
            'session' => $session,
            'members' => User::where('mess_id', $session->mess_id)->get(),
            // অন্যান্য হিসাব (মিল রেট, মোট খরচ ইত্যাদি)
        ];

        $pdf = Pdf::loadView('reports.pdf.final_session_report', $data);
        return $pdf->download('Final_Report__session' . $session->session_title . '.pdf');
    }
}
