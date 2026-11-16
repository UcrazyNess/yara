<div>
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold">
            @if($mode === 'index')
                سؤال‌های من
            @elseif($mode === 'create')
                ثبت سؤال جدید
            @else
                گفت‌وگوی سؤال
            @endif
        </h2>

        @if($mode === 'index')
            <button wire:click="setMode('create')">
                ثبت سؤال جدید
            </button>
        @else
            <button wire:click="setMode('index')">
                بازگشت
            </button>
        @endif
    </div>

    @if(session()->has('success'))
        <div class="p-3 mb-4 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Questions List --}}
    @if($mode === 'index')

        @forelse($questions as $item)
            <div wire:key="question-{{ $item->id }}"
                 class="border rounded-xl p-4 mb-3">

                <div class="flex justify-between">
                    <h3>{{ $item->title }}</h3>
                    <span>{{ $item->status->value }}</span>
                </div>

                <div class="text-sm mt-2">
                    نوع: {{ $item->type->value }}
                    |
                    پیام‌ها: {{ $item->messages_count }}
                </div>

                <button
                    wire:click="openQuestion({{ $item->id }})"
                    class="mt-3"
                >
                    مشاهده گفت‌وگو
                </button>
            </div>
        @empty
            <p>هنوز سؤالی ثبت نکرده‌اید.</p>
        @endforelse

        {{ $questions->links() }}

    {{-- Create Question --}}
    @elseif($mode === 'create')

        <form wire:submit="createQuestion" class="space-y-4">

            <div>
                <label>عنوان سؤال</label>
                <input wire:model="title" type="text">

                @error('title')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>متن سؤال</label>
                <textarea wire:model="body" rows="6"></textarea>

                @error('body')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>نوع سؤال</label>
                <select wire:model="type">
                    <option value="normal">عادی</option>
                    <option value="force">فوری</option>
                </select>

                @error('type')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove>ثبت سؤال</span>
                <span wire:loading>در حال ثبت...</span>
            </button>
        </form>

    {{-- Conversation --}}
    @elseif($mode === 'show' && $question)

        <div class="border rounded-xl p-4 mb-5">
            <h3 class="font-bold">{{ $question->title }}</h3>
            <p>وضعیت: {{ $question->status->value }}</p>
            <p>نوع: {{ $question->type->value }}</p>
        </div>

        <div class="space-y-4">
            @forelse($question->rootMessages as $message)

                <div wire:key="message-{{ $message->id }}"
                     class="border rounded-xl p-4">

                    <div class="flex justify-between mb-3">
                        <strong>{{ $message->writer?->name ?? 'کاربر' }}</strong>

                        <span>
                            {{ $message->owner->value === 'lawyer' ? 'وکیل' : 'کاربر' }}
                        </span>
                    </div>

                    <p class="whitespace-pre-wrap">{{ $message->body }}</p>

                    <button
                        type="button"
                        wire:click="replyTo({{ $message->id }})"
                        class="mt-3"
                    >
                        پاسخ به پیام
                    </button>

                    @foreach($message->replies as $reply)
                        <div wire:key="reply-{{ $reply->id }}"
                             class="mr-5 mt-4 border-r-2 pr-4">

                            <strong>
                                {{ $reply->writer?->name ?? 'کاربر' }}
                            </strong>

                            <span>
                                {{ $reply->owner->value === 'lawyer' ? 'وکیل' : 'کاربر' }}
                            </span>

                            <p class="whitespace-pre-wrap mt-2">
                                {{ $reply->body }}
                            </p>
                        </div>
                    @endforeach

                </div>

            @empty
                <p>هنوز پیامی وجود ندارد.</p>
            @endforelse
        </div>

        {{-- Send Message --}}
        <div class="border rounded-xl p-4 mt-6">

            @if($replyToId)
                <div class="mb-3">
                    پاسخ به پیام شماره {{ $replyToId }}

                    <button type="button" wire:click="cancelReply">
                        لغو
                    </button>
                </div>
            @endif

            <form wire:submit="sendMessage">

                <textarea
                    wire:model="body"
                    rows="5"
                    placeholder="پیام خود را بنویسید..."
                ></textarea>

                @error('body')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror

                <button type="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove>ارسال پیام</span>
                    <span wire:loading>در حال ارسال...</span>
                </button>
            </form>
        </div>

    @endif
</div>
