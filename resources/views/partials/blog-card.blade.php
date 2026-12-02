<article class="blog-card">
    <a class="blog-card__media" href="{{ route('blog.show', $post->slug) }}">
        @if($post->image)
            <img src="{{ site_asset($post->image) }}" alt="{{ $post->image_alt ?: $post->title }}" loading="lazy" width="800" height="500">
        @endif
    </a>
    <div class="blog-card__body">
        <p class="blog-card__meta">{{ $post->category }} · {{ $post->published_at?->format('Y-m-d') }}</p>
        <h3 class="blog-card__title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
        <p class="blog-card__excerpt">{{ $post->excerpt }}</p>
    </div>
</article>
