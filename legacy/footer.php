<?php
declare(strict_types=1);

/** @var string|null $footerHomeHref */
$footerHomeHref = isset($footerHomeHref) && is_string($footerHomeHref) && $footerHomeHref !== ''
    ? $footerHomeHref
    : app_url('index.php');
?>
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-col footer-col--brand">
                <a class="footer-brand" href="<?= h($footerHomeHref) ?>" aria-label="<?= h(t('site.footer.home_aria')) ?>">
                    <img src="<?= h(app_url('assets/logo/footer-emblem.svg')) ?>" alt="" width="120" height="120" loading="lazy">
                </a>
            </div>

            <nav class="footer-col footer-col--links" aria-label="<?= h(t('site.footer.legal_aria')) ?>">
                <a href="#" class="footer-link"><?= h(t('site.footer.store_policy')) ?></a>
                <a href="#" class="footer-link"><?= h(t('site.footer.shipping_returns')) ?></a>
                <a href="#" class="footer-link"><?= h(t('site.footer.faq')) ?></a>
            </nav>

            <div class="footer-col footer-col--newsletter" id="newsletter">
                <h3 class="footer-title"><?= h(t('site.footer.newsletter_title')) ?></h3>
                <form class="footer-form" action="#" method="post">
                    <div class="footer-form__field">
                        <label class="footer-form__label" for="footer-email"><?= h(t('site.footer.email')) ?> <span aria-hidden="true">*</span></label>
                        <input type="email" id="footer-email" name="email" required autocomplete="email">
                    </div>
                    <label class="footer-checkbox">
                        <input type="checkbox" name="newsletter" required>
                        <span><?= h(t('site.footer.newsletter_optin')) ?> <span aria-hidden="true">*</span></span>
                    </label>
                    <button type="submit"><?= h(t('site.footer.join')) ?></button>
                </form>
            </div>
        </div>

        <div class="footer-social" id="follow-us" aria-label="<?= h(t('site.footer.social_aria')) ?>">
            <a href="#" class="footer-social__link">Facebook</a>
            <a href="#" class="footer-social__link">Twitter</a>
            <a href="#" class="footer-social__link">Instagram</a>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy"><?= h(t('site.footer.copyright', ['year' => date('Y')])) ?></p>
        </div>
    </div>
</footer>
