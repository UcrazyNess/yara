@php
    /*
    |--------------------------------------------------------------------------
    | View-only data — بدون هیچ تغییری در بک‌اند
    |--------------------------------------------------------------------------
    | $authUser / $stats / $activeTab / setTab / logout و Policyها دقیقاً مثل قبل هستند.
    */
    $roleLabel = $authUser->role instanceof \BackedEnum ? $authUser->role->value : $authUser->role;

    $tabs = [
        [
            'key'   => 'users',
            'label' => 'مدیریت کاربران',
            'short' => 'کاربران',
            'desc'  => 'مشاهده، ویرایش و مدیریت دسترسی کاربران سامانه',
            'count' => $stats['users_count'] ?? 0,
            'can'   => $authUser->can('viewAny', \App\Models\User::class),
            'icon'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        ],
        [
            'key'   => 'questions',
            'label' => 'بررسی و پاسخ سوالات',
            'short' => 'سوالات',
            'desc'  => 'سوالات حقوقی کاربران را بررسی کنید و پاسخ دهید',
            'count' => $stats['questions_count'] ?? 0,
            'can'   => $authUser->can('viewAny', \App\Models\Question::class),
            'icon'  => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        ],
        [
            'key'   => 'posts',
            'label' => 'مدیریت پست‌ها',
            'short' => 'پست‌ها',
            'desc'  => 'ایجاد، ویرایش و انتشار مطالب و مقالات',
            'count' => $stats['posts_count'] ?? 0,
            'can'   => $authUser->can('create', \App\Models\Post::class),
            'icon'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        ],
        [
            'key'   => 'profile',
            'label' => 'پروفایل سامانه',
            'short' => 'پروفایل',
            'desc'  => 'اطلاعات معرفی و تماس سامانه را به‌روز نگه دارید',
            'count' => null,
            'can'   => true,
            'icon'  => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        ],
    ];

    $visibleTabs = collect($tabs)->where('can', true)->values();
    $current     = collect($tabs)->firstWhere('key', $activeTab) ?? $tabs[3];
    $statTabs    = $visibleTabs->whereNotNull('count');

    $deniedMessages = [
        'users'     => 'شما دسترسی مدیریت کاربران را ندارید.',
        'questions' => 'شما دسترسی مشاهده و پاسخ به سوالات را ندارید.',
        'posts'     => 'شما دسترسی ایجاد و مدیریت پست‌ها را ندارید.',
        'profile'   => 'شما مجوز ویرایش اطلاعات پروفایل را ندارید.',
    ];

    $hasPicture = !empty($authUser->profile?->profile_picture);
    $initial    = mb_substr(trim($authUser->name ?? ''), 0, 1);
@endphp

<div class="min-h-screen scroll-smooth flex flex-col"
     x-data="{
         activeTab: @entangle('activeTab'),
         menuOpen: false,
         logoutOpen: false,
     }"
     @keydown.escape.window="menuOpen = false; logoutOpen = false">

    {{-- ================= Top Bar ================= --}}
    <header class="glass-navbar sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">

            {{-- Brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0 group" aria-label="سامانه حقوقی یارا">
                <span class="w-10 h-10 rounded-2xl bg-primary text-on-primary shrink-0
                             flex items-center justify-center shadow-lg shadow-primary/30
                             group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18M5 7h14M5 7l-2 7a3 3 0 0 0 4 0L5 7zm14 0l-2 7a3 3 0 0 0 4 0l-2-7zM8 21h8"/>
                    </svg>
                </span>
                <span class="min-w-0 leading-tight">
                    <span class="block font-black text-sm sm:text-base truncate">سامانه حقوقی یارا</span>
                    <span class="block text-[11px] text-muted truncate">پنل کاربری و مدیریت</span>
                </span>
            </a>

            {{-- Actions --}}
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ url('/') }}"
                   title="مشاهده صفحه اصلی"
                   class="hidden sm:inline-flex glass rounded-xl h-10 px-3.5 items-center gap-2 text-xs font-medium
                          text-muted hover:text-primary hover:border-primary/40 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>
                    </svg>
                    <span>صفحه اصلی</span>
                </a>

                <x-theme-toggle class="!w-10 !h-10" />

                {{-- User menu --}}
                <div class="relative" @click.outside="menuOpen = false">
                    <button type="button"
                            @click="menuOpen = !menuOpen"
                            :aria-expanded="menuOpen.toString()"
                            aria-haspopup="true"
                            aria-label="منوی کاربر"
                            class="glass rounded-xl h-10 ps-1.5 pe-2.5 flex items-center gap-2 cursor-pointer
                                   hover:border-primary/40 transition-colors">
                        <span class="w-7 h-7 rounded-lg bg-primary/15 text-primary overflow-hidden
                                     flex items-center justify-center text-xs font-black shrink-0">
                            @if ($hasPicture)
                                <img src="{{ asset('storage/' . $authUser->profile->profile_picture) }}"
                                     alt="{{ $authUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $initial ?: '؟' }}
                            @endif
                        </span>
                        <svg class="w-3.5 h-3.5 text-muted transition-transform duration-200"
                             :class="menuOpen && 'rotate-180'"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <div x-show="menuOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         style="display:none"
                         class="absolute top-12 end-0 w-64 glass rounded-2xl p-2 shadow-2xl z-50">
                        <div class="px-3 py-3 border-b border-border mb-1">
                            <p class="text-sm font-bold truncate">{{ $authUser->name }}</p>
                            <p class="text-[11px] text-muted mt-0.5 truncate">{{ $roleLabel }} · #{{ $authUser->id }}</p>
                        </div>

                        <button type="button"
                                wire:click="setTab('profile')"
                                @click="menuOpen = false"
                                class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-start
                                       text-muted hover:text-primary hover:bg-foreground/[0.04] transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span>پروفایل سامانه</span>
                        </button>

                        <a href="{{ url('/') }}"
                           @click="menuOpen = false"
                           class="sm:hidden flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium
                                  text-muted hover:text-primary hover:bg-foreground/[0.04] transition-colors">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>
                            </svg>
                            <span>مشاهده صفحه اصلی</span>
                        </a>

                        <button type="button"
                                @click="menuOpen = false; logoutOpen = true"
                                class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-medium text-start
                                       text-red-500 hover:bg-red-500/10 transition-colors cursor-pointer mt-0.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                            <span>خروج از حساب</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </header>


    {{-- ================= Body: Sidebar + Content ================= --}}
    <div class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 sm:pt-8 pb-28 lg:pb-10
                lg:grid lg:grid-cols-[16.5rem_minmax(0,1fr)] lg:gap-8">

        {{-- ---------- Sidebar (desktop) ---------- --}}
        <aside class="hidden lg:block">
            <div class="sticky top-24 space-y-4">
                <nav class="glass rounded-3xl p-3" aria-label="بخش‌های پنل">
                    <p class="px-3 pt-2 pb-3 text-[11px] font-bold text-muted tracking-wide">بخش‌های پنل</p>

                    <div class="space-y-1.5" role="tablist" aria-orientation="vertical">
                        @foreach ($visibleTabs as $tab)
                            @php $isActive = $activeTab === $tab['key']; @endphp
                            <button type="button"
                                    role="tab"
                                    wire:click="setTab('{{ $tab['key'] }}')"
                                    aria-selected="{{ $isActive ? 'true' : 'false' }}"
                                    class="w-full group flex items-center gap-3 px-3 py-3 rounded-2xl text-sm font-bold
                                           transition-all cursor-pointer text-start
                                           {{ $isActive
                                               ? 'bg-primary text-on-primary shadow-lg shadow-primary/25'
                                               : 'text-muted hover:text-primary hover:bg-foreground/[0.04]' }}">
                                <span class="w-9 h-9 rounded-xl shrink-0 flex items-center justify-center transition-colors
                                             {{ $isActive ? 'bg-white/20' : 'bg-primary/10 text-primary group-hover:bg-primary/15' }}">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">{!! $tab['icon'] !!}</svg>
                                </span>
                                <span class="flex-1 truncate">{{ $tab['short'] }}</span>
                                @if (!is_null($tab['count']))
                                    <span class="text-[11px] font-black rounded-full px-2 py-0.5
                                                 {{ $isActive ? 'bg-white/20' : 'bg-foreground/[0.06] text-muted' }}">
                                        {{ $tab['count'] }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </nav>

                <button type="button"
                        @click="logoutOpen = true"
                        class="w-full rounded-2xl px-4 py-3 text-xs font-bold cursor-pointer
                               border border-red-500/30 bg-red-500/10 text-red-500
                               hover:bg-red-500 hover:text-white transition-colors
                               flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>خروج از حساب</span>
                </button>
            </div>
        </aside>


        {{-- ---------- Main content ---------- --}}
        <main class="min-w-0 space-y-5 sm:space-y-6">

            {{-- Welcome hero --}}
            <section class="relative overflow-hidden glass rounded-3xl p-4 sm:p-7 animate-rise">
                <div class="absolute -top-24 -left-16 w-72 h-72 rounded-full bg-primary/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-28 -right-10 w-64 h-64 rounded-full bg-primary/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

                <div class="relative flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5">

                    <div class="w-14 h-14 sm:w-20 sm:h-20 rounded-2xl sm:rounded-3xl shrink-0 overflow-hidden
                                bg-primary/15 border border-primary/25 text-primary
                                flex items-center justify-center shadow-lg shadow-primary/10">
                        @if ($hasPicture)
                            <img src="{{ asset('storage/' . $authUser->profile->profile_picture) }}"
                                 alt="{{ $authUser->name }}" loading="lazy"
                                 class="w-full h-full object-cover">
                        @else
                            <svg class="w-8 h-8 sm:w-9 sm:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-muted">خوش آمدید 👋</p>
                        <h2 class="text-lg sm:text-2xl font-black mt-0.5 truncate">{{ $authUser->name }}</h2>

                        <div class="mt-2.5 sm:mt-3 flex flex-wrap items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs">
                            <span class="inline-flex items-center font-bold text-primary bg-primary/10
                                         border border-primary/20 rounded-full px-2.5 sm:px-3 py-0.5 sm:py-1">
                                {{ $roleLabel }}
                            </span>
                            <span class="inline-flex items-center text-muted bg-foreground/[0.04]
                                         border border-border rounded-full px-2.5 sm:px-3 py-0.5 sm:py-1">
                                شناسه: #{{ $authUser->id }}
                            </span>
                            <span dir="ltr" class="inline-flex items-center gap-1.5 text-muted bg-foreground/[0.04]
                                                   border border-border rounded-full px-2.5 sm:px-3 py-0.5 sm:py-1">
                                <svg class="w-3.5 h-3.5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <span>{{ $authUser->phone ?? '-' }}</span>
                            </span>
                        </div>

                        <p class="mt-2.5 sm:mt-3 text-xs sm:text-sm text-muted leading-relaxed">
                            @if ($authUser->profile)
                                <span>پروفایل سامانه:</span>
                                <strong class="text-foreground font-semibold">{{ $authUser->profile->name ?? '-' }}</strong>
                                @if (!empty($authUser->profile->phone))
                                    <span dir="ltr" class="inline-block">({{ $authUser->profile->phone }})</span>
                                @endif
                            @else
                                <span>پروفایل سامانه هنوز ثبت نشده است.</span>
                                <button type="button" wire:click="setTab('profile')"
                                        class="text-primary font-bold hover:underline cursor-pointer">
                                    همین حالا تکمیل کنید
                                </button>
                            @endif
                        </p>
                    </div>
                </div>
            </section>

            {{-- Stat cards (clickable shortcuts) --}}
            @if ($statTabs->isNotEmpty())
                <section class="grid grid-cols-3 gap-2.5 sm:gap-4" aria-label="آمار کلی">
                    @foreach ($statTabs as $tab)
                        <button type="button"
                                wire:click="setTab('{{ $tab['key'] }}')"
                                class="glass group rounded-2xl sm:rounded-3xl p-3 sm:p-5 text-start cursor-pointer
                                       hover:border-primary/40 hover:-translate-y-0.5 transition-all animate-rise min-w-0">
                            <span class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl bg-primary/10 text-primary
                                         flex items-center justify-center mb-2.5 sm:mb-4
                                         group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <svg class="w-[18px] h-[18px] sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">{!! $tab['icon'] !!}</svg>
                            </span>
                            <p class="text-lg sm:text-3xl font-black leading-none truncate">{{ $tab['count'] }}</p>
                            <p class="text-[11px] sm:text-sm text-muted mt-1.5 sm:mt-2 flex items-center justify-between gap-1">
                                <span class="truncate">{{ $tab['short'] }}</span>
                                <svg class="w-3.5 h-3.5 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity rtl:rotate-180 hidden sm:block"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </p>
                        </button>
                    @endforeach
                </section>
            @endif

            {{-- Active module --}}
            <section class="glass rounded-3xl overflow-hidden relative" role="tabpanel">

                {{-- Panel header --}}
                <div class="flex items-center gap-3 sm:gap-3.5 px-4 sm:px-8 py-4 sm:py-5 border-b border-border">
                    <span class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-primary/10 text-primary shrink-0 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">{!! $current['icon'] !!}</svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="font-black text-sm sm:text-lg truncate">{{ $current['label'] }}</h3>
                        <p class="text-[11px] sm:text-xs text-muted mt-0.5 line-clamp-2">{{ $current['desc'] }}</p>
                    </div>

                    <span wire:loading wire:target="setTab"
                          class="text-[11px] text-primary inline-flex items-center gap-1.5 shrink-0">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-80" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                        </svg>
                        <span class="hidden sm:inline">در حال بارگذاری…</span>
                    </span>
                </div>

                {{-- Panel body --}}
                <div class="p-4 sm:p-6 lg:p-8 min-h-[360px] sm:min-h-[420px] transition-opacity"
                     wire:loading.class="opacity-50"
                     wire:target="setTab">

                    @if ($activeTab === 'profile')
                        @if ($authUser->profile)
                            @can('update', $authUser->profile)
                                <livewire:dashboard.admin.profile :profile="$authUser->profile" wire:key="admin-profile-tab" />
                            @else
                                <div class="rounded-2xl border border-red-500/25 bg-red-500/10 p-6 sm:p-8 text-center text-xs sm:text-sm text-red-500 flex flex-col items-center gap-3">
                                    <svg class="w-8 h-8 sm:w-9 sm:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                    <p>{{ $deniedMessages['profile'] }}</p>
                                </div>
                            @endcan
                        @else
                            <livewire:dashboard.admin.profile wire:key="admin-profile-new-tab" />
                        @endif

                    @elseif ($activeTab === 'questions')
                        @can('viewAny', \App\Models\Question::class)
                            <livewire:dashboard.admin.questions-review wire:key="admin-questions-tab" />
                        @else
                            <div class="rounded-2xl border border-red-500/25 bg-red-500/10 p-6 sm:p-8 text-center text-xs sm:text-sm text-red-500 flex flex-col items-center gap-3">
                                <svg class="w-8 h-8 sm:w-9 sm:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <p>{{ $deniedMessages['questions'] }}</p>
                            </div>
                        @endcan

                    @elseif ($activeTab === 'users')
                        @can('viewAny', \App\Models\User::class)
                            <livewire:dashboard.admin.users-manager wire:key="admin-users-tab" />
                        @else
                            <div class="rounded-2xl border border-red-500/25 bg-red-500/10 p-6 sm:p-8 text-center text-xs sm:text-sm text-red-500 flex flex-col items-center gap-3">
                                <svg class="w-8 h-8 sm:w-9 sm:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <p>{{ $deniedMessages['users'] }}</p>
                            </div>
                        @endcan

                    @elseif ($activeTab === 'posts')
                        @can('create', \App\Models\Post::class)
                            <livewire:dashboard.admin.posts-manager :key="'admin-posts-tab-' . $activeTab" />
                        @else
                            <div class="rounded-2xl border border-red-500/25 bg-red-500/10 p-6 sm:p-8 text-center text-xs sm:text-sm text-red-500 flex flex-col items-center gap-3">
                                <svg class="w-8 h-8 sm:w-9 sm:h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <p>{{ $deniedMessages['posts'] }}</p>
                            </div>
                        @endcan
                    @endif
                </div>
            </section>

            {{-- Footer --}}
            <footer class="pt-2 pb-2 flex flex-col sm:flex-row items-center justify-between gap-1.5 text-center">
                <p class="text-xs text-muted">© {{ $authUser->profile?->name ?? 'سامانه حقوقی یارا' }} · پنل مدیریت</p>
                <p class="text-xs text-muted">طراحی و توسعه با Laravel و Livewire</p>
            </footer>
        </main>
    </div>


    {{-- ================= Bottom Navigation (mobile / tablet) ================= --}}
    <nav class="glass-navbar fixed bottom-0 inset-x-0 z-40 lg:hidden border-t border-border
                pb-[env(safe-area-inset-bottom)]"
         aria-label="ناوبری اصلی">
        <div class="max-w-xl mx-auto grid gap-1 px-2 py-1.5"
             style="grid-template-columns: repeat({{ max($visibleTabs->count(), 1) }}, minmax(0, 1fr));"
             role="tablist">
            @foreach ($visibleTabs as $tab)
                @php $isActive = $activeTab === $tab['key']; @endphp
                <button type="button"
                        role="tab"
                        wire:click="setTab('{{ $tab['key'] }}')"
                        aria-selected="{{ $isActive ? 'true' : 'false' }}"
                        class="relative flex flex-col items-center justify-center gap-1 py-2 rounded-2xl
                               text-[11px] font-bold transition-all cursor-pointer min-w-0
                               {{ $isActive ? 'text-primary bg-primary/10' : 'text-muted active:bg-foreground/[0.04]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="{{ $isActive ? '2.2' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">{!! $tab['icon'] !!}</svg>
                    <span class="truncate max-w-full px-1">{{ $tab['short'] }}</span>
                    @if ($isActive)
                        <span class="absolute top-0 w-8 h-0.5 rounded-full bg-primary"></span>
                    @endif
                </button>
            @endforeach
        </div>
    </nav>


    {{-- ================= Logout confirm modal ================= --}}
    <div x-show="logoutOpen"
         style="display:none"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 pb-[calc(1rem+env(safe-area-inset-bottom))] sm:pb-4"
         role="dialog" aria-modal="true" aria-labelledby="logout-title">

        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="logoutOpen = false"></div>

        <div x-show="logoutOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
             class="relative glass rounded-3xl p-6 w-full max-w-sm text-center shadow-2xl z-10">

            <span class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-red-500/10 border border-red-500/25 text-red-500
                         flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </span>

            <h4 id="logout-title" class="font-black text-base">خروج از حساب کاربری</h4>
            <p class="text-xs sm:text-sm text-muted mt-2 leading-relaxed">
                آیا مطمئن هستید که می‌خواهید از پنل مدیریت خارج شوید؟
            </p>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button"
                        @click="logoutOpen = false"
                        class="glass rounded-xl py-3 text-xs sm:text-sm font-bold text-muted
                               hover:text-primary hover:border-primary/40 transition-colors cursor-pointer">
                    انصراف
                </button>

                <button type="button"
                        wire:click="logout"
                        class="rounded-xl py-3 text-xs sm:text-sm font-bold
                               bg-red-500 text-white hover:bg-red-600 transition-colors cursor-pointer">
                    خروج
                </button>
            </div>
        </div>
    </div>

</div>
