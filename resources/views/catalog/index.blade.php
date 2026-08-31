@extends('layouts.app')
@php($pageTitle = __('site.products.title').' | Timbuktu Farming')
@section('content')
<section class="services" aria-labelledby="products-title">
    <header class="services__header" data-reveal>
        <p class="services__eyebrow">{{ __('site.products.eyebrow') }}</p>
        <h1 class="services__title" id="products-title">{{ __('site.products.title') }}</h1>
        <p class="services__lead">{{ __('site.products.lead') }}</p>
    </header>
    <div class="catalog-toolbar">
        <form method="get" action="{{ route('products') }}" class="form catalog-toolbar__form">
            <div class="catalog-toolbar__fields">
                <div class="field">
                    <label for="q">{{ __('site.products.search') }}</label>
                    <input class="form-control" id="q" name="q" type="text" value="{{ $filters['q'] }}" placeholder="{{ __('site.products.search') }}">
                </div>
                <div class="field">
                    <label for="category">{{ __('site.products.category') }}</label>
                    <select class="form-control" id="category" name="category">
                        <option value="">{{ __('admin.status.all') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat['slug'] }}" @selected($filters['category'] === $cat['slug'])>{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="availability">{{ __('site.products.availability') }}</label>
                    <select class="form-control" id="availability" name="availability">
                        <option value="">{{ __('admin.status.all') }}</option>
                        @foreach(['in_stock','out_of_stock','backorder','preorder','discontinued'] as $k)
                            <option value="{{ $k }}" @selected($filters['availability'] === $k)>{{ __('catalog.avail.'.$k) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="min_price">{{ __('site.products.min_price') }}</label>
                    <input class="form-control" id="min_price" name="min_price" type="number" step="0.01" value="{{ $filters['min_price'] }}">
                </div>
                <div class="field">
                    <label for="max_price">{{ __('site.products.max_price') }}</label>
                    <input class="form-control" id="max_price" name="max_price" type="number" step="0.01" value="{{ $filters['max_price'] }}">
                </div>
            </div>
            <div class="catalog-toolbar__actions">
                <button class="btn btn--primary" type="submit">{{ __('admin.common.apply') }}</button>
                <a class="btn btn--secondary" href="{{ route('products') }}">{{ __('admin.common.reset') }}</a>
            </div>
        </form>
    </div>
    <div class="products-carousel products-carousel--grid">
        <div class="products-viewport">
            <div class="products-track products-track--grid">
                @forelse($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p class="empty-state">{{ __('admin.products.none') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
