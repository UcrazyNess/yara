<?php

namespace App\Livewire\Dashboard\Admin;

use App\Models\Post;
use App\Models\Question;
use App\Models\User;
use Livewire\Component;
use App\Livewire\Auth as DashboardAuth;

class Workspace extends Component
{
    public string $activeTab = 'overview';

    public function mount(): void
    {
        $user = auth()->user();

        if (! $user || (! $user->isAdmin() && ! $user->isLawyer())) {
            abort(403);
        }
    }
public function logout(DashboardAuth $auth): void
    {
        $auth->logout();

        $this->redirect('/auth');
    }
    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        $authUser = auth()->user()->load('profile');

        return view('livewire.dashboard.admin.workspace', [
            'authUser' => $authUser,
            'stats' => [
                'users_count' => User::count(),
                'questions_count' => Question::count(),
                'posts_count' => Post::count(),
            ],
        ]);
    }
}
