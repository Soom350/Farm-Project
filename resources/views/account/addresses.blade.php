@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header"><h1 class="services__title">{{ __('site.account.addresses') }}</h1></header>
    @include('partials.account-nav')
    <article class="service-card"><div class="service-card__body">
        @include('partials.alerts')
        <form method="post" action="{{ route('account.addresses.update') }}" class="form">
            @csrf
            <h2>{{ __('site.addresses.shipping_legend') }}</h2>
            <div class="grid grid--2">
                <div class="field"><label>{{ __('site.addresses.country') }}</label>
                    <select class="form-control" name="shipping_country">
                        @foreach($countries as $code => $label)
                            <option value="{{ $code }}" @selected($user->default_shipping_country === $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('site.addresses.line1') }}</label><input class="form-control" name="shipping_line1" value="{{ $user->default_shipping_line1 }}"></div>
                <div class="field"><label>{{ __('site.addresses.city') }}</label><input class="form-control" name="shipping_city" value="{{ $user->default_shipping_city }}"></div>
                <div class="field"><label>{{ __('site.addresses.postal_code') }}</label><input class="form-control" name="shipping_postal_code" value="{{ $user->default_shipping_postal_code }}"></div>
                <div class="field"><label>{{ __('site.addresses.region') }}</label><input class="form-control" name="shipping_region" value="{{ $user->default_shipping_region }}"></div>
                <div class="field"><label>{{ __('site.addresses.line2') }}</label><input class="form-control" name="shipping_line2" value="{{ $user->default_shipping_line2 }}"></div>
            </div>
            <h2>{{ __('site.addresses.billing_legend') }}</h2>
            <div class="grid grid--2">
                <div class="field"><label>{{ __('site.addresses.country') }}</label>
                    <select class="form-control" name="billing_country">
                        @foreach($countries as $code => $label)
                            <option value="{{ $code }}" @selected($user->default_billing_country === $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label>{{ __('site.addresses.line1') }}</label><input class="form-control" name="billing_line1" value="{{ $user->default_billing_line1 }}"></div>
                <div class="field"><label>{{ __('site.addresses.city') }}</label><input class="form-control" name="billing_city" value="{{ $user->default_billing_city }}"></div>
                <div class="field"><label>{{ __('site.addresses.postal_code') }}</label><input class="form-control" name="billing_postal_code" value="{{ $user->default_billing_postal_code }}"></div>
                <div class="field"><label>{{ __('site.addresses.region') }}</label><input class="form-control" name="billing_region" value="{{ $user->default_billing_region }}"></div>
                <div class="field"><label>{{ __('site.addresses.line2') }}</label><input class="form-control" name="billing_line2" value="{{ $user->default_billing_line2 }}"></div>
            </div>
            <button class="btn btn--primary" type="submit">{{ __('admin.common.save') }}</button>
        </form>
    </div></article>
</section>
@endsection
