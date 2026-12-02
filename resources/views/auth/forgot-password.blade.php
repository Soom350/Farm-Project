@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __('site.auth.forgot.title') }}</h1>
        <p class="services__lead">{{ __('site.auth.forgot.lead') }}</p>
    </header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @include('partials.alerts')
        <form method="post" action="{{ route('password.email') }}" class="form form--narrow">
            @csrf
            <div class="field"><label>{{ __('site.auth.email') }}</label><input class="form-control" name="email" type="email" value="{{ old('email') }}" required></div>
            <button class="btn btn--primary" type="submit">{{ __('site.auth.forgot.submit') }}</button>
        </form>
    </div></article>
</section>
@endsection
