@php
    $pageSlug = $pageSlug ?? 'app';
    $pageTitle = $pageTitle ?? 'Timbuktu Farming';
    $pageDescription = $pageDescription ?? 'Produits agricoles frais et de saison.';
    $u = $currentUser ?? auth()->user();
    $navProducts = in_array($pageSlug, ['products', 'category', 'product'], true);
    $navCart = in_array($pageSlug, ['cart', 'checkout'], true);
    $navAccount = (bool) $u && (str_starts_with($pageSlug, 'account') || in_array($pageSlug, ['order', 'order-status', 'order-confirmation'], true));
    $navLogin = ! $u && str_starts_with($pageSlug, 'auth-') && $pageSlug !== 'auth-signup';
    $navSignup = ! $u && $pageSlug === 'auth-signup';
    $navLink = fn (bool $active) => $active ? 'nav-link is-active' : 'nav-link';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-page="{{ $pageSlug }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/logo/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('styles/globals.css') }}">
    <link rel="stylesheet" href="{{ asset('style/index.css') }}">
    <link rel="stylesheet" href="{{ asset('style/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/components.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/refresh.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/polish.css') }}?v=5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></noscript>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ $pageTitle }}</title>
</head>
<body id="page-{{ $pageSlug }}" class="page page--{{ $pageSlug }}">
<a class="skip-link" href="#main">{{ __('nav.skip') }}</a>
<header class="site-header" id="site-header" data-page="{{ $pageSlug }}">
    <div class="container site-header__inner">
        <div class="site-header__toolbar">
            <div class="header-left-content header-branding">
                <a class="brand brand--lockup" href="{{ route('home') }}" aria-label="Accueil Timbuktu Farming">
                    <span class="brand__title">Timbuktu Farming</span>
                    <span class="brand__subtitle">Deliver Season's Best</span>
                </a>
            </div>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="{{ __('nav.toggle') }}">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
        </div>
        <nav class="header-right-content site-header__nav" aria-label="{{ __('nav.main') }}">
            <div class="site-nav-group">
                <ul id="site-nav" class="site-nav">
                    <li class="nav-item nav-item--home"><a class="nav-link" href="{{ route('home') }}"><i class="fas fa-house nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.home') }}</span></a></li>
                    <li class="nav-item nav-item--products"><a class="{{ $navLink($navProducts) }}" href="{{ route('products') }}" @if($navProducts) aria-current="page" @endif><i class="fas fa-basket-shopping nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.products') }}</span></a></li>
                    <li class="nav-item"><a class="{{ $navLink($pageSlug === 'blog') }}" href="{{ route('blog') }}"><i class="fas fa-newspaper nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.blog') }}</span></a></li>
                    <li class="nav-item nav-item--cart"><button class="nav-link nav-link--button" type="button" data-cart-open aria-label="{{ __('nav.cart_open') }}" @if($navCart) aria-current="page" @endif><i class="fas fa-cart-shopping nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.cart') }}</span><span class="cart-count" data-cart-count aria-hidden="true">0</span></button></li>
                    @if($u)
                        <li class="nav-item nav-item--account"><a class="{{ $navLink($navAccount) }}" href="{{ route('account') }}" @if($navAccount) aria-current="page" @endif><i class="fas fa-user nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.account') }}</span></a></li>
                        @if($u->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-gauge nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('admin.eyebrow') }}</span></a></li>
                        @endif
                        <li class="nav-item nav-item--logout">
                            <form method="post" action="{{ route('logout') }}" class="form-inline">
                                @csrf
                                <button class="nav-link nav-link--button" type="submit"><i class="fas fa-right-from-bracket nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.logout') }}</span></button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item nav-item--login"><a class="{{ $navLink($navLogin) }}" href="{{ route('login', ['next' => request()->getRequestUri()]) }}" @if($navLogin) aria-current="page" @endif><i class="fas fa-right-to-bracket nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.login') }}</span></a></li>
                        <li class="nav-item nav-item--signup"><a class="{{ $navLink($navSignup) }}" href="{{ route('register', ['next' => request()->getRequestUri()]) }}" @if($navSignup) aria-current="page" @endif><i class="fas fa-user-plus nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.signup') }}</span></a></li>
                    @endif
                </ul>
                @include('partials.lang-switcher')
            </div>
        </nav>
    </div>
</header>
<main id="main" class="page-main" tabindex="-1" data-page="{{ $pageSlug }}">
    <div class="container">
        @yield('content')
    </div>
</main>
@include('partials.cart-drawer')
@include('partials.footer')
@include('partials.site-i18n')
<script src="{{ asset('script.js') }}" defer></script>
</body>
</html>
