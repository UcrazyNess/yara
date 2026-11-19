<div>
    <h2>مدیریت پست‌ها</h2>

    @if (session()->has('message'))
        <div style="color: green; margin-bottom: 12px;">
            {{ session('message') }}
        </div>
    @endif

    <div style="margin-bottom: 12px;">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="جستجو در عنوان یا متن..."
        >

        <select wire:model.live="statusFilter">
            <option value="">همه وضعیت‌ها</option>
            @foreach ($statuses as $statusCase)
                <option value="{{ $statusCase->value }}">{{ $statusCase->value }}</option>
            @endforeach
        </select>

        @can('create', \App\Models\Post::class)
            <button type="button" wire:click="create">ایجاد پست جدید</button>
        @endcan
    </div>

    @if ($showForm)
        <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
            <h3>{{ $editingPostId ? 'ویرایش پست' : 'ایجاد پست جدید' }}</h3>

            <form wire:submit.prevent="save">
                <div>
                    <label>عنوان:</label><br>
                    <input type="text" wire:model="title">
                    @error('title') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                <br>

                <div>
                    <label>متن پست:</label><br>
                    <textarea rows="6" cols="60" wire:model="body"></textarea>
                    @error('body') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                <br>

                <div>
                    <label>وضعیت:</label><br>
                    <select wire:model="status">
                        @foreach ($statuses as $statusCase)
                            <option value="{{ $statusCase->value }}">{{ $statusCase->value }}</option>
                        @endforeach
                    </select>
                    @error('status') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                <br>

                <div>
                    <label>تاریخ انتشار (اختیاری):</label><br>
                    <input type="datetime-local" wire:model="published_at">
                    @error('published_at') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                <br>

                <button type="submit">ذخیره</button>
                <button type="button" wire:click="cancelForm">انصراف</button>
            </form>
        </div>
    @endif

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>عنوان</th>
                <th>نویسنده</th>
                <th>وضعیت</th>
                <th>تاریخ انتشار</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->user?->name ?? '-' }}</td>
                    <td>{{ $post->status->value }}</td>
                    <td>{{ $post->published_at?->format('Y-m-d H:i') ?? '-' }}</td>
                    <td>
                        @can('update', $post)
                            <button type="button" wire:click="edit({{ $post->id }})">ویرایش</button>
                        @endcan

                        @can('delete', $post)
                            <button
                                type="button"
                                wire:click="delete({{ $post->id }})"
                                wire:confirm="آیا از حذف این پست مطمئن هستید؟"
                            >
                                حذف
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">پستی یافت نشد.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 12px;">
        {{ $posts->links() }}
    </div>
</div>
