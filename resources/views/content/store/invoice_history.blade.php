@extends('layouts.main')

@section('content')
    <div class="max-w-6xl mx-auto p-6 font-bangla space-y-6">

        {{-- সার্চ সেকশন এবং টাইটেল --}}
        <div
            class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div>
                <h2 class="text-xl font-black text-gray-800 flex items-center gap-2">
                    <i class="fas fa-history text-indigo-600"></i> লেনদেনের ইতিহাস 📜
                </h2>
                <p class="text-xs text-gray-400 mt-1">কাস্টমারের নাম বা ফোন নাম্বার দিয়ে সহজে খুঁজে বের করুন</p>
            </div>

            {{-- সার্চ ফর্ম --}}
            {{-- সার্চ ফর্ম এবং এক্সপোর্ট বাটন --}}
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <form action="{{ url()->current() }}" method="GET" class="w-full md:w-80 relative">
                    <div class="relative flex items-center">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="কাস্টমারের নাম, ফোন বা ঠিকানা..."
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 pl-4 pr-12 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none">

                        @if (request('search'))
                            <a href="{{ url()->current() }}"
                                class="absolute right-12 text-gray-400 hover:text-gray-600 transition p-1">
                                <i class="fas fa-times-circle"></i>
                            </a>
                        @endif

                        <button type="submit"
                            class="absolute right-3 text-indigo-600 hover:text-indigo-800 transition p-2">
                            <i class="fas fa-search text-base"></i>
                        </button>
                    </div>
                </form>

                {{-- এক্সেল ডাউনলোড বাটন --}}
                <a href="{{ route('transactions.export', request()->query()) }}"
                    class="w-full sm:w-auto flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm px-5 py-3 rounded-2xl shadow-sm transition whitespace-nowrap">
                    <i class="fas fa-file-excel text-base"></i>
                    {{ request('search') ? 'ফিল্টারড এক্সেল ডাউনলোড' : 'সব এক্সেল ডাউনলোড' }}
                </a>
            </div>
        </div>

        {{-- লেনদেনের তালিকা টেবিল --}}
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase tracking-widest border-b border-gray-50">
                            <th class="pb-4 font-bold">ইনভয়েস নং</th>
                            <th class="pb-4 font-bold">কাস্টমার</th>
                            <th class="pb-4 font-bold">মোবাইল</th>
                            <th class="pb-4 font-bold">ঠিকানা</th>
                            <th class="pb-4 font-bold">মোট টাকা</th>
                            <th class="pb-4 font-bold">জমা</th>
                            <th class="pb-4 font-bold">বাকি</th>
                            <th class="pb-4 font-bold">তারিখ</th>
                            <th class="pb-4 font-bold text-right">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 divide-y divide-gray-50">
                        @forelse ($transactions as $trx)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 font-bold text-sm">#{{ $trx->invoice_no }}</td>
                                <td class="py-4 text-sm text-gray-800">{{ $trx->customer->name }}</td>
                                <td class="py-4 text-sm">{{ $trx->customer->phone }}</td>
                                <td class="py-4 text-sm text-gray-500 max-w-xs truncate">{{ $trx->customer->address }}</td>
                                <td class="py-4 font-black text-sm text-gray-800">{{ number_format($trx->total_amount, 2) }}
                                    ৳</td>
                                <td class="py-4 text-emerald-600 font-black text-sm">
                                    {{ number_format($trx->paid_amount, 2) }} ৳</td>
                                <td class="py-4 text-rose-500 font-black text-sm">
                                    @if ($trx->due_amount > 0)
                                        {{ number_format($trx->due_amount, 2) }} ৳
                                    @else
                                        <span
                                            class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-md text-[10px] font-bold uppercase">Paid</span>
                                    @endif
                                </td>
                                <td class="py-4 text-xs text-gray-400">{{ $trx->created_at->format('d M, Y') }}</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('pos.invoice', $trx->id) }}"
                                        class="bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-4 py-2 rounded-xl text-xs font-bold transition inline-block">
                                        <i class="fas fa-file-invoice mr-1"></i> ইনভয়েস
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-20 text-center text-gray-400 italic">
                                    <i class="fas fa-search-minus text-4xl mb-3 block text-gray-300"></i>
                                    @if (request('search'))
                                        "{{ request('search') }}" এর সাথে মিলে যায় এমন কোনো রেকর্ড খুঁজে পাওয়া যায়নি!
                                    @else
                                        এখনো কোনো লেনদেনের ইতিহাস নেই।
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
