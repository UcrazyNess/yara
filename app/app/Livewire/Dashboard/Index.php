<?php

namespace App\Livewire\Dashboard;

use App\Enums\UserRole;
use App\Http\Resources\UserResource;
use App\Livewire\Dashboard\Auth as DashboardAuth;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public function mount()
    {
        if (! Auth::check()) {
            $this->redirect('/auth');
            return;
        }

        abort_unless(
            Auth::user()->role === UserRole::USER,
            403
        );
    }

    public function logout(DashboardAuth $auth): void
    {
        $auth->logout();

        $this->redirect('/auth');
    }

    public function render()
    {
        return view('livewire.dashboard.index', [
            'user' => new UserResource(Auth::user()),
        ]);
    }
}
