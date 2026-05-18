<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পেজ পাওয়া যায়নি - ৪০৪</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Hind Siliguri', sans-serif;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }
    </style>
</head>

<body class="bg-[#f8fafc] min-h-screen flex items-center justify-center p-6">

    <div class="max-w-2xl w-full text-center space-y-8">

        {{-- ৪০৪ ইলাস্ট্রেশন --}}
        <div class="relative">
            <h1 class="text-[12rem] md:text-[15rem] font-black text-emerald-100 leading-none select-none">404</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div
                    class="animate-float bg-white p-6 rounded-[2.5rem] shadow-2xl shadow-emerald-200/50 border border-emerald-50">
                    <i class="fas fa-search text-5xl text-emerald-500"></i>
                </div>
            </div>
        </div>

        {{-- টেক্সট কন্টেন্ট --}}
        <div class="space-y-4">
            <h2 class="text-3xl md:text-4xl font-black text-slate-800">দুঃখিত! পেজটি পাওয়া যায়নি</h2>
            <p class="text-slate-500 font-medium max-w-md mx-auto">
                আপনি যে পেজটি খুঁজছেন তা হয়তো মুছে ফেলা হয়েছে অথবা আপনার টাইপিংয়ে কোনো ভুল ছিল।
            </p>
        </div>

        {{-- অ্যাকশন বাটন --}}
        <div class="flex flex-col md:flex-row items-center justify-center gap-4 pt-6">
            <a href="{{ url('/') }}"
                class="w-full md:w-auto px-10 py-4 bg-[#064E3B] text-white font-black rounded-2xl hover:bg-emerald-800 shadow-xl shadow-emerald-200 transition-all uppercase text-xs tracking-widest flex items-center justify-center gap-2">
                <i class="fas fa-home"></i> হোম পেজে ফিরে যান
            </a>

            <button onclick="window.history.back()"
                class="w-full md:w-auto px-10 py-4 bg-white text-slate-600 font-black rounded-2xl hover:bg-slate-50 border border-slate-100 shadow-sm transition-all uppercase text-xs tracking-widest flex items-center justify-center gap-2">
                <i class="fas fa-arrow-left"></i> আগের পেজে যান
            </button>
        </div>

        {{-- ফুটার নোট --}}
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.3em] pt-12">
            Quick-Hisab - Smart Meal Management System
        </p>
    </div>

</body>

</html>
