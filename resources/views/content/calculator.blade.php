@extends('layouts.main')

@section('content')
    <div x-data="scientificCalculator()" class="max-w-sm mx-auto">

        <div class="mb-6 text-center sm:text-left">
            <h1 class="text-2xl font-black text-emerald-900 tracking-tight">ক্যালকুলেটর</h1>
            <p class="text-sm text-slate-500 mt-1">মিল, খরচ বা যেকোনো হিসাব দ্রুত মিলিয়ে নিন — উপরে আপনার লেখা হিসাব, নিচে
                তার উত্তর সাথে সাথে দেখতে পাবেন।</p>
        </div>

        {{-- ================= প্রফেশনাল লাইট থিম ক্যালকুলেটর ================= --}}
        <div class="rounded-2xl bg-white border border-slate-200 shadow-lg shadow-slate-200/60 overflow-hidden">

            {{-- ব্র্যান্ড হেডার --}}
            <div class="bg-[#2c5f88] px-4 py-2 flex items-center justify-between">
                <span class="text-[12px] font-black text-white tracking-widest">QUICK<span
                        class="text-emerald-300">HISAB</span></span>
                <span class="text-[9px] font-mono text-blue-200 tracking-wider">CALC 100S</span>
            </div>

            {{-- ============ ডিসপ্লে ============ --}}
            <div class="bg-white px-4 pt-3 pb-2 border-b border-slate-100">
                {{-- স্ট্যাটাস স্ট্রিপ --}}
                <div class="flex items-center gap-3 h-4 mb-1">
                    <span class="text-[10px] font-bold tracking-wide transition-opacity"
                        :class="isDeg ? 'opacity-100 text-[#2c5f88]' : 'opacity-30 text-slate-400'">DEG</span>
                    <span class="text-[10px] font-bold tracking-wide transition-opacity"
                        :class="!isDeg ? 'opacity-100 text-[#2c5f88]' : 'opacity-30 text-slate-400'">RAD</span>
                    <span class="text-[10px] font-bold tracking-wide transition-opacity"
                        :class="memory !== 0 ? 'opacity-100 text-[#2c5f88]' : 'opacity-30 text-slate-400'">M</span>
                    <span class="text-[10px] font-bold tracking-wide transition-opacity"
                        :class="showFraction ? 'opacity-100 text-emerald-600' : 'opacity-30 text-slate-400'">F</span>
                    <span class="text-[10px] font-bold tracking-wide transition-opacity ml-auto"
                        :class="isError ? 'opacity-100 text-red-500' : 'opacity-30 text-slate-400'">E</span>
                </div>

                {{-- উপরে: যা টাইপ করা হচ্ছে --}}
                <p class="text-right font-mono text-[13px] text-slate-400 truncate h-5" x-text="expression || ' '"></p>
            </div>

            {{-- নিচে: নেভি ব্লু বার-এ লাইভ উত্তর --}}
            <div class="bg-[#2c5f88] px-4 py-3">
                <p class="text-right font-mono font-bold text-white leading-none truncate"
                    style="font-size: clamp(1.7rem, 8vw, 2.2rem);" x-text="display"></p>
            </div>

            {{-- ============ বাটন প্যাড ============ --}}
            <div class="p-3">

                {{-- মোড / মেমরি / ফ্র্যাকশন রো --}}
                <div class="grid grid-cols-5 gap-1.5 mb-1.5">
                    <button @click="toggleDeg()" class="btn-key btn-key-mode" x-text="isDeg ? 'DEG' : 'RAD'"></button>
                    <button @click="memClear()" class="btn-key btn-key-mode">MC</button>
                    <button @click="memRecall()" class="btn-key btn-key-mode">MR</button>
                    <button @click="memAdd()" class="btn-key btn-key-mode">M+</button>
                    <button @click="toggleFraction()" class="btn-key btn-key-mode font-black">F</button>
                </div>

                {{-- সায়েন্টিফিক রো ১ --}}
                <div class="grid grid-cols-5 gap-1.5 mb-1.5">
                    <button @click="pressFn('sin(')" class="btn-key btn-key-fn">sin</button>
                    <button @click="pressFn('cos(')" class="btn-key btn-key-fn">cos</button>
                    <button @click="pressFn('tan(')" class="btn-key btn-key-fn">tan</button>
                    <button @click="pressFn('log(')" class="btn-key btn-key-fn">log</button>
                    <button @click="pressFn('ln(')" class="btn-key btn-key-fn">ln</button>
                </div>

                {{-- সায়েন্টিফিক রো ২ --}}
                <div class="grid grid-cols-5 gap-1.5 mb-2">
                    <button @click="pressFn('sqrt(')" class="btn-key btn-key-fn">√</button>
                    <button @click="press('^')" class="btn-key btn-key-fn">x<sup>y</sup></button>
                    <button @click="pressFactorial()" class="btn-key btn-key-fn">n!</button>
                    <button @click="press('(')" class="btn-key btn-key-fn">(</button>
                    <button @click="press(')')" class="btn-key btn-key-fn">)</button>
                </div>

                {{-- মূল গ্রিড --}}
                <div class="grid grid-cols-4 gap-1.5">
                    <button @click="clearAll()" class="btn-key btn-key-dark">AC</button>
                    <button @click="backspace()" class="btn-key btn-key-white"><i
                            class="fas fa-delete-left text-xs"></i></button>
                    <button @click="press('%')" class="btn-key btn-key-white">%</button>
                    <button @click="press('/')" class="btn-key btn-key-white">÷</button>

                    <button @click="press('7')" class="btn-key btn-key-num">7</button>
                    <button @click="press('8')" class="btn-key btn-key-num">8</button>
                    <button @click="press('9')" class="btn-key btn-key-num">9</button>
                    <button @click="press('*')" class="btn-key btn-key-white">×</button>

                    <button @click="press('4')" class="btn-key btn-key-num">4</button>
                    <button @click="press('5')" class="btn-key btn-key-num">5</button>
                    <button @click="press('6')" class="btn-key btn-key-num">6</button>
                    <button @click="press('-')" class="btn-key btn-key-white">−</button>

                    <button @click="press('1')" class="btn-key btn-key-num">1</button>
                    <button @click="press('2')" class="btn-key btn-key-num">2</button>
                    <button @click="press('3')" class="btn-key btn-key-num">3</button>
                    <button @click="press('+')" class="btn-key btn-key-white">+</button>

                    <button @click="press('0')" class="btn-key btn-key-num col-span-2">0</button>
                    <button @click="press('.')" class="btn-key btn-key-num">.</button>
                    <button @click="calculate()" class="btn-key btn-key-dark"><i class="fas fa-equals text-xs"></i></button>
                </div>

                <p class="text-center text-[8px] font-mono text-slate-400 tracking-[0.2em] mt-3">SCIENTIFIC CALCULATOR</p>
            </div>
        </div>
    </div>

    <style>
        .btn-key {
            height: 2.6rem;
            border-radius: 0.55rem;
            font-weight: 700;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
            transition: transform 0.06s ease, filter 0.06s ease;
        }

        .btn-key:active {
            transform: translateY(1px);
            filter: brightness(0.96);
        }

        /* সংখ্যার বাটন — হালকা নীল টিন্ট, ছবির মতো */
        .btn-key-num {
            background: #dbe8f4;
            color: #1c3d55;
            border: 1px solid #c3d6e8;
        }

        /* অপারেটর (+, -, ×, ÷, %, Back) — সাদা, হালকা বর্ডার */
        .btn-key-white {
            background: #ffffff;
            color: #2c5f88;
            border: 1px solid #dbe4ee;
            font-size: 0.9rem;
        }

        /* সায়েন্টিফিক ফাংশন — হালকা গ্রে-ব্লু */
        .btn-key-fn {
            background: #eef2f6;
            color: #2c5f88;
            font-size: 0.68rem;
            border: 1px solid #dbe4ee;
        }

        /* DEG/RAD, MC, MR, M+, F — একটু গাঢ় গ্রে */
        .btn-key-mode {
            background: #e4e9ee;
            color: #2c5f88;
            font-size: 0.62rem;
            letter-spacing: 0.03em;
            border: 1px solid #cfd8e2;
        }

        /* AC এবং = — নেভি ব্লু, সাদা টেক্সট */
        .btn-key-dark {
            background: #2c5f88;
            color: #ffffff;
            font-size: 0.75rem;
            border: 1px solid #234a6b;
        }
    </style>

    <script>
        function scientificCalculator() {
            return {
                expression: '',
                display: '0',
                isError: false,
                isDeg: true,
                memory: 0,
                showFraction: false,
                lastResult: null, // ফ্র্যাকশন রূপান্তরের জন্য শেষ প্রকৃত সংখ্যাসূচক মান রাখা হয়

                // ================= ইনপুট হ্যান্ডলিং =================
                press(val) {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.expression += val;
                    this.refreshPreview();
                },

                pressFn(fn) {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.expression += fn;
                    this.refreshPreview();
                },

                pressFactorial() {
                    if (this.isError) this.clearAll();
                    this.showFraction = false;
                    this.expression += '!';
                    this.refreshPreview();
                },

                backspace() {
                    this.expression = this.expression.slice(0, -1);
                    this.isError = false;
                    this.refreshPreview();
                },

                clearAll() {
                    this.expression = '';
                    this.display = '0';
                    this.isError = false;
                    this.showFraction = false;
                    this.lastResult = null;
                },

                // টাইপ করার সাথে সাথেই নিচের নেভি বারে হিসাবের ফলাফল লাইভ দেখানো হয়,
                // "=" চাপার আগেই — উপরে হিসাব আর নিচে উত্তর একসাথে দেখা যায়
                refreshPreview() {
                    if (!this.expression) {
                        this.display = '0';
                        return;
                    }
                    const val = this.safeEval(this.expression);
                    this.display = val !== null ? this.trimNum(val) : this.expression;
                },

                toggleDeg() {
                    this.isDeg = !this.isDeg;
                    this.refreshPreview();
                },

                memClear() {
                    this.memory = 0;
                },
                memRecall() {
                    this.expression += this.trimNum(this.memory);
                    this.refreshPreview();
                },
                memAdd() {
                    const val = this.safeEval(this.expression);
                    if (val !== null) this.memory += val;
                },

                // ================= ফ্র্যাকশন (F) বাটন — S⇔D টগলের মতো =================
                toggleFraction() {
                    if (this.lastResult === null || this.isError) return;
                    this.showFraction = !this.showFraction;
                    this.display = this.showFraction ?
                        this.formatFraction(this.lastResult) :
                        this.trimNum(this.lastResult);
                },

                formatFraction(x) {
                    const {
                        num,
                        den
                    } = this.decimalToFraction(x);
                    return den === 1 ? String(num) : `${num}/${den}`;
                },

                // দশমিক সংখ্যাকে সরলীকৃত ভগ্নাংশে রূপান্তর (continued fraction পদ্ধতি)
                // উদাহরণ: 2.5 → 5/2, 0.75 → 3/4, 5 (পূর্ণসংখ্যা) → 5
                decimalToFraction(x, tolerance = 1e-9, maxDenominator = 100000) {
                    if (!isFinite(x)) return {
                        num: 0,
                        den: 1
                    };
                    const sign = x < 0 ? -1 : 1;
                    x = Math.abs(x);
                    const wholePart = Math.floor(x + tolerance);
                    let frac = x - wholePart;

                    if (Math.abs(frac) < tolerance) return {
                        num: sign * wholePart,
                        den: 1
                    };

                    let h1 = 1,
                        h2 = 0,
                        k1 = 0,
                        k2 = 1,
                        b = frac;
                    let iterations = 0;
                    do {
                        const a = Math.floor(b);
                        [h1, h2] = [a * h1 + h2, h1];
                        [k1, k2] = [a * k1 + k2, k1];
                        const diff = b - a;
                        if (diff < tolerance) break;
                        b = 1 / diff;
                        iterations++;
                    } while (k1 < maxDenominator && iterations < 30);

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

                // ================= এক্সপ্রেশন মূল্যায়ন =================
                safeEval(raw) {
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

                        const safePattern = /^[0-9+\-*/().%\s,a-zA-Z_]*$/;
                        if (!safePattern.test(expr)) throw new Error('invalid');

                        const fn = new Function(
                            'sin', 'cos', 'tan', 'log', 'ln', 'sqrt', '__fact', 'Math',
                            `return (${expr});`
                        );

                        const result = fn(
                            wrapTrig('sin'),
                            wrapTrig('cos'),
                            wrapTrig('tan'),
                            (x) => Math.log10(x),
                            (x) => Math.log(x),
                            (x) => Math.sqrt(x),
                            (x) => this.factorial(x),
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
                        this.display = 'ভুল হিসাব';
                        this.lastResult = null;
                        return;
                    }

                    this.lastResult = result;
                    this.showFraction = false;

                    const formatted = this.trimNum(result);
                    this.display = formatted;
                    this.expression = formatted;
                }
            }
        }
    </script>
@endsection
