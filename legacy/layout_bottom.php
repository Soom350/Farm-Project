    </div>
</main>

<!-- Product quick view modal -->
<div class="modal" id="product-modal" role="dialog" aria-modal="true" aria-labelledby="product-modal-title" hidden>
    <div class="modal__panel" id="product-modal-panel" role="document">
        <button class="icon-btn modal__close" id="product-modal-close" type="button" data-modal-close aria-label="<?= h(t('site.modal.close')) ?>">
            <span aria-hidden="true">×</span>
        </button>
        <img class="dialog-brand" id="product-modal-brand" src="<?= h(app_url('assets/logo/logo-icon.svg')) ?>" alt="" aria-hidden="true" width="40" height="40" loading="lazy">

        <div class="modal__content">
            <img class="modal__image" id="product-modal-image" src="" alt="" width="1200" height="800">
            <div class="modal__info">
                <h2 class="modal__title" id="product-modal-title"></h2>
                <p class="modal__sku" id="product-modal-sku"></p>
                <p class="modal__desc" id="product-modal-desc"></p>
                <div class="modal__meta">
                    <span class="modal__price" id="product-modal-price"></span>
                    <span class="modal__stock" id="product-modal-stock"></span>
                </div>

                <div class="modal__actions">
                    <div class="qty qty--modal" role="group" aria-label="<?= h(t('site.cart.qty')) ?>">
                        <button type="button" class="qty-btn" data-modal-qty-minus aria-label="<?= h(t('site.cart.qty_minus')) ?>">-</button>
                        <input class="qty-input" id="product-modal-qty" type="number" min="1" value="1" inputmode="numeric" aria-label="<?= h(t('site.cart.qty')) ?>">
                        <button type="button" class="qty-btn" data-modal-qty-plus aria-label="<?= h(t('site.cart.qty_plus')) ?>">+</button>
                    </div>
                    <div class="modal__total"><?= h(t('site.common.total')) ?> : <strong id="product-modal-total"></strong></div>
                    <button class="btn btn--primary" type="button" data-modal-add><?= h(t('site.products.add_to_cart')) ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ui-backdrop" data-backdrop hidden></div>

<aside class="cart-drawer" id="cart" role="dialog" aria-modal="true" aria-labelledby="cart-title" hidden>
    <div class="cart-drawer__header">
        <img src="<?= h(app_url('assets/logo/logo-icon.svg')) ?>" alt="" aria-hidden="true" width="32" height="32" loading="lazy">
        <h2 class="cart-drawer__title" id="cart-title"><?= h(t('site.cart.title')) ?></h2>
        <button class="icon-btn" type="button" data-cart-close aria-label="<?= h(t('site.cart.close')) ?>"><span aria-hidden="true">×</span></button>
    </div>
    <div class="cart-drawer__body">
        <p class="cart-empty" data-cart-empty><?= h(t('site.cart.empty')) ?></p>
        <ul class="cart-items" data-cart-items aria-label="<?= h(t('site.cart.items_label')) ?>"></ul>
    </div>
    <div class="cart-drawer__footer">
        <div class="cart-total"><span><?= h(t('site.common.total')) ?></span><strong data-cart-total>$0.00</strong></div>
        <a class="btn btn--primary" href="<?= h(app_url('cart.php')) ?>"><?= h(t('site.cart.view')) ?></a>
        <button class="btn btn--secondary" type="button" data-checkout><?= h(t('site.cart.checkout')) ?></button>
    </div>
</aside>

<div class="toast" id="toast" role="status" aria-live="polite" aria-atomic="true" hidden></div>

<?php require __DIR__ . '/footer.php'; ?>
<?php require __DIR__ . '/partials/site-i18n.php'; ?>
<script src="<?= h(app_url('script.js')) ?>" defer></script>
</body>
</html>

