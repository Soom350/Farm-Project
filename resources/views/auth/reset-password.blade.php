@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header"><h1 class="services__title">{{ __('site.auth.reset.title') }}</h1></header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @include('partials.alerts')
        <form method="post" action="{{ route('password.store') }}" class="form form--narrow">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div class="field"><label>{{ __('site.auth.email') }}</label><input class="form-control" name="email" type="email" value="{{ old('email', $request->email) }}" required></div>
            <div class="field"><label>{{ __('site.auth.password') }}</label><input class="form-control" name="password" type="password" required></div>
            <div class="field"><label>{{ __('site.auth.password_confirm') }}</label><input class="form-control" name="password_confirmation" type="password" required></div>
            <button class="btn btn--primary" type="submit">{{ __('site.auth.reset.submit') }}</button>
        </form>
    </div></article>
</section>
@endsection
