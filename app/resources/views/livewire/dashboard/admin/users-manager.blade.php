<div class="space-y-5 sm:space-y-6">

    {{-- ================= Header & Actions ================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div>
            <h2 class="text-lg sm:text-xl font-black">مدیریت کاربران</h2>
            <p class="text-xs sm:text-sm text-muted mt-1 leading-relaxed">
                جستجو، ایجاد حساب کاربری، ویرایش اطلاعات و مدیریت نقش‌ها
            </p>
        </div>

        @can('create', \App\Models\User::class)
            <button type="button"
                    wire:click="create"
                    class="btn-primary !py-2.5 !px-4 text-xs sm:text-sm w-full sm:w-auto justify-center
                           cursor-pointer inline-flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <span>افزودن کاربر جدید</span>
            </button>
        @endcan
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


    {{-- ================= Search Bar ================= --}}
    <div class="glass rounded-2xl p-3 sm:p-4">
        <div class="relative w-full sm:max-w-md">
            <svg class="w-4 h-4 text-muted absolute start-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="جستجو بر اساس نام یا شماره تلفن..."
                   aria-label="جستجو بر اساس نام یا شماره تلفن"
                   class="w-full rounded-xl border border-border bg-surface/70 ps-10 pe-4 py-2.5 text-sm
                          placeholder:text-muted focus:outline-none focus:border-primary/60 transition-colors">

            <span wire:loading wire:target="search"
                  class="absolute end-3 top-1/2 -translate-y-1/2 text-primary">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-80" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                </svg>
            </span>
        </div>
    </div>


    {{-- ================= Create / Edit Form Card ================= --}}
    @if ($showForm)
        <div class="glass rounded-3xl p-4 sm:p-6 border border-primary/25 space-y-5 animate-rise">
            <div class="flex items-center justify-between gap-3 border-b border-border pb-3.5">
                <h3 class="text-base sm:text-lg font-black">
                    {{ $editingUserId ? 'ویرایش کاربر' : 'ایجاد کاربر جدید' }}
                </h3>
                <button type="button"
                        wire:click="cancelForm"
                        aria-label="بستن فرم"
                        class="w-8 h-8 rounded-xl border border-border bg-surface/60 text-muted
                               hover:text-primary hover:border-primary/40 flex items-center justify-center
                               transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="save" class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">نام</label>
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
                        <label class="block text-xs font-bold mb-1.5">شماره تلفن</label>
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

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1.5">
                            رمز عبور
                            @if ($editingUserId)
                                <span class="text-[11px] font-normal text-muted">(در صورت عدم تغییر خالی بگذارید)</span>
                            @endif
                        </label>
                        <input type="password"
                               dir="ltr"
                               wire:model="password"
                               placeholder="••••••••"
                               class="w-full rounded-xl border border-border bg-surface/70 px-3.5 py-2.5 text-sm text-start
                                      placeholder:text-muted focus:outline-none focus:border-primary/60 transition-colors">
                        @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (auth()->user()->isSuperAdmin())
                        <div>
                            <label class="block text-xs font-bold mb-1.5">نقش</label>
                            <select wire:model="role"
                                    class="w-full rounded-xl border border-border bg-surface/70 px-3.5 py-2.5 text-sm
                                           focus:outline-none focus:border-primary/60 transition-colors">
                                @foreach ($roles as $roleCase)
                                    <option value="{{ $roleCase->value }}">{{ $roleCase->name }}</option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </div>

                <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center gap-2.5 sm:gap-3">
                    <button type="button"
                            wire:click="cancelForm"
                            class="glass rounded-xl px-5 py-2.5 text-xs sm:text-sm font-bold text-muted
                                   hover:text-primary hover:border-primary/40 transition-colors cursor-pointer">
                        انصراف
                    </button>

                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="btn-primary !py-2.5 !px-6 text-xs sm:text-sm justify-center cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="save">ذخیره</span>
                        <span wire:loading wire:target="save">در حال ذخیره…</span>
                    </button>
                </div>
            </form>
        </div>
    @endif


    {{-- ================= Users List: Mobile Cards (< md) ================= --}}
    <div class="grid gap-3 md:hidden">
        @forelse ($users as $user)
            <div class="glass rounded-2xl p-4 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-bold text-muted">#{{ $user->id }}</span>
                            <h3 class="font-bold text-sm truncate">{{ $user->name }}</h3>
                        </div>
                        <p dir="ltr" class="text-xs text-muted mt-1 text-start">{{ $user->phone }}</p>
                    </div>

                    <span class="inline-flex items-center text-[11px] font-bold text-primary
                                 bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5 shrink-0">
                        {{ $user->role->value }}
                    </span>
                </div>

                @if ($authUser->can('update', $user) || $authUser->can('delete', $user))
                    <div class="pt-2.5 border-t border-border/70 flex items-center gap-2">
                        @can('update', $user)
                            <button type="button"
                                    wire:click="edit({{ $user->id }})"
                                    class="flex-1 rounded-xl border border-primary/30 bg-primary/10 text-primary
                                           hover:bg-primary hover:text-on-primary py-2 text-xs font-bold
                                           transition-colors cursor-pointer">
                                ویرایش
                            </button>
                        @endcan

                        @can('delete', $user)
                            <button type="button"
                                    wire:click="delete({{ $user->id }})"
                                    wire:confirm="آیا از حذف این کاربر مطمئن هستید؟"
                                    class="flex-1 rounded-xl border border-red-500/30 bg-red-500/10 text-red-500
                                           hover:bg-red-500 hover:text-white py-2 text-xs font-bold
                                           transition-colors cursor-pointer">
                                حذف
                            </button>
                        @endcan
                    </div>
                @endif
            </div>
        @empty
            <div class="glass rounded-2xl p-8 text-center text-xs sm:text-sm text-muted">
                کاربری یافت نشد.
            </div>
        @endforelse
    </div>


    {{-- ================= Users List: Desktop Table (>= md) ================= --}}
    <div class="hidden md:block glass rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="border-b border-border bg-foreground/[0.03] text-xs text-muted">
                        <th class="py-3.5 px-4 font-bold">ID</th>
                        <th class="py-3.5 px-4 font-bold">نام</th>
                        <th class="py-3.5 px-4 font-bold">تلفن</th>
                        <th class="py-3.5 px-4 font-bold">نقش</th>
                        <th class="py-3.5 px-4 font-bold">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($users as $user)
                        <tr class="hover:bg-foreground/[0.02] transition-colors">
                            <td class="py-3.5 px-4 text-muted font-medium">#{{ $user->id }}</td>
                            <td class="py-3.5 px-4 font-bold">{{ $user->name }}</td>
                            <td dir="ltr" class="py-3.5 px-4 text-muted text-start">{{ $user->phone }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center text-xs font-bold text-primary
                                             bg-primary/10 border border-primary/20 rounded-full px-3 py-0.5">
                                    {{ $user->role->value }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    @can('update', $user)
                                        <button type="button"
                                                wire:click="edit({{ $user->id }})"
                                                class="rounded-xl border border-primary/30 bg-primary/10 text-primary
                                                       hover:bg-primary hover:text-on-primary px-3 py-1.5 text-xs font-bold
                                                       transition-colors cursor-pointer">
                                            ویرایش
                                        </button>
                                    @endcan

                                    @can('delete', $user)
                                        <button type="button"
                                                wire:click="delete({{ $user->id }})"
                                                wire:confirm="آیا از حذف این کاربر مطمئن هستید؟"
                                                class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-500
                                                       hover:bg-red-500 hover:text-white px-3 py-1.5 text-xs font-bold
                                                       transition-colors cursor-pointer">
                                            حذف
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-4 text-center text-muted">
                                کاربری یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- ================= Pagination ================= --}}
    @if ($users->hasPages())
        <div class="pt-1">
            {{ $users->links() }}
        </div>
    @endif

</div>
