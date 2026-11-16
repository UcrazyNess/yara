<?php

namespace App\Livewire\Dashboard;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Auth extends Component
{
    public string $mode = 'login';

    public string $name = '';

    public string $phone = '';

    public string $password = '';

    public string $password_confirmation = '';


    public function logout()
    {
        AuthFacade::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect()->route('auth');
    }

    public function setMode(string $mode): void
    {
        if (! in_array($mode, ['login', 'register'], true)) {
            return;
        }

        $this->resetValidation();
        $this->reset([
            'name',
            'phone',
            'password',
            'password_confirmation',
        ]);

        $this->mode = $mode;
    }

    public function register()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => UserRole::USER,
        ]);

        AuthFacade::login($user);

        request()->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function login()
    {
        $validated = $this->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $authenticated = AuthFacade::attempt([
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => UserRole::USER->value,
        ]);

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'phone' => 'شماره موبایل یا رمز عبور اشتباه است.',
            ]);
        }

        request()->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function render()
    {
        return view('livewire.dashboard.auth');
    }
}
