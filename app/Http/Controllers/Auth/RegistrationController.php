<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\mess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function customRegister(Request $request)
    {
        // ১. ভ্যালিডেশন (এখানে 'exists:messes,id' এর বদলে 'invite_code' চেক হবে)
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|unique:users,phone|numeric',
            'password' => 'required|min:8|confirmed',
            'mess_id'  => 'nullable|exists:messes,invite_code', // এখানে invite_code চেক হবে
            'address'  => 'nullable|string'
        ], [
            'phone.unique'       => 'এই ফোন নম্বরটি অলরেডি ব্যবহার করা হয়েছে।',
            'email.unique'       => 'এই ইমেইলটি অলরেডি ব্যবহার করা হয়েছে।',
            'mess_id.exists'     => 'এই মেস ইনভাইট কোডটি সঠিক নয়।',
            'password.confirmed' => 'পাসওয়ার্ড দুটি মিলছে না।'
        ]);

        try {
            DB::beginTransaction();

            // ২. ইউজার তৈরি
            // এখানে mess_id কলামে আমরা সরাসরি স্ট্রিং ইনভাইট কোডটি সেভ করছি
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'address'  => $request->address,
                'mess_id'  => $request->mess_id, // ইউজার যে কোডটি দিয়েছে সেটিই সেভ হবে
                'password' => Hash::make($request->password),
                // যদি মেস কোড দেয় তবে সে 'member', না দিলে 'unassigned'
                'role'     => $request->mess_id ? 'member' : 'unassigned',
            ]);

            DB::commit();

            // ৩. লগইন করানো
            Auth::login($user);

            return redirect('/dashboard')->with('status', 'রেজিস্ট্রেশন সফল হয়েছে!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Registration Error: " . $e->getMessage());
            return back()->withErrors(['error' => 'ভুল হয়েছে: ' . $e->getMessage()])->withInput();
        }
    }
}
