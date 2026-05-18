@extends('layouts.main')
@section('content')
    <div class="max-w-6xl mx-auto p-6">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
            <h2 class="text-2xl font-black mb-6">{{ $store->name }} - লেনদেনের ইতিহাস 📜</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-sm uppercase tracking-widest border-b">
                            <th class="pb-4">ইনভয়েস নং</th>
                            <th class="pb-4">কাস্টমার</th>
                            <th class="pb-4">মোট টাকা</th>
                            <th class="pb-4">জমা</th>
                            <th class="pb-4">বাকি</th>
                            <th class="pb-4">তারিখ</th>
                            <th class="pb-4 text-right">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600">
                        @foreach ($transactions as $trx)
                            <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                                <td class="py-4 font-bold">#{{ $trx->invoice_no }}</td>
                                <td class="py-4">{{ $trx->customer->name }}</td>
                                <td class="py-4 font-bold">{{ $trx->total_amount }} ৳</td>
                                <td class="py-4 text-emerald-600 font-bold">{{ $trx->paid_amount }} ৳</td>
                                <td class="py-4 text-red-500 font-bold">{{ $trx->due_amount }} ৳</td>
                                <td class="py-4 text-xs">{{ $trx->created_at->format('d M, Y') }}</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('pos.invoice', $trx->id) }}"
                                        class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold">ইনভয়েস</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
