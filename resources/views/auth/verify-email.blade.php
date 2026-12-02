@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __('site.auth.verify_required.title') }}</h1>
        <p class="services__lead">{{ __('site.auth.verify_required.lead') }}</p>
    </header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @include('partials.alerts')
        @if($email)
            <p>{{ __('site.auth.verify_required.sent_to') }} <strong>{{ $email }}</strong></p>
        @else
            <p>{{ __('site.auth.verify_required.no_email') }}</p>
        @endif
        <p class="form-help">{{ __('site.auth.verify_required.expired_hint') }}</p>
        <form method="post" action="{{ route('verification.send') }}" class="form form--narrow">
            @csrf
            <div class="field">
                <label>{{ __('site.auth.email') }}</label>
                <input class="form-control" name="email" type="email" value="{{ old('email', $email) }}" required>
            </div>
            <button class="btn btn--primary" type="submit">{{ __('site.auth.verify_required.resend') }}</button>
        </form>
        <a class="btn btn--secondary" href="{{ route('login', absolute: false) }}">{{ __('site.auth.verify_required.login') }}</a>
    </div></article>
</section>
@endsection
