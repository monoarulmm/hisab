<div class="space-y-8 font-bangla">

    {{-- ১. গ্লোবাল কার্ডস (ম্যানেজার ও মেম্বার উভয়ই দেখবে) --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6">
        {{-- মোট জমা --}}
        <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <p class="text-gray-400 text-[10px] mb-1 uppercase font-bold tracking-tight">মোট জমা (মেস)</p>
            <h3 class="text-xl font-black text-emerald-600">৳{{ number_format($summary['total_deposit'] ?? 0) }}</h3>
        </div>

        {{-- মোট খরচ --}}
        <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <p class="text-gray-400 text-[10px] mb-1 uppercase font-bold tracking-tight">মোট খরচ</p>
            <h3 class="text-xl font-black text-rose-600">
                ৳{{ number_format(($summary['total_expense_meal'] ?? 0) + ($summary['total_expense_fixed'] ?? 0)) }}
            </h3>
        </div>

        {{-- মোট মিল --}}
        <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <p class="text-gray-400 text-[10px] mb-1 uppercase font-bold tracking-tight">মোট মিল</p>
            <h3 class="text-xl font-black text-indigo-600">{{ number_format($summary['total_meals'] ?? 0, 1) }}</h3>
        </div>

        {{-- ফিক্সড খরচ --}}
        <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <p class="text-gray-400 text-[10px] mb-1 uppercase font-bold tracking-tight">খালা ও অন্যান্য</p>
            <h3 class="text-xl font-black text-orange-500">৳{{ number_format($summary['total_expense_fixed'] ?? 0) }}
            </h3>
        </div>

        {{-- বাজার খরচ --}}
        <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <p class="text-gray-400 text-[10px] mb-1 uppercase font-bold tracking-tight">বাজার খরচ</p>
            <h3 class="text-xl font-black text-amber-600">৳{{ number_format($summary['total_expense_meal'] ?? 0) }}</h3>
        </div>
    </div>

    {{-- ২. মেম্বার ম্যানেজমেন্ট (শুধুমাত্র ম্যানেজারদের জন্য) --}}
    {{-- ২. মেম্বার ম্যানেজমেন্ট (শুধুমাত্র ম্যানেজারদের জন্য) --}}
    @if (auth()->user()->role == 'manager')
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex flex-wrap justify-between items-center bg-indigo-50/30 gap-4">
                <h3 class="font-black text-gray-800 text-lg">
                    <i class="fas fa-users-cog mr-2 text-indigo-500"></i>মেম্বার ম্যানেজমেন্ট
                </h3>
                <div class="flex gap-2">
                    <a href="{{ route('expenses.store') }}"
                        class="text-xs bg-rose-600 text-white px-4 py-2 rounded-xl font-bold hover:bg-rose-700 shadow-lg transition">বাজার
                        এন্ট্রি</a>
                    <a href="{{ route('deposits.store') }}"
                        class="text-xs bg-emerald-600 text-white px-4 py-2 rounded-xl font-bold hover:bg-emerald-700 shadow-lg transition">টাকা
                        জমা</a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">নাম</th>
                            <th class="px-6 py-4 text-center">জমা</th>
                            <th class="px-6 py-4 text-center">মিল খরচ</th>
                            <th class="px-6 py-4 text-center">ফিক্সড খরচ</th>
                            <th class="px-6 py-4 text-center">ব্যালেন্স</th>
                            <th class="px-6 py-4 text-center">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($members as $member)
                            @php
                                // কন্ট্রোলার থেকে অলরেডি ক্যালকুলেট করে পাঠানো হয়েছে, তাই এখানে পুনরায় ক্যালকুলেশন না করলেও চলে
                                $m_deposit = $member->deposit_sum_amount;
                                $m_meals_count = $member->meals_sum_count;
                                $m_balance = $member->balance; // কন্ট্রোলারে সেট করা ব্যালেন্স

                                $m_meal_total_cost = $m_meals_count * $mealRate;
                                $m_fixed_cost = $perMemberFixedCost;
                            @endphp

                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 font-bold text-gray-700">
                                    {{ $member->name }}
                                    @if ($member->id == auth()->id())
                                        <span
                                            class="ml-1 text-[10px] bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full">আমি</span>
                                    @endif
                                </td>

                                {{-- মোট জমা --}}
                                <td class="px-6 py-4 text-center font-mono font-bold text-blue-600">
                                    ৳{{ number_format($m_deposit, 0) }}
                                </td>

                                {{-- মিল খরচ --}}
                                <td class="px-6 py-4 text-center font-mono text-gray-500">
                                    ৳{{ number_format($m_meal_total_cost, 2) }}
                                </td>

                                {{-- ফিক্সড খরচ --}}
                                <td class="px-6 py-4 text-center font-mono text-gray-500">
                                    ৳{{ number_format($m_fixed_cost, 2) }}
                                </td>

                                {{-- ফাইনাল ব্যালেন্স --}}
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-black {{ $m_balance >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        ৳{{ number_format($m_balance, 2) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.member.details', $member->id) }}"
                                        class="inline-block bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-lg hover:bg-indigo-600 hover:text-white text-xs font-bold transition">বিস্তারিত</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- ৩. ব্যক্তিগত অবস্থা --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-[2.5rem] text-white shadow-xl">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="opacity-60 text-sm uppercase tracking-widest font-bold">আমার ব্যালেন্স</p>
                        <h2 class="text-4xl md:text-5xl font-black mt-2">
                            ৳{{ number_format($user_summary['balance'] ?? 0, 2) }}</h2>
                    </div>
                    <div class="bg-white/10 p-4 rounded-3xl backdrop-blur-md">
                        <i class="fas fa-wallet text-2xl text-indigo-300"></i>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-8 pt-8 border-t border-white/10">
                    <div>
                        <p class="opacity-50 text-xs">ব্যক্তিগত জমা</p>
                        <p class="text-xl font-bold text-emerald-400">
                            ৳{{ number_format($user_summary['deposit'] ?? 0) }}</p>
                    </div>
                    <div>
                        <p class="opacity-50 text-xs">মোট খাবার খরচ</p>
                        <p class="text-xl font-bold text-rose-400">
                            ৳{{ number_format($user_summary['expense'] ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            {{-- মিল হিস্ট্রি --}}
            <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <h3 class="font-black text-gray-800 mb-6 px-2 flex items-center">
                    <i class="fas fa-history mr-2 text-indigo-500"></i> সাম্প্রতিক মিলসমূহ
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($my_history ?? [] as $history)
                        <div
                            class="flex justify-between items-center p-4 bg-gray-50 rounded-2xl border border-transparent hover:border-indigo-100 transition">
                            <span
                                class="font-bold text-gray-600 text-sm">{{ \Carbon\Carbon::parse($history->date)->format('d M, Y') }}</span>
                            <span
                                class="bg-white px-4 py-1 rounded-xl shadow-sm font-black text-indigo-600">{{ $history->count }}
                                টি</span>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-4 w-full col-span-2">কোনো ডাটা পাওয়া যায়নি।</p>
                    @endforelse
                </div>
            </div>
        </div>
