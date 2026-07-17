@extends('layouts.main')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-10 bg-[#f8fafc] font-bangla">
        <div class="max-w-md w-full">
            {{-- মেইন কার্ড --}}
            <div
                class="bg-white border border-gray-100 shadow-2xl shadow-indigo-100/50 rounded-[3rem] p-8 md:p-12 relative overflow-hidden">

                {{-- ব্যাকগ্রাউন্ড ডেকোরেশন --}}
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-50 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-rose-50 rounded-full blur-3xl"></div>

                <div class="text-center mb-10 relative">
                    {{-- লোগো হোল্ডার --}}
                    <div
                        class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-200 rotate-3">
                        <i class="fas fa-fingerprint text-white text-2xl"></i>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tighter">
                        Quick <span class="text-indigo-600">Hisab</span>
                    </h2>
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] mt-2">আপনার অ্যাকাউন্ট
                        অ্যাক্সেস করুন</p>
                </div>

                {{-- সেশন মেসেজ --}}
                @if (session('error'))
                    <div
                        class="bg-rose-50 border border-rose-100 text-rose-500 text-[11px] font-bold p-4 rounded-2xl mb-6 flex items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div
                        class="bg-emerald-50 border border-emerald-100 text-emerald-500 text-[11px] font-bold p-4 rounded-2xl mb-6 flex items-center gap-3">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-6 relative">
                    @csrf

                    {{-- আইডেন্টিটি ফিল্ড --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Email or
                            Phone Number</label>
                        <div class="relative group">
                            <span
                                class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-600 transition-colors">
                                <i class="fas fa-user-alt text-sm"></i>
                            </span>
                            <input type="text" name="login_identity" value="{{ old('login_identity') }}" required
                                class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pl-12 text-gray-700 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-600 outline-none transition-all placeholder:text-gray-300 font-bold text-sm"
                                placeholder="example@mail.com or 017XXXXXXXX">
                        </div>
                        @error('login_identity')
                            <p class="text-rose-500 text-[9px] mt-1 ml-2 font-bold uppercase">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- পাসওয়ার্ড ফিল্ড --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Secure
                            Password</label>
                        <div class="relative group">
                            <span
                                class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-600 transition-colors">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" name="password" required
                                class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pl-12 text-gray-700 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-600 outline-none transition-all placeholder:text-gray-300 font-bold"
                                placeholder="••••••••">
                        </div>
                    </div>

                    {{-- রিমেম্বার মি এবং ফরগট পাসওয়ার্ড --}}
                    <div class="flex items-center justify-between px-1">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="remember"
                                class="w-4 h-4 rounded border-gray-200 bg-gray-50 text-indigo-600 focus:ring-0">
                            <span
                                class="text-[10px] font-black text-gray-400 uppercase group-hover:text-indigo-600 transition">আমাকে
                                মনে রাখুন</span>
                        </label>
                        <a href="{{ route('password.request') }}"
                            class="text-[10px] font-black text-indigo-600 uppercase hover:underline tracking-tighter">পাসওয়ার্ড
                            ভুলে গেছেন?</a>
                    </div>

                    {{-- সাইন ইন বাটন --}}
                    <button type="submit"
                        class="w-full bg-indigo-600 text-white font-black py-5 rounded-2xl hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-100 transition-all uppercase tracking-widest text-xs active:scale-95 transform">
                        Sign In Now <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </form>

                {{-- রেজিস্ট্রেশন লিঙ্ক --}}
                <div class="mt-12 text-center">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">
                        আপনার কি অ্যাকাউন্ট নেই?
                        <a href="{{ route('register') }}"
                            class="text-indigo-600 hover:underline ml-1 font-black">রেজিস্ট্রেশন করুন</a>
                    </p>
                </div>
            </div>

            {{-- ফুটার কপিরাইট --}}
            <p class="mt-8 text-center text-gray-400 text-[9px] font-bold uppercase tracking-[0.3em]">
                &copy; {{ date('Y') }} Quick Hisab • Smart Management Solution
            </p>
        </div>
    </div>
@endsection
