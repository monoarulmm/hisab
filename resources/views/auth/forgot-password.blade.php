@extends('layouts.main')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 bg-[#f8fafc] font-bangla">
        {{-- মেইন কার্ড --}}
        <div
            class="max-w-md w-full bg-white border border-gray-100 p-10 rounded-[3rem] shadow-2xl shadow-indigo-100/50 relative overflow-hidden">

            {{-- ডেকোরেশন এলিমেন্ট (সফট গ্লো) --}}
            <div class="absolute -top-20 -right-20 w-40 h-40 bg-indigo-50 blur-[50px] rounded-full"></div>
            <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-rose-50 blur-[50px] rounded-full"></div>

            <div class="text-center mb-10 relative">
                {{-- লোগো বা আইকন হোল্ডার --}}
                <div class="inline-block p-4 bg-indigo-50 rounded-[2rem] mb-4">
                    <i class="fas fa-key text-indigo-600 text-2xl"></i>
                </div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">
                    Reset <span class="text-indigo-600">Password</span>
                </h2>
                <p class="text-gray-400 text-[10px] font-black uppercase mt-3 tracking-[0.2em]">
                    নিরাপদ মেস ম্যানেজমেন্টের শুরু এখানেই
                </p>
            </div>

            {{-- স্ট্যাটাস মেসেজ --}}
            @if (session('status'))
                <div
                    class="bg-emerald-50 border border-emerald-100 text-emerald-600 text-[11px] p-4 rounded-2xl mb-6 flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <span class="font-bold">{{ session('status') }}</span>
                </div>
            @endif

            <form action="{{ route('password.request') }}" method="POST" class="space-y-6 relative">
                @csrf

                <div class="space-y-2">
                    <label class="text-[10px] text-gray-400 font-black uppercase ml-2 tracking-widest">
                        Email or Phone Number
                    </label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-300 group-focus-within:text-indigo-500 transition-colors">
                            <i class="fas fa-user-circle"></i>
                        </span>
                        <input type="text" name="identifier" required
                            class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pl-11 text-gray-700 placeholder-gray-300 focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 outline-none transition-all text-sm font-bold"
                            placeholder="example@mail.com or 017XXXXXXXX">
                    </div>
                    @error('identifier')
                        <p class="text-rose-500 text-[9px] mt-2 ml-2 font-bold uppercase tracking-tighter">
                            <i class="fas fa-exclamation-triangle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl hover:bg-indigo-700 transition-all uppercase text-xs tracking-widest shadow-xl shadow-indigo-100 active:scale-[0.98]">
                    Send Reset Request
                </button>
            </form>

            <div class="mt-10 text-center border-t border-gray-50 pt-8">
                <a href="{{ route('login') }}"
                    class="text-gray-400 text-[11px] font-black uppercase tracking-widest hover:text-indigo-600 transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> লগইন পেজে ফিরে যান
                </a>
            </div>
        </div>
    </div>
@endsection
