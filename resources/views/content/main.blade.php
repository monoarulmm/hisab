@extends('layouts.main')

@section('content')
    <div class="min-h-screen font-bangla bg-[#fcfcfd]">

        {{-- Hero Section --}}
        <div class="relative overflow-hidden bg-white px-4 pt-20 pb-16 rounded-b-[4rem] shadow-sm border-b border-indigo-50">
            <div class="max-w-6xl mx-auto text-center relative z-10">

                {{-- Status Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 rounded-full mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">অল-ইন-ওয়ান মাল্টিভার্স</span>
                </div>

                <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-6 tracking-tight leading-tight">
                    ডিজিটাল ড্যাশবোর্ডে <br> <span class="text-indigo-600">স্বাগতম</span>
                </h1>

                <p class="text-gray-500 mb-12 text-lg max-w-xl mx-auto leading-relaxed">
                    আপনার মেস, ব্যক্তিগত নোট এবং দোকানের প্রতিদিনের হিসাব-নিকাশ এখন হবে আরও সহজ ও নির্ভুল।
                </p>

                {{-- Main Actions Grid: 3 Main Modules --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch max-w-6xl mx-auto">

                    {{-- 1. Mess Action Card --}}
                    <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-dashed border-emerald-200 hover:border-emerald-500 hover:bg-emerald-50/30 transition-all duration-300 shadow-xl shadow-emerald-100/20 flex flex-col justify-between">
                        <div>
                            <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                                <i class="fas fa-house-user text-2xl text-emerald-600"></i>
                            </div>
                            <h3 class="text-xl font-black text-gray-800 mb-2">মেস ম্যানেজমেন্ট</h3>
                            <p class="text-sm text-gray-400 mb-6">নতুন মেস তৈরি করুন অথবা ইনভাইট কোড দিয়ে যুক্ত হন।</p>

                            {{-- Forms Container --}}
                            <div class="space-y-4">
                                {{-- Create Mess --}}
                                <form action="{{ route('mess.create') }}" method="POST" class="space-y-2">
                                    @csrf
                                    <div class="flex gap-2">
                                        <input type="text" name="name" placeholder="মেসের নাম (স্বপ্ননীড়)" required
                                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-sm text-gray-700">
                                        <button type="submit" class="bg-emerald-600 text-white px-4 rounded-xl hover:bg-emerald-700 transition-colors active:scale-95">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </form>

                                {{-- Join Mess --}}
                                <form action="{{ route('mess.join') }}" method="POST" class="space-y-2">
                                    @csrf
                                    <div class="flex gap-2">
                                        <input type="text" name="invite_code" placeholder="ইনভাইট কোড (X7R2P9)" required
                                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-sm text-gray-700 uppercase tracking-widest">
                                        <button type="submit" class="bg-emerald-500 text-white px-4 rounded-xl hover:bg-emerald-600 transition-colors active:scale-95">
                                            <i class="fas fa-link"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-emerald-100/50">
                            <span class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase tracking-wider">Shared Workspace</span>
                        </div>
                    </div>

                    {{-- 2. Tali Khata Action Card --}}
                    <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-dashed border-blue-200 hover:border-blue-500 hover:bg-blue-50/30 transition-all duration-300 shadow-xl shadow-blue-100/20 flex flex-col justify-between">
                        <div>
                            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                                <i class="fas fa-book text-2xl text-blue-600"></i>
                            </div>
                            <h3 class="text-xl font-black text-gray-800 mb-2">ডিজিটাল টালি খাতা</h3>
                            <p class="text-sm text-gray-400 mb-6">আপনার ব্যবসার নতুন খাতা বা কাস্টমার লেজার শুরু করুন।</p>

                            <form action="#" method="POST" class="space-y-3">
                                @csrf
                                <input type="text" name="shop_name" placeholder="দোকান বা খাতার নাম" required
                                    class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-gray-700">
                                
                                <button type="submit"
                                    class="w-full bg-blue-600 text-white py-3 rounded-xl font-black text-sm uppercase tracking-wider hover:bg-blue-700 shadow-lg shadow-blue-200 active:scale-95 transition-all">
                                    নতুন খাতা খুলুন <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                </button>
                            </form>
                        </div>

                        <div class="mt-6 pt-4 border-t border-blue-100/50">
                            <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase tracking-wider">Business Ledger</span>
                        </div>
                    </div>

                    {{-- 3. Quick Note Action Card --}}
                    <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-dashed border-amber-200 hover:border-amber-500 hover:bg-amber-50/30 transition-all duration-300 shadow-xl shadow-amber-100/20 flex flex-col justify-between">
                        <div>
                            <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                                <i class="fas fa-sticky-note text-2xl text-amber-600"></i>
                            </div>
                            <h3 class="text-xl font-black text-gray-800 mb-2">তাৎক্ষণিক নোট</h3>
                            <p class="text-sm text-gray-400 mb-6">গুরুত্বপূর্ণ কোনো তথ্য বা হিসাব এখনই চটজলদি লিখে রাখুন।</p>

                            <form action="#" method="POST" class="space-y-3">
                                @csrf
                                <textarea name="note_content" placeholder="এখানে লিখুন..." rows="1" required
                                    class="w-full px-5 py-3 bg-white border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition-all font-bold text-gray-700 resize-none min-h-[46px]"></textarea>
                                
                                <button type="submit"
                                    class="w-full bg-amber-500 text-white py-3 rounded-xl font-black text-sm uppercase tracking-wider hover:bg-amber-600 shadow-lg shadow-amber-200 active:scale-95 transition-all">
                                    নোটটি সংরক্ষণ করুন <i class="fas fa-check ml-1 text-xs"></i>
                                </button>
                            </form>
                        </div>

                        <div class="mt-6 pt-4 border-t border-amber-100/50">
                            <span class="text-[10px] font-black text-amber-600 bg-amber-50 px-3 py-1 rounded-full uppercase tracking-wider">Personal Memo</span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Background Decoration --}}
            <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-50 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl opacity-60"></div>
            <div class="absolute bottom-0 right-0 w-64 h-64 bg-emerald-50 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl opacity-60"></div>
        </div>

        {{-- Eco Modules Slider (if needed to display static overviews) --}}
        <div class="mt-20 overflow-hidden px-6 pb-20">
            {{-- আপনার আগের কোডের মডিউল স্লাইডারটি এখানে নিচে থাকবে... --}}
        </div>
    </div>
@endsection