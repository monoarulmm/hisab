<!-- resources/views/store/create.blade.php -->
@extends('layouts.main')

@section('content')
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden">
            <div class="bg-indigo-600 p-8 text-white">
                <h2 class="text-3xl font-black">নতুন দোকান যোগ করুন 🏪</h2>
                <p class="opacity-80">আপনার দোকানের সঠিক তথ্য প্রদান করুন</p>
            </div>

            <form action="{{ route('store.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">দোকানের নাম</label>
                        <input type="text" name="name" required
                            class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500 shadow-sm"
                            placeholder="যেমন: ভাই ভাই স্টোর">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">ফোন নম্বর</label>
                        <input type="text" name="phone" required
                            class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500 shadow-sm"
                            placeholder="017xxxxxxxx">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">ঠিকানা</label>
                    <textarea name="address" rows="3" required
                        class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-indigo-500 shadow-sm"
                        placeholder="দোকানের পূর্ণ ঠিকানা লিখুন..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">দোকানের লোগো (ঐচ্ছিক)</label>
                    <div class="flex items-center justify-center w-full">
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-2xl text-gray-400 mb-2"></i>
                                <p class="text-xs text-gray-500">PNG, JPG বা JPEG (Max 2MB)</p>
                            </div>
                            <input type="file" name="logo" class="hidden" />
                        </label>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-indigo-600 text-white p-4 rounded-2xl font-black text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle"></i> দোকান তৈরি করুন
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
