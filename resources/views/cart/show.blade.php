@extends('layouts.app')
@php($pageTitle = __('site.cart.title').' | Timbuktu Farming')
@section('content')
<section class="services" aria-labelledby="cart-title">
    <header class="services__header">
        <p class="services__eyebrow">{{ __('site.cart.title') }}</p>
        <h1 class="services__title" id="cart-title">{{ __('site.cart.title') }}</h1>
        <p class="services__lead">{{ __('site.cart_page.lead') }}</p>
    </header>
    <article class="service-card">
        <div class="service-card__body">
            @if(! count($totals['items']))
                <div class="empty-state">
                    <p>{{ __('site.cart.empty') }}</p>
                    <a class="btn btn--primary" href="{{ route('products') }}">{{ __('site.cart_page.browse') }}</a>
                </div>
            @else
                <div class="cart-lines">
                    @foreach($totals['items'] as $it)
                        @php($p = $it['product'])
                        <article class="cart-line">
                            <img class="cart-line__img" src="{{ asset_or_placeholder($p['image'] ?? '') }}" alt="{{ $p['name'] }}" width="72" height="72" loading="lazy">
                            <div class="cart-line__info">
                                <h3 class="cart-line__title">{{ $p['name'] }}</h3>
                                <p class="cart-line__meta">{{ money((float)$p['price'], $p['currency']) }} × {{ $it['qty'] }}</p>
                            </div>
                            <p class="cart-line__total">{{ money((float)$it['line_total'], $p['currency']) }}</p>
                            <div class="cart-line__actions">
                                <form method="post" action="{{ route('cart.update') }}" class="form-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="sku" value="{{ $p['sku'] }}">
                                    <input class="form-control form-control--sm" name="qty" type="number" min="0" value="{{ $it['qty'] }}">
                                    <button class="btn btn--primary btn--sm" type="submit">{{ __('site.cart_page.update') }}</button>
                                </form>
                                <form method="post" action="{{ route('cart.update') }}">
                                    @csrf
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="sku" value="{{ $p['sku'] }}">
                                    <button class="btn btn--secondary btn--sm" type="submit">{{ __('site.cart.remove', ['name' => $p['name']]) }}</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="cart-summary">
                    <p class="cart-summary__total"><span>{{ __('site.common.total') }}</span><strong>{{ money((float)$totals['subtotal']) }}</strong></p>
                    <div class="actions">
                        <a class="btn btn--primary" href="{{ route('checkout') }}">{{ __('site.cart.checkout') }}</a>
                        <form method="post" action="{{ route('cart.update') }}">
                            @csrf
                            <input type="hidden" name="action" value="clear">
                            <button class="btn btn--secondary" type="submit">{{ __('site.cart_page.clear') }}</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </article>
</section>
@endsection
