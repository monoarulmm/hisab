@php
    $active =
        'bg-emerald-500/10 text-emerald-400 border-r-4 border-emerald-400 shadow-[inset_0_0_15px_rgba(16,185,129,0.05)]';
    $default = 'text-emerald-100/70 hover:bg-emerald-800/50 hover:text-white border-r-4 border-transparent';
@endphp

<div class="space-y-1">
    {{-- ================= ১. কমন মেনু (Owner, Manager, Member এবং গেস্ট ইউজার সবাই দেখবে) ================= --}}

    {{-- ড্যাশবোর্ড লিঙ্ক --}}
    <a href="/dashboard"
        class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('dashboard') ? $active : $default }}">
        <i
            class="fas fa-house-chimney mr-3 w-5 text-center text-lg {{ request()->is('dashboard') ? 'text-emerald-400' : 'opacity-50' }}"></i>
        ড্যাশবোর্ড
    </a>

    {{-- নোটবুক --}}
    <a href="/quick-note"
        class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('quick-note*') ? $active : $default }}">
        <i
            class="fas fa-book-open mr-3 w-5 text-center text-lg {{ request()->is('quick-note*') ? 'text-emerald-400' : 'opacity-50' }}"></i>
        নোটবুক
    </a>

    {{-- ক্যালকুলেটর --}}
    <a href="/calculator"
        class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('calculator') ? $active : $default }}">
        <i
            class="fas fa-calculator mr-3 w-5 text-center text-lg {{ request()->is('calculator') ? 'text-emerald-400' : 'opacity-50' }}"></i>
        ক্যালকুলেটর
    </a>

    {{-- ক্যালেন্ডার --}}
    <a href="/calendar"
        class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('calendar') ? $active : $default }}">
        <i
            class="fas fa-calendar-days mr-3 w-5 text-center text-lg {{ request()->is('calendar') ? 'text-emerald-400' : 'opacity-50' }}"></i>
        ক্যালেন্ডার
    </a>

    {{-- ================= ২. শুধুমাত্র লগইন করা ইউজারদের জন্য রোল-ভিত্তিক মেনু ================= --}}
    @auth
        {{-- জেনারেল ইউজার অ্যাকশন (লগইন থাকা অবস্থায় মেস/স্টোরে যুক্ত হওয়া) --}}

        @if (!auth()->user()->role == 'member' || !(auth()->user()->role == 'manager' && auth()->user()->mess_id))
            <a href="/store/create"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('store/create') ? $active : $default }}">
                <i
                    class="fas fa-circle-plus mr-3 w-5 text-center text-lg {{ request()->is('store/create') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                নতুন দোকান যোগ
            </a>

            <a href="/store-user-reg"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('store-user-reg') ? $active : $default }}">
                <i
                    class="fas fa-user-plus mr-3 w-5 text-center text-lg {{ request()->is('store-user-reg') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                দোকান মেম্বার হতে চাই
            </a>

            <a href="/my-stores"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('my-stores') ? $active : $default }}">
                <i
                    class="fas fa-key mr-3 w-5 text-center text-lg {{ request()->is('my-stores') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                My Store Access
            </a>
        @endif
        {{-- ওনার (OWNER) মেনু সেকশন --}}
        @if (auth()->user()->role == 'owner')
            <div class="my-4 border-t border-emerald-800/30 mx-4"></div>
            <p class="px-4 text-[11px] font-bold uppercase tracking-[2px] text-emerald-500/60 mb-2">দোকান ও ব্যবসা
                (Owner)
            </p>

            <a href="/stores"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('stores') ? $active : $default }}">
                <i
                    class="fas fa-store mr-3 w-5 text-center text-lg {{ request()->is('stores') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                আমার দোকানসমূহ
            </a>
        @endif

        {{-- ম্যানেজার (MANAGER) মেনু সেকশন --}}
        @if (auth()->user()->role == 'manager' && auth()->user()->mess_id)
            <div class="my-4 border-t border-emerald-800/30 mx-4"></div>
            <p class="px-4 text-[11px] font-bold uppercase tracking-[2px] text-emerald-500/60 mb-2">আমার মেস হিসাব
                (Member)
            </p>

            {{-- আমার মিল ট্র্যাকার --}}
            <a href="/meals"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('meals') ? $active : $default }}">
                <i
                    class="fas fa-plate-wheat mr-3 w-5 text-center text-lg {{ request()->is('meals') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                আমার মিল ট্র্যাকার
            </a>

            {{-- মেসের খরচ ইতিহাস --}}
            <a href="/expense-history"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('expense-history') ? $active : $default }}">
                <i
                    class="fas fa-file-invoice-dollar mr-3 w-5 text-center text-lg {{ request()->is('expense-history') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                মেসের খরচ ইতিহাস
            </a>

            {{-- ফাইনাল রিপোর্ট --}}
            <a href="/reports"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('reports') ? $active : $default }}">
                <i
                    class="fas fa-chart-line mr-3 w-5 text-center text-lg {{ request()->is('reports') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                ফাইনাল রিপোর্ট
            </a>
            <div class="my-4 border-t border-emerald-800/30 mx-4"></div>
            <p class="px-4 text-[11px] font-bold uppercase tracking-[2px] text-emerald-500/60 mb-2">মেস ম্যানেজমেন্ট
                (Manager)
            </p>

            <a href="/manager/meals"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('manager/meals') ? $active : $default }}">
                <i
                    class="fas fa-utensils mr-3 w-5 text-center text-lg {{ request()->is('manager/meals') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                প্রতিদিনের মিল ইনপুট
            </a>

            <a href="/notices"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('notices*') ? $active : $default }}">
                <i
                    class="fas fa-bullhorn mr-3 w-5 text-center text-lg {{ request()->is('notices*') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                Notices
            </a>

            <a href="/expenses"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('expenses') ? $active : $default }}">
                <i
                    class="fas fa-wallet mr-3 w-5 text-center text-lg {{ request()->is('expenses') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                খরচসমূহ যোগ করি
            </a>

            <a href="/all-deposits"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('all-deposits') ? $active : $default }}">
                <i
                    class="fas fa-money-bill-wave mr-3 w-5 text-center text-lg {{ request()->is('all-deposits') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                মোট টাকা জমা লিস্ট
            </a>
        @endif

        {{-- মেম্বার (MEMBER) মেনু সেকশন --}}
        @if (auth()->user()->role == 'member' && auth()->user()->mess_id)
            <div class="my-4 border-t border-emerald-800/30 mx-4"></div>
            <p class="px-4 text-[11px] font-bold uppercase tracking-[2px] text-emerald-500/60 mb-2">আমার মেস হিসাব
                (Member)
            </p>

            {{-- আমার মিল ট্র্যাকার --}}
            <a href="/meals"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('meals') ? $active : $default }}">
                <i
                    class="fas fa-plate-wheat mr-3 w-5 text-center text-lg {{ request()->is('meals') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                আমার মিল ট্র্যাকার
            </a>

            {{-- মেসের খরচ ইতিহাস --}}
            <a href="/expense-history"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('expense-history') ? $active : $default }}">
                <i
                    class="fas fa-file-invoice-dollar mr-3 w-5 text-center text-lg {{ request()->is('expense-history') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                মেসের খরচ ইতিহাস
            </a>

            {{-- ফাইনাল রিপোর্ট --}}
            <a href="/reports"
                class="group flex items-center px-4 py-3 text-[15px] font-medium transition-all rounded-l-xl {{ request()->is('reports') ? $active : $default }}">
                <i
                    class="fas fa-chart-line mr-3 w-5 text-center text-lg {{ request()->is('reports') ? 'text-emerald-400' : 'opacity-50' }}"></i>
                ফাইনাল রিপোর্ট
            </a>
        @endif
    @endauth
</div>
