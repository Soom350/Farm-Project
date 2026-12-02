<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-page="admin">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ site_asset('assets/logo/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ site_asset('styles/globals.css') }}">
    <link rel="stylesheet" href="{{ site_asset('style/index.css') }}">
    <link rel="stylesheet" href="{{ site_asset('style/pages.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/components.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/responsive.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/refresh.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/polish.css') }}?v=11">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>{{ __('admin.login.title') }} | Admin</title>
    @include('partials.password-controls')
</head>
<body>
<main>
<section class="services">
    <header class="services__header">
        <h1 class="services__title">{{ __(($recovery ?? false) ? 'site.auth.forgot.title' : 'admin.login.title') }}</h1>
    </header>
    <article class="service-card auth-panel"><div class="service-card__body">
        @include('partials.alerts', ['inlineErrors' => true])
        <form method="post" action="{{ route(($recovery ?? false) ? 'admin.password.email' : 'admin.login.store', absolute: false) }}" class="form" novalidate>
            @csrf
            <x-auth-field name="email" :label="__('site.auth.email')" type="email" required />
            @unless($recovery ?? false)
                <x-auth-field name="password" :label="__('site.auth.password')" type="password" required />
            @endunless
            <div class="actions">
                <button class="btn btn--primary" type="submit">{{ __(($recovery ?? false) ? 'site.auth.forgot.submit' : 'site.auth.login.submit') }}</button>
                <a class="btn btn--secondary" href="{{ route(($recovery ?? false) ? 'admin.login' : 'admin.password.request') }}">{{ __(($recovery ?? false) ? 'admin.login.title' : 'site.auth.login.forgot') }}</a>
            </div>
        </form>
    </div></article>
</section>
</main>
</body>
</html>
