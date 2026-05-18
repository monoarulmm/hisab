@extends('layouts.main')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 bg-[#f8fafc] font-bangla">
        {{-- মেইন কার্ড --}}
        <div
            class="max-w-md w-full bg-white border border-gray-100 p-10 rounded-[3rem] shadow-2xl shadow-indigo-100/50 relative overflow-hidden">

            {{-- ডেকোরেশন গ্লো --}}
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-50 blur-[80px] rounded-full"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-rose-50 blur-[80px] rounded-full"></div>

            <div class="text-center mb-10 relative">
                <div class="inline-block p-5 bg-indigo-50 rounded-[2rem] mb-5 shadow-inner">
                    <i class="fas fa-shield-alt text-indigo-600 text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Verify <span class="text-indigo-600">OTP</span>
                </h2>
                <p class="text-gray-400 text-[10px] font-black uppercase mt-3 tracking-[0.2em] leading-relaxed">
                    @if (filter_var(session('reset_identifier'), FILTER_VALIDATE_EMAIL))
                        আপনার ইমেইলে পাঠানো ৪ ডিজিটের কোডটি দিন
                    @else
                        আপনার ফোনে পাঠানো ৪ ডিজিটের কোডটি দিন
                    @endif
                </p>
            </div>

            {{-- ওটিপি ফর্ম --}}
            <form action="{{ route('password.otp.verify') }}" method="POST" class="space-y-8 relative">
                @csrf
                <div class="relative group">
                    <input type="text" name="otp" maxlength="4" required
                        class="w-full bg-gray-50 border border-gray-100 rounded-3xl p-6 text-center text-4xl font-black tracking-[0.5em] text-indigo-600 outline-none focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all shadow-inner"
                        placeholder="0000" autofocus autocomplete="one-time-code">

                    @error('otp')
                        <div
                            class="bg-rose-50 border border-rose-100 rounded-2xl p-4 mt-4 flex items-center justify-center gap-2">
                            <i class="fas fa-exclamation-circle text-rose-500 text-xs"></i>
                            <p class="text-rose-500 text-[10px] font-black uppercase tracking-tighter">{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-black py-5 rounded-[1.5rem] uppercase text-xs tracking-widest hover:bg-indigo-700 transform hover:-translate-y-1 transition-all shadow-xl shadow-indigo-200 active:scale-95">
                    Verify & Proceed
                </button>
            </form>

            {{-- রিসেন্ড সেকশন --}}
            <div class="mt-12 text-center border-t border-gray-50 pt-8 relative">
                <form action="{{ route('password.otp.resend') }}" method="POST" id="resend-form">
                    @csrf
                    <input type="hidden" name="identifier" value="{{ session('reset_identifier') }}">

                    <div id="timer-container" class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-full">
                            <i class="far fa-clock text-gray-400 text-xs"></i>
                            <span class="text-indigo-600 font-black text-sm" id="timer">03:00</span>
                        </div>

                        <p id="timer-text"
                            class="text-gray-400 text-[10px] font-black uppercase tracking-widest leading-relaxed">
                            কোড পাননি? পুনরায় পাঠানোর জন্য অপেক্ষা করুন
                        </p>

                        <button type="submit" id="resend-btn" disabled
                            class="text-gray-400 font-black uppercase text-[11px] tracking-widest disabled:opacity-30 disabled:cursor-not-allowed hover:text-indigo-600 transition-all border-b-2 border-transparent hover:border-indigo-500 pb-1">
                            Resend New OTP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- জাভাস্ক্রিপ্ট: localStorage টাইমার (পেজ রিফ্রেশ দিলেও টাইম রিসেট হবে না) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const timerElement = document.getElementById('timer');
            const resendBtn = document.getElementById('resend-btn');
            const timerText = document.getElementById('timer-text');
            const totalTime = 180; // ৩ মিনিট

            let savedStartTime = localStorage.getItem('otp_timer_start');
            let currentTime = Math.floor(Date.now() / 1000);
            let timeLeft;

            if (savedStartTime) {
                let elapsedTime = currentTime - parseInt(savedStartTime);
                timeLeft = totalTime - elapsedTime;
                if (timeLeft <= 0) timeLeft = 0;
            } else {
                timeLeft = totalTime;
                localStorage.setItem('otp_timer_start', currentTime);
            }

            function updateTimerDisplay(seconds) {
                let m = Math.floor(seconds / 60);
                let s = seconds % 60;
                timerElement.innerText = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            }

            const countdown = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    updateTimerDisplay(0);
                    resendBtn.disabled = false;
                    resendBtn.classList.remove('text-gray-400');
                    resendBtn.classList.add('text-indigo-600');
                    timerText.innerHTML = "এখন আপনি নতুন কোড পাঠাতে পারবেন";
                    localStorage.removeItem('otp_timer_start');
                } else {
                    updateTimerDisplay(timeLeft);
                    timeLeft--;
                }
            }, 1000);

            resendBtn.addEventListener('click', () => {
                localStorage.removeItem('otp_timer_start');
            });
        });
    </script>
@endsection
