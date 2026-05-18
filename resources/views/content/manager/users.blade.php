@extends('layouts.main')

@section('content')
    <div class="max-w-5xl mx-auto space-y-8 font-bangla pb-20 px-4 md:px-0">

        {{-- সাকসেস বা এরর মেসেজ অ্যালার্ট --}}
        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl flex items-center gap-3 animate-bounce">
                <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
                <p class="text-sm font-bold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl flex items-center gap-3">
                <i class="fas fa-exclamation-triangle text-red-500 text-lg"></i>
                <p class="text-sm font-bold text-red-800">{{ session('error') }}</p>
            </div>
        @endif

        {{-- হেডার সেকশন --}}
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-8 rounded-[2.5rem] shadow-xl shadow-emerald-100/50 border border-emerald-50">
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">মেম্বার ম্যানেজমেন্ট</h2>
                <p class="text-[10px] text-slate-400 mt-1 uppercase font-black tracking-widest opacity-80">নতুন মেম্বার যুক্ত
                    করুন ও পাসওয়ার্ড ইমেইল করুন</p>
            </div>
            <div class="flex items-center gap-2 bg-emerald-50 px-4 py-2 rounded-2xl border border-emerald-100">
                <span class="text-xs font-black text-emerald-700 uppercase tracking-tighter">মোট মেম্বার:
                    {{ count($users) }}</span>
            </div>
        </div>

        {{-- নতুন ইউজার তৈরির ফর্ম --}}
        <div
            class="bg-white p-8 rounded-[3rem] shadow-xl shadow-emerald-100/20 border border-emerald-50 relative overflow-hidden">
            <form action="{{ route('manager.users.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    {{-- নাম --}}
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">মেম্বারের
                            নাম</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="উদা: আব্দুল্লাহ"
                            required
                            class="w-full p-4 bg-slate-50 border @error('name') border-red-300 @else border-slate-100 @enderror rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm font-bold">
                        @error('name')
                            <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ইমেইল --}}
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">ইমেইল
                            এড্রেস</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="example@mail.com"
                            required
                            class="w-full p-4 bg-slate-50 border @error('email') border-red-300 @else border-slate-100 @enderror rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm font-bold">
                        @error('email')
                            <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ফোন নম্বর --}}
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">ফোন
                            নম্বর</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="017XXXXXXXX" required
                            class="w-full p-4 bg-slate-50 border @error('phone') border-red-300 @else border-slate-100 @enderror rounded-2xl focus:ring-2 focus:ring-emerald-500 outline-none transition-all text-sm font-bold">
                        @error('phone')
                            <span class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-5 bg-[#064E3B] text-white font-black rounded-2xl hover:bg-emerald-800 transition-all shadow-lg shadow-emerald-100 flex items-center justify-center gap-2 uppercase text-xs tracking-[0.2em]">
                    <i class="fas fa-paper-plane text-xs"></i> তৈরি ও মেইল করুন
                </button>
            </form>
        </div>

        {{-- ইউজার লিস্ট টেবিল --}}
        <div class="bg-white rounded-[3rem] shadow-xl shadow-emerald-100/20 border border-emerald-50 overflow-hidden">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">বর্তমান মেম্বার লিস্ট</h3>
            </div>
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">
                            <th class="px-8 py-5">মেম্বার</th>
                            <th class="px-8 py-5">কন্টাক্ট ইনফো</th>
                            <th class="px-8 py-5 text-center">স্ট্যাটাস</th>
                            <th class="px-8 py-5 text-center">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($users as $user)
                            <tr class="group hover:bg-emerald-50/30 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="relative">
                                            <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=10b981&color=fff"
                                                class="w-10 h-10 rounded-2xl shadow-sm border-2 border-white group-hover:border-emerald-200 transition-all">
                                            <div
                                                class="absolute -bottom-1 -right-1 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full">
                                            </div>
                                        </div>
                                        <span class="text-sm font-black text-slate-700">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs font-bold text-slate-600 flex items-center gap-2">
                                            <i class="fas fa-envelope text-[10px] opacity-40"></i> {{ $user->email }}
                                        </span>
                                        <span class="text-[10px] font-black text-slate-400 flex items-center gap-2">
                                            <i class="fas fa-phone text-[9px] opacity-40"></i> {{ $user->phone ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span
                                        class="inline-flex items-center px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-full text-[9px] font-black uppercase tracking-widest">
                                        Active
                                    </span>
                                </td>
                                {{-- রিমুভ বাটন --}}
                                <td class="px-8 py-5 text-center">
                                    <button type="button"
                                        onclick="confirmSuspend({{ $user->id }}, '{{ $user->name }}')"
                                        class="inline-flex items-center px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all rounded-xl text-[9px] font-black uppercase tracking-widest border border-rose-100">
                                        <i class="fas fa-user-slash mr-1"></i> রিমুভ করুন
                                    </button>

                                    {{-- লুকানো ফর্ম যা জাভাস্ক্রিপ্ট দিয়ে সাবমিট হবে --}}
                                    <form id="suspend-form-{{ $user->id }}"
                                        action="{{ route('manager.users.suspend', $user->id) }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-8 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3 opacity-30">
                                        <i class="fas fa-users-slash text-4xl"></i>
                                        <span class="text-xs font-black uppercase tracking-widest">এখনো কোনো মেম্বার যুক্ত
                                            করা হয়নি</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <script>
        function confirmSuspend(userId, userName) {
            Swal.fire({
                title: 'আপনি কি নিশ্চিত?',
                text: userName + "-কে মেস থেকে রিমুভ করা হবে!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48', // rose-600
                cancelButtonColor: '#64748b', // slate-500
                confirmButtonText: 'হ্যাঁ, রিমুভ করুন!',
                cancelButtonText: 'বাতিল',
                borderRadius: '2rem',
                customClass: {
                    popup: 'rounded-[2rem] font-bangla',
                    confirmButton: 'rounded-xl font-bold px-6 py-3',
                    cancelButton: 'rounded-xl font-bold px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // ফর্ম সাবমিট করা
                    document.getElementById('suspend-form-' + userId).submit();
                }
            })
        }
    </script>
@endsection
