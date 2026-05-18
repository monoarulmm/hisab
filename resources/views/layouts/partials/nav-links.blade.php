@php
    $active =
        'bg-emerald-500/10 text-emerald-400 border-r-4 border-emerald-400 shadow-[inset_0_0_15px_rgba(16,185,129,0.05)]';
    $default = 'text-emerald-100/70 hover:bg-emerald-800/50 hover:text-white border-r-4 border-transparent';
@endphp

<div class="space-y-1">
    @auth
        {{-- এই কোডটুকু শুধুমাত্র লগইন করা ইউজাররা দেখতে পারবে --}}

        {{-- ড্যাশবোর্ড লিঙ্ক --}}
        <a href="/dashboard"
            class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('dashboard') ? $active : $default }}">
            <i
                class="fas fa-house-chimney mr-3 w-5 text-center text-lg {{ request()->is('dashboard') ? 'text-emerald-400' : 'opacity-50' }}"></i>
            ড্যাশবোর্ড
        </a>

        {{-- মিল লিঙ্ক --}}
        <a href="/meals"
            class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('meals') ? $active : $default }}">
            <i
                class="fas fa-plate-wheat mr-3 w-5 text-center text-lg {{ request()->is('meals') ? 'text-emerald-400' : 'opacity-50' }}"></i>
            আমার মিল
        </a>

        {{-- খরচসমূহ লিঙ্ক --}}
        <a href="/expense-history"
            class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('expenses') ? $active : $default }}">
            <i
                class="fas fa-file-invoice-dollar mr-3 w-5 text-center text-lg {{ request()->is('expenses') ? 'text-emerald-400' : 'opacity-50' }}"></i>
            খরচসমূহ
        </a>
        <a href="/all-deposits"
            class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('expenses') ? $active : $default }}">
            <i
                class="fas fa-file-invoice-dollar mr-3 w-5 text-center text-lg {{ request()->is('expenses') ? 'text-emerald-400' : 'opacity-50' }}"></i>
            মোট টাকা জমা লিস্ট
        </a>

    @endauth
    <div class="my-4 border-t border-emerald-800/30 mx-4"></div>

    <p class="px-4 text-[11px] font-bold uppercase tracking-[2px] text-emerald-500/60 mb-2">ম্যানেজমেন্ট</p>

    <a href="/reports"
        class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('reports') ? $active : $default }}">
        <i
            class="fas fa-chart-line mr-3 w-5 text-center text-lg {{ request()->is('reports') ? 'text-emerald-400' : 'opacity-50' }}"></i>
        ফাইনাল রিপোর্ট
    </a>
    <a href="/quick-note"
        class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('reports') ? $active : $default }}">
        <i
            class="fas fa-chart-line mr-3 w-5 text-center text-lg {{ request()->is('reports') ? 'text-emerald-400' : 'opacity-50' }}"></i>
        নোটবুক
    </a>

    @if (auth()->check() && auth()->user()->role == 'manager')
        <a href="/manager/meals"
            class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('members') ? $active : $default }}">
            <i
                class="fas fa-users-gear mr-3 w-5 text-center text-lg {{ request()->is('members') ? 'text-emerald-400' : 'opacity-50' }}"></i>
            প্রতিদিনের মিল
        </a>

        {{-- খরচসমূহ লিঙ্ক --}}
        <a href="/expenses"
            class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('expenses') ? $active : $default }}">
            <i
                class="fas fa-file-invoice-dollar mr-3 w-5 text-center text-lg {{ request()->is('expenses') ? 'text-emerald-400' : 'opacity-50' }}"></i>
            খরচসমূহ যোগ করি
        </a>
    @endif
</div>
