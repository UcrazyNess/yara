<?php

namespace App\Livewire\Dashboard\Admin;

use App\Livewire\Auth as DashboardAuth;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Question;
use App\Models\User;
use Livewire\Component;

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
        $authUser = auth()->user();
        $siteProfile = Profile::query()->first();

        return view('livewire.dashboard.admin.workspace', [
            'authUser' => $authUser,
            'siteProfile' => $siteProfile,
            'stats' => [
                'users_count' => User::count(),
                'questions_count' => Question::count(),
                'posts_count' => Post::count(),
            ],
        ]);
    }
}
