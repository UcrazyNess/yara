{{-- resources/views/livewire/dashboard/questions.blade.php --}}
<div>

    @php
        // اگر مقدار Enum وضعیت‌ها در پروژه‌ی شما متفاوت است، همین‌جا اضافه یا اصلاح کنید
        $neutral = 'text-muted bg-foreground/5 border-border';

        $statusMap = [
            'pending'  => ['در انتظار پاسخ',  'text-amber-700 dark:text-amber-300 bg-amber-500/15 border-amber-500/30'],
            'open'     => ['باز',              'text-amber-700 dark:text-amber-300 bg-amber-500/15 border-amber-500/30'],
            'answered' => ['پاسخ داده شده',   'text-emerald-700 dark:text-emerald-300 bg-emerald-500/15 border-emerald-500/30'],
            'closed'   => ['بسته شده',         'text-muted bg-foreground/5 border-border'],
        ];

        $typeMap = [
            'normal' => ['عادی', 'text-muted bg-foreground/5 border-border'],
            'force'  => ['فوری', 'text-primary bg-primary/15 border-primary/35'],
        ];

        $statusOf = fn ($v) => $statusMap[$v] ?? [$v, $neutral];
        $typeOf   = fn ($v) => $typeMap[$v]   ?? [$v, $neutral];
    @endphp


    {{-- ================= Header ================= --}}
    <div class="flex items-center justify-between gap-4 mb-6">

        <div class="flex items-center gap-3 min-w-0">

            @if ($mode !== 'index')
                <button wire:click="setMode('index')"
                        aria-label="بازگشت"
                        class="btn-glass !p-0 w-10 h-10 shrink-0">
                    <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </button>
            @endif

            <h2 class="text-lg sm:text-xl font-bold truncate">
                @if ($mode === 'index')
                    سؤال‌های من
                @elseif ($mode === 'create')
                    ثبت سؤال جدید
                @else
                    گفت‌وگوی سؤال
                @endif
            </h2>

        </div>

        @if ($mode === 'index')
            <button wire:click="setMode('create')" class="btn-primary !py-2.5 !px-4 text-sm shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2.2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                ثبت سؤال جدید
            </button>
        @endif

    </div>


    {{-- ================= Flash ================= --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
             class="mb-5 flex items-center justify-between gap-3 rounded-2xl p-4 text-sm
                    text-emerald-800 dark:text-emerald-300
                    bg-emerald-500/10 border border-emerald-500/30">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" x-on:click="show = false" aria-label="بستن"
                    class="opacity-60 hover:opacity-100 transition-opacity">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    @endif


    {{-- ================= Questions List ================= --}}
    @if ($mode === 'index')

        <div class="space-y-4">

            @forelse ($questions as $item)

                @php
                    [$stLabel, $stClass] = $statusOf($item->status->value);
                    [$tyLabel, $tyClass] = $typeOf($item->type->value);
                @endphp

                <div wire:key="question-{{ $item->id }}"
                     style="animation-delay: {{ $loop->index * 70 }}ms"
                     class="animate-rise glass rounded-2xl p-5 sm:p-6
                            hover:-translate-y-0.5 transition-transform duration-300">

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">

                        <h3 class="text-base font-bold leading-8 min-w-0">
                            {{ $item->title }}
                        </h3>

                        <div class="flex items-center flex-wrap gap-2 shrink-0">
                            <span class="text-[11px] border px-2.5 py-1 rounded-full {{ $tyClass }}">
                                {{ $tyLabel }}
                            </span>
                            <span class="text-[11px] border px-2.5 py-1 rounded-full {{ $stClass }}">
                                {{ $stLabel }}
                            </span>
                        </div>

                    </div>

                    <div class="mt-4 pt-4 border-t border-border
                                flex items-center justify-between gap-3">

                        <div class="flex items-center gap-1.5 text-xs text-muted">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>
                            </svg>
                            <span>{{ $item->messages_count }} پیام</span>
                        </div>

                        <button wire:click="openQuestion({{ $item->id }})"
                                class="btn-glass !py-2 !px-4 text-xs">
                            مشاهده گفت‌وگو
                            <svg class="w-3.5 h-3.5 rotate-180" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </button>

                    </div>

                </div>

            @empty

                <div class="animate-rise rounded-3xl border border-dashed border-border
                            p-10 sm:p-14 flex flex-col items-center text-center">

                    <div class="w-16 h-16 rounded-2xl bg-primary/10 border border-primary/20
                                flex items-center justify-center text-primary mb-5">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 9a3 3 0 1 1 4.5 2.6c-.9.5-1.5 1.1-1.5 2.4M12 17h.01"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>

                    <h3 class="font-bold">هنوز سؤالی ثبت نکرده‌اید</h3>
                    <p class="text-xs text-muted mt-2">
                        اولین سؤال حقوقی خود را بنویسید تا وکیل بررسی کند.
                    </p>

                    <button wire:click="setMode('create')" class="btn-primary mt-6 text-sm">
                        ثبت سؤال جدید
                    </button>

                </div>

            @endforelse

        </div>

        @if ($questions->hasPages())
            <div class="pagination-wrap mt-6 pt-5 border-t border-border">
                {{ $questions->links() }}
            </div>
        @endif


    {{-- ================= Create Question ================= --}}
    @elseif ($mode === 'create')

        <form wire:submit="createQuestion" class="glass rounded-3xl p-5 sm:p-8 space-y-6">

            {{-- Title --}}
            <div>
                <label for="q-title" class="block text-sm font-bold mb-2">عنوان سؤال</label>
                <input id="q-title" wire:model="title" type="text"
                       placeholder="مثلاً: شرایط فسخ قرارداد اجاره"
                       class="glass-input">
                @error('title')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Body --}}
            <div>
                <label for="q-body" class="block text-sm font-bold mb-2">متن سؤال</label>
                <textarea id="q-body" wire:model="body" rows="7"
                          placeholder="موضوع را با جزئیات توضیح دهید..."
                          class="glass-input !h-auto !py-3 leading-8 resize-y"></textarea>
                @error('body')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type --}}
            <div>
                <span class="block text-sm font-bold mb-2">نوع سؤال</span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <label class="cursor-pointer">
                        <input type="radio" wire:model="type" value="normal" class="peer sr-only">
                        <div class="rounded-2xl border border-border bg-surface p-4 transition
                                    peer-checked:border-primary peer-checked:bg-primary/10
                                    peer-focus-visible:ring-2 peer-focus-visible:ring-primary-light">
                            <p class="text-sm font-bold">عادی</p>
                            <p class="text-xs text-muted mt-1">پاسخ در زمان معمول بررسی می‌شود.</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" wire:model="type" value="force" class="peer sr-only">
                        <div class="rounded-2xl border border-border bg-surface p-4 transition
                                    peer-checked:border-primary peer-checked:bg-primary/10
                                    peer-focus-visible:ring-2 peer-focus-visible:ring-primary-light">
                            <p class="text-sm font-bold">فوری</p>
                            <p class="text-xs text-muted mt-1">برای موضوعاتی که زمان‌بر نیستند.</p>
                        </div>
                    </label>

                </div>

                @error('type')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <button type="button" wire:click="setMode('index')" class="btn-glass text-sm">
                    انصراف
                </button>

                <button type="submit" wire:loading.attr="disabled" class="btn-primary text-sm sm:min-w-40">
                    <span wire:loading.remove wire:target="createQuestion">ثبت سؤال</span>
                    <span wire:loading wire:target="createQuestion">در حال ثبت...</span>
                </button>
            </div>

        </form>


    {{-- ================= Conversation ================= --}}
    @elseif ($mode === 'show' && $question)

        @php
            [$qStLabel, $qStClass] = $statusOf($question->status->value);
            [$qTyLabel, $qTyClass] = $typeOf($question->type->value);
        @endphp

        {{-- Question summary --}}
        <div class="glass rounded-2xl p-5 sm:p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <h3 class="font-bold leading-8">{{ $question->title }}</h3>

                <div class="flex items-center flex-wrap gap-2 shrink-0">
                    <span class="text-[11px] border px-2.5 py-1 rounded-full {{ $qTyClass }}">
                        {{ $qTyLabel }}
                    </span>
                    <span class="text-[11px] border px-2.5 py-1 rounded-full {{ $qStClass }}">
                        {{ $qStLabel }}
                    </span>
                </div>
            </div>
        </div>


        {{-- Messages --}}
        <div class="space-y-5">

            @forelse ($question->rootMessages as $msg)

                @php $isLawyer = $msg->owner->value === 'lawyer'; @endphp

                <div wire:key="message-{{ $msg->id }}"
                     class="rounded-2xl p-5 border
                            {{ $isLawyer ? 'bg-primary/10 border-primary/30' : 'bg-surface border-border' }}">

                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold
                                         {{ $isLawyer ? 'bg-primary text-on-primary' : 'bg-foreground/10 text-foreground' }}">
                                {{ \Illuminate\Support\Str::substr($msg->writer?->name ?? 'ک', 0, 1) }}
                            </span>
                            <strong class="text-sm">{{ $msg->writer?->name ?? 'کاربر' }}</strong>
                        </div>

                        <span class="text-[11px] px-2.5 py-1 rounded-full border
                                     {{ $isLawyer ? 'text-primary border-primary/35 bg-primary/10' : 'text-muted border-border bg-foreground/5' }}">
                            {{ $isLawyer ? 'وکیل' : 'کاربر' }}
                        </span>
                    </div>

                    <p class="whitespace-pre-wrap leading-9 text-sm">{{ $msg->body }}</p>

                    <button type="button"
                            wire:click="replyTo({{ $msg->id }})"
                            class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium
                                   text-primary hover:underline">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 14L4 9l5-5M4 9h10a6 6 0 0 1 6 6v3"/>
                        </svg>
                        پاسخ به پیام
                    </button>

                    {{-- Replies --}}
                    @foreach ($msg->replies as $reply)

                        @php $replyLawyer = $reply->owner->value === 'lawyer'; @endphp

                        <div wire:key="reply-{{ $reply->id }}"
                             class="mr-4 sm:mr-8 mt-4 pr-4 border-r-2
                                    {{ $replyLawyer ? 'border-primary' : 'border-border' }}">

                            <div class="flex items-center gap-2 mb-1.5">
                                <strong class="text-sm">{{ $reply->writer?->name ?? 'کاربر' }}</strong>
                                <span class="text-[11px] px-2 py-0.5 rounded-full border
                                             {{ $replyLawyer ? 'text-primary border-primary/35 bg-primary/10' : 'text-muted border-border bg-foreground/5' }}">
                                    {{ $replyLawyer ? 'وکیل' : 'کاربر' }}
                                </span>
                            </div>

                            <p class="whitespace-pre-wrap leading-9 text-sm">{{ $reply->body }}</p>
                        </div>

                    @endforeach

                </div>

            @empty

                <div class="rounded-2xl border border-dashed border-border p-8 text-center text-sm text-muted">
                    هنوز پیامی وجود ندارد.
                </div>

            @endforelse

        </div>


        {{-- Send message --}}
        <div class="glass rounded-3xl p-5 sm:p-6 mt-8">

            @if ($replyToId)
                <div class="mb-4 flex items-center justify-between gap-3
                            rounded-xl bg-primary/10 border border-primary/25 px-4 py-2.5 text-xs">
                    <span class="text-primary font-medium">پاسخ به پیام شماره {{ $replyToId }}</span>

                    <button type="button" wire:click="cancelReply"
                            class="text-muted hover:text-primary transition-colors">
                        لغو
                    </button>
                </div>
            @endif

            <form wire:submit="sendMessage" class="space-y-4">

                <div>
                    <textarea wire:model="body" rows="5"
                              placeholder="پیام خود را بنویسید..."
                              aria-label="متن پیام"
                              class="glass-input !h-auto !py-3 leading-8 resize-y"></textarea>

                    @error('body')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled" class="btn-primary text-sm sm:min-w-40">
                        <span wire:loading.remove wire:target="sendMessage">ارسال پیام</span>
                        <span wire:loading wire:target="sendMessage">در حال ارسال...</span>
                    </button>
                </div>

            </form>

        </div>

    @endif

</div>
