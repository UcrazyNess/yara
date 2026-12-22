<div class="space-y-5 sm:space-y-6">

    {{-- ================= Header ================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div>
            <h2 class="text-lg sm:text-xl font-black">بررسی و پاسخ به سوالات</h2>
            <p class="text-xs sm:text-sm text-muted mt-1 leading-relaxed">
                مشاهده سوالات کاربران، بررسی روند گفتگو و ارسال پاسخ مستقیم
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


    {{-- ================= Search & Filters ================= --}}
    <div class="glass rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-md">
            <svg class="w-4 h-4 text-muted absolute start-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="جستجو عنوان سوال، نام یا شماره کاربر..."
                   aria-label="جستجو عنوان سوال، نام یا شماره کاربر"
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

        <div class="w-full sm:w-48 shrink-0">
            <select wire:model.live="statusFilter"
                    aria-label="فیلتر بر اساس وضعیت سوال"
                    class="w-full rounded-xl border border-border bg-surface/70 px-3.5 py-2.5 text-sm
                           focus:outline-none focus:border-primary/60 transition-colors">
                <option value="">همه وضعیت‌ها</option>
                @foreach ($statuses as $statusCase)
                    @php
                        $val = $statusCase instanceof \BackedEnum ? $statusCase->value : $statusCase->name;
                    @endphp
                    <option value="{{ $val }}">{{ $val }}</option>
                @endforeach
            </select>
        </div>
    </div>


    {{-- ================= Questions List: Mobile Cards (< md) ================= --}}
    <div class="grid gap-3 md:hidden">
        @forelse ($questions as $question)
            @php
                $isSelected = $selectedQuestionId === $question->id;
                $qType = $question->type instanceof \BackedEnum ? $question->type->value : $question->type;
                $qStatus = $question->status instanceof \BackedEnum ? $question->status->value : $question->status;
            @endphp
            <div class="glass rounded-2xl p-4 space-y-3 transition-colors {{ $isSelected ? 'border border-primary/40 bg-primary/[0.04]' : '' }}">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 text-[11px] text-muted">
                            <span class="font-bold">#{{ $question->id }}</span>
                            <span>•</span>
                            <span class="inline-flex items-center font-medium text-foreground/80
                                         bg-foreground/[0.05] border border-border rounded-full px-2 py-0.5">
                                {{ $qType }}
                            </span>
                        </div>
                        <h3 class="font-bold text-sm mt-1 leading-snug break-words">{{ $question->title }}</h3>
                    </div>

                    <span class="inline-flex items-center text-[11px] font-bold text-primary
                                 bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5 shrink-0">
                        {{ $qStatus }}
                    </span>
                </div>

                <div class="flex items-center justify-between gap-2 text-xs text-muted pt-1">
                    <div class="min-w-0 truncate">
                        <span class="font-medium text-foreground/90">{{ $question->user?->name ?? 'کاربر مهمان' }}</span>
                        @if (!empty($question->user?->phone))
                            <span dir="ltr" class="inline-block text-[11px] opacity-75">({{ $question->user->phone }})</span>
                        @endif
                    </div>
                    <span class="shrink-0 text-[11px] font-bold bg-foreground/[0.04] border border-border rounded-lg px-2 py-0.5">
                        {{ $question->messages_count }} پیام
                    </span>
                </div>

                <div class="pt-2 border-t border-border/70">
                    <button type="button"
                            wire:click="selectQuestion({{ $question->id }})"
                            class="btn-primary !py-2 !px-3.5 text-xs w-full justify-center cursor-pointer inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>{{ $isSelected ? 'در حال بررسی' : 'بررسی / پاسخ' }}</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="glass rounded-2xl p-8 text-center text-xs sm:text-sm text-muted">
                سوالی یافت نشد.
            </div>
        @endforelse
    </div>


    {{-- ================= Questions List: Desktop Table (>= md) ================= --}}
    <div class="hidden md:block glass rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="border-b border-border bg-foreground/[0.03] text-xs text-muted">
                        <th class="py-3.5 px-4 font-bold">ID</th>
                        <th class="py-3.5 px-4 font-bold">عنوان سوال</th>
                        <th class="py-3.5 px-4 font-bold">کاربر</th>
                        <th class="py-3.5 px-4 font-bold">نوع</th>
                        <th class="py-3.5 px-4 font-bold">وضعیت</th>
                        <th class="py-3.5 px-4 font-bold">پیام‌ها</th>
                        <th class="py-3.5 px-4 font-bold">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($questions as $question)
                        @php
                            $qType = $question->type instanceof \BackedEnum ? $question->type->value : $question->type;
                            $qStatus = $question->status instanceof \BackedEnum ? $question->status->value : $question->status;
                        @endphp
                        <tr class="hover:bg-foreground/[0.02] transition-colors {{ $selectedQuestionId === $question->id ? 'bg-primary/5' : '' }}">
                            <td class="py-3.5 px-4 text-muted font-medium">#{{ $question->id }}</td>
                            <td class="py-3.5 px-4 font-bold text-foreground max-w-xs truncate">{{ $question->title }}</td>
                            <td class="py-3.5 px-4 text-muted">
                                <div class="font-medium text-foreground/90">{{ $question->user?->name ?? 'کاربر مهمان' }}</div>
                                <div dir="ltr" class="text-[11px] opacity-75 text-start">{{ $question->user?->phone }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center text-xs font-medium text-foreground/80
                                             bg-foreground/[0.05] border border-border rounded-full px-2.5 py-0.5">
                                    {{ $qType }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center text-xs font-bold text-primary
                                             bg-primary/10 border border-primary/20 rounded-full px-3 py-0.5">
                                    {{ $qStatus }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-semibold">
                                {{ $question->messages_count }}
                            </td>
                            <td class="py-3.5 px-4">
                                <button type="button"
                                        wire:click="selectQuestion({{ $question->id }})"
                                        class="btn-primary !py-1.5 !px-3 text-xs cursor-pointer inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>بررسی / پاسخ</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-muted">
                                سوالی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- ================= Pagination ================= --}}
    @if ($questions->hasPages())
        <div class="pt-1">
            {{ $questions->links() }}
        </div>
    @endif


    {{-- ================= Question Chat Modal ================= --}}
    @if ($selectedQuestion)
        @php
            $selectedStatus = $selectedQuestion->status instanceof \BackedEnum
                ? $selectedQuestion->status->value
                : $selectedQuestion->status;
        @endphp
        @teleport('body')
        <div wire:key="question-modal-{{ $selectedQuestion->id }}"
             x-data="{
                 init() { document.documentElement.style.overflow = 'hidden'; },
                 destroy() { document.documentElement.style.overflow = ''; }
             }"
             x-on:keydown.escape.window="$wire.closeQuestion()"
             class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center sm:p-6">

        {{-- Backdrop --}}
        <div wire:click="closeQuestion" class="absolute inset-0 bg-black/60 backdrop-blur-sm" aria-hidden="true"></div>

        <div role="dialog" aria-modal="true" aria-labelledby="question-modal-title"
             class="relative w-full sm:max-w-3xl h-[94dvh] sm:h-[88dvh] flex flex-col overflow-hidden
                    bg-surface border border-border rounded-t-3xl sm:rounded-3xl shadow-2xl animate-rise">

            {{-- Question Header --}}
            <div class="shrink-0 space-y-3 border-b border-border p-4 sm:px-6">
                <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-primary mb-1">
                        <span>سوال #{{ $selectedQuestion->id }}</span>
                        <span>•</span>
                        <span>کاربر: {{ $selectedQuestion->user?->name ?? 'کاربر مهمان' }}</span>
                        <span>•</span>
                        <span class="bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5 text-[11px]">
                            {{ $selectedStatus }}
                        </span>
                    </div>
                    <h3 id="question-modal-title" class="text-base sm:text-lg font-black leading-snug break-words max-h-20 overflow-y-auto">
                        {{ $selectedQuestion->title }}
                    </h3>
                </div>
                    <button type="button" wire:click="closeQuestion" aria-label="بستن گفتگو"
                            class="w-9 h-9 shrink-0 rounded-xl border border-border text-muted hover:text-primary
                                   hover:border-primary/40 transition-colors cursor-pointer">✕</button>
                </div>

                @if (session()->has('message'))
                    <p role="status" class="rounded-xl bg-emerald-500/10 text-emerald-500 text-xs font-medium px-3 py-2">
                        {{ session('message') }}
                    </p>
                @endif

                {{-- Status Change by SuperAdmin --}}
                @if (auth()->user()->isSuperAdmin())
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 bg-surface/60 border border-border rounded-2xl p-2.5 shrink-0">
                        <label class="text-xs font-bold text-muted shrink-0 px-1">تغییر وضعیت:</label>
                        <div class="flex items-center gap-2">
                            <select wire:model="newQuestionStatus"
                                    class="flex-1 sm:flex-initial rounded-xl border border-border bg-surface px-3 py-1.5 text-xs font-medium
                                           focus:outline-none focus:border-primary/60 transition-colors">
                                @foreach ($statuses as $statusCase)
                                    @php
                                        $val = $statusCase instanceof \BackedEnum ? $statusCase->value : $statusCase->name;
                                    @endphp
                                    <option value="{{ $val }}">{{ $val }}</option>
                                @endforeach
                            </select>
                            <button type="button"
                                    wire:click="updateQuestionStatus"
                                    wire:loading.attr="disabled"
                                    wire:target="updateQuestionStatus"
                                    class="btn-primary !py-1.5 !px-3.5 text-xs shrink-0 cursor-pointer">
                                ثبت
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Messages List --}}
            <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain p-4 sm:px-6 space-y-3.5">
                <h4 class="text-xs sm:text-sm font-bold text-muted flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <span>گفتگوها و پاسخ‌ها</span>
                </h4>

                @forelse ($selectedQuestion->messages as $msg)
                    @php
                        $msgOwner = $msg->owner instanceof \BackedEnum ? $msg->owner->value : $msg->owner;
                    @endphp
                    @php
                        $isMine = $msg->writer?->id === auth()->id();
                    @endphp
                    <div wire:key="message-{{ $msg->id }}"
                         class="w-[92%] sm:w-[82%] rounded-2xl border p-3.5 space-y-2.5
                                {{ $isMine ? 'me-auto ms-0 border-primary/30 bg-primary/10' : 'ms-auto me-0 border-border bg-foreground/[0.04]' }}">

                        {{-- Message Meta --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs border-b border-border/60 pb-2.5">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 min-w-0">
                                <span class="font-bold text-foreground truncate">
                                    {{ $msg->writer?->name ?? 'نامشخص' }}
                                </span>
                                <span class="inline-flex items-center text-[11px] font-bold text-primary
                                             bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5">
                                    {{ $msgOwner }}
                                </span>
                                <span dir="ltr" class="text-muted text-[11px]">
                                    {{ $msg->created_at?->format('Y-m-d H:i') }}
                                </span>
                            </div>

                            @if ($msg->parent_id)
                                <span class="text-[11px] text-muted bg-foreground/[0.04] border border-border rounded-lg px-2 py-0.5 shrink-0">
                                    پاسخ به پیام #{{ $msg->parent_id }}
                                </span>
                            @endif
                        </div>

                        {{-- Message Body or Edit Form --}}
                        @if ($editingMessageId === $msg->id)
                            <div class="space-y-3 pt-1">
                                <textarea rows="3"
                                          wire:model="editingMessageBody"
                                          class="w-full rounded-xl border border-border bg-surface px-3.5 py-2.5 text-sm
                                                 focus:outline-none focus:border-primary/60 transition-colors"></textarea>
                                @error('editingMessageBody')
                                    <p class="text-xs text-red-500">{{ $message }}</p>
                                @enderror

                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button"
                                            wire:click="updateMessage"
                                            class="btn-primary !py-1.5 !px-4 text-xs cursor-pointer">
                                        ذخیره ویرایش
                                    </button>
                                    <button type="button"
                                            wire:click="cancelEditMessage"
                                            class="glass rounded-xl px-3.5 py-1.5 text-xs font-bold text-muted
                                                   hover:text-primary hover:border-primary/40 transition-colors cursor-pointer">
                                        انصراف
                                    </button>
                                </div>
                            </div>
                        @else
                            <p class="text-xs sm:text-sm text-foreground/90 leading-7 whitespace-pre-line break-words">
                                {{ $msg->body }}
                            </p>
                        @endif

                        {{-- Message Actions --}}
                        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-border/40">
                            @can('create', [\App\Models\Message::class, $selectedQuestion])
                                <button type="button"
                                        wire:click="setReplyTo({{ $msg->id }})"
                                        class="rounded-xl border border-border bg-surface/70 hover:border-primary/40
                                               hover:text-primary px-3 py-1.5 text-xs text-muted font-medium
                                               transition-colors cursor-pointer inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                    </svg>
                                    <span>پاسخ به این پیام</span>
                                </button>
                            @endcan

                            @can('update', $msg)
                                <button type="button"
                                        wire:click="startEditMessage({{ $msg->id }})"
                                        class="rounded-xl border border-primary/30 bg-primary/10 text-primary
                                               hover:bg-primary hover:text-on-primary px-3 py-1.5 text-xs font-bold
                                               transition-colors cursor-pointer">
                                    ویرایش
                                </button>
                            @endcan

                            @can('delete', $msg)
                                <button type="button"
                                        wire:click="deleteMessage({{ $msg->id }})"
                                        wire:confirm="آیا از حذف این پیام مطمئن هستید؟"
                                        class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-500
                                               hover:bg-red-500 hover:text-white px-3 py-1.5 text-xs font-bold
                                               transition-colors cursor-pointer">
                                    حذف
                                </button>
                            @endcan
                        </div>

                    </div>
                @empty
                    <p class="text-xs text-muted rounded-2xl p-5 border border-dashed border-border text-center">
                        هنوز پیامی برای این سوال ثبت نشده است.
                    </p>
                @endforelse

                {{-- scroll to the newest message on open and after sending --}}
                <div wire:key="chat-end-{{ $selectedQuestion->messages->last()?->id ?? 0 }}"
                     x-init="$nextTick(() => $el.parentElement.scrollTop = $el.parentElement.scrollHeight)"></div>
            </div>

            {{-- Send New Response Form --}}
            @can('create', [\App\Models\Message::class, $selectedQuestion])
                <div class="shrink-0 border-t border-border p-3 sm:px-6 sm:py-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 class="text-xs sm:text-sm font-bold">ارسال پاسخ جدید</h4>

                        @if ($replyToMessageId)
                            <div class="inline-flex items-center gap-2 text-xs font-bold text-primary
                                        bg-primary/10 border border-primary/20 rounded-xl px-3 py-1">
                                <span>در حال پاسخ به پیام #{{ $replyToMessageId }}</span>
                                <button type="button"
                                        wire:click="setReplyTo(null)"
                                        aria-label="لغو ریپلای"
                                        class="text-muted hover:text-red-500 transition-colors font-bold cursor-pointer">
                                    ✕
                                </button>
                            </div>
                        @endif
                    </div>

                    <form wire:submit.prevent="sendMessage" class="flex flex-col sm:flex-row sm:items-end gap-2">
                        <div class="flex-1 min-w-0">
                            <textarea rows="2"
                                      wire:model="messageBody"
                                      x-on:keydown.ctrl.enter.prevent="$wire.sendMessage()"
                                      x-on:keydown.meta.enter.prevent="$wire.sendMessage()"
                                      aria-label="متن پاسخ"
                                      placeholder="متن پاسخ را بنویسید... (Ctrl + Enter برای ارسال)"
                                      class="w-full rounded-2xl border border-border bg-surface/70 px-4 py-3 text-sm leading-relaxed
                                             placeholder:text-muted focus:outline-none focus:border-primary/60 transition-colors"></textarea>
                            @error('messageBody')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="sendMessage"
                                class="btn-primary !py-2.5 !px-6 text-xs sm:text-sm w-full sm:w-auto justify-center
                                       cursor-pointer inline-flex items-center gap-2 disabled:opacity-60">
                            <svg class="w-4 h-4 rotate-180 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                            <span wire:loading.remove wire:target="sendMessage">ارسال پاسخ</span>
                            <span wire:loading wire:target="sendMessage">در حال ارسال…</span>
                        </button>
                    </form>
                </div>
            @endcan

        </div>
        </div>
        @endteleport
    @endif

</div>
