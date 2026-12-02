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
        @include('partials.alerts', ['inlineErrors' => true])
        <form method="post" action="{{ route('login', absolute: false) }}" class="form" novalidate>
            @csrf
            <x-auth-field name="email" :label="__('site.auth.email')" type="email" required />
            <x-auth-field name="password" :label="__('site.auth.password')" type="password" required />
            <div class="actions">
                <button class="btn btn--primary" type="submit">{{ __('site.auth.login.submit') }}</button>
                <a class="btn btn--secondary" href="{{ route('register', absolute: false) }}">{{ __('site.auth.login.signup') }}</a>
                <a class="btn btn--secondary" href="{{ route('password.request', absolute: false) }}">{{ __('site.auth.login.forgot') }}</a>
            </div>
        </form>
    </div></article>
</section>
@endsection
