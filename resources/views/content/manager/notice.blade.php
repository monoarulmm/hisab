@extends('layouts.main')

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4 font-bangla">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-indigo-50 mb-10">
            <h2 class="text-2xl font-black text-gray-800 mb-6 flex items-center gap-2">
                <i class="fas fa-bullhorn text-indigo-600"></i> নতুন নোটিশ দিন
            </h2>

            <form action="{{ route('notices.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <input type="text" name="title" placeholder="নোটিশের শিরোনাম" required
                        class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 outline-none transition-all font-bold">

                    <textarea name="content" rows="4" placeholder="বিস্তারিত লিখুন..." required
                        class="w-full px-5 py-3 bg-gray-50 border border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 outline-none transition-all font-medium"></textarea>

                    <button type="submit"
                        class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                        পাবলিশ করুন
                    </button>
                </div>
            </form>
        </div>

        {{-- নোটিশ লিস্ট --}}
        <div class="space-y-4">
            @foreach ($notices as $notice)
                <div
                    class="bg-white p-6 rounded-3xl border border-gray-100 flex justify-between items-start group hover:border-indigo-200 transition">
                    <div>
                        <span
                            class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">{{ $notice->created_at->format('d M, Y') }}</span>
                        <h4 class="text-lg font-black text-gray-800 mt-1">{{ $notice->title }}</h4>
                        <p class="text-gray-500 mt-2 text-sm">{{ $notice->content }}</p>
                    </div>
                    <form action="{{ route('notices.destroy', $notice->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-gray-300 hover:text-red-500 transition">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
