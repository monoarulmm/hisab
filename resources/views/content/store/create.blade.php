<!-- resources/views/store/create.blade.php -->
@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto p-6 font-bangla">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden relative">
            {{-- টপ হেডার ডিজাইন --}}
            <div class="bg-indigo-600 p-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full -mr-16 -mt-16 opacity-10"></div>
                <h2 class="text-3xl font-black flex items-center gap-2">
                    <i class="fas fa-store"></i> নতুন দোকান যোগ করুন 🏪
                </h2>
                <p class="opacity-80 mt-1 text-sm">আপনার দোকান বা মেসের সঠিক তথ্য প্রদান করুন</p>
            </div>

            {{-- ফর্ম বডি --}}
            <form action="{{ route('store.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- দোকানের নাম --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2">দোকান/মেসের নাম</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            placeholder="যেমন: মা মণি জেনারেল স্টোর বা নিউ টাউন মেস"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none">
                        @error('name')
                            <span class="text-rose-500 text-xs ml-2 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- মোবাইল নাম্বার --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2">মোবাইল নাম্বার</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="০১XXXXXXXXX"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none">
                        @error('phone')
                            <span class="text-rose-500 text-xs ml-2 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="০১XXXXXXXXX"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none">
                        @error('phone')
                            <span class="text-rose-500 text-xs ml-2 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- লোগো --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2">লোগো (ঐচ্ছিক)</label>
                        <input type="file" name="logo"
                            class="w-full rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-3 text-sm text-gray-500 file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition cursor-pointer">
                        @error('logo')
                            <span class="text-rose-500 text-xs ml-2 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ঠিকানা --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="text-xs font-bold text-gray-400 uppercase ml-2">ঠিকানা</label>
                        <textarea name="address" required rows="3" placeholder="দোকান বা মেসের বিস্তারিত ঠিকানা এখানে লিখুন..."
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none resize-none">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="text-rose-500 text-xs ml-2 block font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- ইউজার লগইন না থাকলে শুধুমাত্র তখনই পাসওয়ার্ড ফিল্ড দুটি দেখাবে --}}
                @guest
                    <div class="mt-8 pt-6 border-t border-gray-100 space-y-4">
                        <div class="bg-indigo-50/50 rounded-2xl p-4 border border-indigo-100 flex items-start gap-3">
                            <i class="fas fa-user-shield text-indigo-600 mt-0.5"></i>
                            <div>
                                <h4 class="text-sm font-bold text-indigo-900">লগইন অ্যাকাউন্ট তৈরি করুন</h4>
                                <p class="text-xs text-indigo-600 mt-0.5">আপনার এই অ্যাপটি পরবর্তীতে লগইন করার জন্য একটি গোপন
                                    পাসওয়ার্ড সেট করুন।</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- পাসওয়ার্ড --}}
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase ml-2">পাসওয়ার্ড তৈরি করুন</label>
                                <input type="password" name="password" required placeholder="নূন্যতম ৬ ডিজিট"
                                    class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none">
                                @error('password')
                                    <span class="text-rose-500 text-xs ml-2 block font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- কনফার্ম পাসওয়ার্ড --}}
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase ml-2">পাসওয়ার্ডটি আবার লিখুন</label>
                                <input type="password" name="password_confirmation" required placeholder="পুনরায় টাইপ করুন"
                                    class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition outline-none">
                            </div>
                        </div>
                    </div>
                @endguest

                {{-- সাবমিট বাটন --}}
                <div class="pt-4 flex justify-end">
                    <button type="submit"
                        class="w-full md:w-auto bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black hover:bg-indigo-700 transition shadow-xl shadow-indigo-100 flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        @auth দোকানটি তৈরি করুন @endauth
                        @guest অ্যাকাউন্ট ও দোকান তৈরি করুন @endguest
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
