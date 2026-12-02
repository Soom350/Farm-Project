@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __('site.order.summary') }}</h1>
        <p class="services__lead">{{ $order->order_ref }} — {{ order_status_label($order->status) }}</p>
    </header>
    <article class="service-card"><div class="service-card__body">
        <p>{{ __('site.confirm.email_sent') }}</p>
        <p><strong>{{ __('site.checkout.total_est') }}:</strong> {{ money((float)$order->total, $order->currency) }}</p>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->name }} × {{ $item->qty }} — {{ money((float)$item->line_total, $order->currency) }}</li>
            @endforeach
        </ul>
        <a class="btn btn--primary" href="{{ route('account.order', order_url_token($order->order_ref)) }}">{{ __('site.account.orders') }}</a>
    </div></article>
</section>
@endsection
