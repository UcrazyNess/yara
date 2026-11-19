<div>
    <h2>پنل کاربری و مدیریت</h2>
    <button wire:click='logout()' >
        خروج از حساب
    </button>
    {{-- اطلاعات کاربر اصلی (لاگین‌شده) --}}
    <div style="border: 1px solid #000; padding: 10px; margin-bottom: 14px;">
        <strong>اطلاعات کاربر جاری:</strong><br>
        ID: {{ $authUser->id }}<br>
        نام: {{ $authUser->name }}<br>
        شماره: {{ $authUser->phone }}<br>
        نقش: {{ $authUser->role instanceof \BackedEnum ? $authUser->role->value : $authUser->role }}<br>
        پروفایل:
        @if ($authUser->profile)
            {{ $authUser->profile->name ?? '-' }} ({{ $authUser->profile->phone ?? '-' }})
        @else
            ثبت نشده
        @endif
    </div>
        <livewire:dashboard.admin.profile />
        <livewire:dashboard.admin.questions-review />
        <livewire:dashboard.admin.users-manager />
        <livewire:dashboard.admin.posts-manager />

</div>
