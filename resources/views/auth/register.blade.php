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
        @include('partials.alerts')
        <form method="post" action="{{ route('register') }}" class="form">
            @csrf
            <div class="grid grid--2">
                <div class="field"><label>{{ __('site.auth.signup.full_name') }}</label><input class="form-control" name="full_name" value="{{ old('full_name') }}" required></div>
                <div class="field"><label>{{ __('site.auth.email') }}</label><input class="form-control" name="email" type="email" value="{{ old('email') }}" required></div>
                <div class="field"><label>{{ __('site.auth.signup.phone') }}</label><input class="form-control" name="phone" value="{{ old('phone') }}" required></div>
                <div class="field"><label>{{ __('site.auth.signup.company') }}</label><input class="form-control" name="company_name" value="{{ old('company_name') }}"></div>
                <div class="field"><label>{{ __('site.auth.password') }}</label><input class="form-control" name="password" type="password" required><div class="form-help">{{ __('site.auth.password_help') }}</div></div>
                <div class="field"><label>{{ __('site.auth.password_confirm') }}</label><input class="form-control" name="password_confirmation" type="password" required></div>
            </div>
            <div class="actions">
                <button class="btn btn--primary" type="submit">{{ __('site.auth.signup.submit') }}</button>
                <a class="btn btn--secondary" href="{{ route('login') }}">{{ __('site.auth.signup.have_account') }}</a>
            </div>
        </form>
    </div></article>
</section>
@endsection
