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
        padding: 10px 14px;
        border-radius: 12px;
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
        margin-bottom: 4px;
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
    <body class="min-h-screen flex flex-col justify-center"> <div class="max-w-7xl mx-auto px-4 lg:px-10 py-6 lg:py-8 w-full">

    <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">

        <div class="fade space-y-4 lg:space-y-6">
<img src="{{ asset('images/logo.webp') }}" class="w-32 lg:w-40 float drop-shadow-2xl mx-auto lg:mx-0">
 <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass text-xs mx-auto lg:mx-0 flex w-fit">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                منصة تعليمية احترافية حديثة
            </div>

            <h1 class="text-2xl lg:text-4xl xl:text-5xl font-extrabold leading-[1.2] text-center lg:text-right">
                ابدأ رحلتك<br>
                نحو مستقبل أفضل
            </h1>

            <p class="text-white/65 leading-7 max-w-xl text-base lg:text-lg text-center lg:text-right">
                انضم إلى تجربة تعليمية عملية متقدمة تساعدك على اكتساب مهارات حقيقية تؤهلك لسوق العمل العالمي.
            </p>

            <div class="grid grid-cols-2 gap-4">

                <div class="glass p-4 lg:p-6 rounded-2xl lg:rounded-3xl card-hover">
                    <div class="flex items-start gap-3">
                        <i data-lucide="calendar" class="text-[#7aa2ff]"></i>
                        <div>
                            <p class="text-white/50 text-xs">تاريخ البداية</p>
                            <p class="font-bold text-base lg:text-lg">{{ $course->start_date }}</p>
                        </div>
                    </div>
                </div>

                <div class="glass p-4 lg:p-6 rounded-2xl lg:rounded-3xl card-hover">
                    <div class="flex items-start gap-3">
                        <i data-lucide="users" class="text-[#ff6b75]"></i>
                        <div>
                            <p class="text-white/50 text-xs">المقاعد</p>
                            <p class="font-bold text-base lg:text-lg">{{ $course->capacity }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="pt-2"> <lottie-player
                 class="w-48 h-48 lg:w-56 lg:h-56 mx-auto"
                src="https://assets10.lottiefiles.com/packages/lf20_jcikwtux.json"
                background="transparent"
                speed="1"
                loop
                autoplay>
                </lottie-player>
            </div>

        </div>

        <div class="glass rounded-[32px] lg:rounded-[40px] p-6 lg:p-8 relative overflow-hidden fade">

            <div class="absolute top-[-90px] right-[-90px] w-72 h-72 bg-[#3F68B2]/20 blur-3xl rounded-full"></div>

            <div class="space-y-5 lg:space-y-6 relative z-10"> <div>
                    <h2 class="text-xl lg:text-2xl font-extrabold">نموذج التسجيل</h2>
                    <p class="text-white/60 mt-1 text-sm">املأ البيانات بدقة للانضمام</p>
                </div>

                @if(session('success'))
                    <div class="glass p-4 rounded-2xl border border-green-400/20">
                        <div class="flex items-center gap-3">
                            <i data-lucide="check-circle" class="text-green-400"></i>
                            <div>
                                <p class="font-bold text-sm">تم إرسال طلبك بنجاح</p>
                                <p class="text-green-200 text-xs">سنقوم بالتواصل معك قريباً</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('courses.apply.store', $course->slug) }}" class="space-y-3 lg:space-y-4">
                    @csrf
 <div>
                        <label class="label">الاسم الكامل</label>
                        <input type="text" name="full_name" class="input" placeholder="أدخل اسمك الكامل" required>
                    </div>
 <div class="grid grid-cols-2 gap-3 lg:gap-4">
                        <div>
                            <label class="label">رقم الهاتف</label>
                            <input type="text" name="phone" class="input" placeholder="09xxxxxxxx" required>
                        </div>
                        <div>
                            <label class="label">العمر</label>
                            <input type="number" name="age" class="input" placeholder="العمر" required>
                        </div>
                    </div>

                    <div>
                        <label class="label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="input" placeholder="example@email.com" required>
                    </div>

                    <div>
                        <label class="label">المدينة</label>
                        <input type="text" name="city" class="input" placeholder="المدينة" required>
                    </div>

                    <div>
                        <label class="label">سبب الانضمام</label>
                        <textarea name="reason" rows="2" class="input resize-none" placeholder="لماذا تريد الانضمام؟" required></textarea>
                    </div>
    @if(isset($fields) && $fields->count())
    <hr class="my-6 opacity-30">

    <h3 class="text-lg font-bold mb-3">حقول إضافية</h3>

    @foreach($fields as $field)
    @php
        $type = $field->field_type->value;
    @endphp
        <div class="mb-4">
            <label class="label">
                {{ $field->label }}
                @if($field->is_required)
                    <span class="text-red-400">*</span>
                @endif
            </label>
            @if($type === 'text')
                <input type="text"
                    name="dynamic[{{ $field->id }}]"
                    class="input"
                    placeholder="{{ $field->placeholder }}"
                    @if($field->is_required) required @endif>

            @elseif($type === 'textarea')
                <textarea
                    name="dynamic[{{ $field->id }}]"
                    class="input"
                    placeholder="{{ $field->placeholder }}"
                @if($field->is_required) required @endif></textarea>

            @elseif($type === 'number')
                <input type="number"
                    name="dynamic[{{ $field->id }}]"
                    class="input"
                    placeholder="{{ $field->placeholder }}"
                    @if($field->is_required) required @endif>

            @elseif($type === 'email')
                <input type="email"
                    name="dynamic[{{ $field->id }}]"
                    class="input"
                    placeholder="{{ $field->placeholder }}"
                    @if($field->is_required) required @endif>

            @elseif($type === 'select')
           @php
             $options = json_decode($field->options ?? '[]', true);
           @endphp
           <select name="dynamic[{{ $field->id }}]" class="input"
              @if($field->is_required) required @endif>
             @foreach ($options as $option)
                  <option value="{{ $option }}">{{ $option }}</option>
             @endforeach
           </select>
            @endif
        </div>
    @endforeach
@endif
                    <button type="submit" class="btn w-full py-3 rounded-xl font-bold text-base lg:text-lg tracking-wide flex items-center justify-center gap-2 group mt-2">
                     إرسال الطلب الآن
                    <i data-lucide="rocket" class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1 border-none"></i>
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
