<?php

namespace App\Livewire\Dashboard\Admin;

use App\Models\Profile as ProfileModel;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads;

    public ProfileModel $profile;

    public ?string $name = null;
    public ?string $phone = null;
    public $profile_picture;
    public $certificate_picture;

    public function mount(?ProfileModel $profile = null): void
    {
        // دریافت تک‌پروفایل سامانه (یا پروفایل ارسال‌شده)
        $resolvedProfile = $profile?->exists
            ? $profile
            : ProfileModel::query()->first();

        if (! $resolvedProfile) {
            $resolvedProfile = ProfileModel::query()->create([
                'name' => auth()->user()?->name ?? '',
                'phone' => auth()->user()?->phone,
            ]);
        }

        $this->authorize('update', $resolvedProfile);

        $this->profile = $resolvedProfile;
        $this->name = $resolvedProfile->name;
        $this->phone = $resolvedProfile->phone;
    }

    public function update(): void
    {
        $this->authorize('update', $this->profile);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'profile_picture' => ['nullable', 'image', 'max:2048'],
            'certificate_picture' => ['nullable', 'image', 'max:2048'],
        ]);

        // ذخیره تصویر پروفایل جدید در صورت آپلود
        if ($this->profile_picture) {
            if ($this->profile->profile_picture) {
                Storage::disk('public')->delete($this->profile->profile_picture);
            }
            $validated['profile_picture'] = $this->profile_picture->store('profiles', 'public');
        } else {
            unset($validated['profile_picture']);
        }

        // ذخیره تصویر مدرک جدید در صورت آپلود
        if ($this->certificate_picture) {
            if ($this->profile->certificate_picture) {
                Storage::disk('public')->delete($this->profile->certificate_picture);
            }
            $validated['certificate_picture'] = $this->certificate_picture->store('certificates', 'public');
        } else {
            unset($validated['certificate_picture']);
        }

        $this->profile->update($validated);
        $this->profile->refresh();

        $this->reset(['profile_picture', 'certificate_picture']);

        session()->flash('message', 'پروفایل سامانه با موفقیت بروزرسانی شد.');
    }

    public function render()
    {
        return view('livewire.dashboard.admin.profile', [
            'authUser' => auth()->user(),
            'profile' => $this->profile,
        ]);
    }
}
