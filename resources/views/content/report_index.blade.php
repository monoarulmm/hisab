@extends('layouts.main')

@section('content')
    <div class="min-h-screen bg-[#f8fafc] p-4 md:p-10 font-bangla">
        <div class="max-w-5xl mx-auto">

            {{-- হেডার সেকশন --}}
            <div class="mb-10 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tight">Report <span
                            class="text-indigo-600">Center</span></h2>
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mt-1">মেসের সকল হিসাব এখান থেকে
                        ডাউনলোড করুন</p>
                </div>
                <div class="bg-indigo-50 px-6 py-3 rounded-2xl flex items-center gap-3">
                    <i class="fas fa-calendar-alt text-indigo-600"></i>
                    <span class="text-sm font-bold text-indigo-700">সেশন:
                        {{ $activeSession->month_name ?? 'Active Session' }}</span>
                </div>
            </div>

            {{-- রিপোর্ট কার্ড গ্রিড --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- ফাইনাল হিসাব শীট --}}
                <div
                    class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-indigo-100/50 border border-gray-100 relative overflow-hidden group hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform">
                    </div>

                    <div class="relative">
                        <div
                            class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 text-2xl mb-6">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-800">Final Sheet</h3>
                        <p class="text-gray-400 text-xs mt-2 leading-relaxed">মেসের প্রত্যেকের পাওনা ও দেনার পূর্ণাঙ্গ
                            সামারি রিপোর্ট।</p>

                        <div class="mt-8 space-y-3">
                            <a href="{{ route('reports.final.pdf', ['id' => $activeSession->id]) }}"
                                class="flex items-center justify-between w-full bg-emerald-600 text-white p-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100">
                                Download PDF <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- মিল রিপোর্ট --}}
                <div
                    class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-indigo-100/50 border border-gray-100 relative overflow-hidden group hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform">
                    </div>

                    <div class="relative">
                        <div
                            class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 text-2xl mb-6">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-800">Meal History</h3>
                        <p class="text-gray-400 text-xs mt-2 leading-relaxed">মাসের প্রতিদিনের মিলের বিস্তারিত তালিকা এবং
                            মোট কাউন্ট।</p>

                        <div class="mt-8 space-y-3">
                            <a href="{{ route('reports.meals.pdf', ['id' => $activeSession->id]) }}"
                                class="flex items-center justify-between w-full bg-indigo-600 text-white p-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
                                Download PDF <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- বাজার খরচ রিপোর্ট --}}
                <div
                    class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-indigo-100/50 border border-gray-100 relative overflow-hidden group hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="absolute -top-10 -right-10 w-32 h-32 bg-amber-50 rounded-full group-hover:scale-150 transition-transform">
                    </div>

                    <div class="relative">
                        <div
                            class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600 text-2xl mb-6">
                            <i class="fas fa-shopping-basket"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-800">Expense List</h3>
                        <p class="text-gray-400 text-xs mt-2 leading-relaxed">মাসের সকল বাজার খরচ এবং ফিক্সড বিলের ভাউচার
                            রিপোর্ট।</p>

                        <div class="mt-8 space-y-3">
                            <a href="{{ route('reports.expenses.pdf', ['id' => $activeSession->id]) }}"
                                class="flex items-center justify-between w-full bg-amber-500 text-white p-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-amber-600 transition-all shadow-lg shadow-amber-100">
                                Download PDF <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- সতর্কতা বা নোট --}}
            <div class="mt-12 bg-white p-6 rounded-3xl border border-dashed border-gray-200 flex items-center gap-4">
                <div class="w-10 h-10 bg-rose-50 rounded-full flex items-center justify-center text-rose-500">
                    <i class="fas fa-info-circle"></i>
                </div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">রিপোর্ট জেনারেট হতে কিছুটা সময় নিতে
                    পারে। ডাটাবেজে সঠিক তথ্য থাকলে রিপোর্ট নির্ভুল হবে।</p>
            </div>
        </div>
    </div>
@endsection
