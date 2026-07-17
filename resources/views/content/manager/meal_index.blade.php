@extends('layouts.main')

@section('content')
    <div class="min-h-screen bg-[#f8fafc] p-4 md:p-10 font-bangla">
        <div class="max-w-6xl mx-auto space-y-6">

            {{-- হেডার ও তারিখ সিলেকশন --}}
            <div
                class="bg-white p-6 rounded-[2rem] shadow-xl shadow-indigo-100/50 border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="text-2xl font-black text-gray-800 tracking-tight">Manager <span class="text-indigo-600">Daily
                            Meal</span></h2>
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest mt-1">
                        তারিখ: {{ date('d M, Y', strtotime($date)) }}
                    </p>
                </div>
                <form action="{{ route('manager.meals.index') }}" method="GET">
                    <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                        class="bg-gray-50 border border-gray-100 rounded-xl p-3 text-sm font-bold text-gray-700 outline-none focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer">
                </form>
            </div>

            {{-- আজকের মিল সামারি --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                    $totalB = $users->sum(fn($u) => $u->meals->first()->breakfast ?? 0);
                    $totalL = $users->sum(fn($u) => $u->meals->first()->lunch ?? 0);
                    $totalD = $users->sum(fn($u) => $u->meals->first()->dinner ?? 0);

                    $headCountB = $users->filter(fn($u) => ($u->meals->first()->breakfast ?? 0) > 0)->count();
                    $hasHalfB = floor($totalB) != $totalB;
                @endphp

                {{-- সকাল (B) --}}
                <div
                    class="bg-white p-5 rounded-[1.5rem] border border-gray-100 shadow-sm flex flex-col items-center justify-center">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">মোট সকাল (B)</span>
                    <div class="flex items-center gap-2">
                        <span class="text-2xl font-black text-indigo-600">{{ $headCountB }}</span>
                        <div class="flex flex-col border-l border-gray-100 pl-2">
                            <span class="text-[10px] font-bold text-gray-400 leading-none">Meal</span>
                            <span
                                class="text-sm font-black {{ $hasHalfB ? 'text-red-500' : 'text-gray-600' }}">{{ $totalB }}</span>
                        </div>
                    </div>
                </div>

                {{-- দুপুর (L) --}}
                <div
                    class="bg-white p-5 rounded-[1.5rem] border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">মোট দুপুর (L)</span>
                    <span class="text-xl font-black text-indigo-600">{{ $totalL }}</span>
                </div>

                {{-- রাত (D) --}}
                <div
                    class="bg-white p-5 rounded-[1.5rem] border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">মোট রাত (D)</span>
                    <span class="text-xl font-black text-indigo-600">{{ $totalD }}</span>
                </div>

                {{-- সর্বমোট --}}
                <div
                    class="bg-gradient-to-br from-indigo-500 to-indigo-700 p-5 rounded-[1.5rem] shadow-lg shadow-indigo-100 flex flex-col items-center justify-center text-center">
                    <span class="text-[10px] font-black text-indigo-100 uppercase tracking-tighter">সর্বমোট মিল</span>
                    <span class="text-xl font-black text-white">{{ $totalB + $totalL + $totalD }}</span>
                </div>
            </div>

            {{-- টেবিল কার্ড --}}
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-indigo-100/30 border border-gray-100 overflow-hidden">
                <form action="{{ route('manager.meals.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="date" value="{{ $date }}">

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">মেম্বার
                                    </th>
                                    <th
                                        class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">
                                        সকাল (B)</th>
                                    <th
                                        class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">
                                        দুপুর (L)</th>
                                    <th
                                        class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">
                                        রাত (D)</th>
                                    <th
                                        class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-center">
                                        মোট (শর্টকাট এন্ট্রি)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($users as $user)
                                    @php
                                        $meal = $user->meals->first();
                                        $bVal = $meal->breakfast ?? 0;
                                        $lVal = $meal->lunch ?? 0;
                                        $dVal = $meal->dinner ?? 0;
                                        $tVal = $bVal + $lVal + $dVal;
                                    @endphp
                                    <tr class="hover:bg-indigo-50/20 transition-all">
                                        <td class="p-6">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <span
                                                        class="font-bold text-gray-700 leading-tight">{{ $user->name }}</span>
                                                    <span
                                                        class="text-[9px] font-black uppercase tracking-widest text-indigo-400 mt-0.5">
                                                        {{ $user->role ?? 'Member' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="p-4">
                                            <input type="number" step="0.5" min="0"
                                                name="meals[{{ $user->id }}][breakfast]" value="{{ $bVal }}"
                                                oninput="updateIndividualInput(this)"
                                                class="breakfast-input w-20 mx-auto block bg-gray-50 border border-gray-100 rounded-xl p-3 text-center font-bold text-indigo-600 focus:ring-2 focus:ring-indigo-500 outline-none">
                                        </td>

                                        <td class="p-4">
                                            <input type="number" step="1" min="0"
                                                name="meals[{{ $user->id }}][lunch]" value="{{ $lVal }}"
                                                oninput="updateIndividualInput(this)"
                                                class="lunch-input w-20 mx-auto block bg-gray-50 border border-gray-100 rounded-xl p-3 text-center font-bold text-indigo-600 focus:ring-2 focus:ring-indigo-500 outline-none">
                                        </td>

                                        <td class="p-4">
                                            <input type="number" step="1" min="0"
                                                name="meals[{{ $user->id }}][dinner]" value="{{ $dVal }}"
                                                oninput="updateIndividualInput(this)"
                                                class="dinner-input w-20 mx-auto block bg-gray-50 border border-gray-100 rounded-xl p-3 text-center font-bold text-indigo-600 focus:ring-2 focus:ring-indigo-500 outline-none">
                                        </td>

                                        <td class="p-4 text-center">
                                            {{-- এখানে মোট ঘরে 2.5 লিখলে অটো 0.5, 1, 1 হয়ে যাবে --}}
                                            <input type="number" step="0.5" min="0" value="{{ $tVal }}"
                                                oninput="handleTotalInput(this)"
                                                class="total-input w-24 mx-auto block bg-indigo-50 border border-indigo-100 rounded-xl p-3 text-center font-black text-indigo-600 focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer"
                                                title="এখানে মোট মিল লিখলে সকাল, দুপুর ও রাতে অটো ভাগ হয়ে যাবে">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-8 bg-gray-50/50 border-t border-gray-100 flex items-center justify-between">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">পরিবর্তন সেভ করতে আপডেট
                            বাটন চাপুন</p>
                        <button type="submit"
                            class="bg-indigo-600 text-white font-black px-10 py-4 rounded-2xl hover:bg-indigo-700 shadow-xl transition-all uppercase text-xs tracking-[0.2em] active:scale-95">
                            Update All Meals
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- জাভাস্ক্রিপ্ট কোড --}}
    {{-- জাভাস্ক্রিপ্ট কোড --}}
    <script>
        function handleTotalInput(totalInput) {
            let val = parseFloat(totalInput.value) || 0;
            let row = totalInput.closest('tr');
            let bInput = row.querySelector('.breakfast-input');
            let lInput = row.querySelector('.lunch-input');
            let dInput = row.querySelector('.dinner-input');

            if (val === 0) {
                bInput.value = 0;
                lInput.value = 0;
                dInput.value = 0;
                return;
            }

            // রিকুয়েস্ট অনুযায়ী ১.৫ বা অন্য কিছু এড়াতে দুপুর ও রাত সবসময় সর্বোচ্চ ১ থাকবে
            let lunch = val >= 1 ? 1 : 0;
            let remainingAfterLunch = val - lunch;

            let dinner = remainingAfterLunch >= 1 ? 1 : 0;
            let breakfast = remainingAfterLunch - dinner;

            // যদি ব্রেকফাস্টের মান নেগেটিভ আসে (যেমন কেউ যদি টোটালে ০.৫ দেয়)
            if (breakfast < 0) {
                breakfast = 0;
            }

            // ফাইনাল ভ্যালুগুলো ইনপুট বক্সে অ্যাসাইন করা
            lInput.value = lunch;
            dInput.value = dinner;
            bInput.value = breakfast;
        }

        function updateIndividualInput(input) {
            let row = input.closest('tr');
            let b = parseFloat(row.querySelector('.breakfast-input').value) || 0;
            let l = parseFloat(row.querySelector('.lunch-input').value) || 0;
            let d = parseFloat(row.querySelector('.dinner-input').value) || 0;
            let totalInput = row.querySelector('.total-input');

            // আলাদা আলাদা ঘর ম্যানুয়ালি এডিট করলে মোট ঘরেও সেটি সঠিকভাবে যোগ হবে
            totalInput.value = b + l + d;
        }
    </script>
@endsection
