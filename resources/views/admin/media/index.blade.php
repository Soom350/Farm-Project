@extends('layouts.admin')
@section('content')
<form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="form">
    @csrf
    <div class="field"><label>{{ __('admin.media.from_device') }}</label><input class="form-control" type="file" name="file" required></div>
    <button class="btn btn--primary" type="submit">{{ __('admin.media.import') }}</button>
</form>
<div class="products-track products-track--grid">
    @foreach($images as $image)
        <article class="service-card">
            <img src="{{ $image['url'] }}" alt="{{ $image['name'] }}" style="width:100%;height:140px;object-fit:cover">
            <p><code>{{ $image['path'] }}</code></p>
        </article>
    @endforeach
</div>
@endsection
