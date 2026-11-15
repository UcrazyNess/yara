
<div>
    {{-- Dashboard Statistics --}}

    <section>
        <h2>آمار داشبورد</h2>

        <p>کل پست‌ها: {{ $stats['total_posts'] }}</p>

        <p>پست‌های منتشرشده: {{ $stats['published_posts'] }}</p>

        <p>پیش‌نویس‌ها: {{ $stats['draft_posts'] }}</p>

        <p>آماده انتشار: {{ $stats['ready_posts'] }}</p>
    </section>


    {{-- Lawyer Profile --}}

    <section>
        <h2>پروفایل وکیل</h2>

        @if ($profile)
            <h3>{{ $profile['name'] }}</h3>

            <p>شماره تماس: {{ $profile['phone'] }}</p>

            <p>
                کاربر:
                {{ $profile['user']['name'] ?? 'نامشخص' }}
            </p>

            @if ($profile['profile_picture'])
                <img
                    src="{{ $profile['profile_picture'] }}"
                    alt="{{ $profile['name'] }}"
                    width="120"
                >
            @endif

            @if ($profile['certificate_picture'])
                <img
                    src="{{ $profile['certificate_picture'] }}"
                    alt="گواهینامه وکیل"
                    width="120"
                >
            @endif
        @else
            <p>اطلاعات پروفایل ثبت نشده است.</p>
        @endif
    </section>

{{-- Recent Posts Component --}}
    <section>
        <h2>مدیریت پست‌ها</h2>

        <livewire:dashboard.posts />
    </section>
</div>
