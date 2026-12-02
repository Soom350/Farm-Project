@extends('layouts.app')
@php($pageTitle = $product->name.' | Timbuktu Farming')
@section('content')
<section class="services" aria-labelledby="product-title">
    <header class="services__header">
        <p class="services__eyebrow">{{ __('site.product.eyebrow') }}</p>
        <h1 class="services__title" id="product-title">{{ $product->name }}</h1>
        <p class="services__lead">{{ $product->short_description }}</p>
    </header>
    <div class="product-detail">
        @if($product->image)
            <div class="product-detail__media">
                <img class="product-detail__image" src="{{ site_asset($product->image) }}" alt="{{ $product->name }}" width="800" height="600">
            </div>
        @endif
        <div class="product-detail__info">
            <article class="service-card">
                <div class="service-card__body">
                    <h2 class="service-card__title">{{ __('site.product.refs_price') }}</h2>
                    <div class="product-detail__specs">
                        <div><span>{{ __('site.products.sku') }}</span><strong>{{ $product->sku }}</strong></div>
                        <div><span>{{ __('site.products.price') }}</span><strong>{{ money((float)$product->price, $product->currency) }}@if($product->unit) / {{ $product->unit }}@endif</strong></div>
                        <div><span>{{ __('site.products.availability') }}</span><strong>{{ availability_label($product->availability) }}</strong></div>
                    </div>
                    <form method="post" action="{{ route('cart.update') }}" class="actions">
                        @csrf
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="sku" value="{{ $product->sku }}">
                        <div class="field">
                            <label for="qty">{{ __('site.cart.qty') }}</label>
                            <input class="form-control form-control--sm" id="qty" name="qty" type="number" min="1" value="1">
                        </div>
                        <button class="btn btn--primary" type="submit">{{ __('site.products.add_to_cart') }}</button>
                    </form>
                </div>
            </article>
        </div>
    </div>
    @if($related->count())
        <h2>{{ __('site.product.related') }}</h2>
        <div class="products-track products-track--grid">
            @foreach($related as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
</section>
@endsection
