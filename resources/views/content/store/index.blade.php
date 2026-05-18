@extends('layouts.main')
@section('content')
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-black">আমার দোকানসমূহ 🏪</h2>
            <a href="{{ route('store.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold">+ নতুন
                দোকান</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($stores as $store)
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <div class="flex items-center gap-4 mb-4">
                        <img src="{{ asset('storage/' . $store->logo) }}" class="w-12 h-12 rounded-full bg-gray-100">
                        <div>
                            <h3 class="font-black text-gray-800">{{ $store->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $store->phone }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('pos.create', $store->id) }}"
                            class="bg-emerald-50 text-emerald-600 text-center py-2 rounded-xl text-xs font-bold hover:bg-emerald-600 hover:text-white transition">নতুন
                            বিক্রয়</a>
                        <a href="{{ route('pos.history', $store->id) }}"
                            class="bg-gray-50 text-gray-600 text-center py-2 rounded-xl text-xs font-bold hover:bg-gray-800 hover:text-white transition">হিস্ট্রি</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
