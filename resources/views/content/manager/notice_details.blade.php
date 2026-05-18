@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto py-12 px-4 font-bangla">
        <div class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-2xl shadow-emerald-100 border border-emerald-50">
            <div class="mb-8">
                <span
                    class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase tracking-widest">
                    <i class="far fa-calendar-alt mr-1"></i> {{ $notice->created_at->format('d M, Y') }}
                </span>
                <h1 class="text-3xl md:text-4xl font-black text-gray-800 mt-4 leading-tight">
                    {{ $notice->title }}
                </h1>
            </div>

            <div class="prose prose-indigo max-w-none text-gray-600 leading-relaxed text-lg">
                {!! nl2br(e($notice->content)) !!}
            </div>

            <div class="mt-12 pt-8 border-t border-gray-50 flex justify-between items-center">
                <a href="{{ url()->previous() }}" class="text-sm font-bold text-gray-400 hover:text-emerald-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i> ফিরে যান
                </a>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-50 rounded-full flex items-center justify-center">
                        <i class="fas fa-bullhorn text-indigo-500 text-xs"></i>
                    </div>
                    <span class="text-xs font-black text-gray-400 uppercase tracking-tighter">মেস নোটিশ বোর্ড</span>
                </div>
            </div>
        </div>
    </div>
@endsection
