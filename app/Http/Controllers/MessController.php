<?php

namespace App\Http\Controllers;

use App\Models\mess;
use App\Models\User;
use App\Models\MonthSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class messController extends Controller
{
    // ১. প্রথমবার মেস তৈরি করা
    public function createmess(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            DB::beginTransaction();

            // ইউনিক ইনভাইট কোড জেনারেট
            $code = strtoupper(Str::random(6));

            // মেস তৈরি
            $mess = mess::create([
                'name' => $request->name,
                'invite_code' => $code,
                'creator_id' => Auth::id(), // কে তৈরি করলো তার রেকর্ড
            ]);

            // ইউজারের ডাটা আপডেট
            $user = User::find(Auth::id());
            $user->mess_id = $code;
            $user->role = 'manager';
            $user->save();

            // প্রথম মাসের সেশন শুরু (সৃষ্টিকারী নিজেই প্রথম মাসের ম্যানেজার)
            MonthSession::create([
                'mess_id'        => $code,           // মেস আইডি
                'manager_id'     => $user->id,           // ম্যানেজারের আইডি
                'session_title'  => now()->format('F Y'), // আপনার মাইগ্রেশনে 'session_title' আছে
                'start_date'     => now()->format('Y-m-d'), // আপনার মাইগ্রেশনে 'start_date' আছে
                'is_active'      => true
            ]);

            DB::commit();

            return redirect()->route('dashboard')
                ->with('status', 'সফলভাবে মেস তৈরি হয়েছে!')
                ->with('invite_code', $code);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'ভুল হয়েছে: ' . $e->getmessage()]);
        }
    }

    // ২. ইনভাইট কোড দিয়ে মেসে জয়েন করা
    public function joinmess(Request $request)
    {
        $request->validate([
            'invite_code' => 'required|string|exists:messes,invite_code'
        ], [
            'invite_code.exists' => 'এই মেস কোডটি সঠিক নয়।'
        ]);

        $user = User::find(Auth::id());

        // ইউজার অলরেডি কোনো মেসে আছে কি না চেক (অপশনাল)
        if ($user->mess_id) {
            return back()->withErrors(['error' => 'আপনি অলরেডি একটি মেসে যুক্ত আছেন।']);
        }

        $user->mess_id = $request->invite_code;
        $user->role = 'member'; // নতুন জয়েন করলে সবসময় মেম্বার হবে
        $user->save();

        return redirect()->route('dashboard')->with('status', 'মেসে জয়েন করা সফল হয়েছে!');
    }

    // ৩. নতুন মাস শুরু এবং দায়িত্ব হস্তান্তর (ম্যানেজার পরিবর্তন)
    public function startNewMonth(Request $request)
    {
        // ভ্যালিডেশন: পরবর্তী ম্যানেজার কে হবে তা সিলেক্ট করা বাধ্যতামূলক
        $request->validate([
            'next_manager_id' => 'required|exists:users,id'
        ]);

        $currentManager = User::find(Auth::id());

        // সিকিউরিটি চেক
        if ($currentManager->role !== 'manager') {
            return back()->withErrors(['error' => 'শুধুমাত্র বর্তমান ম্যানেজার নতুন মাস শুরু করতে পারেন।']);
        }

        try {
            DB::beginTransaction();

            // মেস খুঁজে বের করা
            $mess = mess::where('invite_code', $currentManager->mess_id)->first();

            // ১. আগের সব সেশন বন্ধ করা
            MonthSession::where('mess_id', $mess->id)->update(['is_active' => false]);

            // ২. নতুন সেশন তৈরি (নতুন ম্যানেজার অ্যাসাইন)
            MonthSession::create([
                'mess_id'    => $mess->id,
                'manager_id' => $request->next_manager_id,
                'month_name' => now()->format('F-Y'),
                'is_active'  => true
            ]);

            // ৩. দায়িত্ব হস্তান্তর (Role swapping)
            // পুরাতন ম্যানেজার এখন মেম্বার
            $currentManager->role = 'member';
            $currentManager->save();

            // নতুন সিলেক্ট করা ইউজার এখন ম্যানেজার
            $nextManager = User::find($request->next_manager_id);
            $nextManager->role = 'manager';
            $nextManager->save();

            DB::commit();

            return redirect()->route('dashboard')->with('status', 'নতুন মাসের দায়িত্ব হস্তান্তর সফল হয়েছে!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'ভুল হয়েছে: ' . $e->getmessage()]);
        }
    }
}
