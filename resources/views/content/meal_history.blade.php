@extends('layouts.main') {{-- আপনার লেআউট ফাইল --}}

@section('content')
    <div class="max-w-4xl mx-auto p-4 md:p-8 font-bangla">

        {{-- টপ স্ট্যাটাস কার্ড --}}
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-[2.5rem] p-8 text-white mb-8 shadow-xl">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black mb-1">মিলের বিস্তারিত ইতিহাস</h2>
                    <p class="opacity-80 text-sm italic">{{ $activeSession->month_name }} মাস</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] uppercase font-bold opacity-60">আমার মোট মিল</p>
                    <h3 class="text-4xl font-black">{{ number_format($totalMeals, 1) }}</h3>
                </div>
            </div>
        </div>

        {{-- হিস্ট্রি টেবিল/লিস্ট --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                <h4 class="font-black text-gray-800">দৈনিক মিল লিস্ট</h4>
                <span class="px-4 py-1 bg-white rounded-full text-xs font-bold text-indigo-600 shadow-sm">
                    মোট {{ $histories->count() }} দিন
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-[10px] uppercase text-gray-400 font-black tracking-widest border-b border-gray-50">
                            <th class="p-5 text-left">তারিখ</th>
                            <th class="p-5 text-center">সকাল</th>
                            <th class="p-5 text-center">দুপুর</th>
                            <th class="p-5 text-center">রাত</th>
                            <th class="p-5 text-right">মোট</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($histories as $history)
                            <tr class="hover:bg-indigo-50/30 transition group">
                                <td class="p-5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gray-100 rounded-xl flex flex-col items-center justify-center group-hover:bg-white transition shadow-sm">
                                            <span
                                                class="text-[9px] font-black text-indigo-400 leading-none">{{ \Carbon\Carbon::parse($history->date)->format('M') }}</span>
                                            <span
                                                class="text-sm font-black text-gray-700 leading-none mt-1">{{ \Carbon\Carbon::parse($history->date)->format('d') }}</span>
                                        </div>
                                        <span
                                            class="text-sm font-bold text-gray-600">{{ \Carbon\Carbon::parse($history->date)->format('l') }}</span>
                                    </div>
                                </td>
                                {{-- সকাল, দুপুর, রাত কলামগুলো আপনার ডাটাবেস অনুযায়ী --}}
                                <td class="p-5 text-center text-sm font-bold text-gray-500">{{ $history->breakfast ?? '-' }}
                                </td>
                                <td class="p-5 text-center text-sm font-bold text-gray-500">{{ $history->lunch ?? '-' }}
                                </td>
                                <td class="p-5 text-center text-sm font-bold text-gray-500">{{ $history->dinner ?? '-' }}
                                </td>
                                <td class="p-5 text-right">
                                    <span class="px-4 py-1 bg-indigo-50 text-indigo-600 rounded-lg font-black text-sm">
                                        {{ number_format($history->count, 1) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-10 text-center">
                                    <div class="opacity-20 mb-2 text-4xl"><i class="fas fa-utensils"></i></div>
                                    <p class="text-gray-400 font-bold">এই মাসে এখনো কোনো মিল রেকর্ড করা হয়নি!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ব্যাক বাটন --}}
        <div class="mt-8 text-center">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-indigo-600 font-bold text-sm transition">
                <i class="fas fa-arrow-left mr-2"></i> ড্যাশবোর্ডে ফিরে যান
            </a>
        </div>
    </div>
@endsection
