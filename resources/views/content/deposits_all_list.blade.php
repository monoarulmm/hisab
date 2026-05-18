@extends('layouts.main')

@section('content')
    <div class="p-6 bg-gray-50 min-h-screen font-bangla">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-emerald-50/30 flex justify-between items-center">
                    <h3 class="font-black text-gray-800 text-lg">
                        <i class="fas fa-hand-holding-usd mr-2 text-emerald-500"></i> জমার খতিয়ান
                        ({{ $activeMonth->session_title }})
                    </h3>
                    <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-xs font-bold">
                        মোট জমা: ৳{{ number_format($deposits->sum('amount')) }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-widest">
                            <tr>
                                <th class="px-6 py-4">মেম্বার</th>
                                <th class="px-6 py-4 text-center">তারিখ</th>
                                <th class="px-6 py-4 text-right">পরিমাণ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($deposits as $deposit)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs mr-3">
                                                {{ mb_substr($deposit->user->name, 0, 1) }}
                                            </div>
                                            <span class="font-bold text-gray-700">{{ $deposit->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-500 text-sm">
                                        {{ $deposit->created_at->format('d M, Y (h:i A)') }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-mono font-black text-emerald-600">
                                        ৳{{ number_format($deposit->amount) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-gray-400">এখনো কোনো টাকা জমা হয়নি।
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
