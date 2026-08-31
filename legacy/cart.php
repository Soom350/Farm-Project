<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_cart.php';

// Actions panier (server-side)
if (!app_frontend_only() && is_post()) {
    require_csrf();
    $action = (string)($_POST['action'] ?? '');
    $sku = (string)($_POST['sku'] ?? '');
    $qty = (int)($_POST['qty'] ?? 0);

    if ($action === 'add') {
        cart_add($sku, max(1, $qty));
        redirect('cart.php');
    }

    if ($action === 'update') {
        cart_update($sku, $qty);
        redirect('cart.php');
    }

    if ($action === 'remove') {
        cart_update($sku, 0);
        redirect('cart.php');
    }

    if ($action === 'clear') {
        cart_clear();
        redirect('cart.php');
    }
}

$pageTitle = t('site.cart.title') . ' | Timbuktu Farming';
$pageDescription = t('site.cart_page.lead');
$totals = cart_totals();

require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="cart-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.cart.title')) ?></p>
        <h1 class="services__title" id="cart-title"><?= h(t('site.cart.title')) ?></h1>
        <p class="services__lead"><?= h(t('site.cart_page.lead')) ?></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.cart_page.items')) ?></h2>

                <?php if (!count($totals['items'])): ?>
                    <p class="service-card__text"><?= h(t('site.cart.empty')) ?></p>
                    <a class="btn btn--primary" href="products.php"><?= h(t('site.cart_page.browse')) ?></a>
                <?php else: ?>
                    <div class="stack stack--sm">
                        <?php foreach ($totals['items'] as $it): ?>
                            <?php $p = $it['product']; ?>
                            <article class="service-card">
                                <div class="service-card__body">
                                    <h3 class="service-card__title"><?= h($p['name']) ?></h3>
                                    <p class="service-card__text">
                                        <strong><?= h(t('site.products.sku')) ?>:</strong> <?= h($p['sku']) ?><br>
                                        <strong><?= h(t('site.products.price')) ?>:</strong> <?= h(money((float)$p['price'], (string)$p['currency'])) ?><?= $p['unit'] ? ' / ' . h((string)$p['unit']) : '' ?><br>
                                        <strong><?= h(t('site.products.availability')) ?>:</strong> <?= h(availability_label((string)$p['availability'])) ?>
                                    </p>
                                    <div class="actions actions--end">
                                        <form method="post" action="cart.php" class="actions actions--end form-inline">
                                            <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="sku" value="<?= h($p['sku']) ?>">
                                            <div class="field">
                                                <label for="qty-<?= h($p['sku']) ?>"><?= h(t('site.cart.qty')) ?></label>
                                                <input class="form-control form-control--sm" id="qty-<?= h($p['sku']) ?>" name="qty" type="number" min="0" value="<?= h((string)$it['qty']) ?>" inputmode="numeric">
                                            </div>
                                            <button class="btn btn--primary" type="submit"><?= h(t('site.cart_page.update')) ?></button>
                                        </form>

                                        <form method="post" action="cart.php" class="form-inline">
                                            <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="sku" value="<?= h($p['sku']) ?>">
                                            <button class="btn btn--secondary" type="submit"><?= h(t('site.cart_page.remove')) ?></button>
                                        </form>

                                        <a class="btn btn--secondary" href="<?= h(url_with_params('product.php', ['sku' => $p['sku']])) ?>"><?= h(t('site.products.details')) ?></a>
                                    </div>

                                    <p class="service-card__text mt-2">
                                        <strong><?= h(t('site.cart_page.line_total')) ?>:</strong> <?= h(money((float)$it['line_total'], (string)$p['currency'])) ?>
                                    </p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="actions mt-3">
                        <div class="cart-total">
                            <span><strong><?= h(t('site.cart_page.subtotal')) ?></strong></span>
                            <strong><?= h(money((float)$totals['subtotal'])) ?></strong>
                        </div>

                        <form method="post" action="cart.php" class="form-inline">
                            <input type="hidden" name="_csrf" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="action" value="clear">
                            <button class="btn btn--danger" type="submit"><?= h(t('site.cart_page.clear')) ?></button>
                        </form>

                        <a class="btn btn--primary" href="checkout.php"><?= h(t('site.cart_page.checkout')) ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>

