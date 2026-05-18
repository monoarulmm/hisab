<div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm mt-6">
    {{-- হেডিং এ আগামীকালের তারিখ দেখানো হয়েছে --}}
    <h3 class="font-black text-gray-800 mb-4">
        মিল সেট করুন ({{ now()->addDay()->format('d M, Y') }})
    </h3>

    <form action="{{ route('meal.update') }}" method="POST">
        @csrf
        <div class="grid grid-cols-3 gap-4">
            {{-- সকাল (০.৫ অপশন আছে) --}}
            <div class="text-center">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">সকাল</label>
                <select name="breakfast"
                    class="w-full p-3 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">
                    <option value="0">বন্ধ</option>
                    <option value="0.5">০.৫</option>
                    <option value="1">১.০</option>
                    <option value="1.5">১.৫</option>
                    <option value="2">২.০</option>
                </select>
            </div>

            {{-- দুপুর (শুধুমাত্র পূর্ণ সংখ্যা) --}}
            <div class="text-center">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">দুপুর</label>
                <select name="lunch"
                    class="w-full p-3 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">
                    <option value="0">বন্ধ</option>
                    <option value="1">১.০</option>
                    <option value="2">২.০</option>
                    <option value="3">৩.০</option>
                    <option value="4">৪.০</option>
                    <option value="5">৫.০</option>
                </select>
            </div>

            {{-- রাত (শুধুমাত্র পূর্ণ সংখ্যা) --}}
            <div class="text-center">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">রাত</label>
                <select name="dinner"
                    class="w-full p-3 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500">
                    <option value="0">বন্ধ</option>
                    <option value="0">বন্ধ</option>
                    <option value="1">১.০</option>
                    <option value="2">২.০</option>
                    <option value="3">৩.০</option>
                    <option value="4">৪.০</option>
                    <option value="5">৫.০</option>
                </select>
            </div>
        </div>

        <button type="submit"
            class="w-full mt-6 bg-indigo-600 text-white font-bold py-3 rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
            আগামীকালের মিল আপডেট করুন
        </button>
    </form>
</div>
