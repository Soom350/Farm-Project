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
    <title>{{ $adminPageTitle ?? __('admin.dashboard.title') }} | Admin</title>
</head>
<body class="page page--admin">
<a class="skip-link" href="#admin-main">{{ __('admin.skip') }}</a>
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="{{ __('admin.sidebar') }}">
        <div class="admin-sidebar__brand">
            <a class="admin-sidebar__brand-link" href="{{ route('admin.dashboard') }}">
                <img src="{{ site_asset('assets/logo/logo-icon.svg') }}" alt="" width="32" height="32">
                <span>Admin TF</span>
            </a>
        </div>
        <nav class="admin-sidebar__nav">
            <ul class="admin-sidebar__list">
                @php
                    $items = [
                        'index' => ['label' => __('admin.nav.dashboard'), 'href' => route('admin.dashboard')],
                        'products' => ['label' => __('admin.nav.products'), 'href' => route('admin.products')],
                        'blog' => ['label' => __('admin.nav.blog'), 'href' => route('admin.blog')],
                        'orders' => ['label' => __('admin.nav.orders'), 'href' => route('admin.orders')],
                    ];
                    $nav = $nav ?? 'index';
                @endphp
                @foreach($items as $slug => $item)
                    <li><a class="admin-sidebar__link{{ $nav === $slug ? ' is-active' : '' }}" href="{{ $item['href'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div class="admin-sidebar__footer">
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn--secondary btn--sm">{{ __('nav.logout') }}</button>
            </form>
            <p class="admin-sidebar__user">{{ auth()->user()?->full_name }}</p>
            <p class="admin-sidebar__email">{{ auth()->user()?->email }}</p>
            <a class="btn btn--secondary btn--sm" href="{{ route('home') }}">{{ __('admin.back_to_site') }}</a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar__row">
                <div>
                    <p class="admin-topbar__eyebrow">{{ __('admin.eyebrow') }}</p>
                    <h1 class="admin-topbar__title">{{ $adminPageTitle ?? __('admin.dashboard.title') }}</h1>
                </div>
                @include('partials.lang-switcher')
            </div>
        </header>
        <main id="admin-main" class="admin-content" tabindex="-1">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
