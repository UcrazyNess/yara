<?php

namespace App\Livewire\Dashboard;

use App\Enums\PostStatus;
use App\Http\Resources\PostResource;
use App\Http\Resources\ProfileResource;
use App\Models\Post;
use App\Models\Profile;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $profile = Profile::query()
            ->with('user:id,name')
            ->first();

        $posts = Post::query()
            ->with('user:id,name')
            ->latest()
            ->limit(5)
            ->get();

        return view('livewire.dashboard.index', [
            'profile' => $profile
                ? ProfileResource::make($profile)->resolve()
                : null,

            'stats' => [
                'total_posts' => Post::count(),

                'published_posts' => Post::where(
                    'status',
                    PostStatus::PUBLISHED
                )->count(),

                'draft_posts' => Post::where(
                    'status',
                    PostStatus::DRAFT
                )->count(),

                'ready_posts' => Post::where(
                    'status',
                    PostStatus::READY_TO_PUBLISH
                )->count(),
            ],
        ]);
    }
}
