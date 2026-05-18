@extends('layouts.main')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 bg-[#f8fafc] font-bangla">
        {{-- মেইন কার্ড --}}
        <div
            class="max-w-md w-full bg-white border border-gray-100 p-10 rounded-[3rem] shadow-2xl shadow-indigo-100/50 relative overflow-hidden">

            {{-- ডেকোরেশন এলিমেন্ট --}}
            <div class="absolute -top-20 -right-20 w-40 h-40 bg-indigo-50 blur-[50px] rounded-full"></div>
            <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-emerald-50 blur-[50px] rounded-full"></div>

            <div class="text-center mb-10 relative">
                {{-- আইকন হোল্ডার --}}
                <div class="inline-block p-4 bg-indigo-50 rounded-[2rem] mb-4 shadow-inner">
                    <i class="fas fa-lock-open text-indigo-600 text-2xl"></i>
                </div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">
                    New <span class="text-indigo-600">Password</span>
                </h2>
                <p class="text-gray-400 text-[10px] font-black uppercase mt-3 tracking-[0.2em]">
                    আপনার নতুন ও শক্তিশালী পাসওয়ার্ডটি সেট করুন
                </p>
            </div>

            <form action="{{ route('password.reset.new') }}" method="POST" class="space-y-6 relative">
                @csrf

                {{-- নিউ পাসওয়ার্ড --}}
                <div class="space-y-2">
                    <label class="text-[10px] text-gray-400 font-black uppercase ml-2 tracking-widest">
                        New Password
                    </label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-300 group-focus-within:text-indigo-500 transition-colors">
                            <i class="fas fa-shield-alt text-sm"></i>
                        </span>
                        <input type="password" name="password" required
                            class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pl-11 text-gray-700 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 outline-none transition-all font-bold"
                            placeholder="••••••••">
                    </div>
                </div>

                {{-- কনফার্ম পাসওয়ার্ড --}}
                <div class="space-y-2">
                    <label class="text-[10px] text-gray-400 font-black uppercase ml-2 tracking-widest">
                        Confirm Password
                    </label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-300 group-focus-within:text-indigo-500 transition-colors">
                            <i class="fas fa-check-double text-sm"></i>
                        </span>
                        <input type="password" name="password_confirmation" required
                            class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pl-11 text-gray-700 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 outline-none transition-all font-bold"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-rose-500 text-[9px] mt-2 ml-2 font-bold uppercase tracking-tighter">
                            <i class="fas fa-exclamation-triangle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl hover:bg-indigo-700 transition-all uppercase text-xs tracking-widest shadow-xl shadow-indigo-100 active:scale-[0.98]">
                    Update Password
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">
                    পাসওয়ার্ডটি অবশ্যই মনে রাখার মতো এবং সুরক্ষিত হতে হবে।
                </p>
            </div>
        </div>
    </div>
@endsection
