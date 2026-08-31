@extends('layouts.admin')
@section('content')
<form method="post" action="{{ $post->exists ? route('admin.blog.update', $post->post_id) : route('admin.blog.store') }}" class="form">
    @csrf
    @if($post->exists) @method('PUT') @endif
    <div class="field"><label>{{ __('admin.common.title') }}</label><input class="form-control" name="title" value="{{ old('title', $post->title) }}" required></div>
    <div class="field"><label>Slug</label><input class="form-control" name="slug" value="{{ old('slug', $post->slug) }}"></div>
    <div class="field"><label>Excerpt</label><textarea class="form-control" name="excerpt">{{ old('excerpt', $post->excerpt) }}</textarea></div>
    <div class="field"><label>Content</label><textarea class="form-control" name="content" rows="8">{{ old('content', $post->content) }}</textarea></div>
    <div class="grid grid--2">
        <div class="field">
            <label>Category</label>
            <select class="form-control" name="category">
                @foreach(['news','recipes','events'] as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $post->category)===$cat)>{{ __('site.blog.cat.'.$cat) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Author</label><input class="form-control" name="author" value="{{ old('author', $post->author ?: 'Admin') }}"></div>
        <div class="field"><label>Published</label><input class="form-control" type="date" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}"></div>
        <div class="field"><label>Minutes</label><input class="form-control" type="number" name="read_minutes" value="{{ old('read_minutes', $post->read_minutes ?: 1) }}"></div>
        <div class="field"><label>Image</label><input class="form-control" name="image" value="{{ old('image', $post->image) }}"></div>
        <div class="field"><label>Alt</label><input class="form-control" name="image_alt" value="{{ old('image_alt', $post->image_alt) }}"></div>
        <div class="field">
            <label>{{ __('admin.common.status') }}</label>
            <select class="form-control" name="status">
                @foreach(['draft','published','archived'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $post->status)===$st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Video URL</label><input class="form-control" name="video_url" value="{{ old('video_url', $post->video_url) }}"></div>
    </div>
    <button class="btn btn--primary" type="submit">{{ __('admin.common.save') }}</button>
</form>
@endsection
