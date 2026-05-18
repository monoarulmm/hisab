@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6 font-bangla pb-20 px-4">

        {{-- ব্যাক বাটন --}}
        <a href="{{ url()->previous() }}"
            class="inline-flex items-center text-slate-500 hover:text-slate-800 transition text-xs font-bold gap-2">
            <i class="fas fa-arrow-left"></i> ফিরে যান
        </a>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-100 border border-slate-50 overflow-hidden">
            {{-- হেডার --}}
            <div class="p-8 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <span
                        class="text-[10px] font-black text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-widest">
                        {{ $expense->type == 'meal_related' ? 'বাজার খরচ' : 'ফিক্সড খরচ' }}
                    </span>
                    <h2 class="text-2xl font-black text-slate-800 mt-3">খরচের বিস্তারিত বিবরণ</h2>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-black text-slate-800">৳{{ number_format($expense->amount) }}</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">পরিমাণ</p>
                </div>
            </div>

            {{-- বডি (CKEditor Content) --}}
            <div class="p-8">
                <div
                    class="prose prose-slate max-w-none prose-p:text-slate-600 prose-headings:text-slate-800 prose-headings:font-black">
                    {{-- এখানে পূর্ণ ডেসক্রিপশন রেন্ডার হবে --}}
                    {!! $expense->description !!}
                </div>
            </div>

            {{-- ফুটার ইনফো --}}
            <div class="p-6 bg-slate-50/50 border-t border-slate-50 flex flex-wrap gap-6 justify-between items-center">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ $expense->user->name }}&background=6366f1&color=fff"
                        class="w-8 h-8 rounded-xl">
                    <div>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest leading-none">বাজার করেছে
                        </p>
                        <p class="text-xs font-bold text-slate-700 mt-1">{{ $expense->user->name }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <i class="far fa-calendar-alt text-slate-400"></i>
                    <div>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest leading-none">তারিখ</p>
                        <p class="text-xs font-bold text-slate-700 mt-1">
                            {{ \Carbon\Carbon::parse($expense->date)->format('d F, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tailwind Typography (prose) এর জন্য সিএসএস --}}
    <style>
        .prose h1 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .prose p {
            margin-bottom: 0.75rem;
            line-height: 1.6;
        }

        .prose ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }
    </style>
@endsection
