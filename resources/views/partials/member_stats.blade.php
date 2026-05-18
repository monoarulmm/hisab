<div class="space-y-6 font-bangla">

    {{-- ১. মেইন ব্যালেন্স কার্ড (গ্লাস-মরফিজম লুক) --}}
    <div
        class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800 p-8 rounded-[2.5rem] text-white shadow-2xl shadow-indigo-200">
        <div class="absolute top-[-10%] right-[-10%] w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-32 h-32 bg-purple-400/20 rounded-full blur-2xl"></div>

        <div class="relative z-10">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-indigo-100 text-xs font-bold uppercase tracking-[0.2em] mb-2">আমার বর্তমান ব্যালেন্স
                    </p>
                    <h2 class="text-5xl font-black flex items-center gap-2">
                        <span class="text-3xl opacity-70 italic">৳</span>
                        {{ number_format($user_summary['balance'] ?? 0, 2) }}
                    </h2>
                </div>
                <div class="bg-white/20 backdrop-blur-md p-4 rounded-[1.5rem] border border-white/30 shadow-lg">
                    <i class="fas fa-wallet text-2xl"></i>
                </div>
            </div>

            @if (($user_summary['balance'] ?? 0) < 100)
                <div
                    class="mt-4 inline-flex items-center gap-2 px-3 py-1 bg-rose-500/30 border border-rose-400/50 rounded-full text-[10px] font-bold text-rose-100 animate-pulse">
                    <i class="fas fa-exclamation-circle"></i> ব্যালেন্স কম, টাকা জমা দিন
                </div>
            @endif

            <div class="grid grid-cols-2 gap-6 mt-10 pt-8 border-t border-white/10">
                <div class="group">
                    <p
                        class="text-indigo-200 text-xs font-bold mb-1 group-hover:text-white transition-colors uppercase">
                        মোট জমা</p>
                    <p class="text-2xl font-black text-emerald-400">৳{{ number_format($user_summary['deposit'] ?? 0) }}
                    </p>
                </div>
                <div class="group border-l border-white/10 pl-6">
                    <p
                        class="text-indigo-200 text-xs font-bold mb-1 group-hover:text-white transition-colors uppercase">
                        খাবার খরচ</p>
                    <p class="text-2xl font-black text-rose-300">৳{{ number_format($user_summary['expense'] ?? 0, 2) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ২. ডেইলি মিল হিস্ট্রি গ্রিড --}}
    <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-6 px-2">
            <h3 class="font-black text-gray-800 flex items-center">
                <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-alt text-sm"></i>
                </div>
                আমার সাম্প্রতিক মিলসমূহ
            </h3>
            <span class="text-[10px] font-bold text-gray-400 uppercase">শেষ ৭ দিন</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @forelse($my_history ?? [] as $history)
                <div
                    class="group flex justify-between items-center p-4 bg-gray-50/50 rounded-2xl hover:bg-white hover:shadow-md hover:border-indigo-100 border border-transparent transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-white rounded-xl flex flex-col items-center justify-center shadow-sm group-hover:bg-indigo-50">
                            <span
                                class="text-[10px] font-black text-indigo-400 leading-none">{{ \Carbon\Carbon::parse($history->date)->format('M') }}</span>
                            <span
                                class="text-sm font-black text-gray-700 leading-none mt-1">{{ \Carbon\Carbon::parse($history->date)->format('d') }}</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">
                                {{ \Carbon\Carbon::parse($history->date)->format('l') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-black text-indigo-600">{{ number_format($history->count, 1) }}</span>
                        <span class="text-[10px] font-bold text-gray-400 ml-1">টি</span>
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-10">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-utensils text-gray-200 text-2xl"></i>
                    </div>
                    <p class="text-gray-400 text-sm font-bold">এখনো কোনো মিল চালু হয়নি!</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ৩. ছোট ইনফো কার্ড --}}
    <div class="bg-indigo-50/50 p-6 rounded-[2rem] border border-indigo-100 flex items-start gap-4">
        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex-shrink-0 flex items-center justify-center">
            <i class="fas fa-info-circle"></i>
        </div>
        <div>
            <h4 class="font-black text-indigo-900 text-sm">হিসাব নিয়ে প্রশ্ন আছে?</h4>
            <p class="text-indigo-600 text-xs leading-relaxed mt-1">
                উপরে দেখানো খরচটি **বর্তমান মিল রেট (৳{{ number_format($summary['meal_rate'] ?? 0, 2) }})** অনুযায়ী
                হিসাব করা হয়েছে। বাজার খরচ বাড়লে বা কমলে আপনার ব্যালেন্স পরিবর্তন হতে পারে।
            </p>
        </div>
    </div>

</div>
