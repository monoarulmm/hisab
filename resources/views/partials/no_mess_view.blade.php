@extends('layouts.main')

@section('content')
    <div class="min-h-screen flex flex-col items-center justify-center font-bangla px-4 py-12 bg-[#fcfcfd]">
        
        {{-- টপ হেডার বা টাইটেল --}}
        <div class="text-center mb-10 space-y-2 max-w-md">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 rounded-full mb-2">
                <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">মডিউল সিলেকশন</span>
            </div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">আপনার কাঙ্ক্ষিত খাতা বেছে নিন</h1>
            <p class="text-sm text-gray-500 leading-relaxed">যেকোনো একটি মডিউলের ফর্ম পূরণ করে আপনার কাজ শুরু করতে পারেন।</p>
        </div>

        {{-- ৩টি মডিউলের জন্য গ্রিড লেআউট --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl w-full">

            {{-- ১. কুইক নোট (Quick Note) --}}
            <div class="bg-white p-8 rounded-[3rem] shadow-xl shadow-amber-100/30 border border-amber-50 flex flex-col justify-between relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-amber-50 opacity-30 group-hover:scale-110 transition-all duration-500">
                    <i class="fas fa-sticky-note text-7xl"></i>
                </div>
                
                <div class="space-y-6 relative z-10">
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-500">
                        <i class="fas fa-edit text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 tracking-tight">কুইক নোট তৈরি</h2>
                        <p class="text-xs text-gray-400 mt-1">তাৎক্ষণিক মেমো বা ব্যক্তিগত নোট লিখে রাখুন।</p>
                    </div>

                    {{-- কুইক নোট ফর্ম --}}
                    <form action="#" method="POST" class="space-y-4 pt-2 text-left">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-amber-500 uppercase tracking-widest ml-1">নোটের শিরোনাম</label>
                            <input type="text" name="title" placeholder="উদা: আজকের বাজারের হিসাব" required
                                class="w-full p-4 bg-amber-50/40 border border-amber-100/70 rounded-2xl focus:ring-2 focus:ring-amber-500 outline-none transition-all text-sm font-bold text-gray-700">
                        </div>
                        <button type="submit"
                            class="w-full py-4 bg-amber-500 text-white font-bold rounded-2xl hover:bg-amber-600 transition-all shadow-lg shadow-amber-200 flex items-center justify-center gap-2 mt-4 text-sm">
                            <i class="fas fa-check-circle"></i> নোট যোগ করুন
                        </button>
                    </form>
                </div>
            </div>

            {{-- ২. স্মার্ট মেস (Mess System - আপনার মূল ফর্ম) --}}
            <div class="bg-white p-8 rounded-[3rem] shadow-xl shadow-indigo-100/50 border border-indigo-100 flex flex-col justify-between relative overflow-hidden group scale-102 ring-4 ring-indigo-500/5">
                <div class="absolute -right-6 -bottom-6 text-indigo-50 opacity-30 group-hover:scale-110 transition-all duration-500">
                    <i class="fas fa-house-user text-7xl"></i>
                </div>

                <div class="space-y-6 relative z-10">
                    <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-500">
                        <i class="fas fa-plus text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 tracking-tight">নতুন মেস তৈরি</h2>
                        <p class="text-xs text-gray-400 mt-1">আপনার মেসের একটি নাম দিন এবং শুরু করুন।</p>
                    </div>

                    {{-- মেস তৈরি ফর্ম --}}
                    <form action="{{ route('mess.create') }}" method="POST" class="space-y-4 pt-2 text-left">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest ml-1">মেসের নাম</label>
                            <input type="text" name="name" placeholder="উদা: আকাশনীল মেস" required
                                class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all text-sm font-bold text-gray-700">
                        </div>
                        <button type="submit"
                            class="w-full py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 flex items-center justify-center gap-2 mt-4 text-sm">
                            <i class="fas fa-check-circle"></i> তৈরি নিশ্চিত করুন
                        </button>
                    </form>
                </div>
            </div>

            {{-- ৩. টালি খাতা (Shop/Dokan) --}}
            <div class="bg-white p-8 rounded-[3rem] shadow-xl shadow-blue-100/30 border border-blue-50 flex flex-col justify-between relative overflow-hidden group">
                <div class="absolute -right-6 -bottom-6 text-blue-50 opacity-30 group-hover:scale-110 transition-all duration-500">
                    <i class="fas fa-store text-7xl"></i>
                </div>

                <div class="space-y-6 relative z-10">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-500">
                        <i class="fas fa-book text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 tracking-tight">নতুন দোকান/খাতা</h2>
                        <p class="text-xs text-gray-400 mt-1">কাস্টমার ও ব্যবসার ডিজিটাল খাতা খুলুন।</p>
                    </div>

                    {{-- টালি খাতা ফর্ম --}}
                    <form action="#" method="POST" class="space-y-4 pt-2 text-left">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-blue-400 uppercase tracking-widest ml-1">দোকান বা খাতার নাম</label>
                            <input type="text" name="shop_name" placeholder="উদা: সততা স্টোর" required
                                class="w-full p-4 bg-blue-50/40 border border-blue-100/70 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all text-sm font-bold text-gray-700">
                        </div>
                        <button type="submit"
                            class="w-full py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center justify-center gap-2 mt-4 text-sm">
                            <i class="fas fa-check-circle"></i> খাতা খুলুন
                        </button>
                    </form>
                </div>
            </div>

        </div>

        {{-- নিচের ফুল-উইডথ প্রোফাইল লিংক --}}
        <div class="text-center pt-10">
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-2">অথবা</p>
            <a href="{{ url('profile') }}"
                class="inline-flex items-center gap-2 text-gray-500 font-bold text-xs hover:text-indigo-600 transition-all px-4 py-2 bg-white rounded-full border border-gray-100 shadow-sm">
                <i class="fas fa-user-circle"></i> প্রোফাইল চেক করুন
            </a>
        </div>

    </div>
@endsection