<?php
declare(strict_types=1);

require_once __DIR__ . '/lib_auth.php';
require_once __DIR__ . '/lib_orders.php';

if (!app_frontend_only()) {
    auth_require_login('account.php');
}
$u = auth_user();
if (!$u) {
    if (!app_frontend_only()) {
        redirect(url_with_params('auth/login.php', ['next' => 'account.php']));
    }
    $u = ['id' => 1];
}

$orderRef = trim((string)($_GET['order'] ?? ''));
$order = $orderRef !== '' ? order_get_for_user_by_ref((int)$u['id'], $orderRef) : null;

if (!$order) {
    http_response_code(404);
    $pageTitle = t('site.order.not_found') . ' | Timbuktu Farming';
    require __DIR__ . '/layout_top.php';
    ?>
    <section class="services">
        <article class="service-card">
            <div class="service-card__body">
                <h1 class="service-card__title"><?= h(t('site.order.not_found')) ?></h1>
                <p class="service-card__text"><?= h(t('site.order.not_found_msg', ['ref' => $orderRef])) ?></p>
                <a class="btn btn--secondary" href="account.php"><?= h(t('site.order.back_account')) ?></a>
            </div>
        </article>
    </section>
    <?php
    require __DIR__ . '/layout_bottom.php';
    exit;
}

$items = order_items((int)$order['id']);

$pageTitle = t('site.order.eyebrow') . ' ' . $orderRef . ' | Timbuktu Farming';
$pageDescription = t('site.order.summary');
require __DIR__ . '/layout_top.php';
?>

<section class="services" aria-labelledby="order-title">
    <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
        <p class="services__eyebrow"><?= h(t('site.order.eyebrow')) ?></p>
        <h1 class="services__title" id="order-title"><?= h((string)$order['order_ref']) ?></h1>
        <p class="services__lead"><?= h(t('site.common.status')) ?>: <strong><?= h(order_status_label((string)$order['status'])) ?></strong></p>
    </header>

    <div class="services__grid services__grid--single">
        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.order.summary')) ?></h2>
                <p class="service-card__text">
                    <strong><?= h(t('site.checkout.subtotal')) ?>:</strong> <?= h(money((float)$order['subtotal'], (string)$order['currency'])) ?><br>
                    <strong><?= h(t('site.confirm.delivery')) ?>:</strong> <?= h(money((float)$order['shipping'], (string)$order['currency'])) ?><br>
                    <strong><?= h(t('site.confirm.taxes')) ?>:</strong> <?= h(money((float)$order['taxes'], (string)$order['currency'])) ?><br>
                    <strong><?= h(t('site.common.total')) ?>:</strong> <?= h(money((float)$order['total'], (string)$order['currency'])) ?>
                </p>
                <p class="service-card__text">
                    <strong><?= h(t('site.confirm.delivery')) ?>:</strong> <?= h((string)$order['delivery_method']) ?> (<?= h((string)$order['delivery_estimate_days']) ?> <?= h(t('site.common.days')) ?>)<br>
                    <strong><?= h(t('site.order.country')) ?>:</strong> <?= h((string)$order['shipping_country']) ?>
                </p>
            </div>
        </article>

        <article class="service-card">
            <div class="service-card__body">
                <h2 class="service-card__title"><?= h(t('site.order.items')) ?></h2>
                <?php if (!count($items)): ?>
                    <p class="service-card__text"><?= h(t('site.order.no_items')) ?></p>
                <?php else: ?>
                    <div class="stack stack--sm">
                        <?php foreach ($items as $it): ?>
                            <div class="alert">
                                <div class="alert__title"><?= h((string)$it['name']) ?></div>
                                <div><?= h(t('site.products.sku')) ?> <?= h((string)$it['sku']) ?> — <?= h(t('site.cart.qty')) ?> <?= h((string)$it['qty']) ?> — <?= h(money((float)$it['line_total'], (string)$order['currency'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="actions mt-2">
                    <a class="btn btn--secondary" href="account.php"><?= h(t('site.order.back_account')) ?></a>
                </div>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/layout_bottom.php'; ?>
