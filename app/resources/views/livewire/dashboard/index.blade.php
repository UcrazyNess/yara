{{-- پنل کاربری --}}
<div class="min-h-screen" dir="rtl">

    {{-- ================= Navbar ================= --}}
    <nav class="glass-navbar sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16
                    flex items-center justify-between gap-4">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-primary text-on-primary
                             flex items-center justify-center shadow-lg shadow-primary/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18M5 7h14M5 7l-2 7a3 3 0 0 0 4 0L5 7zm14 0l-2 7a3 3 0 0 0 4 0l-2-7zM8 21h8"/>
                    </svg>
                </span>
                <span class="font-bold text-sm">یارا</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="hidden sm:inline text-sm text-muted hover:text-primary transition-colors">
                    صفحه اصلی
                </a>
                <x-theme-toggle class="!w-10 !h-10" />
            </div>

        </div>
    </nav>


    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 space-y-8">

        {{-- ================= Welcome ================= --}}
        <section class="relative overflow-hidden rounded-3xl border border-primary/25
                        bg-gradient-to-br from-primary/20 via-primary/8 to-transparent
                        p-6 sm:p-8 animate-rise">

            <div class="absolute inset-0 bg-grid opacity-60"></div>

            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-primary text-on-primary shrink-0
                                flex items-center justify-center text-xl font-black
                                shadow-lg shadow-primary/25">
                        {{ \Illuminate\Support\Str::substr($user->name, 0, 1) }}
                    </div>

                    <div>
                        <h1 class="text-xl sm:text-2xl font-black">
                            سلام، {{ $user->name }} 👋
                        </h1>
                        <p class="text-sm text-muted mt-1">
                            به پنل کاربری یارا خوش آمدید.
                        </p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-2 self-start sm:self-auto
                             text-sm font-medium bg-background/60 backdrop-blur-md
                             border border-border rounded-xl px-4 py-2" dir="ltr">
                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/>
                    </svg>
                    {{ $user->phone }}
                </span>

            </div>
        </section>


        <div class="grid gap-8 lg:grid-cols-[320px_1fr] items-start">

            {{-- ================= User Information ================= --}}
            <section class="lg:sticky lg:top-24 glass rounded-3xl p-5 sm:p-6 animate-rise"
                     style="animation-delay: 100ms">

                <h2 class="text-base font-bold mb-5">اطلاعات حساب کاربری</h2>

                <div class="space-y-3">

                    <div class="rounded-2xl border border-border bg-foreground/[0.03] p-4">
                        <span class="block text-xs text-muted mb-1">نام و نام خانوادگی</span>
                        <strong class="text-sm">{{ $user->name }}</strong>
                    </div>

                    <div class="rounded-2xl border border-border bg-foreground/[0.03] p-4">
                        <span class="block text-xs text-muted mb-1">شماره موبایل</span>
                        <strong class="text-sm tracking-wide" dir="ltr" style="display:block;text-align:right">
                            {{ $user->phone }}
                        </strong>
                    </div>

                    <div class="rounded-2xl border border-border bg-foreground/[0.03] p-4">
                        <span class="block text-xs text-muted mb-1">تاریخ عضویت</span>
                        <strong class="text-sm">{{ $user->created_at?->format('Y/m/d') ?? '---' }}</strong>
                    </div>

                </div>

                <button wire:click='logout()'
                        wire:loading.attr="disabled"
                        class="btn-glass w-full mt-5 text-sm hover:!border-red-400 hover:!text-red-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                    </svg>
                    خروج از حساب
                </button>

            </section>


            {{-- ================= Questions ================= --}}
            <section class="glass rounded-3xl p-5 sm:p-8 min-w-0 animate-rise"
                     style="animation-delay: 180ms">

                <div class="mb-6 pb-5 border-b border-border">
                    <h2 class="text-lg font-bold">مدیریت سؤالات</h2>
                    <p class="text-xs text-muted mt-1">
                        سؤال جدید بپرسید و گفت‌وگو با وکیل را دنبال کنید.
                    </p>
                </div>

                <livewire:dashboard.questions />

            </section>

        </div>

    </main>

</div>
