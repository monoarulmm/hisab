@extends('layouts.main')

@section('content')
    <div class="max-w-6xl mx-auto p-6 font-bangla space-y-8">

        {{-- ১. খরচ এন্ট্রি করার ফর্ম --}}
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 opacity-50"></div>

            <h4 class="font-black text-indigo-800 mb-6 flex items-center gap-2 text-xl relative z-10">
                <i class="fas fa-file-invoice-dollar"></i> মেসের অন্যান্য খরচ যোগ করুন
            </h4>

            <form action="{{ route('expenses.common.store') }}" method="POST" id="expenseForm"
                class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                @csrf

                {{-- টাকার পরিমাণ --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-400 uppercase ml-2">টাকার পরিমাণ</label>
                    <input type="number" name="amount" placeholder="৳ ০.০০" required step="any"
                        class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                {{-- খরচের ক্যাটাগরি --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-400 uppercase ml-2">খরচের ক্যাটাগরি</label>
                    <select name="type" required
                        class="w-full rounded-2xl border-gray-100 bg-gray-50 p-4 text-sm focus:ring-2 focus:ring-indigo-500 transition">
                        <option value="fixed_cost">ফিক্সড খরচ (সবাই সমান দিবে)</option>
                        <option value="meal_related">বাজার খরচ (মিল রেটে যোগ হবে)</option>
                    </select>
                </div>

                {{-- খরচের বিবরণ (CKEditor) --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="text-xs font-bold text-gray-400 uppercase ml-2">খরচের বিস্তারিত বিবরণ</label>
                    <textarea id="editor" name="description" placeholder="খরচের বিবরণ এখানে লিখুন..."></textarea>
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" id="submitBtn"
                        class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black hover:bg-indigo-700 transition shadow-xl shadow-indigo-100 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> খরচ সেভ করুন
                    </button>
                </div>
            </form>
        </div>

        {{-- ২. খরচের লিস্ট টেবিল --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                <h4 class="font-black text-gray-800 flex items-center gap-2">
                    <i class="fas fa-list-ul text-indigo-500"></i> এই মাসের খরচের তালিকা
                </h4>
                <span class="px-4 py-1 bg-white border border-gray-100 rounded-full text-xs font-bold text-gray-500">
                    সেশন: {{ $activeSession->name }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] uppercase tracking-widest text-gray-400 border-b border-gray-50">
                            <th class="p-5 font-black">তারিখ</th>
                            <th class="p-5 font-black">বিবরণ</th>
                            <th class="p-5 font-black">টাইপ</th>
                            <th class="p-5 font-black text-right">পরিমাণ</th>
                            <th class="p-5 font-black text-center">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($commonExpenses as $expense)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="p-5 text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($expense->date)->format('d M, Y') }}
                                </td>
                                <td class="p-5 text-sm text-gray-700 prose prose-sm max-w-xs">
                                    {{-- এখানে {!! !!} ব্যবহার করা হয়েছে যাতে HTML রেন্ডার হয় --}}
                                    {!! $expense->description !!}
                                </td>
                                <td class="p-5">
                                    @if ($expense->type == 'fixed_cost')
                                        <span
                                            class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-[10px] font-bold uppercase">Fixed</span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase">Meal
                                            Related</span>
                                    @endif
                                </td>
                                <td class="p-5 text-sm font-black text-gray-800 text-right">
                                    ৳{{ number_format($expense->amount, 2) }}
                                </td>
                                <td class="p-5 text-center">
                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                                        onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এটি ডিলিট করতে চান?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 transition">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-20 text-center text-gray-400 italic">
                                    <i class="fas fa-inbox text-4xl mb-3 block"></i>
                                    এখনো কোনো খরচ এন্ট্রি করা হয়নি।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    {{-- সর্বমোট খরচ সেকশন --}}
                    @if ($commonExpenses->count() > 0)
                        <tfoot class="bg-gray-50/80 font-black">
                            <tr class="border-t-2 border-gray-100">
                                <td colspan="3" class="p-5 text-right text-gray-500 uppercase text-xs tracking-widest">
                                    সর্বমোট খরচ:
                                </td>
                                <td class="p-5 text-right text-indigo-600 text-lg">
                                    ৳{{ number_format($commonExpenses->sum('amount'), 2) }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>
        </div>
    </div>

    {{-- CKEditor CDN --}}
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        // CKEditor Initialization
        var editor = CKEDITOR.replace('editor', {
            height: 150,
            removeButtons: 'Image,Flash,Table,HorizontalRule,Smiley,SpecialChar,PageBreak,Iframe',
            contentsCss: ['https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;700&display=swap'],
            font_names: 'Hind Siliguri; Arial; serif;',
            // অটোমেটিক্যালি আপডেট হবে যখন টেক্সট চেঞ্জ হবে
            on: {
                instanceReady: function() {
                    this.dataProcessor.writer.setRules('p', {
                        breakBeforeOpen: false,
                        breakAfterOpen: false,
                        breakBeforeClose: false,
                        breakAfterClose: false
                    });
                }
            }
        });

        // Form Submission logic
        document.getElementById('expenseForm').onsubmit = function() {
            // CKEditor এর ডাটা টেক্সট এরিয়াতে সিঙ্ক করা (এটি মাস্ট)
            if (CKEDITOR.instances.editor) {
                CKEDITOR.instances.editor.updateElement();
            }

            // বাটন ডিজেবল ও লোডিং স্টেট
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            btn.innerHTML = "<i class='fas fa-spinner fa-spin'></i> প্রসেসিং...";
            return true;
        };
    </script>

    <style>
        /* CKEditor এর ডিজাইন একটু সুন্দর করার জন্য */
        .cke_chrome {
            border: 1px solid #f3f4f6 !important;
            border-radius: 1rem !important;
            overflow: hidden;
        }

        .cke_top {
            background: #f9fafb !important;
            border-bottom: 1px solid #f3f4f6 !important;
        }
    </style>
@endsection
