@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto py-10 px-4">
        {{-- অ্যাকশন বাটন (প্রিন্ট এবং নতুন বিক্রয়) --}}
        <div class="flex justify-between items-center mb-6 no-print">
            <a href="{{ route('pos.create', $transaction->store_id) }}"
                class="text-indigo-600 font-bold flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> নতুন বিক্রয়
            </a>
            {{-- <button onclick="window.print()"
                class="bg-gray-800 text-white px-6 py-2 rounded-xl font-bold flex items-center gap-2 hover:bg-black transition">
                <i class="fas fa-print"></i> প্রিন্ট ভাউচার
            </button> --}}
            <a href="{{ route('pos.invoice.download', $transaction->id) }}"
                class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold flex items-center gap-2">
                <i class="fas fa-download"></i> PDF ডাউনলোড করুন
            </a>
        </div>

        {{-- মূল ইনভয়েস এরিয়া --}}
        <div id="invoice-card"
            class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-sm border border-gray-100 relative overflow-hidden">

            {{-- ওয়াটারমার্ক বা ডিজাইন এলিমেন্ট --}}
            <div class="absolute top-0 right-0 p-10 opacity-[0.03] pointer-events-none">
                <i class="fas fa-file-invoice text-[15rem] -rotate-12"></i>
            </div>

            {{-- ইনভয়েস হেডার (দোকানের তথ্য) --}}
            <div class="flex flex-col md:flex-row justify-between items-start border-b pb-8 mb-8 gap-6">
                <div class="flex items-center gap-4">
                    @if ($transaction->store->logo)
                        <img src="{{ asset('storage/' . $transaction->store->logo) }}"
                            class="w-20 h-20 rounded-2xl object-cover shadow-sm">
                    @else
                        <div
                            class="w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-3xl font-black">
                            {{ substr($transaction->store->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
                            {{ $transaction->store->name }}</h1>
                        <p class="text-gray-500 text-sm mt-1 leading-relaxed">
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ $transaction->store->address }}<br>
                            <i class="fas fa-phone-alt mr-1"></i> {{ $transaction->store->phone }}
                        </p>
                    </div>
                </div>
                <div class="text-left md:text-right">
                    <h2 class="text-4xl font-black text-indigo-600 uppercase mb-2">Voucher</h2>
                    <p class="text-gray-500 font-bold">#{{ $transaction->invoice_no }}</p>
                    <p class="text-gray-400 text-xs mt-1">তারিখ: {{ $transaction->created_at->format('d M, Y | h:i A') }}
                    </p>
                </div>
            </div>

            {{-- কাস্টমার ডিটেইলস --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                <div class="bg-gray-50 p-6 rounded-3xl">
                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">কাস্টমার তথ্য</h4>
                    <p class="text-lg font-black text-gray-800">{{ $transaction->customer->name }}</p>
                    <p class="text-gray-600">{{ $transaction->customer->phone }}</p>
                    @if ($transaction->customer->address)
                        <p class="text-gray-500 text-sm mt-1">{{ $transaction->customer->address }}</p>
                    @endif
                </div>
                <div class="bg-indigo-50 p-6 rounded-3xl flex flex-col justify-center">
                    <h4 class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-3">পেমেন্ট স্ট্যাটাস</h4>
                    <div class="flex items-center gap-3">
                        <span class="px-4 py-1 bg-white text-indigo-600 rounded-full text-xs font-black shadow-sm">
                            {{ $transaction->payment_method ?? 'Cash' }}
                        </span>
                        @if ($transaction->due_amount <= 0)
                            <span
                                class="px-4 py-1 bg-emerald-500 text-white rounded-full text-xs font-black shadow-sm">PAID</span>
                        @else
                            <span
                                class="px-4 py-1 bg-red-500 text-white rounded-full text-xs font-black shadow-sm">DUE</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ট্রানজ্যাকশন টেবিল --}}
            <div class="mb-10">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-xs font-black uppercase tracking-widest border-b">
                            <th class="py-4">বিবরণ (Description)</th>
                            <th class="py-4 text-right">টাকা (Amount)</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <tr class="border-b last:border-0">
                            <td class="py-6 font-bold text-lg text-gray-800">মোট বিক্রয় (Total Bill)</td>
                            <td class="py-6 text-right font-black text-xl">
                                {{ number_format($transaction->total_amount, 2) }} ৳</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- ক্যালকুলেশন পার্ট --}}
            <div class="flex flex-col items-end gap-3 border-t pt-8">
                <div class="flex justify-between w-full md:w-1/2 text-gray-600 font-bold">
                    <span>জমা (Paid Amount):</span>
                    <span class="text-emerald-600">{{ number_format($transaction->paid_amount, 2) }} ৳</span>
                </div>
                <div class="flex justify-between w-full md:w-1/2 p-4 bg-red-50 rounded-2xl text-red-600 font-black text-xl">
                    <span>বাকি (Due):</span>
                    <span>{{ number_format($transaction->due_amount, 2) }} ৳</span>
                </div>
            </div>

            {{-- ফুটার --}}
            <div class="mt-16 text-center border-t border-dashed pt-8">
                <p class="text-gray-400 text-sm font-bold italic">আমাদের সাথে থাকার জন্য ধন্যবাদ!</p>
                <div class="flex justify-center gap-6 mt-4 opacity-50 grayscale hover:grayscale-0 transition no-print">
                    <i class="fab fa-facebook text-xl"></i>
                    <i class="fab fa-whatsapp text-xl"></i>
                    <i class="fas fa-globe text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- প্রিন্ট স্টাইল --}}
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background-color: white !important;
                margin: 0;
                padding: 0;
            }

            #invoice-card {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
            }

            @page {
                size: auto;
                margin: 5mm;
            }
        }
    </style>
@endsection
