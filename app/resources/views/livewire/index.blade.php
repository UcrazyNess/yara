{{-- صفحه شخصی و تجاری وکیل --}}
@php
    $name = $profile['name'] ?? 'سامانه حقوقی یارا';
    $hasCertificate = !empty($profile['certificate_picture'] ?? null);
    $ctaUrl = url('/dashboard');
@endphp

<div class="min-h-screen scroll-smooth">

    {{-- ================= Navbar ================= --}}
    <nav class="glass-navbar sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16
                    flex items-center justify-between gap-4">

            <a href="#top" class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 rounded-xl bg-primary text-on-primary shrink-0
                             flex items-center justify-center
                             shadow-lg shadow-primary/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18M5 7h14M5 7l-2 7a3 3 0 0 0 4 0L5 7zm14 0l-2 7a3 3 0 0 0 4 0l-2-7zM8 21h8"/>
                    </svg>
                </span>
                <span class="font-bold text-sm truncate">{{ $name }}</span>
            </a>

            <div class="hidden md:flex items-center gap-7 text-sm text-muted">
                <a href="#about" class="hover:text-primary transition-colors">درباره وکیل</a>
                <a href="#how" class="hover:text-primary transition-colors">نحوه مشاوره</a>
                <a href="#articles" class="hover:text-primary transition-colors">مقالات</a>
            </div>

            <div class="flex items-center gap-3">
                <x-theme-toggle class="!w-10 !h-10" />

                <a href="{{ $ctaUrl }}" class="btn-primary !py-2.5 !px-4 text-xs sm:text-sm">
                    پرسیدن سؤال
                </a>
            </div>

        </div>
    </nav>


    <main id="top">

        {{-- ================= Hero ================= --}}
        <section class="relative">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8
                        pt-12 pb-16 lg:pt-20 lg:pb-24
                        grid lg:grid-cols-[1.15fr_1fr] gap-12 lg:gap-8 items-center">

                {{-- Text --}}
                <div class="text-center lg:text-right animate-rise">

                    <span class="inline-flex items-center gap-2 text-xs font-medium text-primary
                                 bg-primary/10 border border-primary/20
                                 rounded-full px-4 py-1.5">
                        <span class="relative flex w-2 h-2">
                            <span class="absolute inline-flex w-full h-full rounded-full
                                         bg-primary opacity-60 animate-ping"></span>
                            <span class="relative inline-flex w-2 h-2 rounded-full bg-primary"></span>
                        </span>
                        مشاوره حقوقی آنلاین
                    </span>

                    <h1 class="mt-6 text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.35]">
                        مسئله حقوقی‌تان را
                        <span class="text-gradient">با یک وکیل واقعی</span>
                        در میان بگذارید
                    </h1>

                    <p class="mt-5 text-sm sm:text-base text-muted leading-9 max-w-xl mx-auto lg:mx-0">
                        من {{ $name }} هستم. سؤال یا پرونده‌تان را به‌صورت آنلاین مطرح کنید
                        و راهنمایی روشن و قابل اتکا بگیرید؛ بی‌نیاز از وقت‌گرفتن و رفت‌وآمد.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-center
                                justify-center lg:justify-start gap-4">

                        <a href="{{ $ctaUrl }}"
                           class="btn-primary !px-8 !py-4 text-base
                                  shadow-xl shadow-primary/25 w-full sm:w-auto">
                            ارتباط با وکیل و پرسیدن سؤال
                            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>

                    </div>

                    <ul class="mt-8 flex flex-wrap items-center justify-center lg:justify-start
                               gap-x-6 gap-y-3 text-xs text-muted">
                        @foreach (['بدون نیاز به مراجعه حضوری', 'حفظ حریم خصوصی شما', 'پاسخ مستقیم از خود وکیل'] as $item)
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" stroke-width="2.2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12l5 5L20 7"/>
                                </svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>

                </div>


                {{-- Portrait --}}
                <div class="relative mx-auto w-full max-w-sm animate-rise" style="animation-delay: 150ms">

                    <div class="absolute -inset-6 rounded-[2.5rem] bg-primary/20 blur-3xl"></div>

                    <div class="relative aspect-[4/5] rounded-[2rem] overflow-hidden
                                border border-primary/25 bg-surface-light
                                shadow-2xl shadow-primary/15">

                        @if (!empty($profile['profile_picture'] ?? null))
                            <img src="{{ $profile['profile_picture'] }}"
                                 alt="{{ $name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center
                                        text-primary bg-gradient-to-br from-primary/20 to-transparent">
                                <svg class="w-28 h-28" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" stroke-width="1"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/>
                                </svg>
                            </div>
                        @endif

                        <div class="absolute inset-x-0 bottom-0 h-1/3
                                    bg-gradient-to-t from-background/80 to-transparent"></div>
                    </div>

                    {{-- Floating name card --}}
                    <div class="glass absolute -bottom-5 right-4 left-4 sm:right-auto sm:-left-6
                                rounded-2xl px-5 py-3.5 sm:min-w-[220px]">
                        <p class="text-sm font-bold">{{ $name }}</p>
                        <p class="text-xs text-muted mt-0.5">وکیل دادگستری</p>
                    </div>

                    @if ($hasCertificate)
                        <div class="glass absolute -top-4 -right-2 sm:-right-5
                                    rounded-2xl px-4 py-2.5 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12l2 2 4-4M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                            <span class="text-xs font-medium">مدرک وکالت ثبت‌شده</span>
                        </div>
                    @endif

                </div>

            </div>
        </section>


        {{-- ================= About ================= --}}
        <section id="about" class="scroll-mt-20 border-y border-border bg-foreground/[0.02]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20
                        grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

                <div>
                    <p class="text-xs font-bold text-primary mb-3">درباره وکیل</p>
                    <h2 class="text-2xl sm:text-3xl font-bold leading-[1.5]">
                        کنار شما در مسیر حقوقی؛ از اولین سؤال تا نتیجه
                    </h2>
                    <p class="mt-5 text-sm text-muted leading-9">
                        هدف من این است که پیچیدگی‌های قانون را برای شما ساده کنم. هر سؤال
                        با دقت بررسی می‌شود و پاسخ آن به زبان روشن و متناسب با شرایط
                        خود شما داده می‌شود.
                    </p>

                    <div class="mt-8 grid sm:grid-cols-3 gap-4">
                        @foreach ([
                            ['دقت', 'بررسی دقیق هر سؤال'],
                            ['شفافیت', 'پاسخ ساده و قابل فهم'],
                            ['محرمانگی', 'اطلاعات شما نزد وکیل می‌ماند'],
                        ] as [$title, $desc])
                            <div class="rounded-2xl border border-border bg-surface/60 p-4">
                                <p class="text-sm font-bold text-primary">{{ $title }}</p>
                                <p class="text-xs text-muted mt-1.5 leading-6">{{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Certificate --}}
                <div class="glass rounded-3xl p-5 sm:p-6">

                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="14" rx="2"/>
                            <path d="M8 21h8M12 18v3M7 9h10M7 13h6"/>
                        </svg>
                        <h3 class="text-sm font-bold">مدرک وکالت</h3>
                    </div>

                    @if ($hasCertificate)
                        <a href="{{ $profile['certificate_picture'] }}"
                           target="_blank" rel="noopener noreferrer"
                           class="group block rounded-2xl p-3 border border-border
                                  bg-foreground/[0.03] hover:border-primary/40 transition">

                            <div class="overflow-hidden rounded-xl bg-surface-light">
                                <img src="{{ $profile['certificate_picture'] }}"
                                     alt="مدرک وکالت {{ $name }}" loading="lazy"
                                     class="w-full h-56 object-contain
                                            transition-transform duration-500 group-hover:scale-105">
                            </div>

                            <div class="flex items-center justify-between mt-3 px-1">
                                <span class="text-xs text-primary font-medium">مشاهده بزرگ‌تر مدرک</span>
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M7 7h10v10"/>
                                </svg>
                            </div>
                        </a>
                    @else
                        <p class="text-xs text-muted rounded-xl p-6 border border-dashed border-border text-center">
                            مدرکی ثبت نشده است.
                        </p>
                    @endif

                </div>

            </div>
        </section>


        {{-- ================= How it works ================= --}}
        <section id="how" class="scroll-mt-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">

                <div class="text-center max-w-2xl mx-auto">
                    <p class="text-xs font-bold text-primary mb-3">نحوه مشاوره</p>
                    <h2 class="text-2xl sm:text-3xl font-bold leading-[1.5]">
                        در سه قدم ساده به وکیل دسترسی پیدا کنید
                    </h2>
                </div>

                <div class="mt-12 grid md:grid-cols-3 gap-5">
                    @foreach ([
                        ['۱', 'سؤال را مطرح کنید', 'مشکل یا سؤال حقوقی‌تان را در پنل بنویسید.'],
                        ['۲', 'وکیل بررسی می‌کند', 'سؤال شما مستقیم توسط وکیل مطالعه و بررسی می‌شود.'],
                        ['۳', 'پاسخ بگیرید', 'راهنمایی لازم برای قدم بعدی را دریافت کنید.'],
                    ] as $i => [$num, $title, $desc])
                        <div class="glass rounded-3xl p-6 relative overflow-hidden group
                                    transition-all duration-300 hover:-translate-y-1 hover:border-primary/40">
                            <span aria-hidden="true"
                                  class="absolute -top-3 left-3 font-heading font-black text-7xl
                                         text-primary/10 group-hover:text-primary/20 transition-colors">
                                {{ $num }}
                            </span>
                            <div class="relative">
                                <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary
                                            flex items-center justify-center font-bold mb-4">
                                    {{ $num }}
                                </div>
                                <h3 class="font-bold">{{ $title }}</h3>
                                <p class="text-sm text-muted mt-2 leading-8">{{ $desc }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>


        {{-- ================= Articles ================= --}}
        <section id="articles" class="scroll-mt-20 border-t border-border bg-foreground/[0.02]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">

                <div class="max-w-2xl mb-10">
                    <p class="text-xs font-bold text-primary mb-3">مقالات و مطالب</p>
                    <h2 class="text-2xl sm:text-3xl font-bold leading-[1.5]">
                        نکات حقوقی که باید بدانید
                    </h2>
                    <p class="text-sm text-muted mt-3 leading-8">
                        مطالب آموزشی و تجربه‌های حقوقی {{ $name }} برای آگاهی بیشتر شما.
                    </p>
                </div>

                <livewire:posts />

            </div>
        </section>


        {{-- ================= Final CTA ================= --}}
        <section class="px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="max-w-5xl mx-auto relative overflow-hidden rounded-[2rem]
                        border border-primary/25
                        bg-gradient-to-br from-primary/25 via-primary/10 to-transparent
                        px-6 sm:px-12 py-14 text-center">

                <div class="absolute inset-0 bg-grid opacity-60"></div>

                <div class="relative">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-[1.5]">
                        سؤال حقوقی دارید؟ همین الان بپرسید
                    </h2>
                    <p class="mt-4 text-sm sm:text-base text-muted leading-9 max-w-xl mx-auto">
                        سؤال خود را بنویسید تا وکیل بررسی کند و راهنمایی لازم را به شما بدهد.
                    </p>

                    <a href="{{ $ctaUrl }}"
                       class="btn-primary !px-8 !py-4 text-base mt-8
                              shadow-xl shadow-primary/25">
                        ارتباط با وکیل و پرسیدن سؤال
                        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>
                </div>

            </div>
        </section>

    </main>


    {{-- ================= Footer ================= --}}
    <footer class="border-t border-border">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6
                    flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="text-xs text-muted">© {{ $name }} · سامانه حقوقی یارا</p>
            <p class="text-xs text-muted">طراحی و توسعه با Laravel و Livewire</p>
        </div>
    </footer>

</div>
