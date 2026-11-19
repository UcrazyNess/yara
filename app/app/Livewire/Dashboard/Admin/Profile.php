<?php
namespace App\Livewire\Dashboard\Admin;

use Livewire\Component;
use App\Models\Profile as ProfileModel ;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;


class Profile extends Component
{
    use WithFileUploads;

    public ProfileModel $profile;

    public $name;
    public $phone;
    public $profile_picture;
    public $certificate_picture;

    public function mount(ProfileModel $profile)
    {
        // بررسی دسترسی بر اساس پالیسی
        $this->authorize('update', $profile);

        $this->profile = $profile;
        $this->name = $profile->name;
        $this->phone = $profile->phone;
    }

    public function update()
    {
        $this->authorize('update', $this->profile);

        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'profile_picture' => 'nullable|image|max:2048', // حداکثر 2 مگابایت
            'certificate_picture' => 'nullable|image|max:2048',
        ]);

        // ذخیره عکس پروفایل جدید در صورت آپلود
        if ($this->profile_picture) {
            if ($this->profile->profile_picture) {
                Storage::disk('public')->delete($this->profile->profile_picture);
            }
            $validated['profile_picture'] = $this->profile_picture->store('profiles', 'public');
        } else {
            unset($validated['profile_picture']);
        }

        // ذخیره عکس مدرک جدید در صورت آپلود
        if ($this->certificate_picture) {
            if ($this->profile->certificate_picture) {
                Storage::disk('public')->delete($this->profile->certificate_picture);
            }
            $validated['certificate_picture'] = $this->certificate_picture->store('certificates', 'public');
        } else {
            unset($validated['certificate_picture']);
        }

        $this->profile->update($validated);

        session()->flash('message', 'پروفایل با موفقیت بروزرسانی شد.');
    }

    public function render()
    {
        return view('livewire.dashboard.admin.profile');
    }
}
