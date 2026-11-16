
<div class="user-dashboard" dir="rtl">

    {{-- Welcome --}}
    <section class="dashboard-welcome">
        <div>
            <h1>سلام، {{ $user->name }} 👋</h1>
            <p>به پنل کاربری یارا خوش آمدید.</p>
        </div>

        <span>{{ $user->phone }}</span>
    </section>

    {{-- User Information --}}
    <section class="dashboard-section">

        <div class="section-header">
            <h2>اطلاعات حساب کاربری</h2>
        </div>

        <div class="user-info">

            <div>
                <span>نام و نام خانوادگی</span>
                <strong>{{ $user->name }}</strong>
            </div>

            <div>
                <span>شماره موبایل</span>
                <strong>{{ $user->phone }}</strong>
            </div>

            <div>
                <span>تاریخ عضویت</span>
                <strong>
                    {{ $user->created_at?->format('Y/m/d') }}
                </strong>
            </div>

        </div>

        <button wire:click='logout()'>
            خروج
        </button>


        <section>
        <h2>مدیریت سوالات</h2>

        <livewire:dashboard.questions />
    </section>
</div>
