@extends('layouts.main')

@section('content')
    <div class="min-h-screen bg-gray-50/50 pb-12 font-bangla">

        {{-- ১. অ্যালার্ট ও সেশন স্ট্যাটাস মেসেজ --}}
        <div class="max-w-7xl mx-auto px-4 pt-4">
            @if (session('status'))
                <div
                    class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl shadow-sm flex justify-between items-center mb-4">
                    <p class="font-bold"><i class="fas fa-check-circle mr-2"></i>{{ session('status') }}</p>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">×</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 rounded-xl shadow-sm mb-4">
                    @foreach ($errors->all() as $error)
                        <p class="font-bold"><i class="fas fa-exclamation-triangle mr-2"></i>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="container mx-auto px-4 py-6">
            @auth
                @if (!auth()->user()->mess_id)
                    {{-- ২. মেস নেই: রেজিস্ট্রেশন/জয়েন সেকশন --}}
                    @include('partials.no_mess_view')
                @else
                    {{-- ৩. মেস আছে: মূল ড্যাশবোর্ড --}}
                    <div class="max-w-7xl mx-auto">

                        {{-- হেডার ইনফো কার্ড --}}
                        <div
                            class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-100 mb-8 flex flex-col lg:flex-row justify-between items-center gap-6">
                            <div class="flex items-center gap-6">
                                <div
                                    class="h-16 w-16 bg-gradient-to-tr from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-indigo-200">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <h1 class="text-2xl font-black text-gray-800">{{ $mess->name ?? 'আমার মেস' }}</h1>
                                    <div class="flex flex-wrap items-center gap-3 mt-1 text-sm">
                                        {{-- ইনভাইট কোড সেকশন --}}
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-400">কোড:</span>
                                            <span
                                                class="px-3 py-0.5 bg-indigo-50 text-indigo-600 rounded-lg font-mono font-black uppercase select-all">
                                                {{ auth()->user()->mess_id }}
                                            </span>
                                            <button onclick="copyInviteCode()" class="text-gray-400 hover:text-indigo-600"
                                                title="কোড কপি করুন">
                                                <i class="far fa-copy"></i>
                                            </button>
                                        </div>

                                        {{-- মেম্বার অ্যাড ও নোটিশ বাটন (শুধুমাত্র ম্যানেজারদের জন্য) --}}
                                        @if (auth()->user()->role === 'manager')
                                            <div class="h-4 w-[1px] bg-gray-300 mx-1 hidden md:block"></div>
                                            {{-- ডিভাইডার --}}

                                            {{-- মেম্বার যোগ করার বাটন --}}
                                            <a href="{{ route('manager.users') }}"
                                                class="flex items-center gap-1.5 px-3 py-1 bg-emerald-500 text-white rounded-lg font-bold text-[10px] md:text-xs hover:bg-emerald-600 transition shadow-sm shadow-emerald-100">
                                                <i class="fas fa-user-plus"></i>
                                                মেম্বার যোগ
                                            </a>

                                            {{-- নোটিশ যোগ করার বাটন (রাউট নাম কারেকশন ও কালার চেঞ্জ) --}}
                                            <a href="{{ route('notices.index') }}"
                                                class="flex items-center gap-1.5 px-3 py-1 bg-indigo-500 text-white rounded-lg font-bold text-[10px] md:text-xs hover:bg-indigo-600 transition shadow-sm shadow-indigo-100">
                                                <i class="fas fa-bullhorn"></i>
                                                নোটিশ দিন
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-center gap-4">
                                <div
                                    class="px-5 py-3 bg-emerald-50 border border-emerald-100 rounded-2xl text-center min-w-[100px]">
                                    <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest">মিল রেট</p>
                                    <h4 class="text-xl font-black text-emerald-800">৳{{ number_format($mealRate ?? 0, 2) }}</h4>
                                </div>
                                <div
                                    class="px-5 py-3 bg-amber-50 border border-amber-100 rounded-2xl text-center min-w-[100px]">
                                    <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest">স্থায়ী খরচ</p>
                                    <h4 class="text-xl font-black text-amber-800">
                                        ৳{{ number_format($perMemberFixedCost ?? 0, 0) }}</h4>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="px-4 py-1 bg-gray-900 text-white rounded-lg font-black text-[10px] uppercase tracking-widest block">
                                        {{ auth()->user()->role }}
                                    </span>
                                    <p class="text-[10px] font-bold text-gray-400 mt-1">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $current_month }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- ৪. সেশন কন্ট্রোল এরিয়া (শুধুমাত্র ম্যানেজারদের জন্য) --}}
                        @if (auth()->user()->role == 'manager')
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                                {{-- নতুন সেশন শুরু করার ফর্ম --}}
                                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-l-8 border-indigo-500">
                                    <h3 class="font-black text-indigo-900 mb-2">নতুন সেশন শুরু করুন</h3>
                                    <p class="text-xs text-gray-500 mb-4 italic">* নতুন সেশন শুরু করলে আগের একটিভ সেশনটি
                                        স্বয়ংক্রিয়ভাবে বন্ধ হয়ে যাবে।</p>

                                    <form action="{{ route('session.create_upcoming') }}" method="POST" class="space-y-4">
                                        @csrf
                                        <input type="text" name="session_title" placeholder="সেশনের নাম (উদা: মে ২০২৬)"
                                            required
                                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">

                                        <select name="manager_id" required
                                            class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
                                            <option value="">ম্যানেজার নির্বাচন করুন</option>
                                            @foreach ($members as $member)
                                                {{-- শুধুমাত্র যাদের রোল member এবং যারা বর্তমান মেসের ইউজার --}}
                                                @if ($member->role === 'member')
                                                    <option value="{{ $member->id }}"
                                                        {{ $member->id == auth()->id() ? 'selected' : '' }}>
                                                        {{ $member->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>

                                        <button type="submit"
                                            class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                                            নতুন সেশন ওপেন করুন
                                        </button>
                                    </form>
                                </div>

                                {{-- বর্তমান সেশন স্ট্যাটাস ও ক্লোজ বাটন --}}
                                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-l-8 border-rose-500">
                                    <h3 class="font-black text-rose-900 mb-2">বর্তমান সেশন ক্লোজ করুন</h3>
                                    @if ($activeMonth)
                                        <div class="bg-rose-50 p-4 rounded-2xl border border-rose-100 mb-4">
                                            <p class="text-sm font-bold text-gray-700">রানিং সেশন: <span
                                                    class="text-rose-600">{{ $activeMonth->session_title }}</span></p>
                                            <p class="text-[10px] text-gray-400">শুরু:
                                                {{ $activeMonth->created_at->format('d M, Y') }}</p>
                                        </div>
                                        <form action="{{ route('session.close_current', $activeMonth->id) }}" method="POST"
                                            onsubmit="return confirm('আপনি কি নিশ্চিত? সেশন ক্লোজ করলে মেম্বাররা আর এন্ট্রি দিতে পারবে না।')">
                                            @csrf
                                            <button type="submit"
                                                class="w-full bg-rose-500 text-white py-3 rounded-xl font-bold hover:bg-rose-600 transition shadow-lg shadow-rose-100">
                                                সেশন ক্লোজ (LOCK) করুন
                                            </button>
                                        </form>
                                    @else
                                        <div class="flex items-center justify-center h-32 text-gray-400 italic">
                                            কোনো একটিভ সেশন নেই
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- ৫. রিপোর্ট ও তথ্য সেকশন --}}
                        @if ($activeMonth)
                            @if ($view_type == 'manager')
                                <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                                    <div
                                        class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/30 font-bold">
                                        <span>মেম্বার লিস্ট ও হিসাব</span>
                                        <span
                                            class="bg-indigo-100 text-indigo-700 text-[10px] px-3 py-1 rounded-full uppercase">মোট:
                                            {{ $members->count() }} জন</span>
                                    </div>
                                    @include('partials.member_table')
                                </div>
                            @else
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                                    <div class="lg:col-span-2">
                                        @include('partials.member_stats')
                                        <div class="mt-8">
                                            <h2 class="text-xl font-black text-gray-800 mb-4">সাম্প্রতিক মিল ইতিহাস</h2>
                                            @include('partials.meal_history')
                                        </div>
                                    </div>
                                    <div class="space-y-6">
                                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                                            <h2 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
                                                <i class="fas fa-utensils text-orange-500"></i> মিল আপডেট
                                            </h2>
                                            @include('partials.meal_update_form')
                                        </div>
                                        @include('partials.manager_contact_card')
                                    </div>
                                </div>
                            @endif
                        @else
                            {{-- সেশন না থাকলে একটি ফাঁকা স্টেট দেখানো --}}
                            <div class="bg-amber-50 border-2 border-dashed border-amber-200 rounded-[2rem] p-12 text-center">
                                <i class="fas fa-calendar-times text-5xl text-amber-300 mb-4"></i>
                                <h2 class="text-2xl font-black text-amber-800">কোনো একটিভ সেশন নেই</h2>
                                <p class="text-amber-600">ম্যানেজার নতুন সেশন শুরু না করা পর্যন্ত ডাটা এন্ট্রি করা যাবে না।</p>
                            </div>
                        @endif

                        {{-- ৬. সেশন হিস্ট্রি টেবিল (সবার জন্য নিচে থাকবে) --}}
                        {{-- সেশন হিস্ট্রি টেবিল --}}
                        <div class="mt-12 bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-50 bg-gray-50/30">
                                <h3 class="font-black text-gray-800">মেসের সেশন রেকর্ডসমূহ</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                        <tr>
                                            <th class="px-6 py-4">সেশন</th>
                                            <th class="px-6 py-4">ম্যানেজার</th>
                                            <th class="px-6 py-4 text-center">অবস্থা</th>
                                            <th class="px-6 py-4 text-right">অ্যাকশন</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach ($allSessions as $session)
                                            <tr class="hover:bg-gray-50/50 transition">
                                                <td class="px-6 py-4 font-bold text-gray-700">{{ $session->session_title }}
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-500">
                                                    {{ $session->manager->name ?? 'N/A' }}</td>
                                                <td class="px-6 py-4 text-center">
                                                    @if ($session->is_active)
                                                        <span
                                                            class="px-3 py-1 bg-emerald-100 text-emerald-600 text-[9px] rounded-full font-black uppercase">Active</span>
                                                    @else
                                                        <span
                                                            class="px-3 py-1 bg-gray-100 text-gray-400 text-[9px] rounded-full font-black uppercase">Closed</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 text-right flex justify-end gap-2">

                                                    {{-- PDF ডাউনলোড বাটন --}}
                                                    <a href="{{ route('reports.final.pdf', $session->id) }}"
                                                        class="bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-lg font-bold text-xs hover:bg-emerald-600 hover:text-white transition">
                                                        <i class="fas fa-file-pdf mr-1"></i> ডাউনলোড
                                                    </a>
                                                    {{-- শুধুমাত্র ম্যানেজাররা নিচের বাটনগুলো দেখবে --}}
                                                    @if (auth()->user()->role === 'manager')
                                                        @if (!$session->is_active)
                                                            {{-- একটিভ বাটন --}}
                                                            <form action="{{ route('session.activate', $session->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('আপনি কি এই সেশনটি একটিভ করতে চান?')">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-lg font-bold text-xs hover:bg-emerald-600 hover:text-white transition">
                                                                    একটিভ করুন
                                                                </button>
                                                            </form>

                                                            {{-- ডিলিট বাটন --}}
                                                            <form action="{{ route('session.delete', $session->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('ডিলিট করতে নিশ্চিত?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="bg-rose-50 text-rose-600 px-3 py-1.5 rounded-lg font-bold text-xs hover:bg-rose-600 hover:text-white transition">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                @endif
            @endauth
        </div>
    </div>

    <script>
        function copyInviteCode() {
            const code = "{{ auth()->user()->mess_id ?? '' }}";
            if (!code) return;
            navigator.clipboard.writeText(code).then(() => {
                alert('কপি হয়েছে: ' + code);
            });
        }
    </script>

    {{-- মেস তৈরির সাকসেস মেসেজ --}}
    @if (session('invite_code'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                title: '<span class="font-bangla">মেস তৈরি সফল!</span>',
                html: '<p class="font-bangla text-gray-600 text-lg">মেস ইনভাইট কোড: <br><br><span class="text-5xl font-mono font-black text-emerald-600">{{ session('invite_code') }}</span></p>',
                icon: 'success',
                confirmButtonText: 'ড্যাশবোর্ডে প্রবেশ করুন',
                confirmButtonColor: '#4f46e5',
                customClass: {
                    popup: 'rounded-[3rem] p-8',
                    confirmButton: 'rounded-2xl px-12 py-4'
                }
            });
        </script>
    @endif
@endsection
