@extends('layouts.main')

@section('content')
    <div x-data="triCalendar()" x-init="init()" class="max-w-5xl mx-auto" dir="ltr">

        <div class="mb-5 flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-emerald-900 tracking-tight">ক্যালেন্ডার</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">বাংলা, ইংরেজি ও আরবি (হিজরি) — একসাথে তিনটি তারিখ।</p>
            </div>
            <button @click="goToday()"
                class="text-[11px] sm:text-xs font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-2 rounded-xl active:scale-95 hover:bg-emerald-100 transition uppercase tracking-wide">
                <i class="far fa-calendar-check mr-1"></i> আজ
            </button>
        </div>

        {{-- ========== আজকের তারিখ — হিরো স্ট্রিপ (মোবাইলে স্ন্যাপ-স্ক্রল কার্ড) ========== --}}
        <div
            class="flex gap-3 overflow-x-auto snap-x snap-mandatory pb-1 mb-6 -mx-4 px-4 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-3 sm:overflow-visible no-scrollbar">

            <div
                class="min-w-[78%] sm:min-w-0 shrink-0 sm:shrink snap-center bg-white rounded-2xl border border-emerald-100 shadow-sm p-4 relative overflow-hidden">
                <div class="absolute -right-3 -top-3 h-14 w-14 rounded-full bg-emerald-50"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1 relative"><i
                        class="far fa-sun mr-1"></i> English</p>
                <p class="text-3xl font-black text-slate-800 relative" x-text="todayInfo.enDay"></p>
                <p class="text-xs text-slate-500 mt-0.5 relative" x-text="todayInfo.enMonth + ', ' + todayInfo.enYear"></p>
                <p class="text-[11px] text-emerald-600 font-bold mt-1 relative" x-text="todayInfo.enWeekday"></p>
            </div>

            <div
                class="min-w-[78%] sm:min-w-0 shrink-0 sm:shrink snap-center bg-gradient-to-br from-emerald-800 to-emerald-950 rounded-2xl border border-emerald-800 shadow-sm p-4 relative overflow-hidden">
                <div class="absolute -right-3 -top-3 h-14 w-14 rounded-full bg-emerald-700/30"></div>
                <p class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.2em] mb-1 relative">বাংলা</p>
                <p class="text-3xl font-black text-white relative" x-text="todayInfo.bnDay"></p>
                <p class="text-xs text-emerald-200 mt-0.5 relative"
                    x-text="todayInfo.bnMonth + ', ' + todayInfo.bnYear + ' বঙ্গাব্দ'"></p>
                <p class="text-[11px] text-emerald-400 font-bold mt-1 relative" x-text="todayInfo.bnWeekday"></p>
            </div>

            <div
                class="min-w-[78%] sm:min-w-0 shrink-0 sm:shrink snap-center bg-white rounded-2xl border border-emerald-100 shadow-sm p-4 relative overflow-hidden">
                <div class="absolute -left-3 -top-3 h-14 w-14 rounded-full bg-emerald-50"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1 relative">Hijri <span
                        class="text-slate-300">/ হিজরি</span></p>
                <p class="text-2xl font-black text-slate-800 relative">
                    <span class="font-arabic" x-text="todayInfo.arDayRaw"></span>
                    <span class="text-slate-400 text-base font-bold">(<span x-text="todayInfo.bnDayForAr"></span>)</span>
                </p>
                <p class="text-xs text-slate-500 mt-0.5 relative font-arabic" dir="rtl"
                    x-text="todayInfo.arMonth + ' ، ' + todayInfo.arYear + ' هـ'"></p>
                <p class="text-[11px] text-emerald-600 font-bold mt-1 relative"
                    x-text="todayInfo.bnHijriMonth + ', ' + todayInfo.bnYearAr + ' হিজরি'"></p>
            </div>
        </div>

        {{-- ========== ক্যালেন্ডার কার্ড ========== --}}
        <div
            class="bg-white rounded-[1.5rem] sm:rounded-[1.75rem] shadow-xl shadow-emerald-900/5 border border-emerald-100 p-3 sm:p-6">

            {{-- মাস নেভিগেশন --}}
            <div class="flex items-center justify-between mb-4 sm:mb-5">
                <button @click="prevMonth()"
                    class="h-10 w-10 sm:h-9 sm:w-9 rounded-xl bg-emerald-50 text-emerald-600 active:scale-90 hover:bg-emerald-100 transition flex items-center justify-center">
                    <i class="fas fa-chevron-left text-xs"></i>
                </button>

                <div class="text-center px-1">
                    <p class="text-base sm:text-lg font-black text-emerald-900 leading-tight" x-text="monthLabel.en"></p>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5 leading-relaxed">
                        <span x-text="monthLabel.bn"></span>
                        <span class="mx-1">•</span>
                        <span class="font-arabic" x-text="monthLabel.ar"></span>
                        <span class="text-slate-300">(<span x-text="monthLabel.arBn"></span>)</span>
                    </p>
                </div>

                <button @click="nextMonth()"
                    class="h-10 w-10 sm:h-9 sm:w-9 rounded-xl bg-emerald-50 text-emerald-600 active:scale-90 hover:bg-emerald-100 transition flex items-center justify-center">
                    <i class="fas fa-chevron-right text-xs"></i>
                </button>
            </div>

            {{-- সপ্তাহের দিন হেডার --}}
            <div class="grid grid-cols-7 gap-1 sm:gap-1.5 mb-1.5 sm:mb-2">
                <template x-for="w in weekdays" :key="w.en">
                    <div class="text-center py-1" :class="w.en === 'Fri' ? 'text-emerald-600' : 'text-slate-400'">
                        <p class="text-[9px] sm:text-[10px] font-black uppercase" x-text="w.en"></p>
                        <p class="text-[8px] sm:text-[9px] font-bold" x-text="w.bn"></p>
                    </div>
                </template>
            </div>

            {{-- তারিখ গ্রিড (ফিক্সড হাইট — কার্ড চওড়া হলেও ফাঁকা জায়গা তৈরি হবে না) --}}
            <div class="grid grid-cols-7 gap-1 sm:gap-1.5 touch-pan-y" @touchstart="onTouchStart($event)"
                @touchend="onTouchEnd($event)">
                <template x-for="(cell, idx) in cells" :key="idx">
                    <div class="h-[58px] sm:h-[76px] rounded-lg sm:rounded-xl px-1 py-1 sm:px-1.5 sm:py-1.5 flex flex-col justify-between border transition cursor-default"
                        :class="{
                            'bg-emerald-50 border-emerald-200': !cell.isToday && cell.inMonth,
                            'bg-slate-50 border-transparent opacity-40': !cell.inMonth,
                            'bg-emerald-600 border-emerald-700 shadow-md shadow-emerald-200': cell.isToday,
                            'ring-1 ring-emerald-300': cell.isFriday && cell.inMonth && !cell.isToday
                        }">
                        <p class="text-xs sm:text-base font-black leading-none"
                            :class="cell.isToday ? 'text-white' : 'text-slate-800'" x-text="cell.enDay"></p>

                        <div class="flex items-end justify-between leading-none gap-1">
                            <span class="text-[8px] sm:text-[10px] font-bold whitespace-nowrap"
                                :class="cell.isToday ? 'text-emerald-100' : 'text-emerald-600'" x-text="cell.bnDay"></span>
                            <span class="text-[8px] sm:text-[10px] font-bold whitespace-nowrap"
                                :class="cell.isToday ? 'text-emerald-100' : 'text-slate-400'">
                                <span class="font-arabic" x-text="cell.arDayRaw"></span><span
                                    x-text="'(' + cell.bnDayForAr + ')'"></span>
                            </span>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex items-center flex-wrap gap-x-4 gap-y-1.5 mt-4 px-1 text-[10px] text-slate-400">
                <span class="flex items-center gap-1"><span class="h-2.5 w-2.5 rounded bg-emerald-600 inline-block"></span>
                    আজ</span>
                <span class="flex items-center gap-1"><span
                        class="h-2.5 w-2.5 rounded ring-1 ring-emerald-300 inline-block"></span> শুক্রবার</span>
                <span class="w-full sm:w-auto sm:ml-auto italic text-[9px] sm:text-[10px] leading-relaxed">হিজরি তারিখ
                    গাণিতিক হিসাবে দেখানো হয়েছে — চাঁদ দেখা সাপেক্ষে ১ দিন কম-বেশি হতে পারে। বন্ধনীতে থাকা সংখ্যাটি বাংলায়
                    একই তারিখ।</span>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;700&family=Noto+Naskh+Arabic:wght@400;700&display=swap');

        /* সংখ্যার জন্য Noto Sans Arabic আগে — এতে আরবি-ইন্ডিক ডিজিট (٠-٩) সবসময় ঠিকমতো রেন্ডার হয়,
               Naskh অনেক সময় শুধু অক্ষরের জন্য অপটিমাইজড থাকায় সংখ্যায় missing-glyph বক্স দেখাতে পারে */
        .font-arabic {
            font-family: 'Noto Sans Arabic', 'Noto Naskh Arabic', 'Traditional Arabic', sans-serif;
            font-feature-settings: normal;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <script>
        function triCalendar() {
            return {
                viewYear: 0,
                viewMonth: 0, // 0-indexed (Gregorian)
                cells: [],
                touchX: 0,
                weekdays: [{
                        en: 'Sun',
                        bn: 'রবি'
                    },
                    {
                        en: 'Mon',
                        bn: 'সোম'
                    },
                    {
                        en: 'Tue',
                        bn: 'মঙ্গল'
                    },
                    {
                        en: 'Wed',
                        bn: 'বুধ'
                    },
                    {
                        en: 'Thu',
                        bn: 'বৃহ'
                    },
                    {
                        en: 'Fri',
                        bn: 'শুক্র'
                    },
                    {
                        en: 'Sat',
                        bn: 'শনি'
                    },
                ],
                monthLabel: {
                    en: '',
                    bn: '',
                    ar: '',
                    arBn: ''
                },
                todayInfo: {},

                banglaMonths: ['বৈশাখ', 'জ্যৈষ্ঠ', 'আষাঢ়', 'শ্রাবণ', 'ভাদ্র', 'আশ্বিন', 'কার্তিক', 'অগ্রহায়ণ', 'পৌষ',
                    'মাঘ', 'ফাল্গুন', 'চৈত্র'
                ],
                banglaWeekdays: ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'],

                arabicMonths: ['محرم', 'صفر', 'ربيع الأول', 'ربيع الآخر', 'جمادى الأولى', 'جمادى الآخرة', 'رجب', 'شعبان',
                    'رمضان', 'شوال', 'ذو القعدة', 'ذو الحجة'
                ],
                arabicMonthsBn: ['মুহাররম', 'সফর', 'রবিউল আউয়াল', 'রবিউস সানি', 'জমাদিউল আউয়াল', 'জমাদিউস সানি', 'রজব',
                    'শাবান', 'রমজান', 'শাওয়াল', 'জিলকদ', 'জিলহজ'
                ],

                init() {
                    const now = new Date();
                    this.viewYear = now.getFullYear();
                    this.viewMonth = now.getMonth();
                    this.buildTodayInfo(now);
                    this.buildGrid();
                },

                // ---------- সোয়াইপ (মোবাইল) ----------
                onTouchStart(e) {
                    this.touchX = e.changedTouches[0].clientX;
                },
                onTouchEnd(e) {
                    const dx = e.changedTouches[0].clientX - this.touchX;
                    if (Math.abs(dx) < 40) return;
                    if (dx > 0) this.prevMonth();
                    else this.nextMonth();
                },

                // ---------- সংখ্যা কনভার্সন ----------
                toBanglaDigits(num) {
                    const map = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
                    return String(num).split('').map(d => (map[d] !== undefined ? map[d] : d)).join('');
                },
                toArabicDigits(num) {
                    const map = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
                    return String(num).split('').map(d => (map[d] !== undefined ? map[d] : d)).join('');
                },

                // ---------- বাংলা ক্যালেন্ডার (সংস্কারকৃত, পহেলা বৈশাখ = ১৪ এপ্রিল) ----------
                isGregLeap(y) {
                    return (y % 4 === 0 && y % 100 !== 0) || y % 400 === 0;
                },

                toBangla(date) {
                    const y = date.getFullYear();
                    const newYearThisYear = new Date(y, 3, 14);
                    let civilYear = date >= newYearThisYear ? y : y - 1;
                    const newYearDate = new Date(civilYear, 3, 14);
                    const daysSince = Math.floor((date - newYearDate) / 86400000);
                    const leap = this.isGregLeap(civilYear + 1);
                    const monthLengths = leap ? [31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 30, 31] : [31, 31, 31, 31, 31, 30,
                        30, 30, 30, 30, 30, 30
                    ];

                    let remaining = daysSince;
                    let monthIdx = 0;
                    for (let i = 0; i < 12; i++) {
                        if (remaining < monthLengths[i]) {
                            monthIdx = i;
                            break;
                        }
                        remaining -= monthLengths[i];
                    }
                    const banglaYear = civilYear - 593;
                    const banglaDay = remaining + 1;
                    return {
                        year: banglaYear,
                        monthIdx,
                        day: banglaDay
                    };
                },

                // ---------- হিজরি ক্যালেন্ডার (tabular / Kuwaiti algorithm) ----------
                gregorianToJDN(y, m, d) {
                    const a = Math.floor((14 - m) / 12);
                    const y2 = y + 4800 - a;
                    const m2 = m + 12 * a - 3;
                    return d + Math.floor((153 * m2 + 2) / 5) + 365 * y2 + Math.floor(y2 / 4) - Math.floor(y2 / 100) + Math
                        .floor(y2 / 400) - 32045;
                },

                jdnToIslamic(jdn) {
                    const islamicEpoch = 1948440;
                    let l = jdn - islamicEpoch + 10632;
                    const n = Math.floor((l - 1) / 10631);
                    l = l - 10631 * n + 354;
                    const j = Math.floor((10985 - l) / 5316) * Math.floor((50 * l) / 17719) + Math.floor(l / 5670) * Math
                        .floor((43 * l) / 15238);
                    l = l - Math.floor((30 - j) / 15) * Math.floor((17719 * j) / 50) - Math.floor(j / 16) * Math.floor((
                        15238 * j) / 43) + 29;
                    const month = Math.floor((24 * l) / 709);
                    const day = l - Math.floor((709 * month) / 24);
                    const year = 30 * n + j - 30;
                    return {
                        year,
                        monthIdx: month - 1,
                        day
                    };
                },

                toHijri(date) {
                    const jdn = this.gregorianToJDN(date.getFullYear(), date.getMonth() + 1, date.getDate());
                    return this.jdnToIslamic(jdn);
                },

                // ---------- আজকের তারিখের হিরো তথ্য ----------
                buildTodayInfo(date) {
                    const bn = this.toBangla(date);
                    const ar = this.toHijri(date);
                    this.todayInfo = {
                        enDay: date.getDate(),
                        enMonth: date.toLocaleString('en-US', {
                            month: 'long'
                        }),
                        enYear: date.getFullYear(),
                        enWeekday: date.toLocaleString('en-US', {
                            weekday: 'long'
                        }),

                        bnDay: this.toBanglaDigits(bn.day),
                        bnMonth: this.banglaMonths[bn.monthIdx],
                        bnYear: this.toBanglaDigits(bn.year),
                        bnWeekday: this.banglaWeekdays[date.getDay()],

                        arDayRaw: this.toArabicDigits(ar.day),
                        bnDayForAr: this.toBanglaDigits(ar.day),
                        arMonth: this.arabicMonths[ar.monthIdx],
                        arYear: this.toArabicDigits(ar.year),
                        bnHijriMonth: this.arabicMonthsBn[ar.monthIdx],
                        bnYearAr: this.toBanglaDigits(ar.year),
                    };
                },

                // ---------- গ্রিড তৈরি ----------
                buildGrid() {
                    const first = new Date(this.viewYear, this.viewMonth, 1);
                    const startOffset = first.getDay();
                    const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
                    const daysInPrevMonth = new Date(this.viewYear, this.viewMonth, 0).getDate();

                    const today = new Date();
                    const cells = [];

                    for (let i = 0; i < startOffset; i++) {
                        const dayNum = daysInPrevMonth - startOffset + i + 1;
                        const d = new Date(this.viewYear, this.viewMonth - 1, dayNum);
                        cells.push(this.buildCell(d, false, today));
                    }

                    for (let d = 1; d <= daysInMonth; d++) {
                        const date = new Date(this.viewYear, this.viewMonth, d);
                        cells.push(this.buildCell(date, true, today));
                    }

                    while (cells.length % 7 !== 0 || cells.length < 42) {
                        const idx = cells.length - (startOffset + daysInMonth);
                        const d = new Date(this.viewYear, this.viewMonth + 1, idx + 1);
                        cells.push(this.buildCell(d, false, today));
                        if (cells.length >= 42) break;
                    }

                    this.cells = cells;

                    const midDate = new Date(this.viewYear, this.viewMonth, 15);
                    const bn = this.toBangla(midDate);
                    const ar = this.toHijri(midDate);
                    this.monthLabel = {
                        en: midDate.toLocaleString('en-US', {
                            month: 'long',
                            year: 'numeric'
                        }),
                        bn: this.banglaMonths[bn.monthIdx] + ' ' + this.toBanglaDigits(bn.year),
                        ar: this.arabicMonths[ar.monthIdx] + ' ' + this.toArabicDigits(ar.year) + ' هـ',
                        arBn: this.arabicMonthsBn[ar.monthIdx] + ' ' + this.toBanglaDigits(ar.year) + ' হিজরি',
                    };
                },

                buildCell(date, inMonth, today) {
                    const bn = this.toBangla(date);
                    const ar = this.toHijri(date);
                    const isToday = date.toDateString() === today.toDateString();
                    return {
                        enDay: date.getDate(),
                        bnDay: this.toBanglaDigits(bn.day),
                        arDayRaw: this.toArabicDigits(ar.day),
                        bnDayForAr: this.toBanglaDigits(ar.day),
                        inMonth,
                        isToday,
                        isFriday: date.getDay() === 5,
                    };
                },

                prevMonth() {
                    this.viewMonth--;
                    if (this.viewMonth < 0) {
                        this.viewMonth = 11;
                        this.viewYear--;
                    }
                    this.buildGrid();
                },
                nextMonth() {
                    this.viewMonth++;
                    if (this.viewMonth > 11) {
                        this.viewMonth = 0;
                        this.viewYear++;
                    }
                    this.buildGrid();
                },
                goToday() {
                    const now = new Date();
                    this.viewYear = now.getFullYear();
                    this.viewMonth = now.getMonth();
                    this.buildTodayInfo(now);
                    this.buildGrid();
                },
            }
        }
    </script>
@endsection
