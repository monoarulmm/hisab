@extends('layouts.main')

@section('content')
    <div class="max-w-6xl mx-auto p-4 md:p-8 font-bangla">

        {{-- রিপোর্ট হেডার --}}
        <div
            class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-black text-gray-800">ফাইনাল রিপোর্ট</h1>
                <p class="text-gray-400 font-bold mt-1 uppercase tracking-widest text-xs">সেশন:
                    {{ $activeSession->month_name }}</p>
            </div>
            <div class="flex gap-4">
                <div class="text-center px-6 py-3 bg-indigo-50 rounded-2xl border border-indigo-100">
                    <p class="text-[10px] font-black text-indigo-400 uppercase">মিল রেট</p>
                    <h4 class="text-xl font-black text-indigo-600">৳{{ number_format($mealRate, 2) }}</h4>
                </div>
                <div class="text-center px-6 py-3 bg-amber-50 rounded-2xl border border-amber-100">
                    <p class="text-[10px] font-black text-amber-400 uppercase">ফিক্সড খরচ</p>
                    <h4 class="text-xl font-black text-amber-600">৳{{ number_format($perMemberFixedCost, 1) }}</h4>
                </div>
            </div>
        </div>

        {{-- ক্যালকুলেশন টেবিল --}}
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100 border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[11px] uppercase font-black text-gray-400 border-b border-gray-100">
                            <th class="p-6">মেম্বার নাম</th>
                            <th class="p-6 text-center">মোট মিল</th>
                            <th class="p-6 text-center">জমা টাকা</th>
                            <th class="p-6 text-center">খাবার খরচ</th>
                            <th class="p-6 text-center">ফিক্সড বিল</th>
                            <th class="p-6 text-right">ব্যালেন্স</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($members as $member)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="p-6">
                                    <p class="font-black text-gray-700">{{ $member->name }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $member->role }}</p>
                                </td>
                                <td class="p-6 text-center font-bold text-gray-600">
                                    {{ number_format($member->total_meals, 1) }}
                                </td>
                                <td class="p-6 text-center font-bold text-emerald-600">
                                    ৳{{ number_format($member->total_deposit) }}
                                </td>
                                <td class="p-6 text-center text-gray-500 text-sm">
                                    ৳{{ number_format($member->meal_expense, 2) }}
                                </td>
                                <td class="p-6 text-center text-gray-500 text-sm">
                                    ৳{{ number_format($perMemberFixedCost, 2) }}
                                </td>
                                <td class="p-6 text-right">
                                    <span
                                        class="px-4 py-2 rounded-xl font-black text-sm {{ $member->final_balance >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                        {{ $member->final_balance >= 0 ? '+' : '' }}৳{{ number_format($member->final_balance, 2) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ফুটারে মেসের সামারি --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 flex items-center justify-between">
                <span class="text-sm font-bold text-gray-400 uppercase">মোট মিল খরচ</span>
                <span class="text-xl font-black text-gray-700">৳{{ number_format($totalBazarCost) }}</span>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 flex items-center justify-between">
                <span class="text-sm font-bold text-gray-400 uppercase">মোট ফিক্সড খরচ</span>
                <span class="text-xl font-black text-gray-700">৳{{ number_format($totalFixedCost) }}</span>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 flex items-center justify-between">
                <span class="text-sm font-bold text-gray-400 uppercase">মোট মিল সংখ্যা</span>
                <span class="text-xl font-black text-indigo-600">{{ $totalMealsCount }} টি</span>
            </div>
        </div>

        <div class="mt-12 text-center no-print">
            <button onclick="window.print()"
                class="bg-gray-800 text-white px-8 py-3 rounded-2xl font-black hover:bg-black transition shadow-lg">
                <i class="fas fa-print mr-2"></i> রিপোর্ট প্রিন্ট করুন
            </button>
        </div>
    </div>

    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }

            .shadow-xl,
            .shadow-sm {
                shadow: none;
                border: 1px solid #eee;
            }
        }
    </style>
@endsection
