@extends('layouts.app')
@php($pageTitle = __('site.account.title').' | Timbuktu Farming')
@section('content')
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __('site.account.title') }}</h1>
        <p class="services__lead">{{ __('site.account.lead') }}</p>
    </header>
    @include('partials.account-nav')
    <article class="service-card"><div class="service-card__body">
        @include('partials.alerts')
        <dl class="stat-grid">
            <div>
                <dt>{{ __('site.account.orders') }}</dt>
                <dd>{{ $stats['orders_count'] }}</dd>
            </div>
            <div>
                <dt>{{ __('site.account.total_spent') }}</dt>
                <dd>@forelse($stats['total_spent'] as $currency => $amount)<span>{{ money((float) $amount, $currency) }}</span> @empty {{ money(0) }} @endforelse</dd>
            </div>
        </dl>
        @if($orders->count())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('admin.dashboard.reference') }}</th>
                        <th>{{ __('admin.dashboard.status') }}</th>
                        <th>{{ __('admin.dashboard.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><a href="{{ route('account.order', order_url_token($order->order_ref)) }}">{{ $order->order_ref }}</a></td>
                            <td><span class="status-pill">{{ order_status_label($order->status) }}</span></td>
                            <td>{{ money((float)$order->total, $order->currency) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div></article>
</section>
@endsection
