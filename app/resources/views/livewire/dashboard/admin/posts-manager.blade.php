<div class="space-y-5 sm:space-y-6">

    {{-- ================= Header & Actions ================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div>
            <h2 class="text-lg sm:text-xl font-black">
                @if ($showForm)
                    {{ $editingPostId ? 'ویرایش پست' : 'ایجاد پست جدید' }}
                @else
                    مدیریت پست‌ها
                @endif
            </h2>
            <p class="text-xs sm:text-sm text-muted mt-1 leading-relaxed">
                {{ $showForm ? 'عنوان و متن را بنویسید، سپس تنظیمات انتشار را مشخص کنید' : 'ایجاد، ویرایش، زمان‌بندی انتشار و مدیریت مطالب و مقالات حقوقی' }}
            </p>
        </div>

        @if ($showForm)
            <button type="button" wire:click="cancelForm"
                    class="glass rounded-xl px-4 py-2.5 text-xs sm:text-sm font-bold text-muted w-full sm:w-auto
                           hover:text-primary hover:border-primary/40 transition-colors cursor-pointer shrink-0">
                بازگشت به فهرست
            </button>
        @else
            @can('create', \App\Models\Post::class)
                <button type="button" wire:click="create"
                        class="btn-primary !py-2.5 !px-4 text-xs sm:text-sm w-full sm:w-auto justify-center
                               cursor-pointer inline-flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>ایجاد پست جدید</span>
                </button>
            @endcan
        @endif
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

    {{-- ================= Create / Edit Form ================= --}}
    @if ($showForm)
        <form wire:key="post-form-{{ $editingPostId ?? 'create' }}"
              wire:submit.prevent="save"
              class="space-y-4">

            <style>
                .post-editor .ProseMirror { min-height: 32rem; padding: 1.75rem clamp(1rem, 4vw, 3rem); outline: none; font-size: 1rem; cursor: text; line-height: 2.1; overflow-wrap: anywhere; }
                .post-editor .ProseMirror p.is-editor-empty:first-child::before { content: attr(data-placeholder); float: right; height: 0; opacity: .45; pointer-events: none; }
                .post-editor.is-full { position: fixed; inset: 0; z-index: 100; display: flex; flex-direction: column; border-radius: 0; }
                .post-editor.is-full .editor-scroll { flex: 1; max-height: none; }
                .post-editor .ProseMirror > * + * { margin-top: .75rem; }
                .post-editor .ProseMirror h2 { font-size: 1.35rem; font-weight: 900; line-height: 1.8; margin-top: 1.5rem; }
                .post-editor .ProseMirror h3 { font-size: 1.1rem; font-weight: 800; line-height: 1.8; margin-top: 1.25rem; }
                .post-editor .ProseMirror ul { list-style: disc; padding-inline-start: 1.5rem; }
                .post-editor .ProseMirror ol { list-style: decimal; padding-inline-start: 1.5rem; }
                .post-editor .ProseMirror blockquote { border-inline-start: 4px solid color-mix(in srgb, currentColor 25%, transparent); padding-inline-start: 1rem; opacity: .85; }
                .post-editor .ProseMirror pre { direction: ltr; text-align: left; padding: .875rem 1rem; border-radius: .75rem; overflow-x: auto; background: color-mix(in srgb, currentColor 8%, transparent); }
                .post-editor .ProseMirror a { text-decoration: underline; text-underline-offset: 4px; }
                .post-editor .ProseMirror img { max-width: 100%; height: auto; border-radius: .875rem; margin-inline: auto; }
                .post-editor .ProseMirror img.ProseMirror-selectednode { outline: 3px solid color-mix(in srgb, currentColor 40%, transparent); }
                .post-editor .ProseMirror hr { margin-block: 1.5rem; opacity: .25; }
            </style>

            {{-- Main column --}}
            <div class="space-y-4 min-w-0">

                <div class="glass rounded-3xl p-4 sm:p-5" x-data>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <label for="post-title" class="text-xs font-bold">عنوان پست</label>
                        <span class="text-[11px] text-muted"><span x-text="($wire.title || '').length"></span> نویسه</span>
                    </div>
                    <input id="post-title" type="text" wire:model="title"
                           placeholder="عنوان مطلب را وارد کنید..."
                           class="w-full rounded-2xl border border-border bg-surface/70 px-4 py-3 text-base sm:text-lg font-bold
                                  placeholder:text-muted placeholder:font-normal focus:outline-none focus:border-primary/60 transition-colors">
                    @error('title')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-3xl border border-border bg-surface/60 p-3 sm:p-5">
                    <p class="text-sm font-bold mb-3">متن پست</p>

                    @php
                        $toolGroups = [
                            [
                                ['↶', 'run(c => c.undo())', 'false', 'واگرد'],
                                ['↷', 'run(c => c.redo())', 'false', 'انجام دوباره'],
                            ],
                            [
                                ['تیتر ۲', "run(c => c.toggleHeading({ level: 2 }))", "is('heading', { level: 2 })", 'تیتر اصلی'],
                                ['تیتر ۳', "run(c => c.toggleHeading({ level: 3 }))", "is('heading', { level: 3 })", 'زیرتیتر'],
                            ],
                            [
                                ['B', 'run(c => c.toggleBold())', "is('bold')", 'پررنگ'],
                                ['I', 'run(c => c.toggleItalic())', "is('italic')", 'کج'],
                                ['S', 'run(c => c.toggleStrike())', "is('strike')", 'خط‌خورده'],
                            ],
                            [
                                ['• لیست', 'run(c => c.toggleBulletList())', "is('bulletList')", 'لیست نقطه‌ای'],
                                ['۱. لیست', 'run(c => c.toggleOrderedList())', "is('orderedList')", 'لیست شماره‌دار'],
                            ],
                            [
                                ['راست', "run(c => c.setTextAlign('right'))", "is({ textAlign: 'right' })", 'راست‌چین'],
                                ['وسط', "run(c => c.setTextAlign('center'))", "is({ textAlign: 'center' })", 'وسط‌چین'],
                                ['چپ', "run(c => c.setTextAlign('left'))", "is({ textAlign: 'left' })", 'چپ‌چین'],
                            ],
                            [
                                ['نقل‌قول', 'run(c => c.toggleBlockquote())', "is('blockquote')", 'نقل‌قول'],
                                ['کد', 'run(c => c.toggleCodeBlock())', "is('codeBlock')", 'بلوک کد'],
                                ['خط جدا', 'run(c => c.setHorizontalRule())', 'false', 'خط جداکننده'],
                                ['لینک', 'setLink()', "is('link')", 'افزودن یا حذف لینک'],
                            ],
                        ];
                    @endphp

                    <div wire:ignore
                         x-data="(() => {
                             /* the editor stays outside Alpine reactive state on purpose */
                             let editor = null;
                             let stopListening = null;
                             let destroyed = false;

                             return {
                                 body: $wire.entangle('body'),
                                 tick: 0,
                                 words: 0,
                                 full: false,
                                 ready: false,
                                 loadError: '',
                                 tries: 0,
                                 uploading: false,
                                 progress: 0,
                                 uploadError: '',

                                 init() {
                                     const mount = () => {
                                         if (destroyed) return;
                                         if (typeof window.createPostEditor !== 'function') {
                                             if (++this.tries < 60) {
                                                 setTimeout(mount, 50);
                                             } else {
                                                 this.loadError = 'فایل post-editor.js بارگذاری نشده است. آن را در app.js وارد و دوباره build کنید.';
                                             }
                                             return;
                                         }
                                         try {
                                             editor = window.createPostEditor(this.$root.querySelector('[data-editor]'), {
                                                 content: this.body || '',
                                                 placeholder: 'متن کامل پست یا مقاله را اینجا بنویسید...',
                                                 onUpdate: (html) => {
                                                     this.body = html;
                                                     this.count();
                                                 },
                                             });
                                         } catch (error) {
                                             console.error(error);
                                             this.loadError = 'خطا در ساخت ادیتور: ' + error.message;
                                             return;
                                         }
                                         this.ready = true;
                                         editor.on('transaction', () => this.tick++);
                                         this.count();

                                         this.$watch('body', (value) => {
                                             if (!editor || editor.isDestroyed) return;
                                             const current = editor.isEmpty ? '' : editor.getHTML();
                                             if ((value || '') !== current) {
                                                 editor.commands.setContent(value || '', { emitUpdate: false });
                                                 this.count();
                                             }
                                         });

                                         stopListening = this.$wire.on('post-image-uploaded', ({ url }) => {
                                             if (!url || !editor || editor.isDestroyed) return;
                                             editor.chain().focus().setImage({ src: url, alt: 'تصویر پست' }).run();
                                         });
                                     };
                                     mount();
                                 },

                                 destroy() {
                                     destroyed = true;
                                     if (typeof stopListening === 'function') stopListening();
                                     if (editor && !editor.isDestroyed) editor.destroy();
                                     editor = null;
                                 },

                                 count() {
                                     const text = editor ? editor.getText().trim() : '';
                                     this.words = text ? text.split(/\s+/).length : 0;
                                 },

                                 run(command) {
                                     if (!editor || editor.isDestroyed) return;
                                     command(editor.chain().focus()).run();
                                 },

                                 is(name, attrs) {
                                     this.tick;
                                     return !!editor && editor.isActive(name, attrs);
                                 },

                                 setLink() {
                                     if (!editor || editor.isDestroyed) return;
                                     const url = window.prompt('آدرس لینک (URL) را وارد کنید:', editor.getAttributes('link').href || '');
                                     if (url === null) return;
                                     if (url.trim() === '') {
                                         editor.chain().focus().unsetLink().run();
                                         return;
                                     }
                                     editor.chain().focus().setLink({ href: url.trim() }).run();
                                 },

                                 pickImage() {
                                     this.uploadError = '';
                                     const input = document.createElement('input');
                                     input.type = 'file';
                                     input.accept = 'image/*';
                                     input.onchange = () => {
                                         const file = input.files?.[0];
                                         if (!file) return;
                                         this.uploading = true;
                                         this.progress = 0;
                                         this.$wire.upload(
                                             'editorImage',
                                             file,
                                             () => { this.uploading = false; },
                                             () => {
                                                 this.uploading = false;
                                                 this.uploadError = 'آپلود تصویر با خطا مواجه شد.';
                                             },
                                             (event) => { this.progress = event.detail.progress; }
                                         );
                                     };
                                     input.click();
                                 }
                             };
                         })()"
                         x-bind:class="full ? 'is-full bg-surface' : 'rounded-2xl bg-surface/70'"
                         x-on:keydown.escape="full = false"
                         class="post-editor border border-border overflow-hidden focus-within:border-primary/60 transition-colors">

                        {{-- Toolbar --}}
                        <div class="flex flex-wrap items-center gap-2 p-3 border-b border-border bg-surface">
                            @foreach ($toolGroups as $group)
                                <div class="flex items-center gap-0.5 rounded-xl border border-border/70 p-0.5">
                                    @foreach ($group as [$label, $action, $active, $hint])
                                        <button type="button"
                                                title="{{ $hint }}"
                                                aria-label="{{ $hint }}"
                                                x-on:mousedown.prevent
                                                x-on:click="{{ $action }}"
                                                x-bind:class="{{ $active }} ? 'bg-primary/15 text-primary' : 'text-muted hover:text-primary'"
                                                class="min-w-10 h-10 px-3 rounded-lg text-sm font-bold transition-colors cursor-pointer">
                                            {{ $label }}
                                        </button>
                                    @endforeach
                                </div>
                            @endforeach

                            <button type="button"
                                    x-on:click="pickImage()"
                                    x-bind:disabled="uploading"
                                    class="h-11 px-4 rounded-xl border border-primary/30 bg-primary/10 text-primary text-xs font-bold
                                           hover:bg-primary hover:text-on-primary transition-colors cursor-pointer disabled:opacity-50">
                                درج تصویر
                            </button>
                            <button type="button"
                                    x-on:click="full = !full"
                                    x-text="full ? 'خروج از تمام‌صفحه' : 'تمام‌صفحه'"
                                    class="h-11 px-4 ms-auto rounded-xl border border-border text-xs font-bold text-muted
                                           hover:text-primary hover:border-primary/40 transition-colors cursor-pointer"></button>
                        </div>

                        <div x-show="uploading" style="display:none" class="px-4 py-2 border-b border-border bg-primary/10">
                            <p class="text-xs font-bold text-primary">در حال آپلود تصویر… <span x-text="progress + '٪'"></span></p>
                            <div class="h-1 mt-1.5 rounded-full bg-primary/20 overflow-hidden">
                                <div class="h-full bg-primary transition-all" x-bind:style="'width:' + progress + '%'"></div>
                            </div>
                        </div>

                        <p x-show="!ready && !loadError" class="p-6 text-sm text-muted">در حال آماده‌سازی ادیتور…</p>
                        <p x-show="loadError" x-text="loadError" style="display:none" role="alert"
                           class="m-3 rounded-xl bg-red-500/10 text-red-500 text-sm p-4"></p>

                        <div class="editor-scroll max-h-[75vh] overflow-y-auto">
                            <div data-editor></div>
                        </div>

                        <p x-show="uploadError" x-text="uploadError" style="display:none"
                           class="text-xs text-red-500 px-4 py-2 border-t border-border"></p>

                        <div class="px-4 py-2 border-t border-border text-[11px] text-muted">
                            <span x-text="words"></span> کلمه
                        </div>
                    </div>

                    @error('editorImage')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                    @error('body')
                        <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="glass rounded-3xl p-4 sm:p-5 grid gap-4 sm:grid-cols-2">
                <h3 class="sm:col-span-2 text-sm font-black border-b border-border pb-3">تنظیمات انتشار</h3>

                <div>
                    <label for="post-status" class="block text-xs font-bold mb-1.5">وضعیت انتشار</label>
                    <select id="post-status" wire:model="status"
                            class="w-full rounded-xl border border-border bg-surface px-3.5 py-2.5 text-sm
                                   focus:outline-none focus:border-primary/60 transition-colors">
                        @foreach ($statuses as $statusCase)
                            <option value="{{ $statusCase->value }}">{{ $statusCase->value }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="post-date" class="block text-xs font-bold mb-1.5">
                        تاریخ انتشار <span class="font-normal text-muted">(اختیاری)</span>
                    </label>
                    <input id="post-date" type="datetime-local" dir="ltr" wire:model="published_at"
                           class="w-full rounded-xl border border-border bg-surface px-3.5 py-2.5 text-sm
                                  focus:outline-none focus:border-primary/60 transition-colors">
                    @error('published_at')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2 pt-3 border-t border-border flex flex-col sm:flex-row gap-2">
                    <button type="submit" wire:loading.attr="disabled" wire:target="save, editorImage"
                            class="btn-primary !py-2.5 !px-8 w-full sm:w-auto justify-center text-sm cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="save">ذخیره پست</span>
                        <span wire:loading wire:target="save">در حال ذخیره…</span>
                    </button>
                    <button type="button" wire:click="cancelForm"
                            class="w-full sm:w-auto sm:px-8 rounded-xl border border-border py-2.5 text-xs font-bold text-muted
                                   hover:text-primary hover:border-primary/40 transition-colors cursor-pointer">
                        انصراف
                    </button>
                </div>
            </aside>
        </form>
    @else

    {{-- ================= Search & Status Filter ================= --}}
    <div class="glass rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-md">
            <svg class="w-4 h-4 text-muted absolute start-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search"
                   placeholder="جستجو در عنوان یا متن پست..."
                   aria-label="جستجو در عنوان یا متن پست"
                   class="w-full rounded-xl border border-border bg-surface/70 ps-10 pe-4 py-2.5 text-sm
                          placeholder:text-muted focus:outline-none focus:border-primary/60 transition-colors">
            <span wire:loading wire:target="search" class="absolute end-3 top-1/2 -translate-y-1/2 text-primary">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-80" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                </svg>
            </span>
        </div>

        <div class="w-full sm:w-48 shrink-0">
            <select wire:model.live="statusFilter" aria-label="فیلتر بر اساس وضعیت پست"
                    class="w-full rounded-xl border border-border bg-surface/70 px-3.5 py-2.5 text-sm
                           focus:outline-none focus:border-primary/60 transition-colors">
                <option value="">همه وضعیت‌ها</option>
                @foreach ($statuses as $statusCase)
                    <option value="{{ $statusCase->value }}">{{ $statusCase->value }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- ================= Posts List: Mobile Cards (< md) ================= --}}
    <div class="grid gap-3 md:hidden">
        @forelse ($posts as $post)
            <div class="glass rounded-2xl p-4 space-y-3">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 text-[11px] text-muted">
                            <span class="font-bold">#{{ $post->id }}</span>
                            <span>•</span>
                            <span class="truncate">{{ $post->user?->name ?? '-' }}</span>
                        </div>
                        <h3 class="font-bold text-sm mt-1 leading-snug break-words">{{ $post->title }}</h3>
                    </div>
                    <span class="inline-flex items-center text-[11px] font-bold text-primary
                                 bg-primary/10 border border-primary/20 rounded-full px-2.5 py-0.5 shrink-0">
                        {{ $post->status->value }}
                    </span>
                </div>

                <div class="text-xs text-muted flex items-center justify-between pt-0.5">
                    <span>تاریخ انتشار:</span>
                    <span dir="ltr" class="text-[11px]">{{ $post->published_at?->format('Y-m-d H:i') ?? '-' }}</span>
                </div>

                @if ($authUser->can('update', $post) || $authUser->can('delete', $post))
                    <div class="pt-2.5 border-t border-border/70 flex items-center gap-2">
                        @can('update', $post)
                            <button type="button" wire:click="edit({{ $post->id }})"
                                    class="flex-1 rounded-xl border border-primary/30 bg-primary/10 text-primary
                                           hover:bg-primary hover:text-on-primary py-2 text-xs font-bold transition-colors cursor-pointer">
                                ویرایش
                            </button>
                        @endcan
                        @can('delete', $post)
                            <button type="button" wire:click="delete({{ $post->id }})"
                                    wire:confirm="آیا از حذف این پست مطمئن هستید؟"
                                    class="flex-1 rounded-xl border border-red-500/30 bg-red-500/10 text-red-500
                                           hover:bg-red-500 hover:text-white py-2 text-xs font-bold transition-colors cursor-pointer">
                                حذف
                            </button>
                        @endcan
                    </div>
                @endif
            </div>
        @empty
            <div class="glass rounded-2xl p-8 text-center text-xs sm:text-sm text-muted">پستی یافت نشد.</div>
        @endforelse
    </div>

    {{-- ================= Posts List: Desktop Table (>= md) ================= --}}
    <div class="hidden md:block glass rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start border-collapse">
                <thead>
                    <tr class="border-b border-border bg-foreground/[0.03] text-xs text-muted">
                        <th class="py-3.5 px-4 font-bold">ID</th>
                        <th class="py-3.5 px-4 font-bold">عنوان</th>
                        <th class="py-3.5 px-4 font-bold">نویسنده</th>
                        <th class="py-3.5 px-4 font-bold">وضعیت</th>
                        <th class="py-3.5 px-4 font-bold">تاریخ انتشار</th>
                        <th class="py-3.5 px-4 font-bold">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-foreground/[0.02] transition-colors">
                            <td class="py-3.5 px-4 text-muted font-medium">#{{ $post->id }}</td>
                            <td class="py-3.5 px-4 font-bold max-w-xs truncate">{{ $post->title }}</td>
                            <td class="py-3.5 px-4 text-muted">{{ $post->user?->name ?? '-' }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center text-xs font-bold text-primary
                                             bg-primary/10 border border-primary/20 rounded-full px-3 py-0.5">
                                    {{ $post->status->value }}
                                </span>
                            </td>
                            <td dir="ltr" class="py-3.5 px-4 text-muted text-xs text-start">
                                {{ $post->published_at?->format('Y-m-d H:i') ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    @can('update', $post)
                                        <button type="button" wire:click="edit({{ $post->id }})"
                                                class="rounded-xl border border-primary/30 bg-primary/10 text-primary
                                                       hover:bg-primary hover:text-on-primary px-3 py-1.5 text-xs font-bold transition-colors cursor-pointer">
                                            ویرایش
                                        </button>
                                    @endcan
                                    @can('delete', $post)
                                        <button type="button" wire:click="delete({{ $post->id }})"
                                                wire:confirm="آیا از حذف این پست مطمئن هستید؟"
                                                class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-500
                                                       hover:bg-red-500 hover:text-white px-3 py-1.5 text-xs font-bold transition-colors cursor-pointer">
                                            حذف
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-4 text-center text-muted">پستی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= Pagination ================= --}}
    @if ($posts->hasPages())
        <div class="pt-1">{{ $posts->links() }}</div>
    @endif

    @endif
</div>
