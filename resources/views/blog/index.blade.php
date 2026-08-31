@extends('layouts.app')
@php($pageTitle = __('nav.blog').' | Timbuktu Farming')
@section('content')
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __('nav.blog') }}</h1>
    </header>
    <form method="get" class="catalog-toolbar catalog-toolbar--compact">
        <label class="field" style="margin:0;min-width:220px">
            <span class="visually-hidden">{{ __('nav.blog') }}</span>
            <select class="form-control" name="category" onchange="this.form.submit()">
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    </form>
    <div class="blogs-grid">
        @foreach($posts as $post)
            @include('partials.blog-card', ['post' => $post])
        @endforeach
    </div>
</section>
@endsection
