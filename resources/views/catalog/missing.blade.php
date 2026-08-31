@extends('layouts.app')
@section('content')
<section class="services">
    <article class="service-card">
        <div class="service-card__body">
            <h1 class="service-card__title">{{ __('site.product.not_found') }}</h1>
            <p class="service-card__text">{{ __('site.product.not_found_msg', ['sku' => $sku]) }}</p>
            <a class="btn btn--primary" href="{{ route('products') }}">{{ __('site.product.back') }}</a>
        </div>
    </article>
</section>
@endsection
