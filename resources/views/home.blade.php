@php
    $u = $currentUser ?? auth()->user();
    $homeNext = request()->getRequestUri() ?: '/';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-page="home">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="{{ __('site.home.meta_description') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ __('site.home.og_title') }}">
    <link rel="icon" href="{{ site_asset('assets/logo/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ site_asset('styles/globals.css') }}">
    <link rel="stylesheet" href="{{ site_asset('style/index.css') }}?v=3">
    <link rel="stylesheet" href="{{ site_asset('style/pages.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/components.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/responsive.css') }}?v=2">
    <link rel="stylesheet" href="{{ site_asset('styles/refresh.css') }}">
    <link rel="stylesheet" href="{{ site_asset('styles/polish.css') }}?v=11">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></noscript>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ __('site.home.title') }}</title>
    @include('partials.password-controls')
</head>
<body id="top" class="page page--home">
    <a class="skip-link" href="#main">{{ __('nav.skip') }}</a>
    <header class="site-header" id="site-header" data-page="home">
        <div class="container site-header__inner">
            <div class="site-header__toolbar">
                <div class="header-left-content header-branding">
                    <a class="brand brand--lockup" href="#top" aria-label="Timbuktu Farming home">
                        <span class="brand__title">Timbuktu Farming</span>
                        <span class="brand__subtitle">{{ __('site.home.brand_subtitle') }}</span>
                    </a>
                </div>
                <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="{{ __('nav.toggle') }}">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
            </div>
            <nav class="header-right-content site-header__nav" aria-label="{{ __('nav.main') }}">
                <div class="site-nav-group">
                    <ul id="site-nav" class="site-nav">
                        <li class="nav-item nav-item--home"><a class="nav-link is-active" href="#top" aria-current="page"><i class="fas fa-house nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.home') }}</span></a></li>
                        <li class="nav-item nav-item--about"><a class="nav-link" href="#about"><i class="fas fa-circle-info nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.about') }}</span></a></li>
                        <li class="nav-item nav-item--catalog"><a class="nav-link" href="#products"><i class="fas fa-basket-shopping nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.products') }}</span></a></li>
                        <li class="nav-item nav-item--join"><a class="nav-link" href="#newsletter"><i class="fas fa-seedling nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.join_csa') }}</span></a></li>
                        <li class="nav-item nav-item--blogs"><a class="nav-link" href="{{ route('blog') }}"><i class="fas fa-newspaper nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.blog') }}</span></a></li>
                        <li class="nav-item nav-item--contact"><a class="nav-link" href="#contact-us"><i class="fas fa-envelope nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.contact') }}</span></a></li>
                        <li class="nav-item nav-item--cart"><button class="nav-link nav-link--button" type="button" data-cart-open aria-label="{{ __('nav.cart_open') }}"><i class="fas fa-cart-shopping nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.cart') }}</span><span class="cart-count" data-cart-count aria-hidden="true">0</span></button></li>
                        @if($u)
                            <li class="nav-item nav-item--account"><a class="nav-link" href="{{ route('account') }}"><i class="fas fa-user nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.account') }}</span></a></li>
                            <li class="nav-item nav-item--logout">
                                <form method="post" action="{{ route('logout') }}" class="form-inline">
                                    @csrf
                                    <button class="nav-link nav-link--button" type="submit"><i class="fas fa-right-from-bracket nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.logout') }}</span></button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item nav-item--login"><a class="nav-link" href="{{ route('login', ['next' => $homeNext], false) }}"><i class="fas fa-right-to-bracket nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.login') }}</span></a></li>
                            <li class="nav-item nav-item--signup"><a class="nav-link" href="{{ route('register', ['next' => $homeNext], false) }}"><i class="fas fa-user-plus nav-link__icon" aria-hidden="true"></i><span class="nav-link__text">{{ __('nav.signup') }}</span></a></li>
                        @endif
                    </ul>
                    @include('partials.lang-switcher')
                </div>
            </nav>
        </div>
    </header>

    @php($openSignup = $errors->any() && old('auth_form') === 'signup')
    @php($openLogin = $errors->any() && old('auth_form') === 'login')
    <div class="signup-dialog" id="signup-dialog" role="dialog" aria-modal="true" aria-labelledby="signup-title" @unless($openSignup) hidden @endunless>
        <div class="signup-dialog-content">
            <img class="dialog-brand" src="{{ site_asset('assets/logo/logo-icon.svg') }}" alt="" aria-hidden="true" width="44" height="44" loading="lazy">
            <h2 id="signup-title">{{ __('site.auth.signup.title') }}</h2>
            @include('partials.alerts', ['inlineErrors' => true])
            <form class="signup-form" action="{{ route('register', absolute: false) }}" method="post" novalidate>
                @csrf
                <input type="hidden" name="next" value="{{ $homeNext }}">
                <input type="hidden" name="auth_form" value="signup">
                <x-auth-field name="firstName" :label="__('site.home.first_name')" type="text" autocomplete="given-name" required id="signup-firstName" :show-errors="$openSignup" />
                <x-auth-field name="lastName" :label="__('site.home.last_name')" type="text" autocomplete="family-name" required id="signup-lastName" :show-errors="$openSignup" />
                <x-auth-field name="email" :label="__('site.auth.email')" type="email" autocomplete="email" required id="signup-email" :show-errors="$openSignup" />
                <x-auth-field name="phone" :label="__('site.auth.signup.phone')" type="tel" autocomplete="tel" required id="signup-phone" :show-errors="$openSignup" />
                <x-auth-field name="address" :label="__('site.home.address')" type="text" autocomplete="street-address" id="signup-address" :show-errors="$openSignup" />
                <x-auth-field name="city" :label="__('site.home.city')" type="text" autocomplete="address-level2" id="signup-city" :show-errors="$openSignup" />
                <x-auth-field name="state" :label="__('site.home.region')" type="text" autocomplete="address-level1" id="signup-state" :show-errors="$openSignup" />
                <x-auth-field name="zip" :label="__('site.home.postal')" type="text" autocomplete="postal-code" id="signup-zip" :show-errors="$openSignup" />
                <x-auth-field name="password" :label="__('site.auth.password')" type="password" autocomplete="new-password" maxlength="72" required id="signup-password" :show-errors="$openSignup" />
                <x-auth-field name="password_confirmation" :label="__('site.auth.password_confirm')" type="password" autocomplete="new-password" maxlength="72" required id="signup-password_confirmation" :show-errors="$openSignup" />
                <p class="form-help">{{ __('site.auth.password_help') }}</p>
                <button type="submit" class="btn btn--primary">{{ __('site.auth.signup.submit') }}</button>
            </form>
            <button type="button" class="close" data-signup-close aria-label="{{ __('site.modal.close') }}"><i class="fas fa-times" aria-hidden="true"></i></button>
        </div>
    </div>
    <div class="login-dialog" id="login-dialog" role="dialog" aria-modal="true" aria-labelledby="login-title" @unless($openLogin) hidden @endunless>
        <div class="login-dialog-content">
            <img class="dialog-brand" src="{{ site_asset('assets/logo/logo-icon.svg') }}" alt="" aria-hidden="true" width="44" height="44" loading="lazy">
            <h2 id="login-title">{{ __('site.auth.login.title') }}</h2>
            <form class="login-form" action="{{ route('login', absolute: false) }}" method="post" novalidate>
                @csrf
                <input type="hidden" name="next" value="{{ $homeNext }}">
                <input type="hidden" name="auth_form" value="login">
                <x-auth-field name="email" :label="__('site.auth.email')" type="email" autocomplete="email" required id="login-email" :show-errors="$openLogin" />
                <x-auth-field name="password" :label="__('site.auth.password')" type="password" autocomplete="current-password" required id="login-password" :show-errors="$openLogin" />
                <button type="submit" class="btn btn--primary">{{ __('site.auth.login.submit') }}</button>
                <button type="button" class="close" data-login-close aria-label="{{ __('site.modal.close') }}"><i class="fas fa-times" aria-hidden="true"></i></button>
            </form>
        </div>
    </div>

    <main id="main" class="page-main" tabindex="-1" data-page="home">
        <div class="container">
            <div class="hero-media" aria-hidden="true">
                <img src="{{ site_asset('logo_slide_img/kelly-neil-pdlC9_bgN9o-unsplash.jpg') }}" alt="" loading="eager" fetchpriority="high" decoding="async" width="1920" height="1280">
            </div>
            <div class="content">
                <div class="content-text">
                    <h1>{{ __('site.home.hero_title') }}</h1>
                    <p>{{ __('site.home.hero_sub') }}</p>
                    <div class="hero-cta-group" style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 16px;">
                        <a href="#products" class="btn btn--primary"><i class="fas fa-basket-shopping" aria-hidden="true"></i> {{ __('site.home.order_online') }}</a>
                        <a href="#about" class="btn btn--secondary"><i class="fas fa-circle-info" aria-hidden="true"></i> {{ __('site.home.hero_cta_about') }}</a>
                    </div>
                    <div class="trust-badge-container">
                        <span class="trust-chip"><i class="fas fa-seedling" aria-hidden="true"></i> {{ __('site.home.trust_direct') }}</span>
                        <span class="trust-chip"><i class="fas fa-truck-fast" aria-hidden="true"></i> {{ __('site.home.trust_fresh') }}</span>
                        <span class="trust-chip"><i class="fas fa-shield-halved" aria-hidden="true"></i> {{ __('site.home.trust_quality') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <section class="farm-gallery" aria-label="Farm gallery">
            <div class="farm-gallery__inner">
                <img src="{{ site_asset('logo_slide_img/adrian-infernus-BN6iQEVN0ZQ-unsplash.jpg') }}" alt="Farm produce table" loading="lazy" width="1200" height="800">
                <img src="{{ site_asset('logo_slide_img/josephine-baran-g4wzhY8qiMw-unsplash.jpg') }}" alt="Farm team and produce" loading="lazy" width="1200" height="800">
            </div>
        </section>
        <div class="home-parallax">
            <div class="home-parallax__bg" aria-hidden="true">
                <img src="{{ site_asset('image/parallax-farming.jpg') }}" alt="" loading="lazy" decoding="async" width="1920" height="1280">
            </div>
            <div class="home-parallax__content">
                <section class="content-subtext" id="about" aria-label="About Timbuktu Farming">
                    <div class="content-subtext-content">
                        <div class="content-subtext-text">
                            <p class="content-subtext-eyebrow">{{ __('site.home.about_eyebrow') }}</p>
                            <h3>{{ __('site.home.about_title') }}</h3>
                            <p>{{ __('site.home.about_text') }}</p>
                            <a href="#products" class="btn btn--primary">{{ __('site.home.join_csa') }}</a>
                        </div>
                    </div>
                </section>
                @include('partials.home-services')
                <section class="products" id="products" aria-label="Shop produce">
                    <div class="products-header">
                        <p class="products-eyebrow">{{ __('site.home.products_eyebrow') }}</p>
                        <h2 class="products-title">{{ __('site.home.products_title') }}</h2>
                        <p class="products-lead">{{ __('site.home.products_lead') }}</p>
                    </div>
                    <div class="products-carousel products-carousel--grid" aria-label="Products">
                        <div class="products-viewport">
                            <div class="products-track products-track--grid">
                                @foreach($products as $product)
                                    @include('partials.product-card', ['product' => $product])
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="section-cta">
                        <a class="btn btn--primary" href="{{ route('products') }}">{{ __('nav.order_online') }}</a>
                    </div>
                </section>
            </div>
        </div>
        @include('partials.cart-drawer')
        <section class="blogs blogs--wix" id="blogs" aria-label="Blog">
            <div class="blogs-header">
                <h2 class="blogs-title">{{ __('site.home.blog_title') }}</h2>
            </div>
            <div class="blogs-grid" aria-label="{{ __('site.home.blog_title') }}">
                @foreach($posts as $post)
                    @include('partials.blog-card', ['post' => $post])
                @endforeach
            </div>
            <div class="section-cta">
                <a href="{{ route('blog') }}" class="btn btn--primary">{{ __('site.home.see_more') }}</a>
            </div>
        </section>
        <section class="contact-strip" id="contact-us" aria-label="Contact information">
            <div class="contact-strip__card">
                <div class="contact-strip__col">
                    <p>{{ config('checkout.company.address_line1') }}<br>{{ config('checkout.company.address_line2') }}</p>
                    <p>contact@timbuktufarming.com<br>Tel: 512-928-3805</p>
                </div>
                <div class="contact-strip__col">
                    <h3>{{ __('site.home.operating_hours') }}</h3>
                    <p>{{ __('site.home.hours_open') }}<br>{{ __('site.home.hours_sat') }}<br>{{ __('site.home.hours_sun') }}</p>
                </div>
                <div class="contact-strip__col">
                    <h3>{{ __('site.home.delivery_hours') }}</h3>
                    <p>{{ __('site.home.hours_del_mon') }}<br>{{ __('site.home.hours_del_wed') }}<br>{{ __('site.home.hours_del_fri') }}</p>
                </div>
            </div>
        </section>
    </main>
    @include('partials.footer')
    @include('partials.site-i18n')
    <script src="{{ site_asset('script.js') }}?v=4" defer></script>
</body>
</html>
