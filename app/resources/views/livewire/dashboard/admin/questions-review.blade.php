<div>
    <h2>بررسی و پاسخ به سوالات</h2>

    @if (session()->has('message'))
        <div style="color: green; margin-bottom: 12px;">
            {{ session('message') }}
        </div>
    @endif

    {{-- جستجو و فیلتر وضعیت --}}
    <div style="margin-bottom: 12px;">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="جستجو عنوان سوال، نام یا شماره کاربر..."
        >

        <select wire:model.live="statusFilter">
            <option value="">همه وضعیت‌ها</option>
            @foreach ($statuses as $statusCase)
                @php
                    $val = $statusCase instanceof \BackedEnum ? $statusCase->value : $statusCase->name;
                @endphp
                <option value="{{ $val }}">{{ $val }}</option>
            @endforeach
        </select>
    </div>

    {{-- جدول لیست سوالات --}}
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>عنوان سوال</th>
                <th>کاربر</th>
                <th>نوع</th>
                <th>وضعیت</th>
                <th>تعداد پیام</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($questions as $question)
                <tr>
                    <td>{{ $question->id }}</td>
                    <td>{{ $question->title }}</td>
                    <td>{{ $question->user?->name }} ({{ $question->user?->phone }})</td>
                    <td>{{ $question->type instanceof \BackedEnum ? $question->type->value : $question->type }}</td>
                    <td>{{ $question->status instanceof \BackedEnum ? $question->status->value : $question->status }}</td>
                    <td>{{ $question->messages_count }}</td>
                    <td>
                        <button type="button" wire:click="selectQuestion({{ $question->id }})">
                            بررسی / پاسخ
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">سوالی یافت نشد.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 10px;">
        {{ $questions->links() }}
    </div>

    <hr>

    {{-- بخش جزئیات و گفتگو برای سوال انتخاب‌شده --}}
    @if ($selectedQuestion)
        <div>
            <h3>جزئیات سوال #{{ $selectedQuestion->id }}: {{ $selectedQuestion->title }}</h3>
            <p>
                کاربر: {{ $selectedQuestion->user?->name }} |
                وضعیت فعلی: {{ $selectedQuestion->status instanceof \BackedEnum ? $selectedQuestion->status->value : $selectedQuestion->status }}
            </p>

            {{-- تغییر وضعیت توسط سوپرادمین --}}
            @if (auth()->user()->isSuperAdmin())
                <div style="margin-bottom: 12px;">
                    <label>تغییر وضعیت سوال:</label>
                    <select wire:model="newQuestionStatus">
                        @foreach ($statuses as $statusCase)
                            @php
                                $val = $statusCase instanceof \BackedEnum ? $statusCase->value : $statusCase->name;
                            @endphp
                            <option value="{{ $val }}">{{ $val }}</option>
                        @endforeach
                    </select>
                    <button type="button" wire:click="updateQuestionStatus">ثبت وضعیت</button>
                </div>
            @endif

            <h4>پیام‌ها</h4>
            @forelse ($selectedQuestion->messages as $msg)
                <div style="border: 1px solid #999; padding: 8px; margin-bottom: 8px;">
                    <div>
                        <strong>{{ $msg->writer?->name ?? 'نامشخص' }}</strong>
                        ({{ $msg->owner instanceof \BackedEnum ? $msg->owner->value : $msg->owner }})
                        - {{ $msg->created_at?->format('Y-m-d H:i') }}

                        @if ($msg->parent_id)
                            <span>| پاسخ به پیام #{{ $msg->parent_id }}</span>
                        @endif
                    </div>

                    @if ($editingMessageId === $msg->id)
                        <div style="margin-top: 6px;">
                            <textarea rows="3" cols="60" wire:model="editingMessageBody"></textarea>
                            @error('editingMessageBody')
                                <div style="color: red;">{{ $message }}</div>
                            @enderror
                            <br>
                            <button type="button" wire:click="updateMessage">ذخیره ویرایش</button>
                            <button type="button" wire:click="cancelEditMessage">انصراف</button>
                        </div>
                    @else
                        <p style="white-space: pre-line;">{{ $msg->body }}</p>
                    @endif

                    <div>
                        @can('create', [\App\Models\Message::class, $selectedQuestion])
                            <button type="button" wire:click="setReplyTo({{ $msg->id }})">پاسخ به این پیام</button>
                        @endcan

                        @can('update', $msg)
                            <button type="button" wire:click="startEditMessage({{ $msg->id }})">ویرایش</button>
                        @endcan

                        @can('delete', $msg)
                            <button
                                type="button"
                                wire:click="deleteMessage({{ $msg->id }})"
                                wire:confirm="آیا از حذف این پیام مطمئن هستید؟"
                            >
                                حذف
                            </button>
                        @endcan
                    </div>
                </div>
            @empty
                <p>هنوز پیامی برای این سوال ثبت نشده است.</p>
            @endforelse

            {{-- فرم ارسال پاسخ جدید --}}
            @can('create', [\App\Models\Message::class, $selectedQuestion])
                <div style="margin-top: 14px;">
                    <h4>ارسال پاسخ جدید</h4>

                    @if ($replyToMessageId)
                        <div style="margin-bottom: 6px;">
                            در حال پاسخ به پیام #{{ $replyToMessageId }}
                            <button type="button" wire:click="setReplyTo(null)">لغو ریپلای</button>
                        </div>
                    @endif

                    <form wire:submit.prevent="sendMessage">
                        <textarea
                            rows="4"
                            cols="60"
                            wire:model="messageBody"
                            placeholder="متن پاسخ را بنویسید..."
                        ></textarea>
                        @error('messageBody')
                            <div style="color: red;">{{ $message }}</div>
                        @enderror
                        <br>
                        <button type="submit">ارسال پاسخ</button>
                    </form>
                </div>
            @endcan
        </div>
    @endif
</div>
