<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\User;
use App\Models\MonthSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealController extends Controller
{
    public function updateDailyMeal(Request $request)
    {
        $request->validate([
            'breakfast' => 'required|numeric',
            'lunch'     => 'required|numeric',
            'dinner'    => 'required|numeric',
        ]);

        // Auth Facade ব্যবহার করলে এডিটর এরর দেখাবে না
        $user = Auth::user();
        $userId = $user->id;
        $messId = $user->mess_id;

        $tomorrowDate = now()->addDay()->format('Y-m-d');
        $activeSession = MonthSession::where('mess_id', $messId)->where('is_active', true)->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি!');
        }

        $breakfast = (float)$request->breakfast;
        $lunch = (float)$request->lunch;
        $dinner = (float)$request->dinner;
        $totalCount = $breakfast + $lunch + $dinner;

        Meal::updateOrCreate(
            ['user_id' => $userId, 'date' => $tomorrowDate, 'month_session_id' => $activeSession->id],
            ['breakfast' => $breakfast, 'lunch' => $lunch, 'dinner' => $dinner, 'count' => $totalCount]
        );

        return back()->with('success', 'আপনার আগামীকালের মিল আপডেট হয়েছে।');
    }

    public function myHistory()
    {
        $user = Auth::user();
        $activeSession = MonthSession::where('mess_id', $user->mess_id)->where('is_active', true)->first();

        if (!$activeSession) {
            return view('content.meal_history', ['histories' => collect(), 'totalMeals' => 0, 'activeSession' => null]);
        }

        $histories = Meal::where('user_id', $user->id)
            ->where('month_session_id', $activeSession->id)
            ->orderBy('date', 'desc')
            ->get();

        return view('content.meal_history', [
            'histories' => $histories,
            'totalMeals' => $histories->sum('count'),
            'activeSession' => $activeSession
        ]);
    }
    public function managerMealIndex(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));
        $messId = Auth::user()->mess_id;

        // সেশন চেক
        $activeSession = MonthSession::where('mess_id', $messId)
            ->where('is_active', true)
            ->first();

        if (!$activeSession) {
            return back()->with('error', 'কোনো একটিভ সেশন পাওয়া যায়নি।');
        }

        $sessionId = $activeSession->id;

        // ইউজারদের সাথে ওই তারিখের মিল ডাটা লোড করা (Eager Loading)
        $users = User::where('mess_id', $messId)
            ->with(['meals' => function ($query) use ($date, $sessionId) {
                $query->where('date', $date)->where('month_session_id', $sessionId);
            }])->get();

        return view('content.manager.meal_index', compact('users', 'date', 'activeSession'));
    }
    public function updateManagerMeals(Request $request)
    {
        $request->validate(['date' => 'required|date', 'meals' => 'required|array']);

        $activeSession = MonthSession::where('mess_id', Auth::user()->mess_id)->where('is_active', true)->first();
        if (!$activeSession) return back()->with('error', 'সেশন পাওয়া যায়নি!');

        foreach ($request->meals as $userId => $data) {
            $total = (float)($data['breakfast'] ?? 0) + (float)($data['lunch'] ?? 0) + (float)($data['dinner'] ?? 0);
            Meal::updateOrCreate(
                ['user_id' => $userId, 'date' => $request->date, 'month_session_id' => $activeSession->id],
                [
                    'breakfast' => $data['breakfast'] ?? 0,
                    'lunch' => $data['lunch'] ?? 0,
                    'dinner' => $data['dinner'] ?? 0,
                    'count' => $total
                ]
            );
        }
        return back()->with('success', 'মিল সফলভাবে আপডেট হয়েছে।');
    }
}
