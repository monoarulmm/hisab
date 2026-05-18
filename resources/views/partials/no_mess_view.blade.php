@extends('layouts.main')

@section('content')
    <div class="min-h-[80vh] flex items-center justify-center font-bangla px-4">
        <div
            class="max-w-md w-full text-center space-y-6 p-8 bg-white rounded-[3rem] shadow-xl shadow-indigo-100/50 border border-indigo-50">

            {{-- আইকন --}}
            <div class="relative">
                <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-plus text-2xl text-indigo-500"></i>
                </div>
            </div>

            <div class="space-y-2">
                <h2 class="text-2xl font-black text-gray-800 tracking-tight">
                    নতুন মেস তৈরি করুন
                </h2>
                <p class="text-sm text-gray-500 leading-relaxed">
                    আপনার মেসের একটি নাম দিন এবং শুরু করুন।
                </p>
            </div>

            {{-- সরাসরি ইনপুট ফর্ম --}}
            <form action="{{ route('mess.create') }}" method="POST" class="space-y-4 pt-2 text-left">
                @csrf

                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">মেসের নাম</label>
                    <input type="text" name="name" placeholder="উদা: আকাশনীল মেস" required
                        class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all text-sm">
                </div>


                <button type="submit"
                    class="w-full py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 flex items-center justify-center gap-2 mt-4">
                    <i class="fas fa-check-circle"></i>
                    তৈরি নিশ্চিত করুন
                </button>
            </form>

            <div class="pt-2">
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-4">অথবা</p>
                <a href="{{ url('profile') }}"
                    class="block w-full py-3 text-gray-500 font-bold text-xs hover:text-indigo-600 transition-all">
                    প্রোফাইল চেক করুন
                </a>
            </div>
        </div>
    </div>
@endsection
