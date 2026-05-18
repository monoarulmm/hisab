@extends('layouts.main')

@section('content')
    <div class="max-w-5xl mx-auto p-4 md:p-6 font-bangla">
        {{-- হেডার সেকশন --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-black text-gray-800">নতুন বিক্রয় (POS) 🛒</h2>
                <p class="text-sm text-gray-500 mt-1">দোকান: <span
                        class="font-bold text-indigo-600">{{ $store->name }}</span></p>
            </div>
            <a href="{{ route('store.index') }}"
                class="text-gray-500 hover:text-gray-800 font-bold flex items-center gap-2 transition">
                <i class="fas fa-arrow-left"></i> ফিরে যান
            </a>
        </div>

        <form action="{{ route('pos.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="store_id" value="{{ $store->id }}">

            {{-- কাস্টমার সেকশন --}}
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 space-y-4">
                <h4 class="font-bold text-gray-700 flex items-center gap-2">
                    <i class="fas fa-user-circle text-indigo-500"></i> কাস্টমার তথ্য
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="customer_name" placeholder="কাস্টমারের নাম" required
                        class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">

                    <input type="text" name="customer_phone" placeholder="মোবাইল নম্বর" required
                        class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">

                    <input type="text" name="customer_address" placeholder="ঠিকানা (অপশনাল)"
                        class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            {{-- পণ্যের বিস্তারিত (Manual Details) --}}
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 space-y-4">
                <h4 class="font-bold text-gray-700 flex items-center gap-2">
                    <i class="fas fa-box text-indigo-500"></i> পণ্যের বিবরণ
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">পণ্যের ধরন</label>
                        <select name="product_type" id="product_type"
                            class="w-full p-4 bg-gray-50 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500 font-bold">
                            <option value="grocery">মুদি মালামাল (তেল/পেঁয়াজ/বিস্কুট)</option>
                            <option value="electronics">ইলেকট্রনিক্স (ওয়ারেন্টি সহ)</option>
                            <option value="medicine">ঔষধ (রিটার্ন যোগ্য)</option>
                        </select>
                    </div>

                    <div id="warranty_div" style="display: none;">
                        <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">ওয়ারেন্টি সময়</label>
                        <input type="text" name="warranty_info"
                            class="w-full p-4 bg-gray-50 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500"
                            placeholder="যেমন: ১ বছর">
                    </div>

                    <div id="return_div" style="display: none;">
                        <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">রিটার্ন পলিসি</label>
                        <input type="text" name="return_policy"
                            class="w-full p-4 bg-gray-50 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500"
                            placeholder="যেমন: ৩ দিনে ফেরতযোগ্য">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">অতিরিক্ত নোট (ম্যানুয়ালি
                        অ্যাড)</label>
                    <input type="text" name="manual_note"
                        class="w-full p-4 bg-gray-50 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500"
                        placeholder="ওজন, পরিমাণ বা বিশেষ তথ্য লিখুন">
                </div>
            </div>

            {{-- পেমেন্ট ও ক্যালকুলেশন --}}
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">মোট টাকা (Total)</label>
                        <input type="number" id="total_amount" name="total_amount" step="any" required
                            class="w-full p-5 bg-indigo-50 text-indigo-700 text-2xl font-black rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">জমা (Paid)</label>
                        <input type="number" id="paid_amount" name="paid_amount" step="any" required
                            class="w-full p-5 bg-green-50 text-green-700 text-2xl font-black rounded-2xl border-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div id="due_container" class="p-5 bg-gray-50 rounded-2xl flex flex-col justify-center">
                        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">বাকি (Due)</label>
                        <div class="text-2xl font-black"><span id="due_display">০.০০</span> ৳</div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-4">
                    <select name="payment_method" class="p-4 bg-gray-100 rounded-2xl border-none font-bold">
                        <option value="Cash">নগদ (Cash)</option>
                        <option value="Bkash">বিকাশ (Bkash)</option>
                        <option value="Nagad">নগদ (Nagad)</option>
                        <option value="Bank">ব্যাংক (Bank)</option>
                    </select>
                    <button type="submit"
                        class="flex-1 bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-2xl shadow-xl transition-all active:scale-95">
                        কনফার্ম অর্ডার করুন 🚀
                    </button>
                </div>
            </div>
        </form>

        {{-- স্ক্রিপ্ট সেকশন --}}
        <script>
            // পণ্যের ধরন অনুযায়ী ডাইনামিক ইনপুট দেখানো
            document.getElementById('product_type').addEventListener('change', function() {
                let type = this.value;
                document.getElementById('warranty_div').style.display = (type === 'electronics') ? 'block' : 'none';
                document.getElementById('return_div').style.display = (type === 'medicine') ? 'block' : 'none';
            });

            // রিয়েল-টাইম ডিউ ক্যালকুলেশন
            document.addEventListener('DOMContentLoaded', function() {
                const totalInput = document.getElementById('total_amount');
                const paidInput = document.getElementById('paid_amount');
                const dueDisplay = document.getElementById('due_display');
                const dueContainer = document.getElementById('due_container');

                function updateDue() {
                    const total = parseFloat(totalInput.value) || 0;
                    const paid = parseFloat(paidInput.value) || 0;
                    const due = total - paid;

                    dueDisplay.innerText = due.toFixed(2);

                    // ডিউ থাকলে রঙ পরিবর্তন
                    if (due > 0) {
                        dueContainer.classList.remove('bg-gray-50', 'text-gray-600');
                        dueContainer.classList.add('bg-red-50', 'text-red-600');
                    } else {
                        dueContainer.classList.remove('bg-red-50', 'text-red-600');
                        dueContainer.classList.add('bg-gray-50', 'text-gray-600');
                    }
                }

                totalInput.addEventListener('input', updateDue);
                paidInput.addEventListener('input', updateDue);
            });
        </script>

        <style>
            input::-webkit-outer-spin-button,
            input::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }
        </style>
    </div>
@endsection
