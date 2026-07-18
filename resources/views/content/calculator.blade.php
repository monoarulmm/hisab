@extends('layouts.main')

@section('content')
    <div x-data="scientificCalculator()" class="max-w-sm mx-auto">


        {{-- ================= ক্যালকুলেটর কার্ড — সাদা + সবুজ, বাকি অ্যাপের সাথে মিলিয়ে ================= --}}
        <div
            class="bg-white rounded-[1.5rem] sm:rounded-[1.75rem] shadow-xl shadow-emerald-900/5 border border-emerald-100 p-3.5 sm:p-5">

            {{-- স্ট্যাটাস ইন্ডিকেটর রো --}}
            <div class="flex items-center justify-between px-0.5 mb-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="px-1.5 py-0.5 rounded-md text-[9px] font-black tracking-wide border transition"
                        :class="isDeg ? 'bg-emerald-600 text-white border-emerald-600' :
                            'bg-slate-50 text-slate-400 border-slate-200'">DEG</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[9px] font-black tracking-wide border transition"
                        :class="showFraction ? 'bg-emerald-600 text-white border-emerald-600' :
                            'bg-slate-50 text-slate-400 border-slate-200'">FRAC</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[9px] font-black tracking-wide border transition"
                        :class="shift ? 'bg-amber-500 text-white border-amber-500' :
                            'bg-slate-50 text-slate-400 border-slate-200'">SHIFT</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[9px] font-black tracking-wide border transition"
                        :class="memory !== 0 ? 'bg-emerald-600 text-white border-emerald-600' :
                            'bg-slate-50 text-slate-400 border-slate-200'">M</span>
                </div>
                <span class="text-[9px] font-mono text-slate-300">CALC 300ES</span>
            </div>

            {{-- ============ LCD ডিসপ্লে — হালকা সবুজ, ফ্ল্যাট ============ --}}
            <div
                class="rounded-xl sm:rounded-2xl bg-emerald-50 border border-emerald-100 px-3.5 py-3.5 sm:py-4 mb-3 min-h-[100px] sm:min-h-[110px]">
                {{-- উপরে: যা টাইপ করা হচ্ছে, কার্সার সহ --}}
                <div class="text-right font-mono text-[13px] text-emerald-800/60 truncate h-5 whitespace-nowrap">
                    <span x-text="expression.slice(0, cursorPos)"></span>
                    <span class="inline-block w-[2px] h-[12px] bg-emerald-700 align-middle cursor-blink"></span>
                    <span x-text="expression.slice(cursorPos)"></span>
                    <span x-show="!expression">&nbsp;</span>
                </div>
                {{-- নিচে: বড় করে লাইভ উত্তর — অসম্পূর্ণ ইনপুটের সময় আগের সঠিক উত্তরই থাকবে --}}
                <div class="text-right mt-1.5">
                    <p class="font-mono font-black leading-none truncate text-emerald-900"
                        style="font-size: clamp(2.1rem, 11vw, 3rem);" x-text="display"></p>
                </div>
                <p class="text-right text-[10px] mt-1 text-red-500 font-bold" x-show="isError">Error!</p>
            </div>

            {{-- ============ বাটন প্যাড ============ --}}

            {{-- কার্সার নেভিগেশন --}}
            <div class="grid grid-cols-4 gap-1.5 mb-1.5">
                <button @click="leftArrow()" class="key key-nav"><i class="fas fa-chevron-left text-[11px]"></i></button>
                <button @click="upArrow()" class="key key-nav"><i class="fas fa-chevron-up text-[11px]"></i></button>
                <button @click="downArrow()" class="key key-nav"><i class="fas fa-chevron-down text-[11px]"></i></button>
                <button @click="rightArrow()" class="key key-nav"><i class="fas fa-chevron-right text-[11px]"></i></button>
            </div>

            {{-- SHIFT / DEG-RAD / মেমরি --}}
            <div class="grid grid-cols-5 gap-1.5 mb-1.5">
                <button @click="shift = !shift" class="key key-mode" :class="shift ? 'key-mode-on' : ''">SHIFT</button>
                <button @click="toggleDeg()" class="key key-mode" x-text="isDeg ? 'DEG' : 'RAD'"></button>
                <button @click="memClear()" class="key key-mode">MC</button>
                <button @click="memRecall()" class="key key-mode">MR</button>
                <button @click="memAdd()" class="key key-mode">M+</button>
            </div>

            {{-- ফ্র্যাকশন (S⇔D), মিক্সড নাম্বার টগল ও কনস্ট্যান্ট --}}
            <div class="grid grid-cols-5 gap-1.5 mb-1.5">
                <button @click="toggleFraction()" class="key key-mode flex items-center justify-center gap-1"
                    :class="showFraction ? 'key-mode-on' : ''">
                    <i class="fas fa-right-left text-[9px]"></i>
                </button>
                <button @click="toggleMixed()" class="key key-mode" title="মিক্সড নাম্বার ⇌ ভগ্নাংশ">
                    <i class="fas fa-grip-lines text-[10px]"></i>
                </button>
                <button @click="press('π')" class="key key-mode">π</button>
                <button @click="press('e')" class="key key-mode">e</button>
                <button @click="pressAns()" class="key key-mode">Ans</button>
            </div>

            {{-- সায়েন্টিফিক রো ১ --}}
            <div class="grid grid-cols-5 gap-1.5 mb-1.5">
                <button @click="pressTrig('sin')" class="key key-fn">
                    <span x-show="!shift">sin</span>
                    <span x-show="shift">sin<sup>-1</sup></span>
                </button>
                <button @click="pressTrig('cos')" class="key key-fn">
                    <span x-show="!shift">cos</span>
                    <span x-show="shift">cos<sup>-1</sup></span>
                </button>
                <button @click="pressTrig('tan')" class="key key-fn">
                    <span x-show="!shift">tan</span>
                    <span x-show="shift">tan<sup>-1</sup></span>
                </button>
                <button @click="pressLog()" class="key key-fn">
                    <span x-show="!shift">log</span>
                    <span x-show="shift">10<sup>x</sup></span>
                </button>
                <button @click="pressLn()" class="key key-fn">
                    <span x-show="!shift">ln</span>
                    <span x-show="shift">e<sup>x</sup></span>
                </button>
            </div>

            {{-- সায়েন্টিফিক রো ২ --}}
            <div class="grid grid-cols-5 gap-1.5 mb-1.5">
                <button @click="pressSqrt()" class="key key-fn">
                    <span x-show="!shift"><i class="fas fa-square-root-variable"></i></span>
                    <span x-show="shift">x<sup>2</sup></span>
                </button>
                <button @click="press('^')" class="key key-fn">x<sup>y</sup></button>
                <button @click="pressFactorial()" class="key key-fn">n!</button>
                <button @click="press('(')" class="key key-fn">(</button>
                <button @click="press(')')" class="key key-fn">)</button>
            </div>

            {{-- সায়েন্টিফিক রো ৩ — অতিরিক্ত ফাংশন + SOLVE + ভেরিয়েবল x --}}
            <div class="grid grid-cols-5 gap-1.5 mb-2">
                <button @click="press('^3')" class="key key-fn">x<sup>3</sup></button>
                <button @click="insertAtCursor('cbrt('); refreshPreview()" class="key key-fn"><sup>3</sup><i
                        class="fas fa-square-root-variable"></i></button>
                <button @click="insertAtCursor('abs('); refreshPreview()" class="key key-fn">|x|</button>
                <button @click="press('x')" class="key key-fn font-black">x</button>
                <button @click="solve()" class="key key-solve">SOLVE</button>
            </div>

            {{-- মূল গ্রিড --}}
            <div class="grid grid-cols-4 gap-1.5">
                <button @click="clearAll()" class="key key-danger">AC</button>
                <button @click="backspace()" class="key key-util"><i class="fas fa-delete-left text-xs"></i></button>
                <button @click="press('%')" class="key key-util">%</button>
                <button @click="press('/')" class="key key-op">÷</button>

                <button @click="press('7')" class="key key-num">7</button>
                <button @click="press('8')" class="key key-num">8</button>
                <button @click="press('9')" class="key key-num">9</button>
                <button @click="press('*')" class="key key-op">×</button>

                <button @click="press('4')" class="key key-num">4</button>
                <button @click="press('5')" class="key key-num">5</button>
                <button @click="press('6')" class="key key-num">6</button>
                <button @click="press('-')" class="key key-op">−</button>

                <button @click="press('1')" class="key key-num">1</button>
                <button @click="press('2')" class="key key-num">2</button>
                <button @click="press('3')" class="key key-num">3</button>
                <button @click="press('+')" class="key key-op">+</button>

                <button @click="press('0')" class="key key-num col-span-2">0</button>
                <button @click="press('.')" class="key key-num">.</button>
                <button @click="calculate()" class="key key-eq"><i class="fas fa-equals text-xs"></i></button>
            </div>

            <p class="text-center text-[8px] font-mono text-slate-300 tracking-[0.2em] mt-3">SCIENTIFIC CALCULATOR</p>
        </div>
        {{-- 
        <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">
            নোট: <b>ভগ্নাংশ বাটনটি</b> (<i class="fas fa-right-left text-[9px]"></i>) শুধু তখনই ভগ্নাংশ দেখাবে যখন উত্তরটা
            আসলেই একটা
            নিট/সহজ ভগ্নাংশ (যেমন 2.5 → 5/2)। sin(45) এর মতো অমূলদ (irrational) সংখ্যার জন্য কোনো অর্থপূর্ণ ভগ্নাংশ থাকে না,
            তাই সেসব ক্ষেত্রে দশমিকই থাকবে — এটাই প্রকৃত সায়েন্টিফিক ক্যালকুলেটরের নিয়ম।
        </p> --}}
    </div>

    <style>
        /* সব কী-এর জন্য একটা ব্রড-কভারেজ ফন্ট স্ট্যাক — এতে √, π, x², sin⁻¹ ইত্যাদি
                   কোনো সিম্বল বাংলা ফন্টে (Hind Siliguri) গ্লিফ না থাকার কারণে ফাঁকা বক্স/টফু হয়ে দেখাবে না */
        .key {
            height: 2.7rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.82rem;
            font-family: 'Segoe UI', Roboto, 'Noto Sans', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
            border-width: 1px;
            transition: transform 0.06s ease, background-color 0.15s ease;
        }

        .key:active {
            transform: scale(0.94);
        }

        .key-num {
            background: #ffffff;
            color: #1e293b;
            border-color: #e2e8f0;
        }

        .key-num:hover {
            background: #f8fafc;
        }

        .key-util {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            border-color: #e2e8f0;
        }

        .key-fn {
            background: #ecfdf5;
            color: #047857;
            font-size: 0.68rem;
            border-color: #d1fae5;
        }

        .key-fn:hover {
            background: #d1fae5;
        }

        .key-mode {
            background: #f8fafc;
            color: #64748b;
            font-size: 0.6rem;
            letter-spacing: 0.04em;
            border-color: #e2e8f0;
        }

        .key-mode-on {
            background: #059669 !important;
            color: #ffffff !important;
            border-color: #059669 !important;
        }

        .key-nav {
            background: #ecfdf5;
            color: #047857;
            font-size: 0.72rem;
            border-color: #d1fae5;
        }

        .key-op {
            background: #d1fae5;
            color: #065f46;
            font-size: 1rem;
            border-color: #a7f3d0;
        }

        .key-op:hover {
            background: #a7f3d0;
        }

        .key-danger {
            background: #fef2f2;
            color: #dc2626;
            font-size: 0.72rem;
            border-color: #fee2e2;
        }

        .key-eq {
            background: #059669;
            color: #ffffff;
            font-size: 1.05rem;
            border-color: #059669;
            box-shadow: 0 4px 10px -2px rgba(5, 150, 105, 0.4);
        }

        .key-eq:hover {
            background: #047857;
        }

        .key-solve {
            background: #059669;
            color: #ffffff;
            font-size: 0.6rem;
            border-color: #059669;
        }

        .cursor-blink {
            animation: blink 1s step-start infinite;
        }

        @keyframes blink {
            50% {
                opacity: 0;
            }
        }
    </style>

    <script>
        function scientificCalculator() {
            return {
                expression: '',
                cursorPos: 0,
                display: '0',
                isError: false,
                isDeg: true,
                shift: false,
                memory: 0,
                showFraction: false,
                mixedMode: false,
                lastResult: null,

                // ================= কার্সার-ভিত্তিক ইনপুট হ্যান্ডলিং =================
                insertAtCursor(text) {
                    this.expression =
                        this.expression.slice(0, this.cursorPos) +
                        text +
                        this.expression.slice(this.cursorPos);
                    this.cursorPos += text.length;
                },

                press(val) {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.insertAtCursor(val);
                    this.refreshPreview();
                },

                pressFactorial() {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.insertAtCursor('!');
                    this.refreshPreview();
                },

                pressTrig(name) {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    const fn = this.shift ? ('a' + name + '(') : (name + '(');
                    this.insertAtCursor(fn);
                    this.shift = false;
                    this.refreshPreview();
                },

                pressLog() {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.insertAtCursor(this.shift ? '10^(' : 'log(');
                    this.shift = false;
                    this.refreshPreview();
                },

                pressLn() {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.insertAtCursor(this.shift ? 'e^(' : 'ln(');
                    this.shift = false;
                    this.refreshPreview();
                },

                pressSqrt() {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.insertAtCursor(this.shift ? '^2' : 'sqrt(');
                    this.shift = false;
                    this.refreshPreview();
                },

                pressAns() {
                    if (this.lastResult === null) return;
                    if (this.isError) this.clearAll();
                    this.insertAtCursor(this.trimNum(this.lastResult));
                    this.refreshPreview();
                },

                backspace() {
                    if (this.cursorPos === 0) return;
                    this.expression =
                        this.expression.slice(0, this.cursorPos - 1) +
                        this.expression.slice(this.cursorPos);
                    this.cursorPos -= 1;
                    this.isError = false;
                    this.refreshPreview();
                },

                clearAll() {
                    this.expression = '';
                    this.cursorPos = 0;
                    this.display = '0';
                    this.isError = false;
                    this.showFraction = false;
                    this.shift = false;
                    this.lastResult = null;
                },

                // ================= কার্সার নেভিগেশন (◀ ▲ ▼ ▶) =================
                leftArrow() {
                    this.cursorPos = Math.max(0, this.cursorPos - 1);
                },
                rightArrow() {
                    this.cursorPos = Math.min(this.expression.length, this.cursorPos + 1);
                },
                upArrow() {
                    const idx = this.expression.lastIndexOf('^', this.cursorPos - 1);
                    if (idx !== -1) this.cursorPos = idx + 1;
                },
                downArrow() {
                    this.cursorPos = this.expression.length;
                },

                refreshPreview() {
                    if (!this.expression) {
                        this.display = '0';
                        this.lastResult = null;
                        return;
                    }
                    const val = this.safeEval(this.expression);
                    if (val !== null) {
                        this.display = this.trimNum(val);
                        this.lastResult = val;
                    }
                },

                toggleDeg() {
                    this.isDeg = !this.isDeg;
                    this.refreshPreview();
                },

                memClear() {
                    this.memory = 0;
                },
                memRecall() {
                    this.insertAtCursor(this.trimNum(this.memory));
                    this.refreshPreview();
                },
                memAdd() {
                    const val = this.safeEval(this.expression);
                    if (val !== null) this.memory += val;
                },

                // ================= ফ্র্যাকশন (⇄) বাটন =================
                toggleFraction() {
                    if (this.isError) return;

                    if (this.showFraction) {
                        // ভগ্নাংশ থেকে দশমিকে ফেরত
                        this.showFraction = false;
                        if (this.lastResult !== null) {
                            this.display = this.trimNum(this.lastResult);
                        }
                        return;
                    }

                    let baseValue = this.lastResult;
                    if (baseValue === null || isNaN(baseValue)) {
                        const parsed = parseFloat(this.display);
                        if (isNaN(parsed)) return;
                        baseValue = parsed;
                        this.lastResult = parsed;
                    }

                    const frac = this.formatFraction(baseValue);
                    if (frac === null) {
                        // নিট/সহজ ভগ্নাংশ নয় (যেমন sin(45)) — তাই দশমিকই থাকবে
                        this.isError = false;
                        return;
                    }
                    this.showFraction = true;
                    this.display = frac;
                },

                toggleMixed() {
                    this.mixedMode = !this.mixedMode;
                    if (this.showFraction && this.lastResult !== null) {
                        const frac = this.formatFraction(this.lastResult);
                        if (frac !== null) this.display = frac;
                    }
                },

                formatFraction(x) {
                    const frac = this.decimalToFraction(x);
                    if (frac === null) return null;
                    const {
                        num,
                        den
                    } = frac;
                    if (den === 1) return String(num);
                    if (this.mixedMode) {
                        const whole = Math.trunc(num / den);
                        const rem = Math.abs(num - whole * den);
                        if (whole === 0) return `${num}/${den}`;
                        return rem === 0 ? String(whole) : `${whole} ${rem}/${den}`;
                    }
                    return `${num}/${den}`;
                },

                gcd(a, b) {
                    a = Math.abs(Math.round(a));
                    b = Math.abs(Math.round(b));
                    while (b) {
                        const t = b;
                        b = a % b;
                        a = t;
                    }
                    return a || 1;
                },

                // দশমিককে ভগ্নাংশে রূপান্তর — দুই ধাপে:
                // ধাপ ১) সরাসরি দশমিক-স্থান থেকে (যেমন .5, .25, .1) — টাকা-পয়সা/হিসাবের সবচেয়ে সাধারণ কেস।
                // ধাপ ২) সেটা কাজ না করলে continued-fraction পদ্ধতিতে পুনরাবৃত্ত দশমিক (যেমন ১/৩, ১/৭) মেলানোর চেষ্টা।
                // কোনোটাতেই "নিট" ভগ্নাংশ না মিললে null রিটার্ন করে — তখন দশমিকই দেখানো হয়।
                decimalToFraction(x) {
                    if (!isFinite(x)) return null;
                    const sign = x < 0 ? -1 : 1;
                    const ax = Math.abs(x);
                    const rounded = Math.round(ax * 1e9) / 1e9;

                    // ধাপ ১: সরাসরি দশমিক-স্থান
                    const str = rounded.toString();
                    if (!str.includes('.')) {
                        return {
                            num: sign * rounded,
                            den: 1
                        };
                    }
                    if (!str.includes('e')) {
                        const decimals = str.split('.')[1].length;
                        if (decimals <= 9) {
                            const den = Math.pow(10, decimals);
                            const num = Math.round(rounded * den);
                            const g = this.gcd(num, den);
                            const finalDen = den / g;
                            if (finalDen <= 1000) {
                                return {
                                    num: sign * (num / g),
                                    den: finalDen
                                };
                            }
                        }
                    }

                    // ধাপ ২: continued fraction (পুনরাবৃত্ত দশমিকের জন্য, যেমন 33.3333... = 100/3)
                    const wholePart = Math.floor(rounded);
                    const fracPart = rounded - wholePart;
                    if (fracPart < 1e-9) return {
                        num: sign * wholePart,
                        den: 1
                    };

                    let h1 = 1,
                        h2 = 0,
                        k1 = 0,
                        k2 = 1,
                        b = fracPart;
                    let converged = false;
                    const tolerance = 1e-7;
                    const maxDenominator = 1000;

                    for (let i = 0; i < 25; i++) {
                        const a = Math.floor(b);
                        const newH1 = a * h1 + h2;
                        const newK1 = a * k1 + k2;
                        if (newK1 > maxDenominator) break;

                        h2 = h1;
                        h1 = newH1;
                        k2 = k1;
                        k1 = newK1;

                        const diff = b - a;
                        if (diff < tolerance) {
                            converged = true;
                            break;
                        }
                        b = 1 / diff;
                    }

                    if (!converged || k1 === 0) return null;

                    const num = sign * (wholePart * k1 + h1);
                    return {
                        num,
                        den: k1
                    };
                },

                trimNum(n) {
                    return (Math.round(n * 1e10) / 1e10).toString();
                },

                factorial(n) {
                    if (n < 0 || Math.floor(n) !== n) return NaN;
                    let r = 1;
                    for (let i = 2; i <= n; i++) r *= i;
                    return r;
                },

                // ================= এক্সপ্রেশন মূল্যায়ন (x ভেরিয়েবল সাপোর্ট সহ, SOLVE-এর জন্য) =================
                safeEval(raw, xValue) {
                    if (!raw) return null;
                    try {
                        let expr = raw;

                        expr = expr.replace(/(\d+(\.\d+)?|\))!/g, (m) => {
                            const base = m.slice(0, -1);
                            return `__fact(${base})`;
                        });

                        expr = expr
                            .replace(/\^/g, '**')
                            .replace(/π/g, 'Math.PI')
                            .replace(/\be\b/g, 'Math.E');

                        const deg = this.isDeg;
                        const wrapTrig = (fn) => deg ?
                            (x) => Math[fn](x * Math.PI / 180) :
                            (x) => Math[fn](x);
                        const wrapInvTrig = (fn) => deg ?
                            (x) => Math[fn](x) * 180 / Math.PI :
                            (x) => Math[fn](x);

                        const safePattern = /^[0-9+\-*/().%\s,a-zA-Z_]*$/;
                        if (!safePattern.test(expr)) throw new Error('invalid');

                        const fn = new Function(
                            'x', 'sin', 'cos', 'tan', 'asin', 'acos', 'atan',
                            'log', 'ln', 'sqrt', 'cbrt', 'abs', '__fact', 'Math',
                            `return (${expr});`
                        );

                        const result = fn(
                            xValue === undefined ? NaN : xValue,
                            wrapTrig('sin'),
                            wrapTrig('cos'),
                            wrapTrig('tan'),
                            wrapInvTrig('asin'),
                            wrapInvTrig('acos'),
                            wrapInvTrig('atan'),
                            (v) => Math.log10(v),
                            (v) => Math.log(v),
                            (v) => Math.sqrt(v),
                            (v) => Math.cbrt(v),
                            (v) => Math.abs(v),
                            (v) => this.factorial(v),
                            Math
                        );

                        if (typeof result !== 'number' || !isFinite(result)) return null;
                        return result;
                    } catch (e) {
                        return null;
                    }
                },

                calculate() {
                    if (!this.expression) return;
                    const result = this.safeEval(this.expression);
                    if (result === null) {
                        this.isError = true;
                        this.display = 'Error!';
                        this.lastResult = null;
                        return;
                    }

                    this.lastResult = result;
                    this.showFraction = false;

                    const formatted = this.trimNum(result);
                    this.display = formatted;
                    this.expression = formatted;
                    this.cursorPos = this.expression.length;
                },

                // ================= SOLVE — x ভেরিয়েবলসহ সমীকরণের সাংখ্যিক সমাধান =================
                solve() {
                    if (!this.expression) return;
                    let expr = this.expression;

                    if (expr.includes('=')) {
                        const parts = expr.split('=');
                        expr = `(${parts[0]})-(${parts[1]})`;
                    }

                    const f = (xv) => this.safeEval(expr, xv);
                    const roots = [];
                    const range = 50,
                        step = 0.02;
                    let prevX = -range,
                        prevY = f(prevX);

                    for (let xv = -range + step; xv <= range; xv += step) {
                        const y = f(xv);
                        if (prevY !== null && y !== null) {
                            if (Math.abs(prevY) < 1e-9) {
                                roots.push(prevX);
                            } else if ((prevY < 0 && y > 0) || (prevY > 0 && y < 0)) {
                                let lo = prevX,
                                    hi = xv,
                                    flo = prevY;
                                for (let i = 0; i < 60; i++) {
                                    const mid = (lo + hi) / 2;
                                    const fmid = f(mid);
                                    if (fmid === null) break;
                                    if ((flo < 0 && fmid < 0) || (flo > 0 && fmid > 0)) {
                                        lo = mid;
                                        flo = fmid;
                                    } else {
                                        hi = mid;
                                    }
                                }
                                roots.push((lo + hi) / 2);
                            }
                        }
                        prevX = xv;
                        prevY = y;
                    }

                    const unique = [];
                    roots.forEach((r) => {
                        const rr = Math.round(r * 1e6) / 1e6;
                        if (!unique.some((u) => Math.abs(u - rr) < 1e-3)) unique.push(rr);
                    });

                    if (unique.length === 0) {
                        this.isError = true;
                        this.display = 'Error!';
                        this.lastResult = null;
                        return;
                    }

                    this.showFraction = false;
                    this.lastResult = unique[0];
                    this.display = unique.map((r) => 'x=' + this.trimNum(r)).join(', ');
                    this.expression = this.trimNum(unique[0]);
                    this.cursorPos = this.expression.length;
                }
            }
        }
    </script>
@endsection
