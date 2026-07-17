@extends('layouts.main')

@section('content')
    <div class="min-h-screen font-bangla bg-[#fcfcfd] py-10 px-4">
        <div class="max-w-6xl mx-auto space-y-8">

            {{-- টপ অ্যালার্ট / সেশন মেসেজ --}}
            @if (session('success'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold animate-fade-in">
                    <i class="fas fa-check-circle text-lg text-emerald-500"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold animate-fade-in">
                    <i class="fas fa-exclamation-circle text-lg text-rose-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- ড্যাশবোর্ড হেডার ও কুইক অ্যাকশন বোতাম --}}
            <div
                class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200">
                        <i class="fas fa-store text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800">{{ $store->name }}</h2>
                        <p class="text-xs text-gray-400 mt-0.5">দোকানের সার্বিক পরিস্থিতি এবংスタッフ ম্যানেজমেন্ট প্যানেল</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="#"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black px-4 py-3 rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-history"></i> হিস্ট্রি রেকর্ড
                    </a>
                    <a href="#"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-black px-4 py-3 rounded-xl transition-all shadow-md shadow-blue-200 flex items-center gap-2">
                        <i class="fas fa-shopping-cart"></i> নতুন কেনাবেচা
                    </a>
                </div>
            </div>

            {{-- স্ট্যাটস কাউন্টার কার্ডস --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">আজকের বেচাকেনা</span>
                        <h3 class="text-2xl font-black text-gray-800">৳ ০.০০</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-lg"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">চলতি স্টাফ
                            (Active)</span>
                        <h3 class="text-2xl font-black text-gray-800">১ জন</h3>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">পেন্ডিং
                            রিকোয়েস্ট</span>
                        <h3 class="text-2xl font-black text-amber-600">{{ count($pending_requests) }} টি</h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-clock text-lg"></i>
                    </div>
                </div>
            </div>

            {{-- মূল মডিউল: ইউজার রিকোয়েস্ট এপ্রুভাল এরিয়া --}}
            @if ($is_manager)
                <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-100/10 space-y-6">
                    <div class="flex items-center justify-between border-b border-gray-50 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-gray-800">পেন্ডিং স্টাফ রিকোয়েস্ট</h3>
                            <p class="text-xs text-gray-400 mt-1">যারা এই দোকানে যুক্ত হতে আবেদন করেছেন তাদের লিস্ট।</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                        আবেদনকারীর নাম</th>
                                    <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">অনুরোধকৃত
                                        রোল</th>
                                    <th
                                        class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider text-right">
                                        অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($pending_requests as $user)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="py-4 text-sm font-bold text-gray-700 flex items-center gap-2">
                                            <div
                                                class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 text-xs font-black">
                                                {{ mb_substr($user->user_name, 0, 1) }}
                                            </div>
                                            {{ $user->user_name }}
                                        </td>
                                        <td class="py-4">
                                            <span
                                                class="text-[10px] font-bold bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-md uppercase tracking-wider">
                                                <i class="fas fa-user-tag text-[9px] mr-0.5"></i>
                                                {{ $user->role }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-right">
                                            <form action="{{ route('store.approve-member', [$store->id, $user->user_id]) }}"
                                                method="POST" class="inline-block">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black px-4 py-2.5 rounded-xl transition-all shadow-md shadow-emerald-100 active:scale-95 inline-flex items-center gap-1.5">
                                                    <i class="fas fa-check text-[10px]"></i> এপ্রুভ করুন
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-12 text-center text-sm font-bold text-gray-400">
                                            <div class="flex flex-col items-center justify-center space-y-2">
                                                <i class="fas fa-folder-open text-3xl text-gray-200"></i>
                                                <p>এই মুহূর্তে কোনো নতুন স্টাফ রিকোয়েস্ট নেই।</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection
