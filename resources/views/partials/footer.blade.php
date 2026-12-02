<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-col footer-col--brand">
                <a class="footer-brand" href="{{ route('home') }}" aria-label="{{ __('site.footer.home_aria') }}">
                    <img src="{{ site_asset('assets/logo/footer-emblem.svg') }}" alt="" width="120" height="120" loading="lazy">
                </a>
            </div>
            <nav class="footer-col footer-col--links" aria-label="{{ __('site.footer.legal_aria') }}">
                <a href="#" class="footer-link">{{ __('site.footer.store_policy') }}</a>
                <a href="#" class="footer-link">{{ __('site.footer.shipping_returns') }}</a>
                <a href="#" class="footer-link">{{ __('site.footer.faq') }}</a>
            </nav>
            <div class="footer-col footer-col--newsletter" id="newsletter">
                <h3 class="footer-title">{{ __('site.footer.newsletter_title') }}</h3>
                <form class="footer-form" action="#" method="post">
                    <div class="footer-form__field">
                        <label class="footer-form__label" for="footer-email">{{ __('site.footer.email') }} <span aria-hidden="true">*</span></label>
                        <input type="email" id="footer-email" name="email" required autocomplete="email">
                    </div>
                    <label class="footer-checkbox">
                        <input type="checkbox" name="newsletter" required>
                        <span>{{ __('site.footer.newsletter_optin') }} <span aria-hidden="true">*</span></span>
                    </label>
                    <button type="submit">{{ __('site.footer.join') }}</button>
                </form>
            </div>
        </div>
        <div class="footer-social" id="follow-us" aria-label="{{ __('site.footer.social_aria') }}">
            <a href="https://www.facebook.com/share/1Bi4i8hNtZ/" class="footer-social__link">Facebook</a>
            <a href="#" class="footer-social__link">TikTok</a>
            <a href="#" class="footer-social__link">Instagram</a>
        </div>
        <div class="footer-bottom">
            <p class="footer-copy">{{ __('site.footer.copyright', ['year' => date('Y')]) }}</p>
        </div>
    </div>
</footer>
