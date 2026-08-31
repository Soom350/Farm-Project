@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header">
        <p class="services__eyebrow">{{ $category['name'] }}</p>
        <h1 class="services__title">{{ $category['name'] }}</h1>
        <p class="services__lead">{{ $category['description'] }}</p>
    </header>
    <div class="products-track products-track--grid">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endsection
