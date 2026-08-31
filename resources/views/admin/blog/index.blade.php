@extends('layouts.admin')
@section('content')
<a class="btn btn--primary" href="{{ route('admin.blog.create') }}">{{ __('admin.blog.new') }}</a>
<div class="admin-table-wrap">
<table class="admin-table">
    <thead><tr><th>{{ __('admin.common.title') }}</th><th>{{ __('admin.common.status') }}</th><th></th></tr></thead>
    <tbody>
        @foreach($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->status }}</td>
                <td>
                    <a class="btn btn--secondary btn--sm" href="{{ route('admin.blog.edit', $post->post_id) }}">{{ __('admin.common.edit') }}</a>
                    <form method="post" action="{{ route('admin.blog.destroy', $post->post_id) }}" onsubmit="return confirm(@json(__('admin.common.confirm_delete')))">
                        @csrf @method('DELETE')
                        <button class="btn btn--secondary btn--sm" type="submit">{{ __('admin.common.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection
