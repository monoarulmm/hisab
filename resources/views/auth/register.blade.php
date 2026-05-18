@extends('layouts.main')

@section('content')
    <div class="max-w-xl w-full mx-auto px-4 py-10">

        {{-- এরর মেসেজ ডিসপ্লে --}}
        @if ($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 p-4 mb-6 rounded-2xl shadow-sm">
                <ul class="text-rose-600 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-circle text-[6px] mr-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow-2xl rounded-3xl p-8 border border-emerald-50">
            <h2 class="text-3xl font-black text-center text-emerald-800 mb-2 font-bangla">নতুন অ্যাকাউন্ট</h2>
            <p class="text-center text-slate-500 mb-8 text-sm">সঠিক তথ্য দিয়ে যুক্ত হন</p>

            <form action="/custom-register" method="POST" id="registration_form" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">নাম</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="block w-full px-4 py-3.5 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none"
                            placeholder="আপনার নাম">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">ইমেইল</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="block w-full px-4 py-3.5 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none"
                            placeholder="mail@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">ফোন নম্বর</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-emerald-600">
                                <i class="fas fa-phone-alt"></i>
                            </span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required
                                class="block w-full pl-10 pr-4 py-3.5 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none"
                                placeholder="017XXXXXXXX">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-emerald-700 uppercase mb-2">মেস আইডি (ঐচ্ছিক)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-emerald-400">
                                <i class="fas fa-hashtag"></i>
                            </span>
                            <input type="text" name="mess_id" value="{{ old('mess_id') }}"
                                class="block w-full pl-10 pr-4 py-3.5 border border-emerald-100 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none"
                                placeholder="মেস কোড">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">ঠিকানা</label>
                    <textarea name="address" rows="2"
                        class="block w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('address') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">পাসওয়ার্ড</label>
                        <input type="password" name="password" required
                            class="block w-full px-4 py-3.5 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">নিশ্চিত করুন</label>
                        <input type="password" name="password_confirmation" required
                            class="block w-full px-4 py-3.5 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-600 text-white font-bold py-4 rounded-2xl hover:bg-emerald-700 active:scale-95 transition-all shadow-xl">
                    অ্যাকাউন্ট তৈরি করুন <i class="fas fa-user-plus ml-2"></i>
                </button>
            </form>
        </div>
    </div>
@endsection
