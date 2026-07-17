@extends('layouts.main')

@section('content')
    <div class="min-h-screen font-bangla bg-[#fcfcfd] py-12 px-4 flex items-center justify-center">
        <div class="w-full max-w-md space-y-6">

            {{-- সেশন মেসেজ হ্যান্ডলিং --}}
            @if (session('success'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold">
                    <i class="fas fa-check-circle text-lg text-emerald-500"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm text-sm font-bold">
                    <i class="fas fa-exclamation-circle text-lg text-rose-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- এক্সেস রিকোয়েস্ট ফর্ম কার্ড --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-blue-100 shadow-2xl shadow-blue-100/20 space-y-6">
                <div
                    class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mx-auto shadow-inner">
                    <i class="fas fa-store-alt text-xl"></i>
                </div>

                <div class="text-center">
                    <h3 class="text-xl font-black text-gray-800">দোকানের এক্সেস নিন</h3>
                    <p class="text-xs text-gray-400 mt-1">দোকানের নাম সার্চ করে যুক্ত হওয়ার রিকোয়েস্ট পাঠান।</p>
                </div>

                <form action="{{ route('store.request-access') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-blue-500 uppercase tracking-widest ml-1">দোকান খুঁজুন ও
                            সিলেক্ট করুন</label>

                        {{-- লাইভ সার্চ বার --}}
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 text-xs">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="storeSearchInput" placeholder="দোকানের নাম টাইপ করুন..."
                                class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-xs text-gray-700 mb-1">
                        </div>

                        {{-- ড্রপডাউন লিস্ট --}}
                        <select name="store_id" id="storeSelect" required size="4"
                            class="w-full px-4 py-2 bg-white border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-sm text-gray-700 overflow-y-auto max-h-36">
                            <option value="" disabled selected class="text-gray-400">দোকান নির্বাচন করুন</option>
                            @foreach ($all_stores as $store)
                                <option value="{{ $store->id }}"
                                    class="py-2 px-2 rounded-lg hover:bg-gray-50 cursor-pointer text-gray-700 font-bold mb-1">
                                    {{ $store->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-3.5 rounded-xl font-black text-sm uppercase tracking-wider hover:bg-blue-700 shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane text-xs"></i> রিকোয়েস্ট পাঠান
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- জাভাস্ক্রিপ্ট সার্চ ফিল্টার --}}
    <script>
        document.getElementById('storeSearchInput').addEventListener('input', function() {
            let filter = this.value.toUpperCase();
            let select = document.getElementById('storeSelect');
            let options = select.getElementsByTagName('option');

            for (let i = 0; i < options.length; i++) {
                if (options[i].value !== "") {
                    let txtValue = options[i].textContent || options[i].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        options[i].style.display = "";
                    } else {
                        options[i].style.display = "none";
                    }
                }
            }
        });
    </script>
@endsection
