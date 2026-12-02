@extends('layouts.app')
@php($pageTitle = __('site.checkout.eyebrow').' | Timbuktu Farming')
@section('content')
<section class="services">
    <header class="services__header">
        <p class="services__eyebrow">{{ __('site.checkout.eyebrow') }}</p>
        <h1 class="services__title">{{ __('site.checkout.title') }}</h1>
        <p class="services__lead">{{ __('site.checkout.lead') }}</p>
    </header>
    @if($cart['qty_total'] <= 0)
        <article class="service-card"><div class="service-card__body">
            <p>{{ $errors['order'] ?? __('site.checkout.empty') }}</p>
            <a class="btn btn--primary" href="{{ route('products') }}">{{ __('site.cart_page.browse') }}</a>
        </div></article>
    @else
        <article class="service-card"><div class="service-card__body">
            @if($totalsPreview)
                <div class="totals-list">
                    <div><span>{{ __('site.checkout.subtotal') }}</span><span>{{ money((float)$totalsPreview['cart']['subtotal']) }}</span></div>
                    <div><span>{{ __('site.checkout.shipping_est') }}</span><span>{{ money((float)$totalsPreview['shipping']) }}</span></div>
                    <div><span>{{ __('site.checkout.taxes_est') }}</span><span>{{ money((float)$totalsPreview['taxes']) }}</span></div>
                    <div class="is-total"><span>{{ __('site.checkout.total_est') }}</span><span>{{ money((float)$totalsPreview['total']) }}</span></div>
                </div>
            @endif
            @if($errors)
                <div class="alert alert--error" role="alert">
                    <ul class="alert__list">@foreach($errors as $msg)<li>{{ $msg }}</li>@endforeach</ul>
                </div>
            @endif
            <form method="post" action="{{ route('checkout.store') }}" class="form">
                @csrf
                <div class="grid grid--2">
                    <div class="field"><label>{{ __('site.auth.signup.full_name') }}</label><input class="form-control" name="customer_full_name" value="{{ $values['customer_full_name'] }}" required></div>
                    <div class="field"><label>{{ __('site.auth.email') }}</label><input class="form-control" name="customer_email" type="email" value="{{ $values['customer_email'] }}" required></div>
                    <div class="field"><label>{{ __('site.auth.signup.phone') }}</label><input class="form-control" name="customer_phone" value="{{ $values['customer_phone'] }}" required></div>
                    <div class="field"><label>{{ __('site.auth.signup.company') }}</label><input class="form-control" name="company_name" value="{{ $values['company_name'] }}"></div>
                </div>
                <div class="grid grid--2">
                    <div class="field">
                        <label>{{ __('site.addresses.country') }}</label>
                        <select class="form-control" name="shipping_country">
                            @foreach($countries as $code => $label)
                                <option value="{{ $code }}" @selected($values['shipping_country'] === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>{{ __('site.addresses.line1') }}</label><input class="form-control" name="shipping_line1" value="{{ $values['shipping_line1'] }}" required></div>
                    <div class="field"><label>{{ __('site.addresses.city') }}</label><input class="form-control" name="shipping_city" value="{{ $values['shipping_city'] }}" required></div>
                    <div class="field"><label>{{ __('site.addresses.postal_code') }}</label><input class="form-control" name="shipping_postal_code" value="{{ $values['shipping_postal_code'] }}" required></div>
                    <div class="field"><label>{{ __('site.addresses.region') }}</label><input class="form-control" name="shipping_region" value="{{ $values['shipping_region'] }}"></div>
                    <div class="field"><label>{{ __('site.addresses.line2') }}</label><input class="form-control" name="shipping_line2" value="{{ $values['shipping_line2'] }}"></div>
                </div>
                <div class="field">
                    <label>{{ __('site.checkout.shipping.standard') }} / express</label>
                    <select class="form-control" name="shipping_method">
                        @foreach($shippingMethods as $key => $method)
                            <option value="{{ $key }}" @selected($values['shipping_method'] === $key)>{{ $method['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>{{ __('site.checkout.payment') }}</label>
                    <select class="form-control" name="payment_method">
                        @if($stripeActive)
                            <option value="card" @selected($values['payment_method']==='card')>{{ __('site.checkout.card') }} / Stripe</option>
                            <option value="wallet" @selected($values['payment_method']==='wallet')>{{ __('site.checkout.wallet') }}</option>
                        @endif
                        <option value="bank_transfer" @selected($values['payment_method']==='bank_transfer')>{{ __('site.checkout.bank_transfer') }}</option>
                    </select>
                    @if($stripeActive)
                        <p class="muted">{{ __('site.checkout.stripe_help') }}</p>
                    @else
                        <p class="muted">{{ __('site.checkout.stripe_unavailable') }}</p>
                    @endif
                </div>
                <label class="field--checkbox checkout-checkbox"><input type="checkbox" name="accept_terms" value="1" @checked($values['accept_terms'])> {{ __('site.checkout.accept_terms') }}</label>
                <label class="field--checkbox checkout-checkbox"><input type="checkbox" name="accept_privacy" value="1" @checked($values['accept_privacy'])> {{ __('site.checkout.accept_privacy') }}</label>
                <div class="actions"><button class="btn btn--primary" type="submit">{{ __('site.checkout.confirm') }}</button></div>
            </form>
        </div></article>
    @endif
</section>
@endsection
