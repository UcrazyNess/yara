
<div>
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
