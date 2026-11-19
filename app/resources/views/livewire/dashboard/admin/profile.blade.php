<div>
    <h2>ویرایش پروفایل</h2>

    @if (session()->has('message'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="update">
        <div>
            <label>نام:</label><br>
            <input type="text" wire:model="name">
            @error('name') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <br>

        <div>
            <label>تلفن:</label><br>
            <input type="text" wire:model="phone">
            @error('phone') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <br>

        <div>
            <label>تصویر پروفایل:</label><br>
            @if ($profile->profile_picture)
                <img src="{{ asset('storage/' . $profile->profile_picture) }}" width="100" alt="Profile Picture"><br>
            @endif
            <input type="file" wire:model="profile_picture">
            @error('profile_picture') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <br>

        <div>
            <label>تصویر مدرک:</label><br>
            @if ($profile->certificate_picture)
                <img src="{{ asset('storage/' . $profile->certificate_picture) }}" width="100" alt="Certificate Picture"><br>
            @endif
            <input type="file" wire:model="certificate_picture">
            @error('certificate_picture') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <br>

        <button type="submit">ذخیره تغییرات</button>
    </form>
</div>
