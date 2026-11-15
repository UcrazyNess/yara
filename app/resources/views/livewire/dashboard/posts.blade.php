
<div>
    {{-- Search --}}
    <input
        type="search"
        wire:model.live.debounce.300ms="search"
        placeholder="جستجوی مطالب..."
    >

    {{-- Posts --}}
    @forelse ($posts as $post)
        <article wire:key="post-{{ $post->id }}">
            <h2>{{ $post->title }}</h2>

            <p>{{ $post->body }}</p>
            <time>
                {{ $post->published_at }}
            </time>
        </article>
    @empty
        <p>مطلبی برای نمایش وجود ندارد.</p>
    @endforelse

    {{-- Pagination --}}
    {{ $posts->links() }}
</div>
