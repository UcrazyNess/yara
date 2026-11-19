<div>
    <h2>مدیریت کاربران</h2>

    @if (session()->has('message'))
        <div style="color: green; margin-bottom: 12px;">
            {{ session('message') }}
        </div>
    @endif

    <div style="margin-bottom: 12px;">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="جستجو بر اساس نام یا شماره...">

        @can('create', \App\Models\User::class)
            <button type="button" wire:click="create">افزودن کاربر جدید</button>
        @endcan
    </div>

    @if ($showForm)
        <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
            <h3>{{ $editingUserId ? 'ویرایش کاربر' : 'ایجاد کاربر جدید' }}</h3>

            <form wire:submit.prevent="save">
                <div>
                    <label>نام:</label><br>
                    <input type="text" wire:model="name">
                    @error('name') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                <br>

                <div>
                    <label>شماره تلفن:</label><br>
                    <input type="text" wire:model="phone">
                    @error('phone') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                <br>

                <div>
                    <label>رمز عبور {{ $editingUserId ? '(در صورت عدم تغییر خالی بگذارید)' : '' }}:</label><br>
                    <input type="password" wire:model="password">
                    @error('password') <span style="color: red;">{{ $message }}</span> @enderror
                </div>

                @if (auth()->user()->isSuperAdmin())
                    <br>
                    <div>
                        <label>نقش:</label><br>
                        <select wire:model="role">
                            @foreach ($roles as $roleCase)
                                <option value="{{ $roleCase->value }}">{{ $roleCase->name }}</option>
                            @endforeach
                        </select>
                        @error('role') <span style="color: red;">{{ $message }}</span> @enderror
                    </div>
                @endif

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
                <th>نام</th>
                <th>تلفن</th>
                <th>نقش</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->role->value }}</td>
                    <td>
                        @can('update', $user)
                            <button type="button" wire:click="edit({{ $user->id }})">ویرایش</button>
                        @endcan

                        @can('delete', $user)
                            <button
                                type="button"
                                wire:click="delete({{ $user->id }})"
                                wire:confirm="آیا از حذف این کاربر مطمئن هستید؟"
                            >
                                حذف
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">کاربری یافت نشد.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 12px;">
        {{ $users->links() }}
    </div>
</div>
