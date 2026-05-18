<div class="bg-indigo-600 p-6 rounded-[2.5rem] text-white shadow-lg shadow-indigo-100 relative overflow-hidden group">
    {{-- ডেকোরেশন এলিমেন্ট --}}
    <div
        class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-all">
    </div>

    <div class="relative z-10">
        <h3 class="font-black text-lg mb-2 flex items-center gap-2">
            <i class="fas fa-headset text-indigo-200"></i>
            সহায়তা প্রয়োজন?
        </h3>
        <p class="text-indigo-100 text-xs mb-5 leading-relaxed font-bangla">
            হিসাব, মিল বা পেমেন্ট নিয়ে কোনো সমস্যা হলে বর্তমান ম্যানেজারের সাথে সরাসরি যোগাযোগ করুন।
        </p>

        <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/20">
            <div class="flex items-center gap-4">
                {{-- ম্যানেজারের অ্যাভাটার --}}
                <div
                    class="h-12 w-12 bg-gradient-to-br from-indigo-400 to-indigo-200 rounded-xl flex items-center justify-center text-indigo-700 shadow-inner">
                    <i class="fas fa-user-tie text-xl"></i>
                </div>

                <div class="flex-1 overflow-hidden">
                    <p class="text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-0.5">বর্তমান ম্যানেজার
                    </p>
                    <h4 class="text-sm font-bold truncate">
                        {{ $activeMonth->manager->name ?? 'সিস্টেম অ্যাডমিন' }}
                    </h4>
                    @if (isset($activeMonth->manager->phone))
                        <p class="text-xs text-indigo-100 opacity-80">
                            <i class="fas fa-phone-alt mr-1 text-[10px]"></i>
                            {{ $activeMonth->manager->phone }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- কুইক অ্যাকশন বাটন --}}
        <div class="mt-5 flex flex-wrap gap-2">
            @if (isset($activeMonth->manager->phone))
                {{-- সরাসরি কল বাটন --}}
                <a href="tel:{{ $activeMonth->manager->phone }}"
                    class="flex-1 bg-white text-indigo-600 text-center py-2.5 rounded-xl text-xs font-black hover:bg-indigo-50 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-phone-alt"></i> কল দিন
                </a>

                {{-- হোয়াটসঅ্যাপ মেসেঞ্জার --}}
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $activeMonth->manager->phone) }}?text=আসসালামু আলাইকুম, আমার ইনভয়েস/পেমেন্ট নিয়ে কিছু কথা ছিল।"
                    target="_blank"
                    class="flex-1 bg-green-500 text-white text-center py-2.5 rounded-xl text-xs font-black hover:bg-green-600 transition-all flex items-center justify-center gap-2 shadow-lg shadow-green-900/20">
                    <i class="fab fa-whatsapp text-sm"></i> মেসেজ
                </a>

                {{-- কপি বাটন --}}
                <button onclick="copyManagerContact()"
                    class="px-4 bg-indigo-500 text-white py-2.5 rounded-xl text-xs font-black border border-indigo-400 hover:bg-indigo-400 transition-all">
                    <i class="far fa-copy"></i>
                </button>
            @else
                <p class="text-[10px] text-indigo-300 italic">ম্যানেজারের কন্টাক্ট ইনফো পাওয়া যায়নি।</p>
            @endif
        </div>
    </div>
</div>

<script>
    function copyManagerContact() {
        const phone = "{{ $activeMonth->manager->phone ?? '' }}";
        if (!phone) {
            alert('ম্যানেজারের ফোন নম্বর পাওয়া যায়নি।');
            return;
        }
        navigator.clipboard.writeText(phone).then(() => {
            // প্রফেশনাল অ্যালার্ট বা টোস্ট এখানে দিতে পারেন
            alert('ম্যানেজারের নম্বর কপি হয়েছে: ' + phone);
        });
    }
</script>
