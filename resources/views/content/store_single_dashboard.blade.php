@extends('layouts.main')

@section('content')
    <div class="min-h-screen font-bangla bg-[#fcfcfd] py-10 px-4">
        <div class="max-w-6xl mx-auto space-y-8">

            {{-- সেশন অ্যালার্ট মেসেজ (সাকসেস বা এরর হ্যান্ডেল করার জন্য) --}}
            @if (session('success'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold animate-fade-in">
                    <i class="fas fa-check-circle text-lg text-emerald-500"></i>
                    {{ session('success') }}
                </div>
            @endif

            {{-- হেডার ও ব্যাক বাটন --}}
            <div
                class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 bg-indigo-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <i class="fas fa-user-shield text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800">{{ $store->name }}</h2>
                        <p class="text-xs text-gray-400 mt-0.5">স্টাফ প্যানেল — দোকান আইডি: #{{ $store->id }}</p>
                    </div>
                </div>

                {{-- কুইক অ্যাকশন বোতামের লিংকসমূহ --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('my.stores') }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black px-4 py-3 rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> দোকান পরিবর্তন
                    </a>

                    {{-- নির্দিষ্ট স্টোরের জন্য POS বা নতুন ইনভয়েস ক্রিয়েট করার লিংক --}}
                    <a href="{{ route('pos.create', $store->id) }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black px-4 py-3 rounded-xl transition-all shadow-md shadow-indigo-200 flex items-center gap-2">
                        <i class="fas fa-calculator"></i> নতুন বিক্রি / POS
                    </a>
                    <a href="{{ route('pos.history', $store->id) }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black px-4 py-3 rounded-xl transition-all shadow-md shadow-indigo-200 flex items-center gap-2">
                        <i class="fas fa-calculator"></i> All বিক্রি
                    </a>
                </div>
            </div>

            {{-- কাউন্টার কার্ডস --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- আজকের মোট বিক্রি কার্ড -->
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">আপনার আজকের
                            বিক্রি</span>
                        <h3 class="text-2xl font-black text-gray-800">৳ {{ number_format($today_sales, 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-wallet text-lg"></i>
                    </div>
                </div>

                <!-- মোট প্রোডাক্ট স্টক কাউন্ট কার্ড -->
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">দোকানের মোট
                            প্রোডাক্ট</span>
                        <h3 class="text-2xl font-black text-gray-800">{{ $total_products }} টি</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-box text-lg"></i>
                    </div>
                </div>

                <!-- আপনার পদবী / মেম্বারশিপ রোল কার্ড -->
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">আপনার পদবী</span>
                        <h3 class="text-xl font-black text-indigo-600 uppercase tracking-wider">
                            {{ $membership->role ?? 'Staff' }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-id-badge text-lg"></i>
                    </div>
                </div>
            </div>

            {{-- লেনদেন বা ইনভয়েস ইতিহাস এন্ট্রি লিস্ট --}}
            <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-100/10 space-y-6">
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-50 pb-4">
                    <div>
                        <h3 class="text-lg font-black text-gray-800">আপনার সাম্প্রতিক কেনাবেচার রেকর্ডস</h3>
                        <p class="text-xs text-gray-400 mt-1">এই দোকানে আপনার জেনারেট করা বা ইনপুট দেওয়া শেষ লেনদেনগুলোর
                            তালিকা।</p>
                    </div>

                    {{-- এই স্টোরের সম্পূর্ণ ইনভয়েস হিস্ট্রি পেজের লিংক --}}
                    <a href="{{ route('pos.history', $store->id) }}"
                        class="bg-gray-900 hover:bg-gray-800 text-white text-xs font-black px-4 py-2.5 rounded-xl transition-all shadow-sm flex items-center gap-1.5 self-start sm:self-center">
                        <i class="fas fa-history text-[10px]"></i> সম্পূর্ণ হিস্ট্রি দেখুন
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">তারিখ ও সময়
                                </th>
                                <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">ইনভয়েস আইডি /
                                    বিবরণ</th>
                                <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider text-right">
                                    টাকার পরিমাণ</th>
                                <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-wider text-right">
                                    অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recent_transactions as $tx)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <!-- তারিখ ও সময় -->
                                    <td class="py-4 text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($tx->created_at)->format('d M, Y h:i A') }}
                                    </td>
                                    <!-- ইনভয়েস নং ও ক্রেতার নাম -->
                                    <td class="py-4 text-sm text-gray-700 font-bold">
                                        <span class="text-indigo-600">#{{ $tx->invoice_no }}</span>
                                        <span class="text-xs text-gray-400 font-normal block">ক্রেতা:
                                            {{ $tx->customer_name }}</span>
                                    </td>
                                    <!-- মোট বিল (এখানে $tx->amount বদলে $tx->total_amount করা হয়েছে) -->
                                    <td class="py-4 text-right font-black text-gray-800">
                                        ৳ {{ number_format($tx->total_amount, 2) }}
                                    </td>
                                    <!-- অ্যাকশন বাটনসমূহ -->
                                    <td class="py-4 text-right space-x-2">
                                        <a href="{{ route('pos.invoice', $tx->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 text-xs font-bold inline-flex items-center gap-1">
                                            <i class="fas fa-eye text-[10px]"></i> দেখুন
                                        </a>

                                        <a href="{{ route('pos.invoice.download', $tx->id) }}"
                                            class="text-emerald-600 hover:text-emerald-900 text-xs font-bold inline-flex items-center gap-1">
                                            <i class="fas fa-download text-[10px]"></i> ডাউনলোড
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center text-sm text-gray-400 font-bold">
                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <div
                                                class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-300">
                                                <i class="fas fa-receipt text-xl"></i>
                                            </div>
                                            <p>কোনো সাম্প্রতিক লেনদেন বা ইনভয়েস রেকর্ড পাওয়া যায়নি।</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
