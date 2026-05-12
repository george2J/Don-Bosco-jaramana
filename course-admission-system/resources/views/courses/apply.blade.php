<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->name }} | التسجيل</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --dark: #1C2D5A;
        --blue: #3F68B2;
        --red: #D93B49;
        --light: #F5F7FB;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Cairo', sans-serif;
        background:
            radial-gradient(circle at 12% 15%, rgba(63,104,178,0.25), transparent 42%),
            radial-gradient(circle at 85% 85%, rgba(217,59,73,0.18), transparent 45%),
            linear-gradient(135deg, #0a1022 0%, #1C2D5A 55%, #223a72 100%);
        color: white;
        overflow-x: hidden;
    }

    .glass {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255,255,255,0.10);
        box-shadow: 0 30px 90px rgba(0,0,0,0.35);
        transition: all .35s cubic-bezier(.2,.8,.2,1);
    }

    .glass:hover {
        transform: translateY(-4px);
        box-shadow: 0 40px 120px rgba(0,0,0,0.45);
    }

    .input {
        width: 100%;
        padding: 14px 16px;
        border-radius: 14px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.08);
        color: white;
        transition: .25s ease;
        outline: none;
    }

    .input:focus {
        border-color: rgba(63,104,178,0.95);
        box-shadow: 0 0 0 4px rgba(63,104,178,0.18);
        transform: translateY(-1px);
    }

    .btn {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #D93B49, #b92f3b);
        transition: all .3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 22px 55px rgba(217,59,73,0.35);
    }

    .btn::before {
        content: "";
        position: absolute;
        inset: 0;
        left: -130%;
        background: linear-gradient(120deg, transparent, rgba(255,255,255,0.25), transparent);
        transition: .8s;
    }

    .btn:hover::before {
        left: 130%;
    }

    .float {
        animation: float 7s ease-in-out infinite;
    }

    @keyframes float {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .fade {
        opacity: 0;
        transform: translateY(22px);
        animation: fade .9s ease forwards;
    }

    @keyframes fade {
        to { opacity: 1; transform: translateY(0); }
    }

    .orb {
        position: absolute;
        filter: blur(140px);
        border-radius: 999px;
        z-index: -1;
        opacity: .75;
    }

    .label {
        font-size: 12px;
        color: rgba(255,255,255,0.6);
        margin-bottom: 6px;
        display: inline-block;
    }

    .card-hover {
        transition: all .3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
    }
</style>
    </head>
    <body class="min-h-screen">
        <div class="orb w-[420px] h-[420px] bg-[#3F68B2]/40 top-[-120px] left-[-100px]"></div>
<div class="orb w-[380px] h-[380px] bg-[#D93B49]/30 bottom-[-120px] right-[-100px]"></div>

<div class="max-w-7xl mx-auto px-6 lg:px-12 py-14 lg:py-24">

    <div class="grid lg:grid-cols-2 gap-20 items-center">

        <div class="fade space-y-10">

            <img src="{{ asset('images/logo.webp') }}" class="w-40 float drop-shadow-2xl">

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass text-xs">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                منصة تعليمية احترافية حديثة
            </div>

            <h1 class="text-5xl lg:text-6xl font-extrabold leading-[1.1]">
                ابدأ رحلتك<br>
                نحو مستقبل أفضل
            </h1>

            <p class="text-white/65 leading-8 max-w-xl text-lg">
                انضم إلى تجربة تعليمية عملية متقدمة تساعدك على اكتساب مهارات حقيقية تؤهلك لسوق العمل العالمي.
            </p>

            <div class="grid grid-cols-2 gap-5">

                <div class="glass p-6 rounded-3xl card-hover">
                    <div class="flex items-start gap-3">
                        <i data-lucide="calendar" class="text-[#7aa2ff]"></i>
                        <div>
                            <p class="text-white/50 text-xs">تاريخ البداية</p>
                            <p class="font-bold text-lg">{{ $course->start_date }}</p>
                        </div>
                    </div>
                </div>

                <div class="glass p-6 rounded-3xl card-hover">
                    <div class="flex items-start gap-3">
                        <i data-lucide="users" class="text-[#ff6b75]"></i>
                        <div>
                            <p class="text-white/50 text-xs">المقاعد</p>
                            <p class="font-bold text-lg">{{ $course->capacity }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="pt-6">
                <lottie-player
                    src="https://assets10.lottiefiles.com/packages/lf20_jcikwtux.json"
                    background="transparent"
                    speed="1"
                    loop
                    autoplay>
                </lottie-player>
            </div>

        </div>

        <div class="glass rounded-[46px] p-8 lg:p-12 relative overflow-hidden fade">

            <div class="absolute top-[-90px] right-[-90px] w-72 h-72 bg-[#3F68B2]/20 blur-3xl rounded-full"></div>

            <div class="space-y-8 relative z-10">

                <div>
                    <h2 class="text-3xl font-extrabold">نموذج التسجيل</h2>
                    <p class="text-white/60 mt-2">املأ البيانات بدقة للانضمام</p>
                </div>

                @if(session('success'))
                    <div class="glass p-5 rounded-3xl border border-green-400/20">
                        <div class="flex items-center gap-3">
                            <i data-lucide="check-circle" class="text-green-400"></i>
                            <div>
                                <p class="font-bold">تم إرسال طلبك بنجاح</p>
                                <p class="text-green-200 text-sm">سنقوم بالتواصل معك قريباً</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('courses.apply.store', $course->slug) }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="label">الاسم الكامل</label>
                        <input type="text" name="full_name" class="input" placeholder="أدخل اسمك الكامل">
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="label">رقم الهاتف</label>
                            <input type="text" name="phone" class="input" placeholder="09xxxxxxxx">
                        </div>
                        <div>
                            <label class="label">العمر</label>
                            <input type="number" name="age" class="input" placeholder="العمر">
                        </div>
                    </div>

                    <div>
                        <label class="label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="input" placeholder="example@email.com">
                    </div>

                    <div>
                        <label class="label">المدينة</label>
                        <input type="text" name="city" class="input" placeholder="المدينة">
                    </div>

                    <div>
                        <label class="label">سبب الانضمام</label>
                        <textarea name="reason" rows="4" class="input resize-none" placeholder="لماذا تريد الانضمام؟"></textarea>
                    </div>
                    <button type="submit" class="btn w-full py-4 rounded-2xl font-bold text-lg tracking-wide flex items-center justify-center gap-2 group">
                     إرسال الطلب الآن
                    <i data-lucide="rocket" class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1"></i>
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>

<script>
    lucide.createIcons();
</script>
    </body>
</html>
