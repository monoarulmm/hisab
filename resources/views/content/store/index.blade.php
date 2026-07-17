@extends('layouts.main')

@section('content')
    <div class="max-w-6xl mx-auto p-6 font-bangla">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-black text-gray-800">আমার দোকানসমূহ 🏪</h2>
            <a href="{{ route('store.create') }}"
                class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-100">+
                নতুন দোকান</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($stores as $store)
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        {{-- দোকানের লোগো ও বেসিক ইনফো --}}
                        <div class="flex items-center gap-4 mb-5">
                            <img src="{{ asset('storage/' . $store->logo) }}"
                                class="w-12 h-12 rounded-full bg-gray-100 object-cover border border-gray-50">
                            <div>
                                <h3 class="font-black text-gray-800">{{ $store->name }}</h3>
                                <p class="text-xs text-gray-500">{{ $store->phone }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- অ্যাকশন বাটনসমূহ --}}
                    <div class="space-y-2">
                        {{-- ড্যাশবোর্ড বাটন (পুরো চওড়া করা হয়েছে প্রধান অ্যাকশন হিসেবে) --}}
                        <a href="{{ route('store.dashboard', $store->id) }}"
                            class="w-full bg-blue-50 text-blue-600 text-center py-2.5 rounded-xl text-xs font-black hover:bg-blue-600 hover:text-white transition flex items-center justify-center gap-1.5">
                            <i class="fas fa-th-large text-[10px]"></i> ড্যাশবোর্ডে যান
                        </a>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('pos.create', $store->id) }}"
                                class="bg-emerald-50 text-emerald-600 text-center py-2.5 rounded-xl text-xs font-bold hover:bg-emerald-600 hover:text-white transition">
                                নতুন বিক্রয়
                            </a>
                            <a href="{{ route('pos.history', $store->id) }}"
                                class="bg-gray-50 text-gray-600 text-center py-2.5 rounded-xl text-xs font-bold hover:bg-gray-800 hover:text-white transition">
                                হিস্ট্রি
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
