@extends('layouts.main')

@section('content')
    <div class="min-h-screen font-bangla bg-[#fcfcfd] py-10 px-4">
        <div class="max-w-6xl mx-auto space-y-8">

            {{-- সেশন অ্যালার্ট মেসেজ --}}
            @if (session('error'))
                <div
                    class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold">
                    <i class="fas fa-exclamation-circle text-lg text-rose-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- হেডার প্যানেল --}}
            <div
                class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl shadow-inner">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800">আমার অনুমোদিত দোকানসমূহ</h2>
                        <p class="text-xs text-gray-400 mt-0.5">আপনি যে সকল দোকানে স্টাফ বা ম্যানেজার হিসেবে অনুমোদিত
                            (Active) আছেন</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('store.user-reg') }}"
                        class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-xs font-black px-4 py-2.5 rounded-xl transition-all">
                        <i class="fas fa-plus-circle mr-1"></i> নতুন দোকানের আবেদন
                    </a>
                    <span class="bg-gray-900 text-white text-xs font-black px-4 py-2.5 rounded-xl">
                        মোট শপ: {{ count($joined_stores) }} টি
                    </span>
                </div>
            </div>

            {{-- অনুমোদিত দোকানগুলোর কার্ড গ্রিড --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($joined_stores as $shop)
                    <div
                        class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-6">

                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-indigo-600 text-white rounded-2xl flex items-center justify-center text-lg shadow-md shadow-indigo-100">
                                    <i class="fas fa-store"></i>
                                </div>
                                <div>
                                    <h3 class="font-black text-gray-800 text-base">{{ $shop->name }}</h3>
                                    <p class="text-xs text-gray-400 mt-0.5">শপ আইডি: #{{ $shop->id }}</p>
                                </div>
                            </div>

                            {{-- রোল ব্যাজ --}}
                            <span
                                class="text-[10px] font-black px-3 py-1.5 rounded-xl uppercase tracking-wider {{ $shop->role == 'manager' ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-100' }}">
                                <i
                                    class="fas {{ $shop->role == 'manager' ? 'fa-user-shield' : 'fa-user' }} mr-1 text-[9px]"></i>
                                {{ $shop->role == 'manager' ? 'ম্যানেজার' : 'স্টাফ / মেম্বার' }}
                            </span>
                        </div>

                        {{-- কার্ড ফুটারে প্রবেশের বাটন --}}
                        <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                            <span class="text-xs text-emerald-600 font-bold flex items-center gap-1.5">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span> এপ্রুভড
                            </span>

                            {{-- এই বাটনে ক্লিক করলে মেম্বার ওই সুনির্দিষ্ট দোকানের একক ড্যাশবোর্ডে চলে যাবে --}}
                            <a href="{{ route('store.single.dashboard', $shop->id) }}"
                                class="bg-gray-900 hover:bg-gray-800 text-white text-xs font-black px-5 py-3 rounded-xl transition-all shadow-sm active:scale-95 flex items-center gap-2">
                                ড্যাশবোর্ডে প্রবেশ <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>

                    </div>
                @empty
                    {{-- কোনো অনুমোদিত দোকান না থাকলে এম্পটি স্টেট দেখাবে --}}
                    <div
                        class="col-span-1 md:col-span-2 lg:col-span-3 bg-white py-16 px-4 rounded-[2.5rem] border border-gray-100 text-center">
                        <div class="max-w-sm mx-auto space-y-3">
                            <div
                                class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-2xl mx-auto">
                                <i class="fas fa-store-slash"></i>
                            </div>
                            <h3 class="font-black text-gray-700 text-base">কোনো অনুমোদিত দোকান নেই!</h3>
                            <p class="text-xs text-gray-400 leading-relaxed">আপনি এখনো কোনো দোকানে কর্মী হিসেবে এপ্রুভড
                                হননি। নতুন কোনো দোকানে যুক্ত হতে উপরের "নতুন দোকানের আবেদন" বাটনে ক্লিক করুন।</p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection
