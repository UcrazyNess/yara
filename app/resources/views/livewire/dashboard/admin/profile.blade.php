<div class="space-y-5 sm:space-y-6">

    {{-- ================= Header ================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div>
            <h2 class="text-lg sm:text-xl font-black">پروفایل و اطلاعات وکیل</h2>
            <p class="text-xs sm:text-sm text-muted mt-1 leading-relaxed">
                به‌روزرسانی اطلاعات تماس، تصویر و مدرک وکالت سامانه
            </p>
        </div>
    </div>


    {{-- ================= Flash Message ================= --}}
    @if (session()->has('message'))
        <div role="status"
             class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3
                    text-xs sm:text-sm font-medium text-emerald-500 flex items-center gap-2.5">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12l5 5L20 7"/>
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif


    {{-- ================= Form Card ================= --}}
    <form wire:submit.prevent="update" class="glass rounded-3xl p-4 sm:p-7 space-y-6">

        {{-- Basic Info --}}
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1.5">نام وکیل / عنوان پروفایل</label>
                <input type="text"
                       wire:model="name"
                       placeholder="نام و نام خانوادگی"
                       class="w-full rounded-xl border border-border bg-surface/70 px-3.5 py-2.5 text-sm
                              placeholder:text-muted focus:outline-none focus:border-primary/60 transition-colors">
                @error('name')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold mb-1.5">تلفن تماس</label>
                <input type="text"
                       dir="ltr"
                       wire:model="phone"
                       placeholder="09123456789"
                       class="w-full rounded-xl border border-border bg-surface/70 px-3.5 py-2.5 text-sm text-start
                              placeholder:text-muted focus:outline-none focus:border-primary/60 transition-colors">
                @error('phone')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>


        {{-- Media Uploads --}}
        <div class="grid md:grid-cols-2 gap-4 sm:gap-6 pt-1">

            {{-- Profile Picture --}}
            <div class="rounded-2xl border border-border bg-surface/50 p-4 sm:p-5 space-y-4 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <label class="text-xs sm:text-sm font-bold">تصویر پروفایل</label>
                    <span wire:loading wire:target="profile_picture"
                          class="text-[11px] font-bold text-primary inline-flex items-center gap-1 shrink-0">
                        <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-80" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                        </svg>
                        <span>در حال بارگذاری…</span>
                    </span>
                </div>

                @php
                    $newProfileIsImage = isset($profile_picture)
                        && is_object($profile_picture)
                        && method_exists($profile_picture, 'temporaryUrl')
                        && str_starts_with((string) $profile_picture->getMimeType(), 'image/');
                @endphp

                @if ($newProfileIsImage)
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img src="{{ $profile_picture->temporaryUrl() }}"
                             alt="پیش‌نمایش تصویر جدید"
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-primary/40 bg-surface-light shrink-0">
                        <div class="text-xs text-muted space-y-1 min-w-0 flex-1">
                            <p class="font-bold text-primary">تصویر جدید انتخاب‌شده</p>
                            <p class="text-[11px] truncate opacity-75">پس از ذخیره اعمال می‌شود</p>
                        </div>
                    </div>
                @elseif (!empty($profile?->profile_picture))
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img src="{{ asset('storage/' . $profile->profile_picture) }}"
                             alt="تصویر فعلی"
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-border bg-surface-light shrink-0">
                        <div class="text-xs text-muted space-y-1 min-w-0 flex-1">
                            <p class="font-bold text-foreground">تصویر فعلی</p>
                            <p dir="ltr" class="text-[11px] truncate opacity-75 text-start">{{ $profile->profile_picture }}</p>
                        </div>
                    </div>
                @endif

                <div class="min-w-0">
                    <input type="file"
                           accept="image/*"
                           wire:model="profile_picture"
                           class="block w-full text-xs text-muted
                                  file:me-3 file:py-2 file:px-3.5 file:rounded-xl file:border file:border-primary/25
                                  file:text-xs file:font-bold file:bg-primary/10 file:text-primary
                                  hover:file:bg-primary hover:file:text-on-primary file:transition-colors file:cursor-pointer">
                    @error('profile_picture')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Certificate Picture --}}
            <div class="rounded-2xl border border-border bg-surface/50 p-4 sm:p-5 space-y-4 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <label class="text-xs sm:text-sm font-bold">تصویر مدرک وکالت</label>
                    <span wire:loading wire:target="certificate_picture"
                          class="text-[11px] font-bold text-primary inline-flex items-center gap-1 shrink-0">
                        <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-80" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                        </svg>
                        <span>در حال بارگذاری…</span>
                    </span>
                </div>

                @php
                    $newCertIsImage = isset($certificate_picture)
                        && is_object($certificate_picture)
                        && method_exists($certificate_picture, 'temporaryUrl')
                        && str_starts_with((string) $certificate_picture->getMimeType(), 'image/');
                @endphp

                @if ($newCertIsImage)
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img src="{{ $certificate_picture->temporaryUrl() }}"
                             alt="پیش‌نمایش مدرک جدید"
                             class="w-24 h-16 sm:w-28 sm:h-20 rounded-2xl object-contain border border-primary/40 bg-surface-light p-1 shrink-0">
                        <div class="text-xs text-muted space-y-1 min-w-0 flex-1">
                            <p class="font-bold text-primary">مدرک جدید انتخاب‌شده</p>
                            <p class="text-[11px] truncate opacity-75">پس از ذخیره اعمال می‌شود</p>
                        </div>
                    </div>
                @elseif (!empty($profile?->certificate_picture))
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img src="{{ asset('storage/' . $profile->certificate_picture) }}"
                             alt="مدرک فعلی"
                             class="w-24 h-16 sm:w-28 sm:h-20 rounded-2xl object-contain border border-border bg-surface-light p-1 shrink-0">
                        <div class="text-xs text-muted space-y-1 min-w-0 flex-1">
                            <p class="font-bold text-foreground">مدرک فعلی</p>
                            <p dir="ltr" class="text-[11px] truncate opacity-75 text-start">{{ $profile->certificate_picture }}</p>
                        </div>
                    </div>
                @endif

                <div class="min-w-0">
                    <input type="file"
                           accept="image/*"
                           wire:model="certificate_picture"
                           class="block w-full text-xs text-muted
                                  file:me-3 file:py-2 file:px-3.5 file:rounded-xl file:border file:border-primary/25
                                  file:text-xs file:font-bold file:bg-primary/10 file:text-primary
                                  hover:file:bg-primary hover:file:text-on-primary file:transition-colors file:cursor-pointer">
                    @error('certificate_picture')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

        </div>


        {{-- Submit Button --}}
        <div class="pt-4 border-t border-border flex items-center justify-end">
            <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="update"
                    class="btn-primary !py-2.5 !px-6 text-xs sm:text-sm w-full sm:w-auto justify-center
                           cursor-pointer inline-flex items-center gap-2 disabled:opacity-60">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                </svg>
                <span wire:loading.remove wire:target="update">ذخیره تغییرات</span>
                <span wire:loading wire:target="update">در حال ذخیره…</span>
            </button>
        </div>

    </form>

</div>
