@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header"><h1 class="services__title">{{ $order->order_ref }}</h1></header>
    @include('partials.account-nav')
    <article class="service-card"><div class="service-card__body">
        <p>{{ order_status_label($order->status) }} · {{ money((float)$order->total, $order->currency) }}</p>
        <p>{{ $order->shipping_line1 }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }} {{ $order->shipping_country }}</p>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->name }} × {{ $item->qty }} — {{ money((float)$item->line_total, $order->currency) }}</li>
            @endforeach
        </ul>
        @foreach(['receipt','invoice','packing_list'] as $type)
            <a class="btn btn--secondary" href="{{ route('documents.download', [order_url_token($order->order_ref), $type]) }}">{{ __('admin.docs.type.'.$type) }}</a>
        @endforeach
    </div></article>
</section>
@endsection
