@extends('layouts.app')
@php($pageTitle = __('site.auth.login.title').' | Timbuktu Farming')
@section('content')
<section class="services">
    <header class="services__header">
        <p class="services__eyebrow">{{ __('site.auth.eyebrow') }}</p>
        <h1 class="services__title">{{ __('site.auth.login.title') }}</h1>
        <p class="services__lead">{{ __('site.auth.login.lead') }}</p>
    </header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @include('partials.alerts')
        <form method="post" action="{{ route('login') }}" class="form">
            @csrf
            <div class="field"><label for="email">{{ __('site.auth.email') }}</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $email ?? '') }}" required></div>
            <div class="field"><label for="password">{{ __('site.auth.password') }}</label><input class="form-control" id="password" name="password" type="password" required></div>
            <div class="actions">
                <button class="btn btn--primary" type="submit">{{ __('site.auth.login.submit') }}</button>
                <a class="btn btn--secondary" href="{{ route('register') }}">{{ __('site.auth.login.signup') }}</a>
                <a class="btn btn--secondary" href="{{ route('password.request') }}">{{ __('site.auth.login.forgot') }}</a>
            </div>
        </form>
    </div></article>
</section>
@endsection
