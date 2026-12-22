<?php

namespace App\Livewire\Dashboard\Admin;


use App\Enums\PostStatus;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PostsManager extends Component
{
    use WithPagination;
    use WithFileUploads;
    public string $search = '';
    public string $statusFilter = '';

    public $editorImage;
    public bool $showForm = false;
    public ?int $editingPostId = null;

    public string $title = '';
    public string $body = '';
    public string $status = '';
    public ?string $published_at = null;

    public function mount(): void
    {
        if (! (auth()->user()->isAdmin() || auth()->user()->isLawyer())) {
            abort(403);
        }

        $this->status = PostStatus::DRAFT->value;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize('create', Post::class);

        $this->resetValidation();
        $this->reset(['editingPostId', 'title', 'body', 'published_at']);
        $this->status = PostStatus::DRAFT->value;
        $this->showForm = true;
    }

    public function edit(int $postId): void
    {
        $post = Post::findOrFail($postId);
        $this->authorize('update', $post);

        $this->resetValidation();
        $this->editingPostId = $post->id;
        $this->title = $post->title;
        $this->body = $post->body;
        $this->status = $post->status->value;
        $this->published_at = $post->published_at?->format('Y-m-d\TH:i');
        $this->showForm = true;
    }

    public function updatedEditorImage(): void
    {
        $this->validate([
            'editorImage' => ['image', 'max:2048'], // حداکثر ۲ مگابایت
        ]);

        $path = $this->editorImage->store('posts', 'public');
        $url = Storage::disk('public')->url($path);

        $this->reset('editorImage');

        $this->dispatch('post-image-uploaded', url: $url);
    }
    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::enum(PostStatus::class)],
            'published_at' => ['nullable', 'date'],
        ]);

        $publishedAt = ! empty($validated['published_at'])
            ? Carbon::parse($validated['published_at'])
            : ($validated['status'] === PostStatus::PUBLISHED->value ? now() : null);

        if ($this->editingPostId) {
            $post = Post::findOrFail($this->editingPostId);
            $this->authorize('update', $post);

            $post->update([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'status' => $validated['status'],
                'published_at' => $publishedAt,
            ]);

            session()->flash('message', 'پست با موفقیت بروزرسانی شد.');
        } else {
            $this->authorize('create', Post::class);

            auth()->user()->posts()->create([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'status' => $validated['status'],
                'published_at' => $publishedAt,
            ]);

            session()->flash('message', 'پست جدید با موفقیت ایجاد شد.');
        }

        $this->cancelForm();
    }

    public function delete(int $postId): void
    {
        $post = Post::findOrFail($postId);
        $this->authorize('delete', $post);

        $post->delete();
        session()->flash('message', 'پست با موفقیت حذف شد.');
    }

    public function cancelForm(): void
    {
        $this->resetValidation();
        $this->reset(['showForm', 'editingPostId', 'title', 'body', 'published_at']);
        $this->status = PostStatus::DRAFT->value;
    }

    public function render()
    {
        $posts = Post::query()
            ->with('user')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('body', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

            $authUser = auth()->user();
        return view('livewire.dashboard.admin.posts-manager', [
            "authUser"=>$authUser,
            'posts' => $posts,
            'statuses' => PostStatus::cases(),
        ]);
    }
}
