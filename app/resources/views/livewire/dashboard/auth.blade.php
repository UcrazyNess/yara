{{-- ورود و ثبت‌نام --}}
<div class="min-h-screen flex flex-col" dir="rtl">

    {{-- Top bar --}}
    <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}"
           class="inline-flex items-center gap-2 text-sm text-muted hover:text-primary transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
            بازگشت به صفحه اصلی
        </a>

        <x-theme-toggle class="!w-10 !h-10" />
    </div>


    <div class="flex-1 flex items-center justify-center px-4 py-8">

        <div class="auth-container w-full max-w-md animate-rise">

            {{-- Header --}}
            <div class="auth-header text-center mb-8">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-primary text-on-primary
                            flex items-center justify-center
                            shadow-xl shadow-primary/30 mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18M5 7h14M5 7l-2 7a3 3 0 0 0 4 0L5 7zm14 0l-2 7a3 3 0 0 0 4 0l-2-7zM8 21h8"/>
                    </svg>
                </div>

                <h1 class="text-3xl font-black text-gradient">یارا</h1>

                <p class="text-sm text-muted mt-2">
                    @if ($mode === 'login')
                        به حساب کاربری خود وارد شوید
                    @else
                        حساب کاربری جدید ایجاد کنید
                    @endif
                </p>

            </div>


            <div class="glass rounded-3xl p-5 sm:p-8">

                {{-- Tabs --}}
                <div class="auth-tabs grid grid-cols-2 gap-1.5 p-1.5 mb-7
                            rounded-2xl bg-foreground/[0.05] border border-border">

                    <button
                        type="button"
                        wire:click="setMode('login')"
                        @class([
                            'active' => $mode === 'login',
                            'rounded-xl py-2.5 text-sm font-bold transition-all duration-200',
                            'bg-surface text-primary shadow-md' => $mode === 'login',
                            'text-muted hover:text-foreground' => $mode !== 'login',
                        ])
                    >
                        ورود
                    </button>

                    <button
                        type="button"
                        wire:click="setMode('register')"
                        @class([
                            'active' => $mode === 'register',
                            'rounded-xl py-2.5 text-sm font-bold transition-all duration-200',
                            'bg-surface text-primary shadow-md' => $mode === 'register',
                            'text-muted hover:text-foreground' => $mode !== 'register',
                        ])
                    >
                        ثبت‌نام
                    </button>
                </div>


                @if ($mode === 'register')

                    {{-- ================= Register ================= --}}
                    <form wire:submit="register" wire:key="register-form" class="space-y-5">

                        <div class="form-group">
                            <label for="register-name" class="block text-sm font-bold mb-2">
                                نام و نام خانوادگی
                            </label>

                            <input
                                id="register-name"
                                type="text"
                                wire:model="name"
                                autocomplete="name"
                                placeholder="نام خود را وارد کنید"
                                class="glass-input"
                            >

                            @error('name')
                                <span class="error block text-red-500 text-xs mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="register-phone" class="block text-sm font-bold mb-2">
                                شماره موبایل
                            </label>

                            <input
                                id="register-phone"
                                type="tel"
                                inputmode="tel"
                                dir="ltr"
                                wire:model="phone"
                                autocomplete="tel"
                                placeholder="09123456789"
                                class="glass-input text-left"
                            >

                            @error('phone')
                                <span class="error block text-red-500 text-xs mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group" x-data="{ show: false }">
                            <label for="register-password" class="block text-sm font-bold mb-2">
                                رمز عبور
                            </label>

                            <div class="relative">
                                <input
                                    id="register-password"
                                    x-bind:type="show ? 'text' : 'password'"
                                    type="password"
                                    wire:model="password"
                                    autocomplete="new-password"
                                    placeholder="حداقل ۸ کاراکتر"
                                    class="glass-input pl-12"
                                >

                                <button type="button" x-on:click="show = !show"
                                        x-bind:aria-label="show ? 'مخفی کردن رمز' : 'نمایش رمز'"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg
                                               flex items-center justify-center text-muted
                                               hover:text-primary transition-colors">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.7"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.7"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.6A17 17 0 0 0 2 12s3.6 7 10 7a9.6 9.6 0 0 0 4.2-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    </svg>
                                </button>
                            </div>

                            @error('password')
                                <span class="error block text-red-500 text-xs mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group" x-data="{ show: false }">
                            <label for="register-password-confirmation" class="block text-sm font-bold mb-2">
                                تکرار رمز عبور
                            </label>

                            <div class="relative">
                                <input
                                    id="register-password-confirmation"
                                    x-bind:type="show ? 'text' : 'password'"
                                    type="password"
                                    wire:model="password_confirmation"
                                    autocomplete="new-password"
                                    placeholder="رمز عبور را دوباره وارد کنید"
                                    class="glass-input pl-12"
                                >

                                <button type="button" x-on:click="show = !show"
                                        x-bind:aria-label="show ? 'مخفی کردن رمز' : 'نمایش رمز'"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg
                                               flex items-center justify-center text-muted
                                               hover:text-primary transition-colors">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.7"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.7"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.6A17 17 0 0 0 2 12s3.6 7 10 7a9.6 9.6 0 0 0 4.2-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full !py-3.5 text-base">
                            <span wire:loading.remove wire:target="register">ثبت‌نام</span>
                            <span wire:loading wire:target="register">در حال ثبت‌نام...</span>
                        </button>

                    </form>

                @else

                    {{-- ================= Login ================= --}}
                    <form wire:submit="login" class="space-y-5">

                        <div class="form-group">
                            <label for="login-phone" class="block text-sm font-bold mb-2">
                                شماره موبایل
                            </label>

                            <input
                                id="login-phone"
                                type="tel"
                                inputmode="tel"
                                dir="ltr"
                                wire:model="phone"
                                autocomplete="tel"
                                placeholder="09123456789"
                                class="glass-input text-left"
                            >

                            @error('phone')
                                <span class="error block text-red-500 text-xs mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group" x-data="{ show: false }">
                            <label for="login-password" class="block text-sm font-bold mb-2">
                                رمز عبور
                            </label>

                            <div class="relative">
                                <input
                                    id="login-password"
                                    x-bind:type="show ? 'text' : 'password'"
                                    type="password"
                                    wire:model="password"
                                    autocomplete="current-password"
                                    placeholder="رمز عبور خود را وارد کنید"
                                    class="glass-input pl-12"
                                >

                                <button type="button" x-on:click="show = !show"
                                        x-bind:aria-label="show ? 'مخفی کردن رمز' : 'نمایش رمز'"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg
                                               flex items-center justify-center text-muted
                                               hover:text-primary transition-colors">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.7"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" stroke-width="1.7"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.6A17 17 0 0 0 2 12s3.6 7 10 7a9.6 9.6 0 0 0 4.2-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    </svg>
                                </button>
                            </div>

                            @error('password')
                                <span class="error block text-red-500 text-xs mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full !py-3.5 text-base">
                            <span wire:loading.remove wire:target="login">ورود به حساب</span>
                            <span wire:loading wire:target="login">در حال ورود...</span>
                        </button>

                    </form>

                @endif

            </div>

            <p class="text-center text-xs text-muted mt-6">
                @if ($mode === 'login')
                    حساب کاربری ندارید؟
                    <button type="button" wire:click="setMode('register')" class="text-primary font-bold hover:underline">
                        ثبت‌نام کنید
                    </button>
                @else
                    قبلاً ثبت‌نام کرده‌اید؟
                    <button type="button" wire:click="setMode('login')" class="text-primary font-bold hover:underline">
                        وارد شوید
                    </button>
                @endif
            </p>

        </div>

    </div>

</div>
