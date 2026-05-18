<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MonthSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Meal;
use App\Models\Expense;
use App\Models\Deposit;
use Barryvdh\DomPDF\Facade\Pdf;

class SessionController extends Controller
{
    /**
     * নতুন সেশন সরাসরি শুরু করা
     */
    public function startNewSession(Request $request)
    {
        $request->validate([
            'session_title' => 'required|string|max:255',
        ]);

        $user = Auth::user();

        // আগে চেক করতে হবে কোনো একটিভ সেশন আছে কি না
        $activeExists = MonthSession::where('mess_id', $user->mess_id)
            ->where('is_active', true)
            ->exists();

        if ($activeExists) {
            return back()->withErrors(['error' => 'আগের সেশনটি আগে ক্লোজ করুন।']);
        }

        MonthSession::create([
            'mess_id'       => $user->mess_id,
            'manager_id'    => $user->id,
            'session_title' => $request->session_title,
            'start_date'    => now()->toDateString(),
            'is_active'     => true
        ]);

        return back()->with('status', 'নতুন সেশন শুরু হয়েছে!');
    }

    /**
     * সেশন ক্লোজ করা এবং পরবর্তী ম্যানেজার নির্বাচন করা (দায়িত্ব হস্তান্তর)
     */
    public function closeSession(Request $request)
    {
        $request->validate([
            'next_manager_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($request, $user) {
            // ১. বর্তমান একটিভ সেশন ক্লোজ করা
            MonthSession::where('mess_id', $user->mess_id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'end_date'  => now()->toDateString()
                ]);

            // ২. বর্তমান ম্যানেজারের রোল পরিবর্তন করে মেম্বার করা
            User::where('id', $user->id)->update(['role' => 'member']);

            // ৩. নতুন নির্বাচিত ইউজারকে ম্যানেজার বানানো
            User::where('id', $request->next_manager_id)->update(['role' => 'manager']);
        });

        return redirect()->back()->with('status', 'সফলভাবে দায়িত্ব হস্তান্তর এবং সেশন ক্লোজ হয়েছে!');
    }

    /**
     * সেশন তৈরি করা (কিন্তু একটিভ হবে না)
     */
    public function createUpcoming(Request $request)
    {
        $request->validate([
            'session_title' => 'required|string|max:255',
            'manager_id'    => 'required|exists:users,id',
        ]);

        $user = Auth::user();

        if ($user->role !== 'manager') {
            return back()->with('error', 'আপনার নতুন সেশন তৈরি করার অনুমতি নেই।');
        }

        MonthSession::create([
            'session_title' => $request->session_title,
            'mess_id'       => $user->mess_id,
            'manager_id'    => $request->manager_id,
            'is_active'     => false,
            'start_date'    => now()->toDateString(),
        ]);

        return back()->with('status', 'আগামী সেশনটি সফলভাবে তৈরি করা হয়েছে।');
    }

    /**
     * সেশন একটিভ করা (পুরনো সেশন ও ম্যানেজার অটো পরিবর্তন হবে)
     */
    public function activateSession($id)
    {
        if (Auth::user()->role !== 'manager') {
            return back()->with('error', 'আপনার এই পরিবর্তন করার অনুমতি নেই।');
        }

        $sessionToActivate = MonthSession::findOrFail($id);
        $messId = $sessionToActivate->mess_id;

        DB::transaction(function () use ($sessionToActivate, $messId) {
            // ১. বর্তমান মেসে যারাই ম্যানেজার আছে সবাইকে মেম্বার করা
            User::where('mess_id', $messId)
                ->where('role', 'manager')
                ->update(['role' => 'member']);

            // ২. ওই মেসের অন্য সব একটিভ সেশন বন্ধ করা
            MonthSession::where('mess_id', $messId)
                ->where('is_active', true)
                ->update(['is_active' => false, 'end_date' => now()->toDateString()]);

            // ৩. নতুন সেশনটি একটিভ করা
            $sessionToActivate->update(['is_active' => true]);

            // ৪. সেশনের ম্যানেজারকে 'manager' রোল দেওয়া
            User::where('id', $sessionToActivate->manager_id)->update(['role' => 'manager']);
        });

        return back()->with('success', 'সেশনটি একটিভ হয়েছে এবং দায়িত্ব হস্তান্তর সম্পন্ন হয়েছে।');
    }

    /**
     * সেশন ডিলিট করা
     */
    public function deleteSession($id)
    {
        if (Auth::user()->role !== 'manager') {
            return back()->with('error', 'আপনার ডিলিট করার অনুমতি নেই।');
        }

        $session = MonthSession::findOrFail($id);

        if ($session->is_active) {
            return back()->with('error', 'একটিভ সেশন ডিলিট করা সম্ভব নয়।');
        }

        $session->delete();
        return back()->with('success', 'সেশনটি সফলভাবে ডিলিট করা হয়েছে।');
    }
}
