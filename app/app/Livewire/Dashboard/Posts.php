<?php

namespace App\Livewire\Dashboard;

use App\Enums\PostStatus;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class Posts extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function getPostsQuery(): Builder
    {
        return Post::query()
            ->where('status', PostStatus::PUBLISHED)
            ->with('user:id,name')
            ->when($this->search, function (Builder $query) {
                $query->where(function (Builder $query) {
                    $query->where('title', 'like', "%{$this->search}%")
                        ->orWhere('body', 'like', "%{$this->search}%");
                });
            })
            ->latest('published_at');
    }

    public function render()
    {
        $posts = $this->getPostsQuery()->paginate($this->perPage);

        return view('livewire.dashboard.posts', [
            'posts' => PostResource::collection($posts),
        ])->layout('layouts.app');
    }
}
