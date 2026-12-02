@extends('layouts.app')
@php($pageTitle = $post->title.' | Timbuktu Farming')
@section('content')
<article class="blog-article">
    <p class="services__eyebrow">{{ $post->category }} · {{ $post->published_at?->format('Y-m-d') }}</p>
    <h1 class="services__title">{{ $post->title }}</h1>
    @if($post->image)
        <img class="blog-article__image" src="{{ site_asset($post->image) }}" alt="{{ $post->image_alt }}" width="1200" height="750">
    @endif
    @if($post->excerpt)
        <p class="blog-article__lead">{{ $post->excerpt }}</p>
    @endif
    <div class="blog-article__body">{!! nl2br(e($post->content ?: $post->excerpt)) !!}</div>
    <a class="btn btn--secondary" href="{{ route('blog') }}">{{ __('site.blog.back') }}</a>
</article>
@endsection
