<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    {{-- মোবাইল ডিভাইসে জুম ইন-আউট বন্ধ করার জন্য নিচের মেটা ট্যাগটি আপডেট করা হয়েছে --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <title>Quick-Hisab - স্মার্ট মেস সমাধান</title>

    {{-- Favicon - আপনার প্রজেক্টের public ফোল্ডারে favicon.png ফাইলটি রাখবেন --}}
    <link rel="icon" type="image/png" href="{{ asset('image/img.jpg') }}">
    {{-- Apple ডিভাইসের জন্য --}}
    <link rel="apple-touch-icon" href="{{ asset('image/img.jpg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Hind Siliguri', sans-serif;
            /* মোবাইল ডিভাইসে টেক্সট সিলেকশন বা হাইলাইট নিয়ন্ত্রণ */
            -webkit-tap-highlight-color: transparent;
        }

        [x-cloak] {
            display: none !important;
        }

        /* প্রি-লোডার স্টাইল */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #F0F4F2;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loader-leaf {
            animation: bounce 1s infinite alternate;
        }

        @keyframes bounce {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-15px);
            }
        }

        .active-nav {
            @apply bg-emerald-600 text-white shadow-lg shadow-emerald-900/20;
        }

        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 10px;
        }

        /* জুম ইনপুট ফিল্ডে ফোকাস করলে ব্রাউজারের অটো জুম বন্ধ করতে এটি ব্যবহার করা হয় */
        @media screen and (max-width: 768px) {

            input,
            select,
            textarea {
                font-size: 16px !important;
            }
        }
    </style>
</head>

