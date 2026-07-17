@extends('layouts.main')

@section('content')
    <div class="max-w-6xl mx-auto p-6 font-bangla space-y-8">

        {{-- ১. টপ কার্ড: প্রোফাইল সামারি --}}
        <div
            class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-wrap justify-between items-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 opacity-50"></div>

            <div class="relative z-10">
                <h2 class="text-4xl font-black text-gray-800">{{ $user->name }}</h2>
                <div class="flex items-center gap-3 mt-2">
                    <span
                        class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold tracking-widest uppercase">
                        ID: #{{ $user->id }}
                    </span>
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-xs font-bold uppercase">
                        {{ $activeSession->name }}
                    </span>
                </div>
            </div>

            <div class="text-right relative z-10">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">বর্তমান নেট ব্যালেন্স</p>
                <h2 class="text-4xl font-black {{ $currentBalance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    ৳{{ number_format($currentBalance, 2) }}
                </h2>
                <p class="text-[10px] text-gray-400 mt-1">
                    মোট মিল: {{ $memberTotalMeals }} টি | মিল খরচ: ৳{{ number_format($memberMealExpense, 2) }}
                </p>
                <p class="text-[10px] text-gray-500">
                    ফিক্সড খরচ: ৳{{ number_format($perMemberFixedCost, 2) }}
                </p>
            </div>
        </div>

        {{-- ২. কুইক এন্ট্রি সেকশন --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- টাকা জমার ফর্ম --}}
            <div class="bg-emerald-50/50 p-6 rounded-[2rem] border border-emerald-100">
                <h4 class="font-black text-emerald-800 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <i class="fas fa-plus-circle"></i> নতুন টাকা জমা নিন
                </h4>
                <form action="{{ route('deposits.store') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <input type="hidden" name="month_session_id" value="{{ $activeSession->id }}">
                    <input type="number" name="amount" placeholder="টাকার পরিমাণ" required step="any"
                        class="flex-1 rounded-xl border-none p-3 text-sm focus:ring-2 focus:ring-emerald-500 shadow-sm">
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" class="hidden">
                    <button type="submit"
                        class="bg-emerald-600 text-white px-6 rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
                        জমা
                    </button>
                </form>
            </div>

            {{-- বাজার খরচের ফর্ম --}}
            <div class="bg-rose-50/50 p-6 rounded-[2rem] border border-rose-100">
                <h4 class="font-black text-rose-800 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <i class="fas fa-shopping-cart"></i> বাজার খরচ এন্ট্রি
                </h4>
                <form action="{{ route('expenses.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <input type="hidden" name="month_session_id" value="{{ $activeSession->id }}">
                    <input type="hidden" name="type" value="meal_related">
                    <div class="flex gap-3">
                        <input type="text" name="description" placeholder="বাজারের বিবরণ" required
                            class="flex-1 rounded-xl border-none p-3 text-sm focus:ring-2 focus:ring-rose-500 shadow-sm">
                        <input type="number" name="amount" placeholder="টাকা" required step="any"
                            class="w-24 rounded-xl border-none p-3 text-sm focus:ring-2 focus:ring-rose-500 shadow-sm">
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="hidden">
                        <button type="submit"
                            class="bg-rose-600 text-white px-6 rounded-xl font-bold hover:bg-rose-700 transition shadow-lg shadow-rose-100">
                            এন্ট্রি
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ৩. হিস্ট্রি টেবিল গ্রিড --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- জমার ইতিহাস --}}
            <div class="bg-white rounded-[2rem] border border-gray-100 overflow-hidden shadow-sm">
                <div class="p-5 bg-emerald-50/30 border-b border-emerald-50 flex justify-between items-center">
                    <h4 class="font-black text-emerald-800 text-xs uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-money-bill-wave"></i> জমার ইতিহাস
                    </h4>
                    <span class="text-[10px] font-bold text-emerald-600 bg-white px-2 py-1 rounded-md">
                        মোট: ৳{{ number_format($memberTotalDeposit) }}
                    </span>
                </div>
                <div class="p-2 max-h-[350px] overflow-y-auto">
                    <table class="w-full text-sm">
                        @forelse ($deposits as $deposit)
                            <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition group">
                                <td class="p-3 text-gray-500 text-[10px]">
                                    {{ \Carbon\Carbon::parse($deposit->date)->format('d M, Y') }}
                                </td>
                                <td class="p-3 text-right font-black text-gray-700">
                                    ৳{{ number_format($deposit->amount) }}
                                </td>
                                <td class="p-3 text-right w-10">
                                    <form id="delete-deposit-{{ $deposit->id }}"
                                        action="{{ route('deposits.destroy', $deposit->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            onclick="confirmDelete('delete-deposit-{{ $deposit->id }}', 'এই জমার রেকর্ডটি')"
                                            class="text-gray-300 hover:text-rose-600 transition">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-gray-400 text-xs italic">কোনো রেকর্ড নেই</td>
                            </tr>
                        @endforelse
                    </table>
                </div>
            </div>

            {{-- বাজারের ইতিহাস --}}
            <div class="bg-white rounded-[2rem] border border-gray-100 overflow-hidden shadow-sm">
                <div class="p-5 bg-rose-50/30 border-b border-rose-50 flex justify-between items-center">
                    <h4 class="font-black text-rose-800 text-xs uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-shopping-basket"></i> বাজারের ইতিহাস
                    </h4>
                    <span class="text-[10px] font-bold text-rose-600 bg-white px-2 py-1 rounded-md">
                        ৳{{ number_format($expenses->sum('amount')) }}
                    </span>
                </div>
                <div class="p-2 max-h-[350px] overflow-y-auto">
                    <table class="w-full text-sm">
                        @forelse ($expenses as $expense)
                            <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition group">
                                <td class="p-3">
                                    <p class="text-gray-700 font-bold leading-tight text-xs">
                                        {!! Str::limit($expense->description, 30, '...') !!}
                                    </p>
                                    <span
                                        class="text-[9px] text-gray-400 uppercase">{{ \Carbon\Carbon::parse($expense->date)->format('d M') }}</span>
                                </td>
                                <td class="p-3 text-right font-black text-rose-600">
                                    ৳{{ number_format($expense->amount) }}
                                </td>
                                <td class="p-3 text-right w-10">
                                    <form id="delete-expense-{{ $expense->id }}"
                                        action="{{ route('expenses.destroy', $expense->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            onclick="confirmDelete('delete-expense-{{ $expense->id }}', 'এই বাজারের খরচটি')"
                                            class="text-gray-300 hover:text-rose-600 transition">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-gray-400 text-xs italic">কোনো বাজার করেনি
                                </td>
                            </tr>
                        @endforelse
                    </table>
                </div>
            </div>

            {{-- মিল চার্ট --}}
            <div class="bg-white rounded-[2rem] border border-gray-100 overflow-hidden shadow-sm">
                <div class="p-5 bg-indigo-50/30 border-b border-indigo-50 flex justify-between items-center">
                    <h4 class="font-black text-indigo-800 text-xs uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i> মিল চার্ট
                    </h4>
                    <span class="text-[10px] font-bold text-indigo-600 bg-white px-2 py-1 rounded-md">
                        {{ number_format($memberTotalMeals, 1) }} টি
                    </span>
                </div>
                <div class="p-2 max-h-[350px] overflow-y-auto">
                    <table class="w-full text-sm">
                        @forelse ($meals as $meal)
                            <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">
                                <td class="p-3 text-gray-500 text-[10px]">
                                    {{ \Carbon\Carbon::parse($meal->date)->format('d M, l') }}
                                </td>
                                <td class="p-3 text-right">
                                    <span class="font-black text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg text-xs">
                                        {{ number_format($meal->count, 1) }}
                                    </span>
                                </td>
                                <td class="p-3 text-right w-10">
                                    <form id="delete-meal-{{ $meal->id }}"
                                        action="{{ route('meals.destroy', $meal->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            onclick="confirmDelete('delete-meal-{{ $meal->id }}', 'এই মিল এন্ট্রিটি')"
                                            class="text-gray-300 hover:text-rose-600 transition">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-gray-400 text-xs italic">রেকর্ড নেই</td>
                            </tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>

        {{-- ৪. ব্যাক বাটন --}}
        <div class="flex justify-center pt-6 pb-10">
            <a href="{{ route('dashboard') }}"
                class="px-10 py-4 bg-gray-900 text-white font-bold rounded-2xl hover:bg-black transition shadow-xl flex items-center gap-3">
                <i class="fas fa-arrow-left text-xs"></i> ড্যাশবোর্ডে ফিরে যান
            </a>
        </div>
    </div>

  {{-- SweetAlert2 Scripts --}}
    <script>
        // ডিলিট কনফার্মেশন পপআপ
        function confirmDelete(formId, itemName) {
            Swal.fire({
                title: 'আপনি কি নিশ্চিত?',
                text: itemName + " ডিলিট করলে আর ফিরে পাওয়া যাবে না!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48', // rose-600
                cancelButtonColor: '#64748b', // gray-500
                confirmButtonText: 'হ্যাঁ, ডিলিট করুন!',
                cancelButtonText: 'বাতিল',
                borderRadius: '1.5rem',
                customClass: {
                    popup: 'font-bangla'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            })
        }

        // ব্রাউজার ব্যাক বাটনের হিস্ট্রি ট্র্যাকিং রোধ করতে performance.navigation টাইপ চেক
        // যদি ইউজার ব্যাক বাটন চেপে আসে (TYPE_BACK_FORWARD = 2), তবে অ্যালার্ট দেখাবে না
        const isNavigatedBack = window.performance && window.performance.getEntriesByType && 
                                window.performance.getEntriesByType("navigation")[0] && 
                                window.performance.getEntriesByType("navigation")[0].type === "back_forward";

        if (!isNavigatedBack) {
            // সফল মেসেজ প্রদর্শন
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'সফল!',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false,
                    borderRadius: '1.5rem'
                });
            @endif

            // ব্যর্থ মেসেজ প্রদর্শন
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'দুঃখিত!',
                    text: "{{ session('error') }}",
                    borderRadius: '1.5rem'
                });
            @endif
        }
    </script>
@endsection
