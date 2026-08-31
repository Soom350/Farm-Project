@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __('site.auth.verify_required.title') }}</h1>
        <p class="services__lead">{{ __('site.auth.verify_required.lead') }}</p>
    </header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @if(session('status') === 'verification-link-sent')
            <div class="alert">{{ __('site.account.mail_sent') }}</div>
        @endif
        <p>{{ auth()->user()?->email }}</p>
        <form method="post" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn--primary" type="submit">{{ __('site.auth.verify_required.resend') }}</button>
        </form>
        <a class="btn btn--secondary" href="{{ route('account') }}">{{ __('site.auth.verify_required.account') }}</a>
    </div></article>
</section>
@endsection