<body class="bg-[#F0F4F2] text-slate-800 overflow-hidden" x-data="{ sidebarOpen: false }">

    <div id="preloader">
        <div class="flex flex-col items-center">
            <div class="bg-emerald-500 p-4 rounded-2xl shadow-2xl shadow-emerald-200 loader-leaf mb-4">
                <i class="fas fa-leaf text-white text-3xl"></i>
            </div>
            <h2 class="text-xl font-black text-emerald-900 tracking-tight">Quick <span
                    class="text-emerald-500">Hisab</span>
            </h2>
            <div class="mt-4 flex gap-1">
                <div class="w-2 h-2 bg-emerald-400 rounded-full animate-bounce"></div>
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-bounce [animation-delay:0.2s]"></div>
                <div class="w-2 h-2 bg-emerald-600 rounded-full animate-bounce [animation-delay:0.4s]"></div>
            </div>
        </div>
    </div>
    <div class="min-h-screen flex">

        <aside class="w-64 bg-[#064E3B] text-emerald-50 hidden md:flex flex-col sticky top-0 h-screen shadow-2xl">
            <div class="p-6 text-2xl font-bold tracking-tight border-b border-emerald-800/50 flex items-center">
                <span class="bg-emerald-500 p-2 rounded-xl mr-3 shadow-lg shadow-emerald-500/30">
                    <i class="fas fa-leaf text-white text-sm"></i>
                </span>
                Quick <span class="text-emerald-400">Hisab</span>
            </div>

            <nav class="mt-6 flex-1 px-4 space-y-2 overflow-y-auto">
                @include('layouts.partials.nav-links')
            </nav>

            <div class="p-4 border-t border-emerald-800/50">
                <div class="bg-emerald-900/50 rounded-xl p-3 flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'U' }}&background=10b981&color=fff"
                        class="h-10 w-10 rounded-lg" alt="Profile">
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold truncate">{{ auth()->user()->name ?? 'অতিথি' }}</p>
                        <p class="text-[10px] text-emerald-400 uppercase font-bold">
                            {{ auth()->user()->role ?? 'বর্ডার' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-50 md:hidden">
            <div @click="sidebarOpen = false" x-show="sidebarOpen" x-transition.opacity
                class="fixed inset-0 bg-emerald-950/60 backdrop-blur-sm"></div>

            <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                class="relative flex flex-col w-72 h-full bg-[#064E3B] shadow-2xl">
                <div class="p-6 flex items-center justify-between border-b border-emerald-800/50">
                    <div class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-leaf mr-2 text-emerald-400"></i> Quick-Hisab
                    </div>
                    <button @click="sidebarOpen = false" class="text-emerald-300 p-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <nav class="mt-4 px-4 space-y-2">
                    @include('layouts.partials.nav-links')
                </nav>
            </div>
        </div>

        <div class="flex-1 flex flex-col min-w-0">

            <header
                class="h-16 bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-emerald-100 px-4 md:px-8 flex items-center justify-between font-bangla">

                <div class="flex items-center">
                    <button @click="sidebarOpen = true"
                        class="md:hidden mr-4 text-emerald-700 p-2 hover:bg-emerald-50 rounded-xl transition">
                        <i class="fas fa-bars-staggered text-xl"></i>
                    </button>
                    <div class="hidden md:block">
                        <h2 class="text-sm font-semibold text-slate-500">
                            <span
                                class="text-emerald-600 font-bold text-xs uppercase tracking-widest">{{ now()->format('F Y') }}</span>
                        </h2>
                    </div>
                </div>

                <div class="flex items-center gap-3 font-bangla">

                    @auth
                        @if (auth()->user()->role == 'member' || (auth()->user()->role == 'manager' && auth()->user()->mess_id))
                            {{-- নোটিশ সেকশন --}}
                            <div class="relative" x-data="{ noticeOpen: false }" @click.away="noticeOpen = false">
                                <button @click="noticeOpen = !noticeOpen"
                                    class="p-2.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition relative group">
                                    <i class="far fa-bell text-xl"></i>
                                    @if ($notices->count() > 0)
                                        <span
                                            class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-orange-500 rounded-full border-2 border-white animate-pulse"></span>
                                    @endif
                                </button>
                                {{-- নোটিশ ড্রপডাউন --}}
                                <div x-cloak x-show="noticeOpen" x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute right-0 mt-3 w-80 bg-white rounded-[2rem] shadow-2xl shadow-indigo-100 border border-emerald-50 py-4 z-50">

                                    <div class="px-6 pb-3 border-b border-gray-50 flex justify-between items-center">
                                        <h3 class="text-xs font-black text-gray-800 uppercase tracking-[0.2em]">নোটিশ বোর্ড
                                        </h3>
                                        <span
                                            class="text-[9px] bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-black uppercase">
                                            {{ $notices->count() }} New
                                        </span>
                                    </div>

                                    <div class="max-h-80 overflow-y-auto custom-scrollbar">
                                        @forelse($notices as $notice)
                                            {{-- প্রতিটি নোটিশ এখন ক্লিকেবল --}}
                                            <a href="{{ route('notices.show', $notice->id) }}"
                                                class="block px-6 py-4 hover:bg-emerald-50/50 transition border-b border-gray-50 last:border-0 group/item">
                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-[13px] font-black text-gray-800 leading-tight group-hover/item:text-emerald-600 transition-colors">
                                                        {{ $notice->title }}
                                                    </span>
                                                    <p class="text-[11px] text-gray-500 mt-1 line-clamp-2 leading-relaxed">
                                                        {{ $notice->content }}
                                                    </p>
                                                    <div class="flex items-center justify-between mt-2.5">
                                                        <span
                                                            class="text-[9px] font-bold text-indigo-500 bg-indigo-50 px-2 py-0.5 rounded-lg">
                                                            <i
                                                                class="far fa-clock mr-1"></i>{{ $notice->created_at->diffForHumans() }}
                                                        </span>
                                                        <i
                                                            class="fas fa-chevron-right text-[8px] text-gray-300 group-hover/item:translate-x-1 transition-transform"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        @empty
                                            <div class="py-10 text-center">
                                                <div
                                                    class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                                    <i class="fas fa-bullhorn text-gray-200 text-xl"></i>
                                                </div>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                                    কোনো
                                                    নোটিশ নেই</p>
                                            </div>
                                        @endforelse
                                    </div>

                                    <div class="px-6 pt-3">
                                        {{-- সব নোটিশ দেখার লিঙ্ক (ম্যানেজারদের জন্য ইনডেক্স, মেম্বারদের জন্য চাইলে আলাদা পেজ দিতে পারেন) --}}
                                        <a href="{{ auth()->user()->role === 'manager' ? route('notices.index') : '#' }}"
                                            class="block text-center text-[10px] font-black text-indigo-600 uppercase hover:text-indigo-700 transition tracking-widest">
                                            সবগুলো দেখুন
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @endauth

                    @auth
                        {{-- প্রোফাইল সেকশন --}}
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open"
                                class="flex items-center gap-2 p-1.5 hover:bg-emerald-50 rounded-xl transition border border-transparent hover:border-emerald-100">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=059669&color=fff&bold=true"
                                    class="h-8 w-8 rounded-lg shadow-sm" alt="User">
                                <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-300"
                                    :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200"
                                class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl shadow-indigo-100 border border-emerald-50 py-2 z-50">

                                <div class="px-4 py-2 border-b border-gray-50 mb-2">
                                    <p class="text-[10px] font-black text-emerald-600 uppercase tracking-tighter">লগইন করা
                                        আছে</p>
                                    <p class="text-xs font-bold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                </div>

                                <a href="/profile"
                                    class="flex items-center px-4 py-2.5 text-sm text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition font-medium">
                                    <i class="fas fa-user-circle mr-3 opacity-50"></i> প্রোফাইল
                                </a>

                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 text-left transition font-medium">
                                        <i class="fas fa-power-off mr-3 opacity-50"></i> লগআউট
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        {{-- গেস্ট ইউজার বাটন --}}
                        <div class="flex items-center gap-2">
                            <a href="/login"
                                class="text-xs font-black text-emerald-700 px-4 py-2 hover:bg-emerald-50 rounded-xl transition uppercase">Login</a>
                            <a href="/join-now"
                                class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-xs font-black shadow-lg shadow-emerald-200 hover:bg-emerald-700 active:scale-95 transition uppercase tracking-wider">
                                Join Now
                            </a>
                        </div>
                    @endauth
                </div>
            </header>

            <main class="p-4 md:p-8 pb-24 md:pb-8">
                @yield('content')
            </main>
        </div>
    </div>

    <nav
        class="md:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-emerald-100 px-4 py-2 flex justify-between items-center z-40 shadow-[0_-5px_15px_rgba(0,0,0,0.05)]">

        {{-- ড্যাশবোর্ড --}}
        <a href="{{ Auth::check() ? '/dashboard' : '/' }}"
            class="flex flex-col items-center px-3 py-1 {{ request()->is('dashboard') || request()->is('/') ? 'text-emerald-600' : 'text-slate-400' }}">
            <i class="fas fa-th-large text-xl"></i>
            <span class="text-[10px] mt-1 font-bold">ড্যাশবোর্ড</span>
        </a>

        {{-- ক্যালেন্ডার --}}
        <a href="calendar"
            class="flex flex-col items-center px-3 py-1 {{ request()->is('meals*') ? 'text-emerald-600' : 'text-slate-400' }}">
            <i class="fas fa-calendar-days text-xl"></i> {{-- আইকন আপডেট ও বানান সংশোধন --}}
            <span class="text-[10px] mt-1 font-bold">Calendar</span>
        </a>

        <div class="flex flex-col items-center px-3 py-1">
            {{-- শুধুমাত্র বাটনটিকে নেগেটিভ মার্জিন দিয়ে ওপরে তোলা হয়েছে --}}
            <a href="quick-note"
                class="-mt-4 bg-emerald-600 text-white h-14 w-14 rounded-2xl shadow-xl shadow-emerald-200 border-4 border-white flex items-center justify-center transform active:scale-95 transition-all hover:rotate-90">
                <i class="fas fa-plus text-xl"></i>
            </a>
            {{-- এবার লেখাটি একদম পারফেক্টলি মাঝখানে এবং অন্য মেনুগুলোর লাইনে থাকবে --}}
            <span class="text-[10px] mt-1 font-bold text-slate-400">Note</span>
        </div>

        {{-- ক্যালকুলেটর (খরচের ইতিহাস) --}}
        <a href="calculator"
            class="flex flex-col items-center px-3 py-1 {{ request()->is('expense-history*') ? 'text-emerald-600' : 'text-slate-400' }}">
            <i class="fas fa-calculator text-xl"></i> {{-- ওয়ালেট থেকে ক্যালকুলেটর আইকনে পরিবর্তন --}}
            <span class="text-[10px] mt-1 font-bold">Calculator</span>
        </a>

        {{-- মেনু --}}
        <button @click="sidebarOpen = true" class="flex flex-col items-center px-3 py-1 text-slate-400">
            <i class="fas fa-bars-staggered text-xl"></i>
            <span class="text-[10px] mt-1 font-bold">মেনু</span>
        </button>

    </nav>

    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.display = 'none';
                document.body.classList.remove('overflow-hidden');
            }, 500);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'সফল!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-[2rem] font-bangla'
                }
            });
        </script>
    @endif

</body>

</html>
