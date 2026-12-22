<?php
namespace App\Livewire\Dashboard\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithPagination;

class UsersManager extends Component
{
    use WithPagination;

    public string $search = '';

    // حالت فرم ایجاد یا ویرایش
    public bool $showForm = false;
    public ?int $editingUserId = null;

    public string $name = '';
    public string $phone = '';
    public string $password = '';
    public string $role = '';

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
        $this->role = UserRole::USER->value;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize('create', User::class);

        $this->resetValidation();
        $this->reset(['editingUserId', 'name', 'phone', 'password']);
        $this->role = UserRole::USER->value;
        $this->showForm = true;
    }

    public function edit(int $userId): void
    {
        $targetUser = User::findOrFail($userId);
        $this->authorize('update', $targetUser);

        $this->resetValidation();
        $this->editingUserId = $targetUser->id;
        $this->name = $targetUser->name;
        $this->phone = $targetUser->phone;
        $this->password = '';
        $this->role = $targetUser->role->value;
        $this->showForm = true;
    }

    public function save(): void
    {
        if ($this->editingUserId) {
            $targetUser = User::findOrFail($this->editingUserId);
            $this->authorize('update', $targetUser);

            $rules = [
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:50', Rule::unique('users', 'phone')->ignore($targetUser->id)],
                'password' => ['nullable', Password::defaults()],
            ];

            // فقط سوپرادمین اجازه تغییر نقش دارد
            if (auth()->user()->isSuperAdmin()) {
                $rules['role'] = ['required', Rule::enum(UserRole::class)];
            }

            $validated = $this->validate($rules);

            if (empty($validated['password'])) {
                unset($validated['password']);
            }

            if (! auth()->user()->isSuperAdmin()) {
                unset($validated['role']);
            }

            $targetUser->update($validated);
            session()->flash('message', 'اطلاعات کاربر با موفقیت بروزرسانی شد.');
        } else {
            $this->authorize('create', User::class);

            $validated = $this->validate([
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:50', Rule::unique('users', 'phone')],
                'password' => ['required', Password::defaults()],
                'role' => ['required', Rule::enum(UserRole::class)],
            ]);

            User::create($validated);
            session()->flash('message', 'کاربر جدید با موفقیت ایجاد شد.');
        }

        $this->cancelForm();
    }

    public function delete(int $userId): void
    {
        $targetUser = User::findOrFail($userId);
        $this->authorize('delete', $targetUser);

        $targetUser->delete();
        session()->flash('message', 'کاربر با موفقیت حذف شد.');
    }

    public function cancelForm(): void
    {
        $this->resetValidation();
        $this->reset(['showForm', 'editingUserId', 'name', 'phone', 'password']);
        $this->role = UserRole::USER->value;
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(15);
        $authUser = auth()->user();

        return view('livewire.dashboard.admin.users-manager', [
        'authUser' =>$authUser,
            'users' => $users,
            'roles' => UserRole::cases(),
        ]);
    }
}
