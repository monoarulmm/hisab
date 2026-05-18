@extends('layouts.main')

@section('content')
    <div class="max-w-4xl mx-auto p-6 font-bangla">
        {{-- Success/Error Pop-up --}}
        @if (session('success'))
            <div id="toast-success" class="fixed top-5 right-5 z-50 animate-bounce">
                <div class="bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-bold text-sm">অভিনন্দন! {{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-indigo-100/50 border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 bg-indigo-50/30">
                <h3 class="text-xl font-black text-gray-800 tracking-tight">Account Settings</h3>
                <p class="text-xs font-bold text-indigo-400 uppercase tracking-widest mt-1">আপনার ব্যক্তিগত তথ্য আপডেট করুন
                </p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name --}}
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                            class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 transition-all outline-none">
                        @error('name')
                            <p class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                            class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 transition-all outline-none">
                        @error('email')
                            <p class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                            class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 transition-all outline-none">
                        @error('phone')
                            <p class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role (Read Only) --}}
                    <div class="space-y-2 opacity-60">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Your Role</label>
                        <div
                            class="w-full bg-gray-100 border-none rounded-2xl p-4 text-sm font-black text-indigo-600 uppercase">
                            {{ auth()->user()->role }}
                        </div>
                    </div>
                </div>

                {{-- Address --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Permanent Address</label>
                    <textarea name="address" rows="3"
                        class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 transition-all outline-none">{{ old('address', auth()->user()->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Mess Invite Code --}}
                    <div class="space-y-2">
                        <label class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1">Mess Invite
                            Code</label>
                        <input type="text" name="mess_id" value="{{ old('mess_id', auth()->user()->mess_id) }}"
                            placeholder="মেস ইনভাইট কোড দিন"
                            class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 transition-all outline-none @error('mess_id') ring-2 ring-red-500 @enderror">
                        @error('mess_id')
                            <p class="text-[10px] text-red-500 font-bold ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full md:w-auto bg-indigo-600 text-white font-black px-12 py-4 rounded-2xl hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all uppercase text-xs tracking-[0.2em] active:scale-95">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Toast Auto-hide Script --}}
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-success');
            if (toast) {
                toast.style.display = 'none';
            }
        }, 4000);
    </script>
@endsection
