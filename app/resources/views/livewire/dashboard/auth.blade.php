
<div class="auth-container" dir="rtl">

    <div class="auth-header">
        <h1>یارا</h1>
        <p>
            @if($mode === 'login')
                به حساب کاربری خود وارد شوید
            @else
                حساب کاربری جدید ایجاد کنید
            @endif
        </p>
    </div>

    <div class="auth-tabs">
        <button
            type="button"
            wire:click="setMode('login')"
            @class(['active' => $mode === 'login'])
        >
            ورود
        </button>

        <button
            type="button"
            wire:click="setMode('register')"
            @class(['active' => $mode === 'register'])
        >
            ثبت‌نام
        </button>
    </div>

    @if ($mode === 'register')

    <form wire:submit="register" wire:key="register-form">

        <div class="form-group">
            <label for="register-name">نام و نام خانوادگی</label>

            <input
                id="register-name"
                type="text"
                wire:model="name"
                autocomplete="name"
                placeholder="نام خود را وارد کنید"
            >

            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="register-phone">شماره موبایل</label>

            <input
                id="register-phone"
                type="tel"
                wire:model="phone"
                autocomplete="tel"
                placeholder="09123456789"
            >

            @error('phone')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="register-password">رمز عبور</label>

            <input
                id="register-password"
                type="password"
                wire:model="password"
                autocomplete="new-password"
                placeholder="حداقل ۸ کاراکتر"
            >
        </div>

        <div class="form-group">
            <label for="register-password-confirmation">
                تکرار رمز عبور
            </label>

            <input
                id="register-password-confirmation"
                type="password"
                wire:model="password_confirmation"
                autocomplete="new-password"
            >
        </div>

        <button type="submit" wire:loading.attr="disabled">
            ثبت‌نام
        </button>

    </form>

    @else

        <form wire:submit="login">

            <div class="form-group">
                <label>شماره موبایل</label>

                <input
                    type="tel"
                    wire:model="phone"
                    placeholder="09123456789"
                >

                @error('phone')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>رمز عبور</label>

                <input
                    type="password"
                    wire:model="password"
                    placeholder="رمز عبور خود را وارد کنید"
                >

                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove>ورود به حساب</span>
                <span wire:loading>در حال ورود...</span>
            </button>

        </form>

    @endif

</div>
