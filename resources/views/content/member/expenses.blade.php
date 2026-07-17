@extends('layouts.main')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6 font-bangla pb-20 px-4">

        {{-- হেডার সেকশন --}}
        <div
            class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-xl font-black text-slate-800">খরচের বিস্তারিত বিবরণ</h2>
                    <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mt-0.5">
                        {{ $activeMonth->session_title ?? 'সেশন নেই' }}
                    </p>
                </div>

                {{-- কন্ডিশন: শুধুমাত্র ম্যানেজার হলে বাটনটি দেখাবে --}}
                @if (auth()->check() && auth()->user()->role === 'manager')
                    <a href="{{ url('expenses') }}"
                        class="bg-emerald-600 text-white font-black px-4 py-2 rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-100 transition-all text-xs tracking-wider flex items-center gap-1.5 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        খরচ যোগ করুন
                    </a>
                @endif
            </div>

            <div class="hidden sm:block">
                <i class="fas fa-file-invoice-dollar text-3xl text-emerald-500 opacity-20"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- ১. বাজারের খরচ (Meal Related) --}}
            <div class="bg-white rounded-[2.5rem] border border-emerald-100 overflow-hidden shadow-sm">
                <div class="p-5 bg-emerald-50/50 border-b border-emerald-50 flex justify-between items-center">
                    <h4 class="font-black text-emerald-800 text-xs uppercase tracking-widest">বাজারের তালিকা</h4>
                    <span
                        class="text-xs font-bold text-emerald-600">৳{{ number_format($meal_expenses->sum('amount')) }}</span>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($meal_expenses as $exp)
                        <div
                            class="p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all">
                            {{-- বিস্তারিত দেখার লিঙ্ক --}}
                            <a href="{{ route('member.expenses.details', $exp->id) }}" class="block group">
                                <div class="flex justify-between items-start">
                                    <div
                                        class="text-xs text-gray-700 font-bold leading-relaxed w-3/4 group-hover:text-emerald-700">
                                        {!! Str::limit($exp->description, 60) !!}
                                        <span class="text-blue-500 font-normal ml-1 underline text-[10px]">বিস্তারিত</span>
                                    </div>
                                    <span
                                        class="font-black text-emerald-600 text-sm">৳{{ number_format($exp->amount) }}</span>
                                </div>
                            </a>
                            <div class="mt-2 flex justify-between items-center border-t border-gray-200 pt-2">
                                <span class="text-[9px] text-gray-400 font-black uppercase">
                                    {{ \Carbon\Carbon::parse($exp->date)->format('d M, Y') }}
                                </span>
                                <span class="text-[9px] bg-white px-2 py-0.5 rounded shadow-sm text-gray-500 font-bold">
                                    ক্রেতা: {{ $exp->user->name ?? 'ম্যানেজার' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-10 text-gray-400 text-xs italic">কোনো বাজারের তথ্য নেই</p>
                    @endforelse
                </div>
            </div>

            {{-- ২. ফিক্সড খরচ (Common/Fixed Expense) --}}
            <div class="bg-white rounded-[2.5rem] border border-blue-100 overflow-hidden shadow-sm">
                <div class="p-5 bg-blue-50/50 border-b border-blue-50 flex justify-between items-center">
                    <h4 class="font-black text-blue-800 text-xs uppercase tracking-widest">অন্যান্য খরচ (ফিক্সড)</h4>
                    <span
                        class="text-xs font-bold text-blue-600">৳{{ number_format($fixed_expenses->sum('amount')) }}</span>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($fixed_expenses as $fexp)
                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:border-blue-200 transition-all">
                            {{-- বিস্তারিত দেখার লিঙ্ক --}}
                            <a href="{{ route('member.expenses.details', $fexp->id) }}" class="block group">
                                <div class="flex justify-between items-start">
                                    <div
                                        class="text-xs text-gray-700 font-bold leading-relaxed w-3/4 group-hover:text-blue-700">
                                        {!! Str::limit($fexp->description, 60) !!}
                                        <span class="text-blue-500 font-normal ml-1 underline text-[10px]">বিস্তারিত</span>
                                    </div>
                                    <span
                                        class="font-black text-blue-600 text-sm">৳{{ number_format($fexp->amount) }}</span>
                                </div>
                            </a>
                            <div class="mt-2 flex justify-between items-center border-t border-gray-200 pt-2">
                                <span class="text-[9px] text-gray-400 font-black uppercase">
                                    {{ \Carbon\Carbon::parse($fexp->date)->format('d M, Y') }}
                                </span>
                                <span class="text-[9px] bg-white px-2 py-0.5 rounded shadow-sm text-gray-500 font-bold">
                                    খরচ করেছেন: {{ $fexp->user->name ?? 'ম্যানেজার' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-10 text-gray-400 text-xs italic">কোনো ফিক্সড খরচ নেই</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
