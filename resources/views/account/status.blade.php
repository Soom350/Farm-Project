@extends('layouts.app')
@php($pageTitle = __('site.status.title').' | Timbuktu Farming')
@section('content')
<section class="services" aria-labelledby="status-title">
    <header class="services__header">
        <p class="services__eyebrow">{{ __('site.status.eyebrow') }}</p>
        <h1 class="services__title" id="status-title">{{ __('site.status.title') }}</h1>
        <p class="services__lead">{{ __('site.status.lead') }}</p>
    </header>
    @include('partials.account-nav')

    <article class="service-card">
        <div class="service-card__body">
            <h2 class="service-card__title">{{ __('site.status.search') }}</h2>
            <form method="post" action="{{ route('order.status') }}" class="actions actions--end">
                @csrf
                <div class="field">
                    <label for="order">{{ __('site.common.reference') }}</label>
                    <input class="form-control form-control--sm" id="order" name="order" type="text" value="{{ $orderRef }}" placeholder="TF-...." required>
                </div>
                <button class="btn btn--primary" type="submit">{{ __('site.status.show') }}</button>
            </form>
        </div>
    </article>

    @if(! $order && $orderRef !== '')
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title">{{ __('site.order.not_found') }}</h2>
                <p class="service-card__text">{{ __('site.order.not_found_msg', ['ref' => $orderRef]) }}</p>
            </div>
        </article>
    @endif

    @if($order)
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title">{{ __('site.common.status') }}</h2>
                <p class="service-card__text">
                    <strong>{{ __('site.common.reference') }}:</strong> {{ $order->order_ref }}<br>
                    <strong>{{ __('site.common.status') }}:</strong> {{ order_status_label($order->status) }}<br>
                    <strong>{{ __('site.status.created_at') }}:</strong> {{ $order->created_at }}
                </p>
                <p class="service-card__text">
                    <strong>{{ __('site.status.tracking') }}:</strong>
                    {{ __('site.status.tracking_unavailable') }}
                </p>
                <div class="actions">
                    <a class="btn btn--secondary" href="{{ route('account.order', order_url_token($order->order_ref)) }}">{{ __('site.products.details') }}</a>
                </div>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title">{{ __('site.status.events') }}</h2>
                <p class="service-card__text">{{ __('site.status.events_text') }}</p>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title">{{ __('site.common.support') }}</h2>
                <p class="service-card__text">{{ __('site.status.support_text') }}</p>
            </div>
        </article>
    @endif
</section>
@endsection
