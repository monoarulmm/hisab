@extends('layouts.main')

@section('content')
    <div class="min-h-screen font-bangla bg-[#fcfcfd]">

        {{-- Hero Section --}}
        <div class="relative overflow-hidden bg-white px-4 pt-20 pb-16 rounded-b-[4rem] shadow-sm border-b border-indigo-50">
            <div class="max-w-4xl mx-auto text-center relative z-10">

                {{-- Status Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 rounded-full mb-8">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">স্মার্ট মেস
                        ইকোসিস্টেম</span>
                </div>

                <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-6 tracking-tight leading-tight">
                    ডিজিটাল মেসে <br> <span class="text-indigo-600">স্বাগতম</span>
                </h1>

                <p class="text-gray-500 mb-12 text-lg max-w-xl mx-auto leading-relaxed">
                    আপনার মেসের যাবতীয় হিসাব-নিকাশ এখন হবে আরও সহজ ও নির্ভুল। নিচে থেকে একটি অপশন বেছে নিন।
                </p>

                {{-- Main Actions: Create or Join --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">

                    {{-- Create Mess Card --}}
                    <div
                        class="group bg-white p-8 rounded-[2.5rem] border-2 border-dashed border-emerald-200 hover:border-emerald-500 hover:bg-emerald-50/30 transition-all duration-300 shadow-xl shadow-emerald-100/20">
                        <div
                            class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                            <i class="fas fa-plus text-2xl text-emerald-600"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4">নতুন মেস তৈরি করুন</h3>

                        <form action="{{ route('mess.create') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="name" placeholder="মেসের নাম (যেমন: স্বপ্ননীড়)" required
                                class="w-full px-5 py-4 bg-white border border-gray-200 rounded-2xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-bold text-gray-700">
                            {{-- নতুন মেস তৈরির বাটন --}}
                            @auth
                                <button type="submit"
                                    class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-black uppercase tracking-wider hover:bg-emerald-700 shadow-lg shadow-emerald-200 active:scale-95 transition-all">
                                    মেস খুলুন <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            @else
                                <a href="{{ route('login') }}"
                                    class="w-full inline-block text-center bg-emerald-600 text-white py-4 rounded-2xl font-black uppercase tracking-wider hover:bg-emerald-700 shadow-lg shadow-emerald-200 active:scale-95 transition-all">
                                    লগইন করে মেস খুলুন <i class="fas fa-lock ml-2"></i>
                                </a>
                            @endauth
                        </form>
                    </div>

                    {{-- Join Mess Card --}}
                    <div
                        class="group bg-white p-8 rounded-[2.5rem] border-2 border-dashed border-indigo-200 hover:border-indigo-500 hover:bg-indigo-50/30 transition-all duration-300 shadow-xl shadow-indigo-100/20">
                        <div
                            class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                            <i class="fas fa-sign-in-alt text-2xl text-indigo-600"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4">মেসে যুক্ত হন</h3>

                        <form action="{{ route('mess.join') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="invite_code" placeholder="ইনভাইট কোড (যেমন: X7R2P9)" required
                                class="w-full px-5 py-4 bg-white border border-gray-200 rounded-2xl outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-gray-700 uppercase tracking-widest">
                            {{-- মেসে যুক্ত হওয়ার বাটন --}}
                            @auth
                                <button type="submit"
                                    class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-wider hover:bg-indigo-700 shadow-lg shadow-indigo-200 active:scale-95 transition-all">
                                    যুক্ত হন <i class="fas fa-link ml-2"></i>
                                </button>
                            @else
                                <a href="{{ route('login') }}"
                                    class="w-full inline-block text-center bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-wider hover:bg-indigo-700 shadow-lg shadow-indigo-200 active:scale-95 transition-all">
                                    লগইন করে যুক্ত হন <i class="fas fa-lock ml-2"></i>
                                </a>
                            @endauth
                        </form>
                    </div>

                </div>
            </div>

            {{-- Background Decoration --}}
            <div
                class="absolute top-0 left-0 w-96 h-96 bg-indigo-50 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl opacity-60">
            </div>
            <div
                class="absolute bottom-0 right-0 w-64 h-64 bg-emerald-50 rounded-full translate-x-1/3 translate-y-1/3 blur-3xl opacity-60">
            </div>
        </div>

        {{-- Horizontal Sliding Mess List --}}
        <div class="mt-20 overflow-hidden px-6 pb-20">
            <div class="max-w-6xl mx-auto">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.3em] mb-2">Network</h3>
                        <h2 class="text-2xl font-black text-gray-800">বর্তমানে সচল মেসসমূহ</h2>
                    </div>
                    <div class="flex gap-2">
                        <div class="w-3 h-3 bg-indigo-100 rounded-full"></div>
                        <div class="w-3 h-3 bg-indigo-300 rounded-full"></div>
                        <div class="w-3 h-3 bg-indigo-600 rounded-full"></div>
                    </div>
                </div>

                {{-- Slider Container --}}
                <div class="flex overflow-x-auto gap-6 pb-4 no-scrollbar snap-x">
                    @forelse($messes as $mess)
                        <div class="flex-none w-64 snap-center">
                            <div
                                class="group bg-white p-8 rounded-[3rem] border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-indigo-200/40 hover:-translate-y-2 transition-all duration-500 relative overflow-hidden">

                                {{-- Decor Icon --}}
                                <div
                                    class="absolute -right-6 -bottom-6 text-gray-50 opacity-40 group-hover:scale-150 group-hover:text-indigo-50 transition-all duration-700">
                                    <i class="fas fa-house-user text-8xl"></i>
                                </div>

                                <div class="relative z-10">
                                    <div
                                        class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 text-gray-400 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-inner">
                                        <i class="fas fa-building text-lg"></i>
                                    </div>
                                    <h4 class="text-lg font-black text-gray-800 line-clamp-2 leading-tight mb-4">
                                        {{ $mess->name }}
                                    </h4>
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                        <span
                                            class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Verified
                                            Hub</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div
                            class="w-full text-center py-20 bg-gray-50/50 rounded-[3rem] border-2 border-dashed border-gray-200">
                            <i class="fas fa-ghost text-4xl text-gray-200 mb-4"></i>
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">এখনো কোনো মেস তৈরি হয়নি</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        .snap-x {
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
        }
    </style>
@endsection
