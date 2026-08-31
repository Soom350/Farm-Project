@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header"><h1 class="services__title">{{ __('site.account.profile') }}</h1></header>
    @include('partials.account-nav')
    <article class="service-card"><div class="service-card__body">
        @include('partials.alerts')
        <form method="post" action="{{ route('account.profile.update') }}" class="form">
            @csrf
            <div class="field"><label>{{ __('site.auth.signup.full_name') }}</label><input class="form-control" name="full_name" value="{{ old('full_name', $user->full_name) }}" required></div>
            <div class="field"><label>{{ __('site.auth.signup.phone') }}</label><input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}" required></div>
            <div class="field"><label>{{ __('site.auth.signup.company') }}</label><input class="form-control" name="company_name" value="{{ old('company_name', $user->company_name) }}"></div>
            <button class="btn btn--primary" type="submit">{{ __('admin.common.save') }}</button>
        </form>
        <hr>
        <form method="post" action="{{ route('account.password') }}" class="form">
            @csrf
            <div class="field"><label>{{ __('site.auth.password') }}</label><input class="form-control" type="password" name="current_password" required></div>
            <div class="field"><label>{{ __('site.auth.reset.new_password') }}</label><input class="form-control" type="password" name="password" required></div>
            <div class="field"><label>{{ __('site.auth.password_confirm') }}</label><input class="form-control" type="password" name="password_confirmation" required></div>
            <button class="btn btn--primary" type="submit">{{ __('admin.common.save') }}</button>
        </form>
    </div></article>
</section>
@endsection
