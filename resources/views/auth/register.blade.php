@extends('layouts.app')
@php($pageTitle = __('site.auth.signup.title').' | Timbuktu Farming')
@section('content')
<section class="services">
    <header class="services__header">
        <p class="services__eyebrow">{{ __('site.auth.eyebrow') }}</p>
        <h1 class="services__title">{{ __('site.auth.signup.title') }}</h1>
        <p class="services__lead">{{ __('site.auth.signup.lead') }}</p>
    </header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @include('partials.alerts', ['inlineErrors' => true])
        <form method="post" action="{{ route('register', absolute: false) }}" class="form" novalidate>
            @csrf
            <div class="grid grid--2">
                <x-auth-field name="full_name" :label="__('site.auth.signup.full_name')" required />
                <x-auth-field name="email" :label="__('site.auth.email')" type="email" required />
                <x-auth-field name="phone" :label="__('site.auth.signup.phone')" type="tel" required />
                <x-auth-field name="company_name" :label="__('site.auth.signup.company')"  />
                <x-auth-field name="password" :label="__('site.auth.password')" type="password" maxlength="72" autocomplete="new-password" required :help="__('site.auth.password_help')" />
                <x-auth-field name="password_confirmation" :label="__('site.auth.password_confirm')" type="password" maxlength="72" autocomplete="new-password" required />
            </div>
            <div class="actions">
                <button class="btn btn--primary" type="submit">{{ __('site.auth.signup.submit') }}</button>
                <a class="btn btn--secondary" href="{{ route('login', absolute: false) }}">{{ __('site.auth.signup.have_account') }}</a>
            </div>
        </form>
    </div></article>
</section>
@endsection
