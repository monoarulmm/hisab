@extends('layouts.main') {{-- আপনার লেআউট অনুযায়ী পরিবর্তন করুন --}}

@section('content')
    <div class="p-6 space-y-8 font-bangla bg-gray-50 min-h-screen">

        {{-- ১. হেডার সেকশন --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">সুপার অ্যাডমিন ড্যাশবোর্ড</h2>
                <p class="text-gray-500 text-sm mt-1">Quick-Hisab প্ল্যাটফর্মের সকল কার্যক্রম এখান থেকে নিয়ন্ত্রণ করুন।</p>
            </div>
            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-gray-100">
                <div class="bg-indigo-100 p-2 rounded-xl text-indigo-600">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <span class="text-sm font-bold text-gray-700 pr-2">{{ date('d M, Y') }}</span>
            </div>
        </div>

        {{-- ২. স্ট্যাটিস্টিক্স কার্ডস --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- মোট ইউজার --}}
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-blue-50 rounded-2xl text-blue-600"><i class="fas fa-users text-xl"></i></div>
                    <span class="text-[10px] bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-bold">TOTAL USERS</span>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase">মোট ইউজার</p>
                <h3 class="text-3xl font-black text-gray-800">{{ number_format($totalUsers) }}</h3>
            </div>

            {{-- মোট মেস --}}
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-emerald-50 rounded-2xl text-emerald-600"><i class="fas fa-home text-xl"></i></div>
                    <span class="text-[10px] bg-emerald-100 text-emerald-600 px-2 py-1 rounded-full font-bold">TOTAL
                        MESS</span>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase">সক্রিয় মেস</p>
                <h3 class="text-3xl font-black text-gray-800">{{ number_format($totalMesses) }}</h3>
            </div>

            {{-- ম্যানেজার সংখ্যা --}}
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 transition-all hover:shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600"><i class="fas fa-user-shield text-xl"></i>
                    </div>
                    <span class="text-[10px] bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full font-bold">MANAGERS</span>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase">মেস ম্যানেজার</p>
                <h3 class="text-3xl font-black text-gray-800">{{ $managers->count() }}</h3>
            </div>

            {{-- আনসাইনড ইউজার --}}
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-orange-100 transition-all hover:shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-orange-50 rounded-2xl text-orange-600"><i class="fas fa-user-clock text-xl"></i>
                    </div>
                    <span class="text-[10px] bg-orange-100 text-orange-600 px-2 py-1 rounded-full font-bold">UNSIGNED</span>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase">মেস ছাড়া ইউজার</p>
                <h3 class="text-3xl font-black text-gray-800">{{ $unsignedUsers->count() }}</h3>
            </div>
        </div>

        {{-- ৩. ইউজার ম্যানেজমেন্ট টেবিল --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex flex-wrap justify-between items-center gap-4 bg-gray-50/30">
                <h3 class="font-black text-xl text-gray-800">ম্যানেজার ও মেস লিস্ট</h3>
                <div class="relative">
                    <input type="text" placeholder="ইউজার খুঁজুন..."
                        class="pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-widest">
                        <tr>
                            <th class="px-8 py-5">ম্যানেজারের তথ্য</th>
                            <th class="px-8 py-5">মেসের নাম</th>
                            <th class="px-8 py-5">ফোন নম্বর</th>
                            <th class="px-8 py-5 text-center">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($managers as $manager)
                            <tr class="hover:bg-indigo-50/20 transition group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-black mr-4">
                                            {{ mb_substr($manager->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-800">{{ $manager->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $manager->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    @if ($manager->mess)
                                        {{-- যদি রিলেশন সফলভাবে ডাটা পায় --}}
                                        <span
                                            class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-bold border border-indigo-100">
                                            <i class="fas fa-home mr-1"></i> {{ $manager->mess->name }}
                                        </span>
                                    @elseif($manager->mess_id)
                                        {{-- যদি mess_id আছে কিন্তু ওই কোডের কোনো মেস ডাটাবেজে নেই --}}
                                        <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-xs font-bold">
                                            কোড: {{ $manager->mess_id }} (মেসটি খুঁজে পাওয়া যায়নি)
                                        </span>
                                    @else
                                        {{-- যদি mess_id কলাম একদম খালি থাকে --}}
                                        <span
                                            class="px-3 py-1 bg-gray-100 text-gray-400 rounded-lg text-xs font-medium italic">
                                            মেস নেই
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-sm text-gray-600 font-mono">
                                    {{ $manager->phone ?? 'N/A' }}
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button class="p-2 text-indigo-600 hover:bg-indigo-100 rounded-lg transition"
                                            title="বিস্তারিত">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        {{-- ম্যানেজার, মেম্বার বা আনসাইনড সব ডিলিট বাটনের জন্য এই ফরম্যাট --}}
                                        <form action="{{ route('admin.users.destroy', $manager->id) }}" method="POST"
                                            class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition delete-btn">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ৪. মেম্বার ও আনসাইনড ইউজার সেকশন (Side by Side) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- সাধারণ মেম্বার লিস্ট --}}
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <h3 class="font-black text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-users mr-3 text-emerald-500"></i> সাধারণ মেম্বার
                </h3>
                <div class="space-y-4 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar">
                    @foreach ($members as $member)
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-2xl">
                            <div class="flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-[10px] font-black mr-3">
                                    {{ mb_substr($member->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-700">{{ $member->name }}</p>
                                    <p class="text-[10px] text-gray-400">মেস: {{ $member->mess->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            {{-- ম্যানেজার, মেম্বার বা আনসাইনড সব ডিলিট বাটনের জন্য এই ফরম্যাট --}}
                            <form action="{{ route('admin.users.destroy', $member->id) }}" method="POST"
                                class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition delete-btn">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- আনসাইনড ইউজার (অপেক্ষা করছে) --}}
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-orange-100">
                <h3 class="font-black text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-user-clock mr-3 text-orange-500"></i> মেসবিহীন ইউজার (Unsigned)
                </h3>
                <div class="space-y-4 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($unsignedUsers as $user)
                        <div
                            class="flex justify-between items-center p-4 bg-orange-50/30 border border-orange-50 rounded-2xl">
                            <div class="flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-[10px] font-black mr-3">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-700">{{ $user->name }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                            {{-- ম্যানেজার, মেম্বার বা আনসাইনড সব ডিলিট বাটনের জন্য এই ফরম্যাট --}}
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition delete-btn">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-gray-400 text-sm italic">কোনো আনসাইনড ইউজার নেই।</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #d1d5db;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ডিলিট কনফার্মেশন পপ-আপ
            const deleteButtons = document.querySelectorAll('.delete-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('.delete-form');

                    Swal.fire({
                        title: 'আপনি কি নিশ্চিত?',
                        text: "ইউজারটিকে ডিলিট করলে তার মেস সংক্রান্ত সকল ডাটা হারিয়ে যাবে!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48', // Rose 600
                        cancelButtonColor: '#64748b', // Slate 500
                        confirmButtonText: 'হ্যাঁ, ডিলিট করুন!',
                        cancelButtonText: 'বাতিল',
                        customClass: {
                            popup: 'rounded-[2rem]',
                            confirmButton: 'rounded-xl px-4 py-2 font-bold',
                            cancelButton: 'rounded-xl px-4 py-2 font-bold'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // ডিলিট হওয়ার পর সাকসেস মেসেজ টোস্ট
            @if (session('success'))
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            @endif

            // এরর মেসেজ টোস্ট
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'দুঃখিত...',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#4f46e5',
                    customClass: {
                        popup: 'rounded-[2rem]'
                    }
                });
            @endif
        });
    </script>
@endsection
