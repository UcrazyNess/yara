<div
    class="space-y-6"
    x-data="{
        open: false,
        post: {},
        show(p) { this.post = p; this.open = true; },
        close() { this.open = false; }
    }"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
    x-on:keydown.escape.window="close()"
>

    @php
        $loadingTargets = 'search,gotoPage,previousPage,nextPage';

        // پاک‌سازی HTML ادیتور پیش از نمایش (جلوگیری از XSS)
        $sanitizer = new \Symfony\Component\HtmlSanitizer\HtmlSanitizer(
            (new \Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowAttribute('dir', '*')
                ->allowAttribute('data-align', ['p', 'h2', 'h3'])
                ->forceAttribute('a', 'target', '_blank')
                ->forceAttribute('a', 'rel', 'noopener noreferrer')
                ->withMaxInputLength(-1)
        );
    @endphp

    <style>
        .post-content { overflow-wrap: anywhere; }
        .post-content > * + * { margin-top: 1rem; }
        .post-content h2 { font-size: 1.35rem; font-weight: 900; line-height: 1.8; margin-top: 2rem; }
        .post-content h3 { font-size: 1.15rem; font-weight: 800; line-height: 1.8; margin-top: 1.5rem; }
        .post-content ul { list-style: disc; padding-inline-start: 1.5rem; }
        .post-content ol { list-style: decimal; padding-inline-start: 1.5rem; }
        .post-content blockquote { border-inline-start: 4px solid color-mix(in srgb, currentColor 25%, transparent); padding-inline-start: 1rem; opacity: .85; }
        .post-content pre { direction: ltr; text-align: left; padding: 1rem; border-radius: .75rem; overflow-x: auto; background: color-mix(in srgb, currentColor 8%, transparent); }
        .post-content a { text-decoration: underline; text-underline-offset: 4px; font-weight: 700; }
        .post-content img { max-width: 100%; height: auto; border-radius: 1rem; margin-inline: auto; }
        .post-content hr { margin-block: 2rem; opacity: .25; }
        .post-content [data-align="right"] { text-align: right; }
        .post-content [data-align="center"] { text-align: center; }
        .post-content [data-align="left"] { text-align: left; }
    </style>


    {{-- ================= Search ================= --}}
    <div class="relative max-w-xl">

        <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5
                    text-muted pointer-events-none"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
            <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"/>
        </svg>

        <input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="جستجو در مقالات..."
            aria-label="جستجو در مقالات"
            class="glass-input pr-12 pl-12"
        >

        <div wire:loading wire:target="search"
             class="absolute left-4 top-1/2 -translate-y-1/2">
            <svg class="w-4 h-4 animate-spin text-primary" fill="none" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" stroke="currentColor"
                        stroke-width="3" opacity=".25"/>
                <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor"
                      stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>

        @if ($search)
            <button type="button"
                    wire:click="$set('search', '')"
                    wire:loading.remove wire:target="search"
                    aria-label="پاک کردن جستجو"
                    class="absolute left-3 top-1/2 -translate-y-1/2
                           w-7 h-7 rounded-lg flex items-center justify-center
                           text-muted hover:text-primary hover:bg-primary/10
                           transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        @endif

    </div>


    {{-- ================= Loading skeletons ================= --}}
    <div wire:loading.grid wire:target="{{ $loadingTargets }}"
         class="hidden grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" aria-hidden="true">

        @foreach (range(1, 3) as $i)
            <div class="glass rounded-3xl overflow-hidden animate-rise"
                 style="animation-delay: {{ $i * 70 }}ms">

                <div class="skeleton h-40 !rounded-none"></div>

                <div class="p-6 space-y-3">
                    <div class="skeleton h-5 w-3/4"></div>
                    <div class="skeleton h-3 w-full"></div>
                    <div class="skeleton h-3 w-11/12"></div>
                    <div class="skeleton h-3 w-2/3"></div>

                    <div class="flex items-center justify-between pt-4 border-t border-border">
                        <div class="skeleton h-3 w-24"></div>
                        <div class="skeleton h-3 w-16"></div>
                    </div>
                </div>

            </div>
        @endforeach

    </div>


    {{-- ================= Posts Grid ================= --}}
    <div wire:loading.remove wire:target="{{ $loadingTargets }}">

        @if ($posts->count())

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($posts as $post)

                    @php
                        $publishedAt = $post->published_at
                            ? \Carbon\Carbon::parse($post->published_at)
                            : null;

                        $raw = (string) $post->body;

                        // پست‌های قدیمی که متن ساده هستند
                        if (! preg_match('/<(p|h[1-6]|ul|ol|blockquote|pre|img|hr)\b/i', $raw)) {
                            $raw = nl2br(e($raw));
                        }

                        // تراز متن به‌جای style به data-align تبدیل می‌شود
                        $raw = preg_replace('/style="text-align:\s*(right|center|left);?"/', 'data-align="$1"', $raw);
                        $html = $sanitizer->sanitize($raw);

                        // متن بدون تگ برای خلاصه و شمارش کلمات
                        $plain = strip_tags(preg_replace('/<\/(p|h[1-6]|li|pre|blockquote)>|<br[^>]*>/i', ' $0', $html));
                        $plain = \Illuminate\Support\Str::squish(html_entity_decode($plain, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

                        // اولین تصویر متن به‌عنوان کاور
                        $cover = preg_match('/<img[^>]+src="([^"]+)"/i', $html, $m)
                            ? html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8')
                            : null;

                        // زمان تقریبی مطالعه (حدود ۲۰۰ کلمه در دقیقه)
                        $words = count(preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY));
                        $readTime = max(1, (int) ceil($words / 200));

                        // داده‌ی کامل پست برای نمایش در مودال
                        $payload = [
                            'title'    => $post->title,
                            'body'     => $html,
                            'date'     => $publishedAt?->format('Y/m/d'),
                            'readTime' => $readTime,
                            'words'    => $words,
                        ];
                    @endphp

                    <article
                        wire:key="post-{{ $post->id }}-{{ $post->updated_at?->timestamp }}"
                        x-data="{ item: @js($payload) }"
                        role="button"
                        tabindex="0"
                        aria-haspopup="dialog"
                        aria-label="مطالعه‌ی مقاله: {{ $post->title }}"
                        x-on:click="show(item)"
                        x-on:keydown.enter.prevent="show(item)"
                        x-on:keydown.space.prevent="show(item)"
                        style="animation-delay: {{ $loop->index * 90 }}ms"
                        class="animate-rise glass group relative flex flex-col cursor-pointer
                               rounded-3xl overflow-hidden
                               transition-all duration-300
                               hover:-translate-y-1.5 hover:border-primary/40
                               hover:shadow-2xl hover:shadow-primary/10"
                    >

                        {{-- Cover --}}
                        <div class="relative h-40 overflow-hidden
                                    bg-gradient-to-br from-primary/30 via-primary/10 to-transparent">

                            <div class="absolute inset-0 bg-grid opacity-70"></div>

                            @if ($cover)
                                <img src="{{ $cover }}" alt="" loading="lazy"
                                     class="absolute inset-0 w-full h-full object-cover
                                            transition-transform duration-500 group-hover:scale-105">
                            @endif

                            <span @if ($cover) hidden @endif aria-hidden="true"
                                  class="absolute -bottom-8 left-4 select-none
                                         font-heading font-black text-[8rem] leading-none
                                         text-primary/15 group-hover:text-primary/25
                                         transition-colors duration-500">
                                {{ \Illuminate\Support\Str::substr($post->title, 0, 1) }}
                            </span>

                            <span class="absolute top-4 right-4 text-[11px] font-medium text-primary
                                         bg-background/60 backdrop-blur-md
                                         border border-primary/25 px-3 py-1 rounded-full">
                                مقاله حقوقی
                            </span>

                        </div>

                        {{-- Content --}}
                        <div class="flex-1 flex flex-col p-6">

                            <h3 class="text-base sm:text-lg font-bold leading-8 line-clamp-2
                                       group-hover:text-primary transition-colors">
                                {{ $post->title }}
                            </h3>

                            <p class="mt-2 text-sm text-muted leading-8 line-clamp-3">
                                {{ \Illuminate\Support\Str::limit($plain, 180) }}
                            </p>

                            <div class="mt-auto pt-5">

                                <div class="pt-4 border-t border-border
                                            flex items-center justify-between gap-3
                                            text-xs text-muted">

                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round">
                                            <rect x="3" y="5" width="18" height="16" rx="3"/>
                                            <path d="M3 10h18M8 3v4M16 3v4"/>
                                        </svg>

                                        @if ($publishedAt)
                                            <time datetime="{{ $publishedAt->toIso8601String() }}">
                                                {{ $publishedAt->format('Y/m/d') }}
                                            </time>
                                        @else
                                            <span>—</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 7v5l3 2"/>
                                        </svg>
                                        <span>{{ $readTime }} دقیقه مطالعه</span>
                                    </div>

                                </div>

                                {{-- Read more --}}
                                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-primary">
                                    <span>مطالعه‌ی کامل مقاله</span>
                                    <svg class="w-4 h-4 rotate-180 transition-transform duration-300
                                                group-hover:-translate-x-1.5"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M13 6l6 6-6 6"/>
                                    </svg>
                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            {{-- Empty State --}}
            <div class="animate-rise rounded-3xl border border-dashed border-border
                        p-10 sm:p-16 flex flex-col items-center justify-center text-center">

                <div class="w-16 h-16 rounded-2xl bg-primary/10
                            border border-primary/20
                            flex items-center justify-center text-primary mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold">مطلبی پیدا نشد</h3>

                <p class="text-xs text-muted mt-2">
                    @if ($search)
                        مطلبی مطابق عبارت جستجوی شما وجود ندارد.
                    @else
                        به‌زودی مقالات جدید منتشر می‌شود.
                    @endif
                </p>

                @if ($search)
                    <button type="button" wire:click="$set('search', '')"
                            class="btn-glass mt-5 text-xs !py-2">
                        پاک کردن جستجو
                    </button>
                @endif

            </div>

        @endif

    </div>


    {{-- ================= Pagination ================= --}}
    @if ($posts->hasPages())
        <div class="pagination-wrap pt-5 border-t border-border">
            {{ $posts->links() }}
        </div>
    @endif


    {{-- ================= Post Modal ================= --}}
    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center sm:p-6"
            role="dialog"
            aria-modal="true"
            x-bind:aria-label="post.title"
        >

            {{-- Backdrop --}}
            <div
                class="absolute inset-0 bg-navy/70 backdrop-blur-sm"
                x-show="open"
                x-transition.opacity.duration.250ms
                x-on:click="close()"
            ></div>

            {{-- Panel --}}
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-8 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-8 sm:scale-95"
                class="relative w-full sm:max-w-3xl max-h-[92vh] sm:max-h-[88vh]
                       flex flex-col overflow-hidden
                       bg-surface text-foreground
                       rounded-t-3xl sm:rounded-3xl
                       border border-border
                       shadow-2xl shadow-black/30"
                dir="rtl"
            >

                {{-- Header --}}
                <div class="relative shrink-0 overflow-hidden
                            bg-gradient-to-br from-primary/30 via-primary/10 to-transparent
                            border-b border-border">

                    <div class="absolute inset-0 bg-grid opacity-70"></div>

                    <div class="relative px-6 sm:px-10 pt-7 pb-6">

                        <button type="button"
                                x-on:click="close()"
                                aria-label="بستن"
                                class="absolute top-4 left-4 w-10 h-10 rounded-xl
                                       flex items-center justify-center
                                       bg-background/70 backdrop-blur-md
                                       border border-border text-muted
                                       hover:text-primary hover:border-primary/40
                                       transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round">
                                <path d="M6 6l12 12M18 6L6 18"/>
                            </svg>
                        </button>

                        <span class="inline-flex text-[11px] font-medium text-primary
                                     bg-background/60 backdrop-blur-md
                                     border border-primary/25 px-3 py-1 rounded-full">
                            مقاله حقوقی
                        </span>

                        <h2 class="mt-4 text-xl sm:text-2xl font-black leading-[1.7] pl-12"
                            x-text="post.title"></h2>

                        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-muted">

                            <div class="flex items-center gap-1.5" x-show="post.date">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round">
                                    <rect x="3" y="5" width="18" height="16" rx="3"/>
                                    <path d="M3 10h18M8 3v4M16 3v4"/>
                                </svg>
                                <span x-text="post.date"></span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                                <span><span x-text="post.readTime"></span> دقیقه مطالعه</span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" stroke-width="1.7"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 6h16M4 12h16M4 18h10"/>
                                </svg>
                                <span><span x-text="post.words"></span> کلمه</span>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Body (قابل اسکرول) --}}
                <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain px-6 sm:px-10 py-8"
                     x-effect="post.title; $el.scrollTop = 0">
                    <div class="post-content text-[15px] sm:text-base leading-[2.2] text-foreground/90"
                         x-html="post.body"></div>
                </div>

                {{-- Footer CTA --}}
                <div class="shrink-0 border-t border-border
                            bg-foreground/[0.03] px-6 sm:px-10 py-5
                            flex flex-col sm:flex-row items-center justify-between gap-4">

                    <p class="text-sm text-muted text-center sm:text-right">
                        سؤال حقوقی مرتبط با این موضوع دارید؟
                    </p>

                    <a href="{{ url('/dashboard') }}"
                       class="btn-primary text-sm w-full sm:w-auto">
                        ارتباط با وکیل و پرسیدن سؤال
                        <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>

                </div>

            </div>

        </div>
    </template>

</div>
